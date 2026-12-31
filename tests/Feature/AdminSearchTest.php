<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\ContactInquiry;
use App\Models\Event;
use App\Models\Slider;
use App\Models\User;
use App\Services\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_finds_items_by_all_words_and_marks_hidden_ones(): void
    {
        $this->signInAs('content_manager');
        $gala = Event::create(['title' => 'Winter Sports Gala', 'slug' => 'winter-gala', 'thumbnail_path' => 'images/test.jpg', 'is_active' => false]);
        Event::create(['title' => 'Winter Seminar', 'slug' => 'winter-seminar', 'thumbnail_path' => 'images/test.jpg']);
        $student = Achiever::create(['type' => 'position_holder', 'name' => 'Zunaira Test', 'degree' => '2nd Position in BSCS']);

        $this->search('gala winter')->assertSee(route('admin.events.edit', $gala))->assertSee('Hidden')->assertDontSeeText('Winter Seminar');
        $this->search('ZUNAIRA')->assertSee(route('admin.achievers.edit', $student))->assertDontSee('Hidden');
    }

    public function test_names_that_start_with_the_search_come_first(): void
    {
        $this->signInAs('content_manager');
        Event::create(['title' => 'About the Zebra', 'slug' => 'a', 'thumbnail_path' => 'images/test.jpg', 'sort_order' => 1]);
        Event::create(['title' => 'Zebra Day', 'slug' => 'b', 'thumbnail_path' => 'images/test.jpg', 'sort_order' => 2]);

        $this->search('zebra')->assertSeeTextInOrder(['Zebra Day', 'About the Zebra']);
    }

    public function test_it_finds_screens_and_sections_of_pages(): void
    {
        $this->signInAs('super_admin');

        $this->search('activity')->assertSee(route('admin.activity-logs.index'));
        $this->search('social links')->assertSee(route('admin.pages.edit', ['settings', 'social']));
    }

    public function test_it_finds_slides_by_what_they_are_and_by_their_name(): void
    {
        $this->signInAs('content_manager');
        $slide = Slider::create(['title' => 'Trip to Khewera', 'image_path' => 'images/test.jpg']);

        $this->search('slides')->assertSee([route('admin.sliders.index'), route('admin.sliders.edit', $slide)]);
        $this->search('khewera')->assertSee(route('admin.sliders.edit', $slide));
    }

    public function test_misspelled_and_partial_words_find_the_closest_items(): void
    {
        $this->signInAs('content_manager');
        $event = Event::create(['title' => 'Excursion Day', 'slug' => 'excursion-day', 'thumbnail_path' => 'images/test.jpg']);

        $this->search('excurshon')->assertSee(route('admin.events.edit', $event))->assertSeeText('Results for excursion');
        $this->search('xcurs')->assertSee(route('admin.events.edit', $event))->assertSee('These are the closest');
    }

    public function test_it_finds_text_that_was_changed_on_a_page(): void
    {
        $this->signInAs('content_manager');
        (new PageContent('home'))->save('hero_intro', 'Come and meet our flamingos.');

        $this->search('flamingos')->assertSee(route('admin.pages.edit', ['home', 'top']));
    }

    public function test_old_inquiries_are_found_by_their_exact_letters(): void
    {
        $old = ContactInquiry::create(['name' => 'Oldest Person', 'email' => 'old@example.com', 'phone' => '03001234567', 'inquiry' => 'A question']);
        ContactInquiry::insert(array_fill(0, 300, ['name' => 'Someone', 'email' => 'new@example.com', 'phone' => '1', 'inquiry' => 'Hello', 'status' => 'new', 'created_at' => now()->addDay(), 'updated_at' => now()]));
        $this->signInAs('inquiry_officer');

        $this->search('oldest')->assertSee(route('admin.inquiries.show', $old));
    }

    public function test_people_only_find_what_their_role_may_open(): void
    {
        Event::create(['title' => 'Private Word', 'slug' => 'private', 'thumbnail_path' => 'images/test.jpg']);
        $inquiry = ContactInquiry::create(['name' => 'Private Person', 'email' => 'person@example.com', 'phone' => '03001234567', 'inquiry' => 'A question']);

        $this->signInAs('content_manager');
        $this->search('private')->assertSeeText('Private Word')->assertDontSeeText('Private Person');
        $this->search('admin users')->assertDontSee(route('admin.users.index'));

        $this->signInAs('inquiry_officer');
        $this->search('private')->assertSee(route('admin.inquiries.show', $inquiry))->assertDontSeeText('Private Word');
        $this->search('social links')->assertDontSee(route('admin.pages.edit', ['settings', 'social']));
    }

    public function test_admin_users_are_not_listed_because_their_page_asks_for_the_password(): void
    {
        User::factory()->create(['name' => 'Secret Colleague', 'role' => 'content_manager']);
        $this->signInAs('super_admin');

        $this->search('colleague')->assertDontSeeText('Secret Colleague');
    }

    public function test_symbols_and_unusual_input_are_plain_text(): void
    {
        $this->signInAs('super_admin');
        Event::create(['title' => 'Ordinary', 'slug' => 'ordinary', 'thumbnail_path' => 'images/test.jpg']);

        $this->search('%%')->assertSee('Nothing matches');
        $this->search('<i>xqjw</i>')->assertSee('&lt;i&gt;xqjw&lt;/i&gt;', false);
        $this->getJson(route('admin.search', ['search' => ['a']]))->assertOk();
    }

    public function test_visitors_cannot_search(): void
    {
        $this->getJson(route('admin.search', ['search' => 'gala']))->assertUnauthorized();
    }

    private function search(string $search): TestResponse
    {
        return $this->getJson(route('admin.search', ['search' => $search]))->assertOk();
    }

    private function signInAs(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => true]));
    }
}
