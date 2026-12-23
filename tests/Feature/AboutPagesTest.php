<?php

namespace Tests\Feature;

use App\Models\User;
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
        $this->get(route('about.page', 'affiliations'))->assertOk()->assertSee(['Virtual University of Pakistan', 'Pakistan Computer Bureau', 'Skill Development Council', 'UN Information Center', 'Applied Excellence (Pvt.) Ltd. Islamabad']);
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

    public function test_admin_edits_to_the_about_pages_appear_on_the_site(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
        $save = fn (string $section, array $values) => $this->put(route('admin.pages.update', ['about', $section]), $values)->assertSessionHasNoErrors()->assertRedirect();

        $save('welcome', ['welcome_title' => 'Hello there', 'welcome_message' => "New welcome to Virtual University.\r\n\r\nSecond <b>paragraph</b>.", 'welcome_topics' => "First topic\r\nSecond topic"]);
        $save('ceo', ['ceo_message' => "New opening line.\r\n\r\nMore from the CEO.", 'ceo_offers' => 'New offer', 'ceo_photo_position' => '77']);
        $save('affiliations', ['affiliations' => "New Partner\r\nWhat the partner does."]);
        $save('policy', ['focal_railway_name' => 'New Person', 'focal_railway_phone' => '052 1111111-12', 'focal_railway_email' => 'new@example.com']);

        $this->get(route('about.page', 'welcome'))->assertSeeInOrder(['Hello there', 'New welcome to', 'Second <b>paragraph</b>.', 'First topic', 'Second topic'])->assertDontSee('We are thrilled');
        $this->get(route('about.page', 'ceo-message'))->assertSeeInOrder(['New opening line.', 'More from the CEO.', 'New offer'])->assertSee('object-position: 77% 50%', false);
        $this->get(route('about.page', 'affiliations'))->assertSeeInOrder(['New Partner', 'What the partner does.'])->assertDontSee('Skill Development Council');
        $this->get(route('about.page', 'harassment-policy'))->assertSee(['New Person', 'tel:0521111111', 'new@example.com', 'Fatima Jawad'])->assertDontSee('Memoona Ilyas');
        $this->get(route('home'))->assertSee(['New opening line.', 'New Partner'])->assertDontSee('More from the CEO.');

        $save('ceo', ['ceo_message' => '']);
        $this->get(route('about.page', 'ceo-message'))->assertSee('from Gwadar to Gilgit');
    }
}
