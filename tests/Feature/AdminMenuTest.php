<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AdminMenu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_every_section_is_in_exactly_one_editor(): void
    {
        $superAdmin = $this->signInAs('super_admin');
        $shown = collect(AdminMenu::EDITORS)->keys()->flatMap(fn (string $editor): array => array_keys(AdminMenu::sections($editor, $superAdmin)));
        $all = collect(config('pages'))->flatMap(fn (array $page, string $key): array => array_map(fn (string $section): string => "{$key}.{$section}", array_keys($page['sections'])));

        $this->assertEqualsCanonicalizing($all->values()->all(), $shown->all());
    }

    public function test_dark_mode_is_applied_before_the_page_is_painted(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee("localStorage.getItem('admin-theme')", false);

        $this->signInAs('super_admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertSeeInOrder(["localStorage.getItem('admin-theme')", '</head>', 'data-theme-toggle'], false);
    }

    public function test_the_sidebar_marks_the_editor_of_the_open_section(): void
    {
        $this->signInAs('super_admin');

        foreach (AdminMenu::EDITORS as $editor => ['title' => $title]) {
            $this->assertSame([$title], $this->markedLinks(route('admin.pages.edit', $editor)));
        }

        $this->assertSame(['Logo, menu and footer'], $this->markedLinks(route('admin.pages.edit', ['other', 'menus'])));
        $this->assertSame(['Homepage'], $this->markedLinks(route('admin.pages.edit', ['settings', 'numbers'])));
        $this->assertSame(['Homepage'], $this->markedLinks(route('admin.sliders.index')));
        $this->assertSame(['Degree programs'], $this->markedLinks(route('admin.degree-levels.create')));
    }

    public function test_the_group_of_the_open_page_is_unfolded(): void
    {
        $this->signInAs('super_admin');

        foreach (['admin.dashboard' => ['add-or-update'], 'admin.activity-logs.index' => ['add-or-update', 'admin']] as $page => $open) {
            preg_match_all('/data-nav-group="([^"]+)"[^>]* open/', $this->get(route($page))->assertOk()->getContent(), $groups);
            $this->assertSame($open, $groups[1]);
        }
    }

    public function test_people_only_see_what_their_role_may_open(): void
    {
        $this->signInAs('content_manager');
        $this->get(route('admin.pages.edit', 'frame'))->assertOk()->assertSee('Menu and footer links')->assertDontSee(['Logo and site name', 'Social links', 'Admin users']);
        $this->get(route('admin.pages.edit', 'contact'))->assertOk()->assertSee('Contact page')->assertDontSee('Shahabpura campus');
        $this->get(route('admin.pages.edit', ['settings', 'frame']))->assertForbidden();

        $this->signInAs('inquiry_officer');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Inquiries')->assertDontSee(['Text and photos on pages', 'Graduate stories']);
    }

    public function test_lists_link_to_their_headings_on_the_website(): void
    {
        $this->signInAs('content_manager');

        foreach (['events' => ['other', 'events'], 'faculty' => ['other', 'faculty'], 'achievers' => ['other', 'medalists'], 'success-stories' => ['home', 'stories'], 'courses' => ['home', 'courses']] as $list => $section) {
            $this->get(route("admin.{$list}.index"))->assertOk()->assertSee(['Edit headings', route('admin.pages.edit', $section)]);
        }
    }

    private function signInAs(string $role): User
    {
        $user = User::factory()->create(['role' => $role, 'is_active' => true]);
        $this->actingAs($user);

        return $user;
    }

    /**
     * @return list<string>
     */
    private function markedLinks(string $url): array
    {
        preg_match_all('/class="side-link"\s+aria-current="page"\s*>(.*?)<\/a>/s', $this->get($url)->assertOk()->getContent(), $matches);

        return array_map(fn (string $link): string => trim(strip_tags($link)), $matches[1]);
    }
}
