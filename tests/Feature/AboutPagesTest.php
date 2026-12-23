<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_welcome_and_ceo_messages_show_their_full_text(): void
    {
        $this->get(route('about.page', 'welcome'))->assertOk()->assertSee(['We are thrilled that you will be joining our vibrant family!', 'Financial aid and scholarships', 'Tutoring']);
        $this->get(route('about.page', 'ceo-message'))->assertOk()->assertSee(['Sohail Amir Khan', 'from Gwadar to Gilgit', 'Internationally recognized degree']);
    }

    public function test_affiliations_lists_every_organization(): void
    {
        $this->get(route('about.page', 'affiliations'))->assertOk()->assertSee(array_keys(config('portal.affiliations')));
    }

    public function test_harassment_policy_shows_contacts_policy_text_and_original_file(): void
    {
        $this->get(route('about.page', 'harassment-policy'))
            ->assertOk()
            ->assertSee(['Memoona Ilyas', 'memoona@cci.edu.pk', 'Fatima Jawad', 'fatima@cci.edu.pk', 'harassment.protection@vu.edu.pk'])
            ->assertSee(['Procedure for filing a complaint', 'Names of witnesses'])
            ->assertSee('harassment-women.pdf', false);
    }

    public function test_an_unknown_about_page_is_not_found(): void
    {
        $this->get('/about/unknown')->assertNotFound();
    }

    public function test_admin_edits_to_the_about_settings_appear_on_the_site(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'super_admin', 'is_active' => true])->save();

        $this->actingAs($admin)->post(route('admin.settings.update'), ['settings' => [
            'welcome_message' => "New welcome to Virtual University.\r\n\r\nSecond <b>paragraph</b>.",
            'welcome_topics' => "First topic\r\nSecond topic",
            'ceo_message' => "New opening line.\r\n\r\nMore from the CEO.",
            'ceo_offers' => 'New offer',
            'affiliations' => "New Partner\r\nWhat the partner does.",
            'focal_railway_name' => 'New Person',
            'focal_railway_phone' => '052 1111111-12',
            'focal_railway_email' => 'new@example.com',
        ]])->assertSessionHasNoErrors()->assertRedirect();

        $this->get(route('about.page', 'welcome'))->assertSeeInOrder(['New welcome to', 'Second <b>paragraph</b>.', 'First topic', 'Second topic'])->assertDontSee('We are thrilled');
        $this->get(route('about.page', 'ceo-message'))->assertSeeInOrder(['New opening line.', 'More from the CEO.', 'New offer']);
        $this->get(route('about.page', 'affiliations'))->assertSeeInOrder(['New Partner', 'What the partner does.'])->assertDontSee('Skill Development Council');
        $this->get(route('about.page', 'harassment-policy'))->assertSee(['New Person', 'tel:0521111111', 'new@example.com', 'Fatima Jawad'])->assertDontSee('Memoona Ilyas');
        $this->get(route('home'))->assertSee(['New opening line.', 'New Partner'])->assertDontSee('More from the CEO.');
    }

    public function test_a_blank_about_setting_shows_the_original_text(): void
    {
        SiteSetting::where('key', 'ceo_message')->update(['value' => null]);

        $this->get(route('about.page', 'ceo-message'))->assertOk()->assertSee('from Gwadar to Gilgit');
    }

    public function test_migration_replaces_only_the_old_unused_summaries(): void
    {
        SiteSetting::where('key', 'ceo_message')->update(['value' => 'Edited by the campus.']);
        SiteSetting::where('key', 'welcome_message')->update(['value' => 'Welcome New Students! Congratulations on your acceptance to the Virtual University of Pakistan. We are committed to helping you create a positive university experience.']);

        (require database_path('migrations/2026_12_23_053930_add_about_page_settings.php'))->up();

        $this->assertSame('Edited by the campus.', SiteSetting::getValue('ceo_message'));
        $this->assertStringContainsString('We are thrilled', SiteSetting::getValue('welcome_message'));
    }

    public function test_settings_page_offers_only_the_stats_the_homepage_uses(): void
    {
        $this->seed(SiteSettingSeeder::class);
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'super_admin', 'is_active' => true])->save();

        $this->actingAs($admin)->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee(['settings[stat_campuses]', 'settings[stat_systems]', 'settings[ceo_message]'])
            ->assertDontSee('settings[stat_events]')
            ->assertDontSee('settings[stat_hec]');

        $this->post(route('admin.settings.update'), ['settings' => ['stat_campuses' => '3', 'stat_systems' => '412']])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertViewHas('stats', fn (array $stats): bool => $stats['campuses'] === 3 && $stats['systems'] === 412);
    }
}
