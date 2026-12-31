<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\PagePreview;
use App\Services\SearchIndex;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagePreviewTest extends TestCase
{
    use RefreshDatabase;

    private const string TITLE = 'A headline that is not saved';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_only_the_admin_who_typed_it_sees_unsaved_text(): void
    {
        $this->signInAs('content_manager');
        $this->postJson(route('admin.pages.preview', ['home', 'top']), ['hero_title' => self::TITLE])->assertOk()->assertExactJson(['ignored' => []]);
        $address = PagePreview::urls('home', 'top')[''];

        $this->get($address)->assertOk()->assertSee(self::TITLE);
        $this->get(route('home'))->assertOk()->assertDontSee(self::TITLE);
        $this->assertSame(0, SiteSetting::where('value', self::TITLE)->count());

        $this->signInAs('content_manager');
        $this->get($address)->assertOk()->assertDontSee(self::TITLE);

        auth()->logout();
        $this->get($address)->assertOk()->assertDontSee(self::TITLE);
    }

    public function test_an_emptied_box_previews_its_original_text(): void
    {
        $this->signInAs('content_manager');
        SiteSetting::create(['key' => 'home.hero_title', 'label' => 'Headline', 'group' => 'pages', 'type' => 'text', 'value' => 'Saved headline']);
        $this->postJson(route('admin.pages.preview', ['home', 'top']), ['hero_title' => ''])->assertOk();

        $this->get(PagePreview::urls('home', 'top')[''])->assertSee(config('pages.home.sections.top.fields.hero_title.default'))->assertDontSee('Saved headline');
        $this->assertDatabaseHas('site_settings', ['key' => 'home.hero_title', 'value' => 'Saved headline']);
    }

    public function test_boxes_that_are_not_correct_yet_are_named_and_left_out(): void
    {
        $this->signInAs('super_admin');

        $this->postJson(route('admin.pages.preview', ['settings', 'contact']), ['email' => 'half@', 'mobile' => '0300 7654321'])->assertOk()
            ->assertExactJson(['ignored' => [config('pages.settings.sections.contact.fields.email.label')]]);
        $this->get(PagePreview::urls('settings', 'contact')[''])->assertDontSee('half@')->assertSee('0300 7654321');
    }

    public function test_unsaved_text_does_not_reach_the_search_of_other_visitors(): void
    {
        $this->signInAs('content_manager');
        SearchIndex::forget();
        $this->postJson(route('admin.pages.preview', ['other', 'menus']), ['menu_faculty' => 'Unsavedteachers'])->assertOk();
        $this->get(route('search', ['query' => 'teachers', PagePreview::PARAMETER => 'other.menus']))->assertOk();

        // A real visitor has a request of their own, with nothing remembered from the last one.
        $this->app->forgetScopedInstances();
        auth()->logout();
        $this->get(route('search', ['query' => 'teachers']))->assertOk()->assertDontSee('Unsavedteachers');
    }

    public function test_people_only_preview_what_their_role_may_change(): void
    {
        $this->postJson(route('admin.pages.preview', ['home', 'top']), [])->assertUnauthorized();

        $this->signInAs('content_manager');
        $this->postJson(route('admin.pages.preview', ['settings', 'contact']), [])->assertForbidden();
        $this->postJson(route('admin.pages.preview', ['home', 'nothing']), [])->assertNotFound();

        $this->signInAs('inquiry_officer');
        $this->postJson(route('admin.pages.preview', ['home', 'top']), [])->assertForbidden();
    }

    public function test_every_section_has_a_page_that_opens(): void
    {
        $this->signInAs('super_admin');

        $addresses = collect(config('pages'))->flatMap(fn (array $page, string $name): array => collect(array_keys($page['sections']))->flatMap(fn (string $section): array => array_values(PagePreview::urls($name, $section)))->all());

        foreach ($addresses->unique(fn (string $url): string => preg_replace('/[?&]'.PagePreview::PARAMETER.'=.*/', '', $url)) as $address) {
            $this->get($address)->assertOk();
        }
    }

    private function signInAs(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => true]));
    }
}
