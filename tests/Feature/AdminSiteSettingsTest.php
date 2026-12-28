<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\VideoLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminSiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => 'super_admin', 'is_active' => true]));
    }

    public function test_every_section_opens_and_saves_unchanged_values_without_storing_them(): void
    {
        foreach (['settings', 'about'] as $page) {
            foreach (config("pages.{$page}.sections") as $section => $details) {
                $this->get(route('admin.pages.edit', [$page, $section]))->assertOk()->assertSee(array_column($details['fields'], 'label'));
                $values = collect($details['fields'])->reject(fn (array $field): bool => in_array($field['type'], ['photo', 'pdf'], true))->map(fn (array $field): string => $field['default'])->all();
                $this->put(route('admin.pages.update', [$page, $section]), $values)->assertSessionHasNoErrors();
            }
        }

        $this->assertDatabaseEmpty('site_settings');
    }

    public function test_only_super_admins_can_open_or_change_site_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));

        $this->get(route('admin.pages.edit', 'settings'))->assertForbidden();
        $this->put(route('admin.pages.update', ['settings', 'contact']), ['email' => 'new@example.com'])->assertForbidden();
        $this->get(route('admin.pages.edit', 'about'))->assertOk()->assertDontSee('Admin users');
        $this->assertDatabaseEmpty('site_settings');
    }

    public function test_changes_appear_across_the_site(): void
    {
        $this->save('railway', [
            'railway_name' => 'Main Campus', 'railway_address' => '1 New Street', 'railway_phone' => "052 1234567\r\n052 1234568", 'railway_whatsapp' => '0301 2345678', 'railway_code' => 'NEW01',
            'railway_video' => 'https://www.youtube.com/watch?v=abcdefghijk',
            'railway_map' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18&amp;hl=en" width="600"></iframe>',
        ])->assertSessionHasNoErrors();
        $this->save('contact', ['email' => 'new@example.com', 'mobile' => '0302 2222222'])->assertSessionHasNoErrors();
        $this->save('social', ['social_links' => "Facebook | https://facebook.com/new\nTikTok | https://tiktok.com/@new"])->assertSessionHasNoErrors();
        $this->save('frame', ['header_name' => 'New Header', 'footer_name' => 'New Footer', 'copyright' => 'New Owner', 'login_url' => 'https://login.example.com'])->assertSessionHasNoErrors();
        $this->save('numbers', ['campus_count' => '3', 'computer_count' => '412'])->assertSessionHasNoErrors();

        $this->visit(route('campus.tour', 'railway-road'))
            ->assertSee(['Main Campus', '1 New Street', 'NEW01', 'Main tour', 'Watch on YouTube', 'New Header', 'New Footer', 'New Owner'])
            ->assertSee(['tel:0521234567"', 'tel:0521234568"', 'https://wa.me/923012345678', 'https://wa.me/923022222222', 'youtube-nocookie.com/embed/abcdefghijk', 'maps/embed?pb=!1m18&amp;hl=en"', 'https://tiktok.com/@new', 'https://login.example.com', 'mailto:new@example.com'], false)
            ->assertDontSee(['instagram.com', '0345 2882759', 'Railway Road Campus'], false);
        $this->visit(route('home'))->assertViewHas('stats', fn (array $stats): bool => $stats['campuses'] === 3 && $stats['systems'] === 412);
        $this->visit(route('search', ['query' => 'NEW01']))->assertSee('Main tour');
    }

    public function test_wrong_values_are_refused(): void
    {
        $this->save('railway', ['railway_phone' => 'call us', 'railway_video' => 'https://example.com/video', 'railway_map' => 'https://maps.app.goo.gl/abc'])
            ->assertSessionHasErrors(['railway_phone', 'railway_video', 'railway_map']);
        $this->save('railway', ['railway_phone' => "052 1234567\r\n12"])->assertSessionHasErrors('railway_phone');
        $this->save('railway', ['railway_map' => 'https://www.google.com/maps/embed?pb="><script>'])->assertSessionHasErrors('railway_map');
        $this->save('contact', ['email' => 'nobody'])->assertSessionHasErrors('email');
        $this->save('social', ['social_links' => 'Facebook | javascript:alert(1)'])->assertSessionHasErrors('social_links');
        $this->save('numbers', ['campus_count' => '-1'])->assertSessionHasErrors('campus_count');
    }

    public function test_video_addresses_become_player_addresses(): void
    {
        $this->assertSame('https://player.vimeo.com/video/123?h=ab12', VideoLink::parse('https://vimeo.com/123/ab12')['player']);
        $this->assertSame('https://www.youtube-nocookie.com/embed/abcdefghijk', VideoLink::parse('https://youtu.be/abcdefghijk?t=5')['player']);
        $this->assertNull(VideoLink::parse('https://vimeo.com/channels/staff'));
    }

    public function test_google_receives_valid_details_about_the_campus(): void
    {
        preg_match('~<script type="application/ld\+json">(.+?)</script>~s', $this->get(route('home'))->getContent(), $match);
        $details = json_decode($match[1], true);

        $this->assertSame('https://schema.org', $details['@context']);
        $this->assertSame('+92524598908', $details['contactPoint'][0]['telephone']);
        $this->assertContains('https://www.facebook.com/pskt01', $details['sameAs']);
    }

    public function test_migration_keeps_changed_settings_and_drops_the_rest(): void
    {
        foreach (['campus_phone' => '+92 52 9999999', 'primary_email' => 'info@cci.edu.pk', 'vu_email' => '', 'stat_systems' => '400'] as $key => $value) {
            SiteSetting::create(['key' => $key, 'label' => $key, 'group' => 'contact', 'value' => $value, 'type' => 'text']);
        }

        (require glob(database_path('migrations/*_move_site_settings_to_page_content.php'))[0])->up();

        $this->assertSame(['settings.computer_count' => '400', 'settings.railway_phone' => '+92 52 9999999'], SiteSetting::where('group', 'pages')->orderBy('key')->pluck('value', 'key')->all());
        $this->assertDatabaseCount('site_settings', 2);
    }

    /**
     * @param  array<string, string>  $values
     */
    private function save(string $section, array $values): TestResponse
    {
        return $this->put(route('admin.pages.update', ['settings', $section]), $values);
    }

    /**
     * Site settings are read once per request, which tests have to repeat by hand.
     */
    private function visit(string $url): TestResponse
    {
        $this->app->forgetScopedInstances();

        return $this->get($url)->assertOk();
    }
}
