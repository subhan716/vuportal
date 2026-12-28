<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\ImportantDate;
use App\Models\SuccessStory;
use App\Models\User;
use App\Services\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminOtherPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    #[TestWith(['facilities'])]
    #[TestWith(['other'])]
    #[TestWith(['about'])]
    public function test_every_text_can_be_changed_and_is_shown_on_the_site(string $page): void
    {
        $number = 0;
        $edits = [];
        foreach (config("pages.{$page}.sections") as $section => $details) {
            $this->get(route('admin.pages.edit', [$page, $section]))->assertOk()->assertSee(array_column($details['fields'], 'label'));
            $values = [];
            foreach ($details['fields'] as $key => $field) {
                $number++;
                $values[$key] = match ($field['type']) {
                    'photo', 'pdf' => null,
                    'position' => '50',
                    'phone', 'phones' => "052 77000{$number}",
                    'email' => "edit{$number}@example.com",
                    default => "Edit {$number}<",
                };
                if (! in_array($field['type'], ['photo', 'pdf', 'position'], true)) {
                    $edits[$key] = $values[$key];
                }
            }
            $this->put(route('admin.pages.update', [$page, $section]), array_filter($values))->assertSessionHasNoErrors();
        }

        $site = $this->wholeSite();
        foreach ($edits as $key => $text) {
            $this->assertStringContainsString(e($text), $site, "{$key} is not shown on the site");
        }
    }

    public function test_placeholders_and_photos_work(): void
    {
        $this->put(route('admin.pages.update', ['facilities', 'equipment']), ['equipment_items' => ':computers machines', 'equipment_photo' => UploadedFile::fake()->image('lab.jpg', 800, 600), 'equipment_photo_position' => '20'])->assertSessionHasNoErrors();
        $this->get(route('campus.facilities'))->assertSee('360 machines')->assertSee([(new PageContent('facilities'))->text('equipment_photo'), 'object-position: 20% 50%'], false);
    }

    public function test_the_policy_keeps_its_layout_and_shows_html_as_text(): void
    {
        $this->get(route('about.page', 'harassment-policy'))->assertSee(['<h2>Definition of harassment</h2>', '<strong>Retaliation.</strong>', '<blockquote>'], false);

        $this->put(route('admin.pages.update', ['about', 'policy_text']), ['policy_text' => "## New heading\r\n\r\n1. First\r\n2. **Second**\r\n\r\n<script>alert(1)</script>\r\n\r\n[bad](javascript:alert(1))"])->assertSessionHasNoErrors();
        $this->get(route('about.page', 'harassment-policy'))->assertSee(['<h2>New heading</h2>', '<strong>Second</strong>', '&lt;script&gt;alert(1)'], false)->assertDontSee(['<script>alert(1)', 'href="javascript:'], false);
    }

    public function test_the_policy_files_can_be_replaced_and_restored(): void
    {
        $save = fn (array $values) => $this->put(route('admin.pages.update', ['about', 'policy_files']), $values);
        $save(['policy_pdf' => UploadedFile::fake()->image('not-a-pdf.jpg')])->assertSessionHasErrors('policy_pdf');
        $save(['policy_pdf' => UploadedFile::fake()->createWithContent('new.pdf', "%PDF-1.4\n%%EOF"), 'policy_poster_2' => UploadedFile::fake()->image('poster.jpg', 600, 900)])->assertSessionHasNoErrors();

        $about = new PageContent('about');
        $pdf = $about->text('policy_pdf');
        Storage::disk('public')->assertExists(substr($pdf, 8));
        $this->get(route('about.page', 'harassment-policy'))->assertSee([$pdf, $about->text('policy_poster_2'), 'harassment-women-01.webp'], false)->assertDontSee('harassment-women.pdf');

        $save(['policy_pdf_original' => '1'])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing(substr($pdf, 8));
        $this->get(route('about.page', 'harassment-policy'))->assertSee('harassment-women.pdf');
    }

    public function test_the_logo_can_be_replaced_everywhere(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin', 'is_active' => true]));
        $update = fn (UploadedFile $logo) => $this->put(route('admin.pages.update', ['settings', 'frame']), ['logo' => $logo]);
        $update(UploadedFile::fake()->image('big.png')->size(1500))->assertSessionHasErrors('logo');
        $update(UploadedFile::fake()->image('logo.png', 300, 300))->assertSessionHasNoErrors();

        $logo = (new PageContent('settings'))->text('logo');
        $this->app->forgetScopedInstances();
        foreach ([route('home'), route('admin.dashboard')] as $url) {
            $this->get($url)->assertOk()->assertSee($logo, false)->assertDontSee('cci-logo.jpg', false);
        }
        auth()->logout();
        $this->get(route('admin.login'))->assertOk()->assertSee($logo, false)->assertDontSee('cci-logo.jpg', false);
    }

    /**
     * The HTML of one page of every kind, and of the confirmation after an inquiry.
     */
    private function wholeSite(): string
    {
        Course::create(['title' => 'Course A', 'slug' => 'a', 'duration' => '2 months', 'overview' => 'Text', 'sort_order' => 1, 'is_active' => true])->modules()->create(['title' => 'Module', 'topics' => ['Topic'], 'sort_order' => 1]);
        Course::first()->modules()->create(['title' => 'Module 2', 'topics' => ['One', 'Two'], 'sort_order' => 2]);
        Course::create(['title' => 'Course B', 'slug' => 'b', 'sort_order' => 2, 'is_active' => true]);
        foreach ([1, 2] as $number) {
            Event::create(['title' => "Event {$number}", 'slug' => "event-{$number}", 'description' => 'Text', 'thumbnail_path' => 'images/ceo.jpg', 'sort_order' => $number, 'is_active' => true])
                ->photos()->createMany(array_fill(0, $number, ['image_path' => 'images/ceo.jpg', 'sort_order' => 1]));
            SuccessStory::create(['name' => "Graduate {$number}", 'slug' => "graduate-{$number}", 'image_path' => 'images/ceo.jpg', 'target_url' => '/', 'content' => 'Story', 'sort_order' => $number, 'is_active' => true]);
        }
        foreach (range(3, 45) as $number) {
            Event::create(['title' => "Other {$number}", 'slug' => "other-{$number}", 'thumbnail_path' => 'images/ceo.jpg', 'sort_order' => $number, 'is_active' => true]);
        }
        foreach ([0, 5] as $days) {
            Event::create(['title' => "In {$days} days", 'slug' => "in-{$days}-days", 'starts_on' => today()->addDays($days + 1)->subDays($days === 0 ? 2 : 0), 'ends_on' => today()->addDays($days + 2), 'is_announced' => true, 'thumbnail_path' => 'images/ceo.jpg', 'sort_order' => 50, 'is_active' => true]);
        }
        foreach (['gold_medalist', 'position_holder'] as $type) {
            Achiever::create(['type' => $type, 'name' => 'Student', 'cgpa' => '3.9', 'sort_order' => 1, 'is_active' => true]);
        }
        ImportantDate::create(['title' => 'Classes begin', 'date_label' => '01-jan-2030', 'sort_order' => 1, 'is_active' => true]);
        FacultyMember::create(['name' => 'Teacher', 'designation' => 'Lecturer', 'campus' => 'Both', 'is_active' => true]);

        $this->post(route('contact.store'), ['name' => 'Sender', 'email' => 'sender@example.com', 'inquiry' => 'Hello']);

        return collect([
            route('contact'), route('home'), route('campus.tour', 'railway-road'), route('campus.facilities'), route('campus.faculty'), route('campus.gallery'), route('campus.event', 'event-1'),
            route('campus.gold-medalists'), route('campus.position-holders'), route('programs.show', 'a'), route('success-stories.show', 'graduate-1'), route('search'), ...array_map(fn (string $query): string => route('search', ['query' => $query]), ['zzzqq', 'gradaute', 'computer', 'course', 'event', 'graduate', 'student', 'teacher', 'lecturer', 'edit', 'contact']),
            route('about.page', 'welcome'), route('about.page', 'ceo-message'), route('about.page', 'affiliations'), route('about.page', 'harassment-policy'), '/no-such-page',
        ])->map(function (string $url): string {
            $this->app->forgetScopedInstances();
            $response = $this->get($url);
            $this->assertContains($response->status(), [200, 404], $url);

            return $response->getContent();
        })->implode("\n");
    }
}
