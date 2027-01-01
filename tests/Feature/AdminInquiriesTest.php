<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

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
        $this->get(route('admin.inquiries.index', ['status' => 'resolved']))->assertSee('View<span class="sr-only"> the message from Bilal', false);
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
        // 46380 is 24 December 2026, and 1:30 AM is 0.0625 of a day.
        $this->assertStringContainsString('<v>46380.062500</v>', $this->exportedSheet());
    }

    public function test_status_and_notes_are_saved_and_filters_are_kept(): void
    {
        $inquiry = $this->inquiry();

        $this->patch(route('admin.inquiries.update', [$inquiry, 'status' => 'new']), ['status' => 'resolved', 'admin_notes' => 'Called back'])
            ->assertRedirect(route('admin.inquiries.show', [$inquiry, 'status' => 'new']));

        $this->assertDatabaseHas('contact_inquiries', ['id' => $inquiry->id, 'status' => 'resolved', 'admin_notes' => 'Called back']);
        $this->patch(route('admin.inquiries.update', $inquiry), ['status' => 'nonsense'])->assertSessionHasErrors('status');
    }

    public function test_a_hundred_messages_have_pages_tabs_and_dates(): void
    {
        $this->travelTo('2026-12-23 08:00:00');
        foreach (range(1, 100) as $number) {
            $this->inquiry(['name' => sprintf('Person %03d', $number), 'status' => match (true) {
                $number <= 40 => 'resolved', $number <= 65 => 'in_progress', default => 'new'
            }])
                ->forceFill(['created_at' => now()->subDays(100 - $number)])->save();
        }

        $this->get(route('admin.inquiries.index'))->assertOk()->assertSeeInOrder(['All', '100', 'New', '35', 'In progress', '25', 'Resolved', '40', 'Person 100', 'Person 091', '1 to 10 of 100'])->assertDontSee('Person 090');
        $this->get(route('admin.inquiries.index', ['status' => 'in_progress', 'page' => 3]))->assertSee(['Person 041', '21 to 25 of 25'])->assertSee('tabular-nums max-md:self-start">25</td>', false)->assertDontSee('max-md:self-start">1</td>', false);
        $this->get(route('admin.inquiries.index', ['page' => 99]))->assertSee('91 to 100 of 100');
        $this->get(route('admin.inquiries.index', ['period' => '7']))->assertSee(['Person 094', '7 in total'])->assertDontSee('Person 093');
        $this->get(route('admin.inquiries.index', ['date' => '2026-12-20']))->assertSee('Person 097')->assertDontSee(['Person 096', 'Person 098']);
    }

    public function test_a_message_links_to_the_ones_around_it_in_the_same_list(): void
    {
        [$oldest, $resolved, $middle, $newest] = array_map(fn (string $status): ContactInquiry => $this->inquiry(['status' => $status]), ['new', 'resolved', 'new', 'new']);

        $this->get(route('admin.inquiries.show', [$middle, 'status' => 'new']))
            ->assertViewHas('newer', fn (ContactInquiry $inquiry): bool => $inquiry->is($newest))
            ->assertViewHas('older', fn (ContactInquiry $inquiry): bool => $inquiry->is($oldest));
        $this->get(route('admin.inquiries.show', $middle))->assertViewHas('older', fn (ContactInquiry $inquiry): bool => $inquiry->is($resolved));
        $this->get(route('admin.inquiries.show', $newest))->assertViewHas('newer', null);
    }

    public function test_several_messages_are_marked_or_deleted_together(): void
    {
        [$first, $second, $other] = [$this->inquiry(), $this->inquiry(), $this->inquiry()];
        $change = fn (string $action) => $this->followingRedirects()->patch(route('admin.inquiries.selected'), ['ids' => [$first->id, $second->id], 'action' => $action])->assertOk();

        $change('resolved')->assertSee('2 inquiries marked as resolved.');
        $this->assertSame(['resolved', 'resolved', 'new'], [$first->fresh()->status, $second->fresh()->status, $other->fresh()->status]);
        $change('delete')->assertSee('2 inquiries moved to Recently deleted.');
        $this->assertSoftDeleted($first);
        $this->assertNotSoftDeleted($other);
        $change('delete')->assertSee('These messages were already deleted.');

        $this->patch(route('admin.inquiries.selected'), ['ids' => [$other->id], 'action' => 'nonsense'])->assertSessionHasErrors('action');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        $this->patch(route('admin.inquiries.selected'), ['ids' => [$other->id], 'action' => 'delete'])->assertForbidden();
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

        $this->assertSoftDeleted($inquiry);
    }

    public function test_the_export_is_an_excel_file_that_keeps_text_as_it_was_typed(): void
    {
        $this->inquiry(['name' => '=HYPERLINK("http://bad")', 'phone' => '03001234567', 'inquiry' => "سلام & <b>\u{0B}fee\nsecond line"]);
        $this->inquiry(['name' => 'Finished', 'status' => 'resolved']);

        $sheet = $this->exportedSheet(['status' => 'new']);
        $cells = simplexml_load_string($sheet)->sheetData->row[1]->c;

        $this->assertSame('1', (string) $cells[0]->v);
        $this->assertSame('=HYPERLINK("http://bad")', (string) $cells[1]->is->t);
        $this->assertSame('03001234567', (string) $cells[2]->is->t);
        $this->assertSame("سلام & <b>fee\nsecond line", (string) $cells[4]->is->t);
        $this->assertStringNotContainsString('<f>', $sheet);
        $this->assertStringNotContainsString('Finished', $sheet);
    }

    public function test_the_export_numbers_the_rows_without_gaps(): void
    {
        $this->inquiry(['name' => 'First']);
        $deleted = $this->inquiry();
        $this->inquiry(['name' => 'Last']);
        $deleted->delete();

        $rows = simplexml_load_string($this->exportedSheet())->sheetData->row;

        $this->assertCount(3, $rows);
        $this->assertSame(['1', 'Last'], [(string) $rows[1]->c[0]->v, (string) $rows[1]->c[1]->is->t]);
        $this->assertSame(['2', 'First'], [(string) $rows[2]->c[0]->v, (string) $rows[2]->c[1]->is->t]);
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
     * @param  array<string, string>  $filters
     */
    private function exportedSheet(array $filters = []): string
    {
        $file = tempnam(sys_get_temp_dir(), 'export');
        file_put_contents($file, $this->get(route('admin.inquiries.export', $filters))->assertOk()->streamedContent());
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($file, ZipArchive::CHECKCONS));
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        unlink($file);

        return $sheet;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function inquiry(array $attributes = []): ContactInquiry
    {
        return ContactInquiry::create(['name' => 'Example Student', 'email' => 'student@example.com', 'inquiry' => 'When do classes begin?', 'status' => 'new', ...$attributes]);
    }
}
