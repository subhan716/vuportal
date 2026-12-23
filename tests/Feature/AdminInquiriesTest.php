<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInquiriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => 'inquiry_officer', 'is_active' => true]));
    }

    public function test_an_empty_inbox_explains_itself(): void
    {
        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee('No inquiries yet');
    }

    public function test_messages_are_filtered_by_status_and_search(): void
    {
        $this->inquiry(['name' => 'Ayesha', 'inquiry' => 'Fee structure for BS']);
        $this->inquiry(['name' => 'Bilal', 'inquiry' => 'IELTS timing', 'status' => 'resolved']);
        $this->inquiry(['name' => 'Hundred', 'inquiry' => 'Is there a 100% scholarship?']);

        $this->get(route('admin.inquiries.index', ['status' => 'resolved']))->assertSee('Bilal')->assertDontSee('Ayesha');
        $this->get(route('admin.inquiries.index', ['search' => 'fee']))->assertSee('Ayesha')->assertDontSee('Bilal');
        $this->get(route('admin.inquiries.index', ['search' => '%']))->assertSee('Hundred')->assertDontSee('Ayesha');
        $this->get(route('admin.inquiries.index', ['search' => 'zzz']))->assertOk()->assertSee('Nothing matches');
        $this->get('/admin/inquiries?status[]=new&search[]=x')->assertOk()->assertSee('Ayesha');
    }

    public function test_an_open_message_shows_ways_to_reply(): void
    {
        $inquiry = $this->inquiry(['phone' => '0300-1234567', 'inquiry' => '<b>Hello</b>']);

        $this->get(route('admin.inquiries.show', $inquiry))->assertOk()
            ->assertSee('https://wa.me/923001234567')
            ->assertSee('mailto:student%40example.com?subject=', false)
            ->assertSee('tel:03001234567')
            ->assertSee('&lt;b&gt;Hello', false);

        $this->assertNull($this->inquiry(['phone' => '052 4598908'])->whatsappUrl());
        $this->assertNull($this->inquiry(['phone' => null])->whatsappUrl());
    }

    public function test_times_are_shown_in_pakistan_time(): void
    {
        $this->travelTo('2026-12-23 20:30:00');
        $inquiry = $this->inquiry();

        $this->get(route('admin.inquiries.show', $inquiry))->assertSee('24 December 2026, 1:30 AM')->assertSee('1:30 AM</time>', false);
        $this->assertStringContainsString('2026-12-24 01:30', $this->get(route('admin.inquiries.export'))->streamedContent());
    }

    public function test_status_and_notes_are_saved_and_filters_are_kept(): void
    {
        $inquiry = $this->inquiry();

        $this->patch(route('admin.inquiries.update', [$inquiry, 'status' => 'new']), ['status' => 'resolved', 'admin_notes' => 'Called back'])
            ->assertRedirect(route('admin.inquiries.show', [$inquiry, 'status' => 'new']));

        $this->assertDatabaseHas('contact_inquiries', ['id' => $inquiry->id, 'status' => 'resolved', 'admin_notes' => 'Called back']);
        $this->patch(route('admin.inquiries.update', $inquiry), ['status' => 'nonsense'])->assertSessionHasErrors('status');
    }

    public function test_open_pages_can_check_for_new_messages(): void
    {
        $seen = $this->inquiry(['status' => 'resolved']);
        $this->inquiry(['name' => 'Private Sender']);

        $this->getJson(route('admin.inquiries.check', ['after' => $seen->id]))->assertOk()->assertExactJson(['new' => 1, 'arrived' => 1]);

        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        $this->assertNotSame(200, $this->getJson(route('admin.inquiries.check'))->status());
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('data-inquiry-badge', false);

        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->getJson(route('admin.inquiries.check'))->assertUnauthorized();
    }

    public function test_a_message_can_be_deleted(): void
    {
        $inquiry = $this->inquiry();

        $this->delete(route('admin.inquiries.destroy', $inquiry))->assertRedirect(route('admin.inquiries.index'));

        $this->assertModelMissing($inquiry);
    }

    public function test_the_export_follows_the_filter_and_disarms_formulas(): void
    {
        $this->inquiry(['name' => '=HYPERLINK("http://bad")', 'inquiry' => 'سلام']);
        $this->inquiry(['name' => 'Finished', 'status' => 'resolved']);

        $csv = $this->get(route('admin.inquiries.export', ['status' => 'new']))->assertOk()->streamedContent();

        $this->assertStringStartsWith("\u{FEFF}ID,Name", $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString('سلام', $csv);
        $this->assertStringNotContainsString('Finished', $csv);
    }

    public function test_content_managers_cannot_read_inquiries(): void
    {
        $inquiry = $this->inquiry(['name' => 'Private Sender']);
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));

        foreach ([route('admin.inquiries.index'), route('admin.inquiries.show', $inquiry), route('admin.inquiries.export')] as $url) {
            $response = $this->get($url);
            $this->assertNotSame(200, $response->status());
            $response->assertDontSee('Private Sender');
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function inquiry(array $attributes = []): ContactInquiry
    {
        return ContactInquiry::create(['name' => 'Example Student', 'email' => 'student@example.com', 'inquiry' => 'When do classes begin?', 'status' => 'new', ...$attributes]);
    }
}
