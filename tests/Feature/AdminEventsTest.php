<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEventsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_a_new_event_goes_first_and_is_shown_once_it_has_photos(): void
    {
        $this->createEvent('Older event');
        $details = ['title' => 'Sports Gala', 'subtitle' => 'Sports Gala 2027', 'description' => 'A day of sports.'];
        $this->post(route('admin.events.store'), $details)->assertSessionHasNoErrors();
        $event = Event::where('slug', 'sports-gala')->sole();
        $this->assertSame(['Sports Gala', 'Older event'], Event::orderBy('sort_order')->pluck('title')->all());
        $this->get(route('admin.events.index'))->assertOk()->assertSee(['0 photos', 'Hidden', '1 on the website', '1 hidden']);
        $this->get(route('admin.events.create'))->assertOk()->assertSee(['New event', 'Continue to photos']);
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSee('data-drop-zone', false)->assertDontSee(['Open this page', 'data-cover-form'], false);

        $this->put(route('admin.events.update', $event), [...$details, 'is_active' => '1'])->assertSessionHasErrors('is_active');
        $this->upload($event, 2);
        $this->put(route('admin.events.update', $event), [...$details, 'is_active' => '1', 'position' => '2'])->assertSessionHasNoErrors();

        $this->get(route('campus.gallery'))->assertOk()->assertSeeInOrder(['Older event', 'Sports Gala', '2 photos']);
        $this->assertSame(1, ActivityLog::where('description', 'Added 2 photos to Sports Gala')->count());

        $this->post(route('admin.events.store'), $details);
        $this->assertTrue(Event::where('slug', 'sports-gala-2')->exists());
    }

    public function test_the_chosen_cover_is_used_on_the_site(): void
    {
        $event = $this->createEvent('Convocation');
        $this->upload($event, 2);
        [$first, $second] = $event->photos()->get();
        $this->assertSame($first->image_path, $event->fresh()->coverPath());

        $this->put(route('admin.events.cover', $event), ['photo' => $second->id, 'cover_focus' => '20'])->assertSessionHasNoErrors();
        $this->get(route('campus.gallery'))->assertSee([$second->image_path, 'object-position: 20% 50%'], false);
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSee('data-make-cover="'.$first->id.'"', false);

        $other = $this->createEvent('Other');
        $this->put(route('admin.events.cover', $other), ['photo' => $second->id])->assertNotFound();
    }

    public function test_deleting_photos_and_events_removes_uploaded_files(): void
    {
        $event = $this->createEvent('Trip');
        $this->upload($event, 2);
        [$first, $second] = $event->photos()->get();
        $this->put(route('admin.events.cover', $event), ['photo' => $first->id]);

        $this->delete(route('admin.events.photos.destroy', $first))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing(substr($first->image_path, 8));
        $this->assertSame($second->image_path, $event->fresh()->coverPath());
        $this->delete(route('admin.events.photos.destroy', $second))->assertSessionHas('error');

        $this->delete(route('admin.events.destroy', $event), ['permanently' => '1'])->assertRedirect();
        Storage::disk('public')->assertMissing(substr($second->image_path, 8));
        $this->assertModelMissing($event);
    }

    public function test_only_photos_can_be_uploaded(): void
    {
        $event = $this->createEvent('Trip');

        $this->postJson(route('admin.events.photos.store', $event), ['photo' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')])->assertUnprocessable();
        $this->assertSame(0, $event->photos()->count());
    }

    public function test_the_list_can_be_reordered_and_events_shown_or_hidden(): void
    {
        foreach (['A', 'B', 'C', 'D'] as $index => $title) {
            $this->createEvent($title)->update(['sort_order' => $index + 1]);
        }
        $titles = fn (): string => Event::orderBy('sort_order')->pluck('title')->join('');
        $id = fn (string $title): int => Event::where('title', $title)->value('id');

        $this->put(route('admin.lists.order', 'events'), ['ids' => [$id('D'), $id('B'), 9999]])->assertRedirect(route('admin.events.index'));
        $this->assertSame('ADCB', $titles());
        $this->patch(route('admin.lists.top', ['events', $id('B')]))->assertRedirect();
        $this->assertSame('BADC', $titles());
        $this->put(route('admin.lists.order', 'events'), ['ids' => 'x'])->assertSessionHasErrors('ids');

        $this->patch(route('admin.lists.status', ['events', $id('A')]), ['is_active' => '0'])->assertSessionHasNoErrors();
        $this->get(route('campus.event', 'a'))->assertNotFound();
        $this->patch(route('admin.lists.status', ['events', $id('A')]), ['is_active' => '1'])->assertSessionHasNoErrors();
        $this->get(route('campus.event', 'a'))->assertOk();

        Event::whereKey($id('C'))->update(['is_active' => false, 'thumbnail_path' => '']);
        $this->patch(route('admin.lists.status', ['events', $id('C')]), ['is_active' => '1'])->assertRedirect(route('admin.events.edit', $id('C')))->assertSessionHasErrors('is_active');
        $this->assertFalse(Event::find($id('C'))->is_active);
    }

    private function createEvent(string $title): Event
    {
        return Event::create(['title' => $title, 'slug' => str($title)->slug(), 'thumbnail_path' => 'images/none.jpg', 'sort_order' => 1, 'is_active' => true]);
    }

    private function upload(Event $event, int $count): void
    {
        foreach (range(1, $count) as $number) {
            $this->postJson(route('admin.events.photos.store', $event), ['photo' => UploadedFile::fake()->image("{$number}.jpg", 60, 40), ...($number === $count ? ['batch' => $count] : [])])->assertCreated();
        }
    }
}
