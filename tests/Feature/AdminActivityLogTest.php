<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-12-23 10:00', 'UTC'));
        $this->admin = User::factory()->create(['name' => 'Head', 'role' => 'super_admin', 'is_active' => true]);
        $this->actingAs($this->admin);
    }

    public function test_entries_are_in_one_table_with_pakistan_time(): void
    {
        $this->log('updated_event', 'Late change', '2026-12-22 20:30');
        $this->log('created_event', 'Earlier addition', '2026-12-22 18:00', null);

        $this->get(route('admin.activity-logs.index'))->assertOk()->assertSeeInOrder(['<table', 'Late change', '23 Dec 2026', '1:30 AM', 'Earlier addition', 'System or deleted admin', '22 Dec 2026', '11:00 PM'], false);
    }

    public function test_ten_entries_are_shown_per_page(): void
    {
        foreach (range(1, 12) as $number) {
            $this->log('updated_event', "Entry {$number}", '2026-12-22 09:00');
        }

        $this->get(route('admin.activity-logs.index'))->assertViewHas('logs', fn ($logs): bool => $logs->count() === 10);
        $this->get(route('admin.activity-logs.index', ['page' => 2, 'date' => '2026-12-22']))->assertSee(['Entry 2', 'Entry 1', 'date=2026-12-22'])->assertViewHas('logs', fn ($logs): bool => $logs->count() === 2);
    }

    public function test_a_date_means_that_day_in_pakistan(): void
    {
        // Midnight in Pakistan is 19:00 UTC.
        $this->log('updated_event', 'Day before', '2026-12-20 18:59');
        $this->log('updated_event', 'First minute', '2026-12-20 19:00');
        $this->log('updated_event', 'Last minute', '2026-12-21 18:59');
        $this->log('updated_event', 'Day after', '2026-12-21 19:00');

        $this->get(route('admin.activity-logs.index', ['date' => '2026-12-21']))->assertOk()
            ->assertSee(['First minute', 'Last minute', 'value="2026-12-21"'], false)->assertDontSee(['Day before', 'Day after']);
        $this->get(route('admin.activity-logs.index', ['date' => '2026-02-31']))->assertOk()->assertSee('Day before');
    }

    public function test_the_log_can_be_searched_and_filtered(): void
    {
        $other = User::factory()->create(['name' => 'Other', 'role' => 'content_manager', 'is_active' => true]);
        $this->log('created_course', 'Entry added', '2026-12-23 09:00');
        $this->log('updated_course', 'Entry changed', '2026-12-20 09:00', $other->id);
        $this->log('deleted_course', 'Entry deleted 100%', '2026-11-30 09:00');
        $this->log('changed_password', 'Entry password', '2026-10-01 09:00');

        foreach ([
            [['kind' => 'added'], ['Entry added']],
            [['kind' => 'changed'], ['Entry changed']],
            [['kind' => 'deleted'], ['Entry deleted 100%']],
            [['kind' => 'account'], ['Entry password']],
            [['person' => $other->id], ['Entry changed']],
            [['period' => '1'], ['Entry added']],
            [['period' => '7'], ['Entry added', 'Entry changed']],
            [['search' => '100%'], ['Entry deleted 100%']],
            [['kind' => 'nonsense'], ['Entry added', 'Entry changed', 'Entry deleted 100%', 'Entry password']],
        ] as [$query, $expected]) {
            $this->get(route('admin.activity-logs.index', $query))->assertOk()
                ->assertViewHas('logs', fn ($logs): bool => $logs->pluck('description')->all() === $expected);
        }
    }

    private function log(string $action, string $description, string $time, int|false|null $userId = false): void
    {
        ActivityLog::create(['user_id' => $userId === false ? $this->admin->id : $userId, 'action' => $action, 'description' => $description, 'ip_address' => '203.0.113.7', 'created_at' => Carbon::parse($time, 'UTC')]);
    }
}
