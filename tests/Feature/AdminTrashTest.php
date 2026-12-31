<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\Course;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\User;
use App\Services\Trash;
use App\Services\UniqueSlug;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTrashTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->signInAs('super_admin');
    }

    public function test_every_type_can_keep_deleted_items(): void
    {
        foreach (Trash::TYPES as $type => ['model' => $model]) {
            $this->assertContains(SoftDeletes::class, class_uses_recursive($model), $type);
            $this->assertTrue(Schema::hasColumn((new $model)->getTable(), 'deleted_at'), $type);
        }
    }

    public function test_a_deleted_event_leaves_the_website_and_can_be_restored_with_its_photo(): void
    {
        $event = $this->event('Sports Day');
        $this->get(route('campus.event', $event->slug))->assertOk();

        $this->followingRedirects()->delete(route('admin.events.destroy', $event))->assertSee('“Sports Day” moved to Recently deleted.');
        $this->get(route('campus.event', $event->slug))->assertNotFound();
        $this->get(route('admin.events.index'))->assertDontSee('Select Sports Day');
        Storage::disk('public')->assertExists('uploads/events/Sports Day.jpg');
        $this->get(route('admin.trash.index'))->assertOk()->assertSee(['Sports Day', '30 days', 'Restore']);
        $this->assertSame('sports-day-2', UniqueSlug::for(Event::class, 'Sports Day'));

        $this->followingRedirects()->patch(route('admin.trash.restore', ['events', $event->id]))->assertSee('is back, but hidden');
        $this->assertFalse($event->fresh()->is_active);
        $this->assertSame(1, $event->fresh()->photos()->count());
        $this->patch(route('admin.trash.restore', ['events', $event->id]))->assertNotFound();
    }

    public function test_the_checkbox_deletes_permanently_with_the_photos(): void
    {
        [$first, $second, $third] = [$this->event('First'), $this->event('Second'), $this->event('Third')];

        $this->followingRedirects()->delete(route('admin.events.destroy', $first), ['permanently' => '1'])->assertSee('“First” deleted permanently.');
        $this->followingRedirects()->patch(route('admin.lists.selected', 'events'), ['ids' => [$second->id], 'action' => 'delete', 'permanently' => '1'])->assertSee('1 event deleted permanently.');
        $this->delete(route('admin.events.destroy', $third));
        $this->followingRedirects()->delete(route('admin.trash.destroy', ['events', $third->id]))->assertSee('“Third” deleted permanently.');

        $this->assertSame(0, Event::withTrashed()->count());
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame('Permanently deleted event: Third', ActivityLog::latest('id')->value('description'));
    }

    public function test_several_items_are_restored_or_deleted_permanently_together(): void
    {
        $event = $this->event('Sports Day');
        $teachers = array_map(fn (string $name): FacultyMember => FacultyMember::create(['name' => $name, 'designation' => 'Lecturer']), ['One', 'Two', 'Three']);
        collect([$event, ...$teachers])->each->delete();
        $change = fn (string $action, array $ids) => $this->followingRedirects()->patch(route('admin.trash.selected'), ['ids' => $ids, 'action' => $action]);

        $this->get(route('admin.trash.index'))->assertSee(['data-select-start', 'value="events:'.$event->id.'"', 'data-select-action="purge"'], false);

        $change('restore', ["events:{$event->id}", "faculty:{$teachers[0]->id}"])->assertSee('2 items restored.');
        $this->assertNotSoftDeleted($event);
        $this->assertFalse($teachers[0]->fresh()->is_active);

        $change('purge', ["faculty:{$teachers[1]->id}", "events:{$event->id}"])->assertSee('1 item deleted permanently.');
        $this->assertModelMissing($teachers[1]);
        $this->assertNotSoftDeleted($event);
        $change('purge', ["faculty:{$teachers[1]->id}"])->assertSee('These items are not here any more.');

        $this->patch(route('admin.trash.selected'), ['ids' => ['users'], 'action' => 'purge'])->assertSessionHasErrors('ids.0');
        $this->patch(route('admin.trash.selected'), ['ids' => ['users:1'], 'action' => 'purge'])->assertForbidden();
        $this->signInAs('inquiry_officer');
        $this->patch(route('admin.trash.selected'), ['ids' => ["faculty:{$teachers[2]->id}"], 'action' => 'purge'])->assertForbidden();
        $this->assertSoftDeleted($teachers[2]);
    }

    public function test_a_restored_item_goes_back_to_its_place(): void
    {
        foreach (['One', 'Two', 'Three'] as $index => $name) {
            Achiever::create(['type' => 'gold_medalist', 'name' => $name, 'sort_order' => $index + 1]);
        }
        $second = Achiever::where('name', 'Two')->sole();

        $this->delete(route('admin.achievers.destroy', $second));
        $this->patch(route('admin.trash.restore', ['achievers', $second->id]))->assertRedirect(route('admin.trash.index'));

        $this->assertSame(['One', 'Two', 'Three'], Achiever::where('type', 'gold_medalist')->orderBy('sort_order')->pluck('name')->all());
    }

    public function test_items_are_removed_after_thirty_days(): void
    {
        [$old, $recent] = [$this->event('Old'), $this->event('Recent')];
        $old->delete();
        $this->travel(5)->days();
        $recent->delete();
        $this->travel(25)->days();
        $this->travel(1)->minutes();
        Cache::forget('trash-emptied');
        $this->signInAs('super_admin');

        $this->get(route('admin.dashboard'))->assertOk();

        $this->assertModelMissing($old);
        Storage::disk('public')->assertMissing('uploads/events/Old.jpg');
        $this->assertSoftDeleted($recent);
        Storage::disk('public')->assertExists('uploads/events/Recent.jpg');
        $this->get(route('admin.trash.index'))->assertSee(['Recent', '5 days'])->assertDontSee('Old');
    }

    public function test_each_role_sees_only_what_it_manages(): void
    {
        $person = FacultyMember::create(['name' => 'Some Teacher', 'designation' => 'Lecturer']);
        $inquiry = ContactInquiry::create(['name' => 'Some Visitor', 'phone' => '03001234567', 'email' => 'visitor@example.com', 'inquiry' => 'Hello', 'status' => 'new']);
        $person->delete();
        $this->followingRedirects()->delete(route('admin.inquiries.destroy', $inquiry))->assertSee('moved to Recently deleted.');

        $this->signInAs('content_manager');
        $this->get(route('admin.trash.index'))->assertSee('Some Teacher')->assertDontSee('Some Visitor');
        $this->patch(route('admin.trash.restore', ['inquiries', $inquiry->id]))->assertForbidden();

        $this->signInAs('inquiry_officer');
        $this->get(route('admin.trash.index'))->assertSee('Some Visitor')->assertDontSee('Some Teacher');
        $this->delete(route('admin.trash.destroy', ['faculty', $person->id]))->assertForbidden();
        $this->patch(route('admin.trash.restore', ['inquiries', $inquiry->id]))->assertSessionHas('success');
        $this->assertSame('new', $inquiry->fresh()->status);
    }

    public function test_the_list_has_pages_a_search_and_a_type_filter(): void
    {
        foreach (range(1, 11) as $number) {
            FacultyMember::create(['name' => sprintf('Teacher %02d', $number), 'designation' => 'Lecturer'])->delete();
        }
        Course::create(['title' => 'Old Course', 'slug' => 'old-course'])->delete();

        $this->get(route('admin.trash.index'))->assertSee('1 to 10 of 12');
        $this->get(route('admin.trash.index', ['page' => 99]))->assertSee('11 to 12 of 12');
        $this->get(route('admin.trash.index', ['type' => 'courses']))->assertSee('Old Course')->assertDontSee('Teacher 01');
        $this->get(route('admin.trash.index', ['search' => 'teacher 1']))->assertSee(['Teacher 10', 'Teacher 11', '2 in total'])->assertDontSee('Old Course');
    }

    private function signInAs(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => true]));
    }

    private function event(string $title): Event
    {
        $event = Event::create(['title' => $title, 'slug' => str($title)->slug(), 'thumbnail_path' => '', 'is_active' => true]);
        Storage::disk('public')->put("uploads/events/{$title}.jpg", 'photo');
        $event->photos()->create(['image_path' => "storage/uploads/events/{$title}.jpg", 'sort_order' => 1]);

        return $event;
    }
}
