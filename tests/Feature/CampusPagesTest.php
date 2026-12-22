<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Event;
use App\Models\FacultyMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampusPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_campus_tour_shows_its_own_video_and_contact_details(): void
    {
        $this->get(route('campus.tour', 'railway-road'))
            ->assertOk()
            ->assertSee('player.vimeo.com/video/121854587', false)
            ->assertSee('PSKT01');

        $this->get(route('campus.tour', 'shahabpura'))
            ->assertOk()
            ->assertSee('player.vimeo.com/video/120782658', false)
            ->assertSee('Near MCB, City Tower');
    }

    public function test_an_unknown_campus_is_not_found(): void
    {
        $this->get('/campus-life/tours/unknown')->assertNotFound();
    }

    public function test_facilities_and_faculty_pages_show_their_details(): void
    {
        FacultyMember::create([
            'name' => 'Example Member',
            'designation' => 'Lab Administrator',
            'qualification' => 'BBIT',
            'department' => 'Networks',
            'email' => 'member@example.com',
            'campus' => 'Both',
            'is_active' => true,
        ]);

        $this->get(route('campus.facilities'))->assertOk()->assertSee('Two campuses consisting of 360 computer systems');
        $this->get(route('campus.faculty'))->assertOk()->assertSeeInOrder(['Example Member', 'Lab Administrator', 'BBIT', 'Networks', 'member@example.com']);
    }

    public function test_gallery_splits_events_into_pages(): void
    {
        foreach (range(1, 12) as $number) {
            $this->createEvent($number);
        }

        $this->get(route('campus.gallery'))->assertOk()->assertSee('Event number 11')->assertDontSee('Event number 12');
        $this->get(route('campus.gallery', ['page' => 2]))->assertOk()->assertSee('Event number 12');
    }

    public function test_event_page_shows_the_write_up_photos_and_other_events(): void
    {
        $event = $this->createEvent(1);
        $event->photos()->create(['image_path' => 'images/events/sports-gala-1/01.jpg', 'sort_order' => 1]);
        $this->createEvent(2);

        $this->get(route('campus.event', $event->slug))
            ->assertOk()
            ->assertSee('First paragraph.')
            ->assertSee('Second paragraph.')
            ->assertSee('images/events/sports-gala-1/01.jpg')
            ->assertSee('Event number 2');
    }

    public function test_achievement_pages_group_students_by_convocation(): void
    {
        Achiever::create(['type' => 'gold_medalist', 'name' => 'Medal Student', 'degree' => 'Gold medalist in BSCS', 'cgpa' => 'CGPA: 3.96', 'position_title' => '9th Convocation', 'sort_order' => 1, 'is_active' => true]);
        Achiever::create(['type' => 'position_holder', 'name' => 'Position Student', 'degree' => '2nd Position in BSCS', 'cgpa' => 'CGPA: 3.52', 'convocation_group' => '1st convocation', 'sort_order' => 1, 'is_active' => true]);

        $this->get(route('campus.gold-medalists'))->assertOk()->assertSeeInOrder(['9th', 'Medal Student', 'Gold medalist in BSCS', '3.96'])->assertDontSee('Position Student');
        $this->get(route('campus.position-holders'))->assertOk()->assertSeeInOrder(['1st convocation', 'Position Student', '2nd Position in BSCS', '3.52'])->assertDontSee('Medal Student');
    }

    private function createEvent(int $number): Event
    {
        return Event::create([
            'title' => 'Event number '.$number,
            'slug' => 'event-'.$number,
            'subtitle' => 'Subtitle '.$number,
            'thumbnail_path' => 'images/events/sports-gala-1/01.jpg',
            'description' => "First paragraph.\n\nSecond paragraph.",
            'sort_order' => $number,
            'is_active' => true,
        ]);
    }
}
