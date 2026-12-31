<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->travelTo(Carbon::parse('2027-01-10 12:00', 'Asia/Karachi'));
    }

    public function test_an_announcement_is_shown_on_its_days_only(): void
    {
        Announcement::factory()->create(['title' => 'Spring admissions', 'starts_on' => '2027-01-11', 'ends_on' => '2027-01-12', 'in_bar' => true, 'show_campuses' => true]);

        // Days start and end at midnight in Pakistan, which is 19:00 UTC.
        foreach (['2027-01-10 23:59' => false, '2027-01-11 00:01' => true, '2027-01-12 23:59' => true, '2027-01-13 00:01' => false] as $moment => $isShown) {
            $this->travelTo(Carbon::parse($moment, 'Asia/Karachi'));
            $page = $this->get(route('home'))->assertOk();
            $this->assertSame($isShown ? 3 : 0, substr_count($page->getContent(), 'Spring admissions'), $moment);
        }
    }

    public function test_only_the_highest_popup_opens_and_events_come_after_announcements(): void
    {
        $this->event('Convocation', '2027-02-01', ['is_announced' => true]);
        $this->get(route('home'))->assertSee('data-popup="event-convocation"', false)->assertSee(['1 February 2027', 'See the event']);

        $second = Announcement::factory()->create(['sort_order' => 2]);
        $this->get(route('home'))->assertSee("data-popup=\"{$second->id}-", false)->assertDontSee('data-popup="event-', false);

        $first = Announcement::factory()->create(['sort_order' => 1]);
        Announcement::factory()->create(['sort_order' => 0, 'is_active' => false]);
        Announcement::factory()->inBar()->create(['sort_order' => 0]);
        $this->get(route('home'))->assertSee("data-popup=\"{$first->id}-", false);
    }

    public function test_an_admin_can_add_change_and_delete_one(): void
    {
        $this->signIn();
        $this->get(route('admin.announcements.create'))->assertOk();
        $values = ['title' => 'Admissions open', 'body' => "Visit the campus.\nBring your documents.", 'starts_on' => '2027-01-15', 'ends_on' => '2027-02-15', 'in_popup' => '1', 'show_campuses' => '1', 'link_page' => 'admissions', 'button_label' => 'What to bring', 'is_active' => '1'];
        $this->post(route('admin.announcements.store'), [...$values, 'image' => UploadedFile::fake()->image('poster.jpg', 700, 900)])->assertSessionHasNoErrors()->assertRedirect(route('admin.announcements.index'))->assertSessionHas('success', 'Announcement saved. Visitors will see it from 15 January 2027.');

        $announcement = Announcement::sole();
        Storage::disk('public')->assertExists(substr($announcement->image_path, 8));
        $this->get(route('admin.announcements.index'))->assertOk()->assertSee(['Admissions open', 'Starts 15 Jan 2027']);
        $this->get(route('admin.announcements.edit', $announcement))->assertOk()->assertSee('Preview what is saved');
        $this->get(route('home', ['announcement' => $announcement->id]))->assertSee(['data-popup-always', $announcement->image_path, 'Bring your documents.', route('admissions'), 'What to bring'], false);

        $contacts = '052 4598908</a></li>';
        $photoPopup = fn (): string => str($this->get(route('home', ['announcement' => $announcement->id]))->getContent())->between('<dialog data-popup', '</dialog>')->toString();
        $this->assertStringContainsString($contacts, $photoPopup());
        $this->put(route('admin.announcements.update', $announcement), [...$values, 'image_style' => 'poster'])->assertSessionHasNoErrors();
        $this->assertStringContainsString('popup-poster-image', $photoPopup());
        $this->assertStringContainsString('What to bring', $photoPopup());
        $this->assertStringNotContainsString($contacts, $photoPopup());

        $this->put(route('admin.announcements.update', $announcement), [...$values, 'starts_on' => '2027-01-10', 'remove_image' => '1'])->assertSessionHasNoErrors()->assertRedirect(route('admin.announcements.index'));
        Storage::disk('public')->assertMissing(substr($announcement->image_path, 8));
        $this->get(route('admin.announcements.index'))->assertSee(['Popup on the homepage now', 'Live until 15 Feb 2027', 'This popup opens now', 'No bar is shown today.']);

        $this->patch(route('admin.lists.status', ['announcements', $announcement->id]), ['is_active' => '0'])->assertSessionHas('success');
        $this->get(route('home'))->assertDontSee('data-popup', false);

        $this->delete(route('admin.announcements.destroy', $announcement), ['permanently' => '1'])->assertSessionHas('success');
        $this->assertDatabaseEmpty('announcements');
    }

    public function test_each_kind_has_its_own_label_and_details(): void
    {
        $this->signIn();
        $this->get(route('admin.announcements.create'))->assertOk()->assertSee(array_column(Announcement::KINDS, 'label'));
        $values = ['title' => 'News', 'starts_on' => '2027-01-10', 'ends_on' => '2027-01-11', 'in_popup' => '1', 'in_bar' => '1', 'is_active' => '1', 'when_text' => 'Monday, 10:00 am', 'where_text' => 'Main hall'];
        $announcement = Announcement::factory()->create();

        foreach (Announcement::KINDS as $kind => $look) {
            $this->put(route('admin.announcements.update', $announcement), [...$values, 'kind' => $kind])->assertSessionHasNoErrors();
            $page = $this->get(route('home'))->assertOk()->getContent();
            $popup = str($page)->between('<dialog data-popup', '</dialog>')->toString();
            foreach ([$look['label'], $look['accent'], 'Monday, 10:00 am', 'Main hall'] as $expected) {
                $this->assertStringContainsString($expected, $popup, $kind);
            }
            $this->assertStringNotContainsString('052 4598908', $popup, $kind);
            $this->assertStringContainsString('Monday, 10:00 am, Main hall', $page, $kind);
        }

        $this->put(route('admin.announcements.update', $announcement), [...$values, 'kind' => 'party'])->assertSessionHasErrors('kind');
    }

    public function test_a_wide_poster_gets_its_text_below_it_on_phones(): void
    {
        $this->signIn();
        $announcement = Announcement::factory()->create(['title' => '15th Convocation', 'when_text' => '30 December, 10:00 am']);
        $values = ['title' => '15th Convocation', 'when_text' => '30 December, 10:00 am', 'starts_on' => '2027-01-10', 'ends_on' => '2027-01-11', 'in_popup' => true, 'image_style' => 'poster', 'is_active' => true];

        foreach (['wide' => [1100, 500, true], 'upright' => [500, 700, false]] as $shape => [$width, $height, $hasText]) {
            $path = "test-{$shape}.png";
            imagepng(imagecreatetruecolor($width, $height), public_path($path));
            try {
                $announcement->update([...$values, 'image_path' => $path]);
                $page = $this->get(route('home'))->assertOk()->getContent();
            } finally {
                unlink(public_path($path));
            }
            $this->assertSame($hasText, str_contains($page, 'popup-poster-wide'), $shape);
            $this->assertSame($hasText, str_contains($page, '30 December, 10:00 am'), $shape);
        }
    }

    public function test_mistakes_are_explained(): void
    {
        $this->signIn();
        $this->post(route('admin.announcements.store'), ['title' => 'A', 'starts_on' => '2027-02-02', 'ends_on' => '2027-02-01', 'link_page' => 'other', 'link_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors(['ends_on' => 'The last day cannot be before the first day.', 'in_popup' => 'Choose where to show it: as a popup, in the bar, or both.', 'link_url', 'button_label' => 'Enter the text on the button.']);
        $this->post(route('admin.events.store'), ['title' => 'A', 'is_announced' => '1'])->assertSessionHasErrors(['starts_on' => 'Enter the date of the event.']);
    }

    public function test_visitors_and_inquiry_officers_cannot_preview(): void
    {
        $announcement = Announcement::factory()->create(['starts_on' => '2027-03-01', 'ends_on' => '2027-03-02']);

        $this->get(route('home', ['announcement' => $announcement->id]))->assertOk()->assertDontSee($announcement->title);
        $this->signIn('inquiry_officer');
        $this->get(route('home', ['announcement' => $announcement->id]))->assertDontSee($announcement->title);
        $this->get(route('admin.announcements.index'))->assertForbidden();
    }

    public function test_current_events_come_first_until_they_are_over(): void
    {
        $this->event('Undated', null, ['sort_order' => 1]);
        $this->event('Later', '2027-02-01', ['sort_order' => 2]);
        $this->event('Going on', '2027-01-09', ['sort_order' => 3, 'ends_on' => '2027-01-10']);

        foreach (['home', 'campus.gallery'] as $page) {
            $this->get(route($page))->assertOk()->assertSeeInOrder(['Going on', 'Happening now', '9 January to 10 January 2027', 'Later', 'Upcoming', 'Undated']);
        }
        $this->get(route('campus.event', 'later'))->assertOk()->assertSee(['Upcoming', '1 February 2027']);

        $this->travelTo(Carbon::parse('2027-02-02 00:01', 'Asia/Karachi'));
        $this->get(route('campus.gallery'))->assertSeeInOrder(['Undated', 'Later', 'Going on'])->assertDontSee(['Upcoming', 'Happening now']);
    }

    public function test_event_dates_are_saved_and_can_be_cleared(): void
    {
        $this->signIn();
        $event = $this->event('Sports gala', null);
        $values = ['title' => 'Sports gala', 'is_active' => '1'];

        $this->put(route('admin.events.update', $event), [...$values, 'starts_on' => '2027-01-20', 'ends_on' => '2027-01-21', 'is_announced' => '1'])->assertSessionHasNoErrors();
        $this->assertSame(['20 January to 21 January 2027', true], [$event->refresh()->dateLabel(), $event->is_announced]);
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSee('value="2027-01-20"', false);

        $this->put(route('admin.events.update', $event), [...$values, 'starts_on' => '', 'ends_on' => ''])->assertSessionHasNoErrors();
        $this->assertSame([null, null, false], [$event->refresh()->starts_on, $event->ends_on, $event->is_announced]);
    }

    private function signIn(string $role = 'content_manager'): void
    {
        $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => true]));
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function event(string $title, ?string $date, array $values = []): Event
    {
        return Event::create(['title' => $title, 'slug' => str($title)->slug(), 'starts_on' => $date, 'thumbnail_path' => 'images/ceo.jpg', 'sort_order' => 1, 'is_active' => true, ...$values]);
    }
}
