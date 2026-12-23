<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\SuccessStory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_it_lists_matches_of_every_kind_with_links(): void
    {
        Course::create(['title' => 'Zebra Course', 'slug' => 'zebra-course', 'overview' => 'Overview', 'duration' => '2 months', 'is_active' => true]);
        Achiever::create(['type' => 'gold_medalist', 'name' => 'Zebra Student', 'degree' => 'Gold medalist in BSCS', 'sort_order' => 1, 'is_active' => true]);
        SuccessStory::create(['name' => 'Zebra Graduate', 'slug' => 'zebra', 'image_path' => 'images/a.jpg', 'target_url' => '/success-stories/zebra', 'is_active' => true]);
        Event::create(['title' => 'Zebra Event', 'slug' => 'zebra-event', 'thumbnail_path' => 'images/a.jpg', 'description' => 'Text', 'is_active' => true]);
        Event::create(['title' => 'Unrelated', 'slug' => 'unrelated', 'thumbnail_path' => 'images/a.jpg', 'description' => 'Text', 'is_active' => true]);

        $this->get(route('search', ['query' => 'zebra']))
            ->assertOk()
            ->assertSee('4 results for')
            ->assertSee(['Zebra Course', 'Zebra Student', 'Zebra Graduate', 'Zebra Event'])
            ->assertSee(['/programs/zebra-course', '/campus-life/gold-medalists', '/success-stories/zebra', '/campus-life/events/zebra-event'])
            ->assertDontSee('Unrelated');
    }

    public function test_it_finds_degree_programs_faculty_and_pages(): void
    {
        FacultyMember::create(['name' => 'Example Member', 'designation' => 'Lab Administrator', 'department' => 'Networks', 'is_active' => true]);

        $this->get(route('search', ['query' => 'BS in Psychology']))->assertOk()->assertSeeInOrder(['Degree programs', '/admissions#programs', 'Psychology', 'BS degrees'], false);
        $this->get(route('search', ['query' => 'BEd secondary']))->assertSee('B.Ed. Secondary (1.5 years)');
        $this->get(route('search', ['query' => 'video editing']))->assertSee('/admissions#short-courses', false);
        $this->get(route('search', ['query' => 'lab admin']))->assertSeeInOrder(['Faculty and staff', 'Example Member', 'Lab Administrator']);
        $this->get(route('search', ['query' => 'checklist']))->assertSee('1 result for')->assertSee('Admission information');
    }

    public function test_it_handles_no_matches_empty_and_malformed_searches(): void
    {
        $this->get(route('search', ['query' => '<b>nothing</b>']))->assertOk()->assertSee('Nothing matched your search')->assertDontSee('<b>nothing</b>', false);
        $this->get(route('search'))->assertOk()->assertDontSee('Nothing matched your search');
        $this->get('/search?query[]=x')->assertOk()->assertDontSee('Nothing matched your search');
    }

    public function test_an_unknown_address_shows_the_not_found_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found')->assertSee('Search the site');
    }
}
