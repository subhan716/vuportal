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
            ->assertViewHas('days', fn (array $days): bool => $days[13] === ['label' => '24 Dec', 'count' => 0] && $days[12] === ['label' => '23 Dec', 'count' => 1]);
        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee('Today, 1:30 AM');
        $this->get(route('admin.inquiries.export'))->assertDownload('inquiries-2026-12-24.csv');
    }

    public function test_the_activity_chart_counts_each_day(): void
    {
        $admin = $this->admin('super_admin');
        foreach ([0, 3, 3, 20] as $daysAgo) {
            ActivityLog::create(['user_id' => $admin->id, 'action' => 'login', 'created_at' => now()->subDays($daysAgo)]);
        }

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertViewHas('days', fn (array $days): bool => count($days) === 14 && $days[13]['count'] === 1 && $days[10]['count'] === 2 && array_sum(array_column($days, 'count')) === 3);
    }

    /**
     * @return array<string, array{string, list<string>, list<string>}>
     */
    public static function roles(): array
    {
        return [
            'content manager' => ['content_manager', ['Published on the website', 'Homepage slides'], ['Private Sender', 'Latest inquiries', 'Admin users']],
            'inquiry officer' => ['inquiry_officer', ['Private Sender', 'Latest inquiries'], ['Published on the website', 'Homepage slides', 'Admin users']],
        ];
    }

    private function admin(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }
}
