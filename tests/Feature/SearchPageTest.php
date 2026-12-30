<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\DegreeLevel;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\SuccessStory;
use App\Services\PageContent;
use App\Services\SiteSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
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

        $anchor = 'level-'.DegreeLevel::where('name', 'BS degrees')->sole()->id;
        $this->get(route('search', ['query' => 'BS in Psychology']))->assertOk()->assertSeeInOrder(['Degree programs', '"/admissions#'.$anchor.'"', 'Psychology', 'BS degrees'], false);
        $this->get(route('admissions'))->assertSeeInOrder(['id="'.$anchor.'"', 'BS degrees'], false);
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

    /**
     * What visitors really type: misspelled, in another order, joined, split, or by another name.
     */
    #[TestWith(['computr science', 'Computer Science'])]
    #[TestWith(['kamputer', 'Computer Science'])]
    #[TestWith(['psycology', 'Psychology'])]
    #[TestWith(['software enginering', 'Software Engineering'])]
    #[TestWith(['bs cs', 'Computer Science'])]
    #[TestWith(['BSCS', 'Computer Science'])]
    #[TestWith(['bba', 'Business Administration'])]
    #[TestWith(['b ed secondary', 'B.Ed. Secondary (1.5 years)'])]
    #[TestWith(['cnna', 'CCNA'])]
    #[TestWith(['peach tree', 'PeachTree'])]
    #[TestWith(['web designing', 'Web Page Designing'])]
    #[TestWith(['graphics design', 'AI Graphic Design'])]
    #[TestWith(['admision', 'Admission information'])]
    #[TestWith(['fees', 'Admission information'])]
    #[TestWith(['fee structure', 'Admission information'])]
    #[TestWith(['vu admission last date', 'Admission information'])]
    #[TestWith(['contact number', 'Contact'])]
    #[TestWith(['shahab pura', 'Shahabpura tour'])]
    #[TestWith(['libary', 'Facilities'])]
    #[TestWith(['vulms login', 'Student login (VULMS)'])]
    #[TestWith(['haroon mahmood', 'Dr. Haroon Mehmood'])]
    #[TestWith(['convocation 12', '12th Convocation'])]
    #[TestWith(['gala sports', 'Sports Gala'])]
    #[TestWith(['cricket', 'Sports Gala'])]
    public function test_the_closest_match_comes_first(string $query, string $title): void
    {
        $this->createContent();

        $this->assertSame($title, app(SiteSearch::class)->find($query)['results'][0]['title'] ?? null);
    }

    public function test_short_names_and_numbers_are_not_guessed(): void
    {
        $this->createContent();
        $titles = fn (string $query): array => array_column(app(SiteSearch::class)->find($query)['results'], 'title');

        $this->assertNotContains('MBA', $titles('bba'));
        $this->assertSame([], $titles('gala 2031 xyzzy'));
        $this->assertSame([], $titles('qwrtpsdf'));
        $this->assertSame([], $titles('!!! the'));
    }

    public function test_a_corrected_spelling_and_popular_pages_are_shown(): void
    {
        $this->get(route('search', ['query' => 'computr science']))->assertOk()->assertSee('Showing results for “<strong class="font-semibold text-ink">computer science</strong>”', false);
        $this->get(route('search', ['query' => 'computer science']))->assertDontSee('Showing results for');
        $this->get(route('search', ['query' => 'qwrtpsdf']))->assertSee(['Nothing matched your search', 'Popular pages']);
    }

    public function test_suggestions_are_grouped_short_and_marked(): void
    {
        $this->createContent();

        $response = $this->getJson('/search/suggestions?query=comp')->assertOk()->assertCookieMissing(config('session.cookie'));
        $this->assertSame('Degree programs', $response->json('groups.0.label'));
        $this->assertSame([['Comp', true], ['uter', false], [' ', false], ['Science', false]], $response->json('groups.0.results.0.title'));
        $this->assertCount(4, $response->json('groups.0.results'));
        $this->assertLessThanOrEqual(8, count($response->json('groups.*.results.*')));

        $this->getJson('/search/suggestions?query=psycology')->assertJsonPath('corrected', 'psychology')->assertJsonPath('groups.0.results.0.title', [['Psychology', true]]);
        foreach (['?query=c', '', '?query[]=x'] as $query) {
            $this->getJson('/search/suggestions'.$query)->assertOk()->assertJsonPath('groups', []);
        }
    }

    public function test_changes_in_the_admin_panel_are_found_at_once(): void
    {
        $titles = fn (string $query): array => array_column(app(SiteSearch::class)->find($query)['results'], 'title');
        $this->assertSame([], $titles('robotics'));

        $course = Course::create(['title' => 'Robotics', 'slug' => 'robotics', 'is_active' => true]);
        $this->assertSame(['Robotics'], $titles('robotics'));
        $course->update(['is_active' => false]);
        $this->assertSame([], $titles('robotics'));

        (new PageContent('admissions'))->save('short_courses', 'Robotics for kids | 1 month');
        $this->assertSame(['Robotics for kids'], $titles('robotics'));
    }

    private function createContent(): void
    {
        foreach (['CCNA', 'PeachTree', 'Web Page Designing'] as $title) {
            Course::create(['title' => $title, 'slug' => strtolower(strtok($title, ' ')), 'is_active' => true]);
        }
        Event::create(['title' => 'Sports Gala', 'slug' => 'gala', 'thumbnail_path' => 'images/a.jpg', 'description' => 'Students played cricket.', 'is_active' => true]);
        Event::create(['title' => '12th Convocation', 'slug' => 'convocation', 'thumbnail_path' => 'images/a.jpg', 'is_active' => true]);
        SuccessStory::create(['name' => 'Dr. Haroon Mehmood', 'slug' => 'haroon', 'image_path' => 'images/a.jpg', 'target_url' => '/', 'is_active' => true]);
    }

    public function test_an_unknown_address_shows_the_not_found_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found')->assertSee('Search the site');
    }
}
