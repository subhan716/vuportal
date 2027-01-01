<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_it_lists_what_needs_attention_and_content_totals(): void
    {
        ContactInquiry::create(['name' => 'Example Student', 'email' => 'student@example.com', 'inquiry' => 'When do classes begin?', 'status' => 'new']);
        Course::create(['title' => 'Example Course', 'slug' => 'example', 'is_active' => true]);
        Event::create(['title' => 'Hidden', 'slug' => 'hidden', 'thumbnail_path' => 'images/a.jpg', 'is_active' => false]);

        $this->actingAs($this->admin('super_admin'))->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(['1 new inquiry waiting for a reply', 'No upcoming important dates', 'Example Course has no course outline', 'When do classes begin?'])
            ->assertSeeInOrder(['Inquiries received', 'Admin activity', 'Latest inquiries', 'Needs attention', 'Recent activity', 'Published on the website'])
            ->assertDontSee('without gallery photos')
            ->assertViewHas('content', fn (array $content): bool => collect($content)->firstWhere('label', 'Events')['hidden'] === 1);
    }

    public function test_an_upcoming_date_clears_the_reminder(): void
    {
        ImportantDate::create(['date_label' => strtoupper(now()->addMonth()->format('d-M-Y')), 'title' => 'Classes begin', 'is_active' => true]);

        $this->actingAs($this->admin('content_manager'))->get(route('admin.dashboard'))->assertOk()->assertSee('Nothing needs your attention.');
    }

    /**
     * @param  list<string>  $visible
     * @param  list<string>  $hidden
     */
    #[DataProvider('roles')]
    public function test_each_role_sees_only_its_own_sections(string $role, array $visible, array $hidden): void
    {
        ContactInquiry::create(['name' => 'Private Sender', 'email' => 'sender@example.com', 'inquiry' => 'Hello', 'status' => 'new']);

        $this->actingAs($this->admin($role))->get(route('admin.dashboard'))->assertOk()->assertSee($visible)->assertDontSee($hidden);
    }

    public function test_times_and_chart_days_follow_pakistan_time(): void
    {
        $this->travelTo(Carbon::parse('2026-12-23 20:30', 'UTC'));
        $admin = $this->admin('super_admin');
        ContactInquiry::create(['name' => 'Late Sender', 'email' => 'late@example.com', 'inquiry' => 'Hello', 'status' => 'new']);
        ActivityLog::create(['user_id' => $admin->id, 'action' => 'login', 'description' => 'Before midnight', 'created_at' => now()->subHours(2)]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Late Sender', 'Today, 1:30 AM'])->assertSee('Yesterday, 11:30 PM')
            ->assertViewHas('ranges', fn (array $ranges): bool => $ranges['14d']['columns'][13] === ['label' => '24 Dec', 'count' => 1] && $ranges['12m']['columns'][11]['label'] === 'Dec 2026');
        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee('Today, 1:30 AM');
        $this->get(route('admin.inquiries.export'))->assertDownload('inquiries-2026-12-24.xlsx');
    }

    public function test_the_inquiry_chart_compares_with_the_same_time_before(): void
    {
        $this->travelTo(Carbon::parse('2026-03-31 12:00', 'Asia/Karachi'));
        $received = [
            '2026-03-31 09:00', '2026-03-18 00:30', '2026-03-18 10:00', // the last 14 days
            '2026-03-17 11:00', // the 14 days before, up to noon
            '2026-03-17 13:00', // after noon, so in neither
            '2025-04-01 00:10', // the first day of the 12 months
            '2025-03-31 11:00', '2025-03-31 13:00', // before and after the same moment a year earlier
        ];
        foreach ($received as $time) {
            ContactInquiry::forceCreate(['name' => 'Sender', 'email' => 'sender@example.com', 'inquiry' => 'Hello', 'created_at' => Carbon::parse($time, 'Asia/Karachi')->utc()]);
        }

        $ranges = $this->actingAs($this->admin('inquiry_officer'))->get(route('admin.dashboard'))->assertOk()->assertSee('Inquiries received')->viewData('ranges');

        $this->assertSame([3, '2 more than the 14 days before'], [$ranges['14d']['total'], $ranges['14d']['comparison']]);
        $this->assertSame(['label' => '18 Mar', 'count' => 2], $ranges['14d']['columns'][0]);
        $this->assertSame([5, 'None in the 30 days before'], [$ranges['30d']['total'], $ranges['30d']['comparison']]);
        $this->assertSame([6, '5 more than the 12 months before'], [$ranges['12m']['total'], $ranges['12m']['comparison']]);
        $this->assertSame(['Apr 2025', 'Mar 2026'], [$ranges['12m']['columns'][0]['label'], $ranges['12m']['columns'][11]['label']]);
    }

    public function test_the_activity_chart_counts_each_day(): void
    {
        $admin = $this->admin('content_manager');
        foreach ([0, 3, 3, 20] as $daysAgo) {
            ActivityLog::create(['user_id' => $admin->id, 'action' => 'login', 'created_at' => now()->subDays($daysAgo)]);
        }

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertViewHas('days', fn (array $days): bool => count($days) === 14 && $days[13]['count'] === 1 && $days[10]['count'] === 2 && array_sum(array_column($days, 'count')) === 3);
    }

    public function test_a_long_list_of_tasks_is_folded_but_complete(): void
    {
        foreach (range(1, 6) as $number) {
            Course::create(['title' => "Course {$number}", 'slug' => "course-{$number}", 'is_active' => true]);
        }

        $this->actingAs($this->admin('content_manager'))->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Course 3 has no course outline', 'Show 3 more', 'Course 6 has no course outline']);
    }

    public function test_upcoming_dates_and_inquiry_totals_are_shown(): void
    {
        foreach (['new', 'new', 'resolved'] as $status) {
            ContactInquiry::create(['name' => 'Sender', 'email' => 'sender@example.com', 'inquiry' => 'Hello', 'status' => $status]);
        }
        foreach ([40 => 'Later date', 10 => 'Sooner date', -10 => 'Passed date'] as $days => $title) {
            ImportantDate::create(['date_label' => strtoupper(now()->addDays($days)->format('d-M-Y')), 'title' => $title, 'is_active' => true]);
        }

        $this->actingAs($this->admin('super_admin'))->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['New inquiries', '2', '3 received in total', 'Next important date', 'Sooner date'])
            ->assertDontSee(['Passed date', 'Later date']);
    }

    #[DataProvider('axisSteps')]
    public function test_the_chart_lines_are_round_numbers(int $actions, int $step): void
    {
        $admin = $this->admin('content_manager');
        ActivityLog::insert(array_fill(0, $actions, ['user_id' => $admin->id, 'action' => 'updated_event', 'created_at' => now()]));

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertViewHas('step', $step);
    }

    /**
     * @return array<string, array{int, int}>
     */
    public static function axisSteps(): array
    {
        return ['nothing yet' => [0, 1], 'a few' => [4, 1], 'some' => [27, 10], 'many' => [81, 50]];
    }

    /**
     * @return array<string, array{string, list<string>, list<string>}>
     */
    public static function roles(): array
    {
        return [
            'content manager' => ['content_manager', ['Published on the website', 'Homepage slides'], ['Private Sender', 'Latest inquiries', 'Inquiries received', 'Admin users', 'Admin activity']],
            'inquiry officer' => ['inquiry_officer', ['Private Sender', 'Latest inquiries', 'Inquiries received', 'Your activity'], ['Published on the website', 'Homepage slides', 'Admin users']],
        ];
    }

    private function admin(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }
}
