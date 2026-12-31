<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\SuccessStory;
use App\Models\User;
use App\Services\PageContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHomepageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_every_homepage_text_can_be_changed_and_restored(): void
    {
        $this->fillEveryHomepageSection();
        $fields = array_filter((new PageContent('home'))->fields(), fn (array $field): bool => in_array($field['type'], ['text', 'textarea'], true));
        foreach (config('pages.home.sections') as $section => ['fields' => $sectionFields]) {
            $this->get(route('admin.pages.edit', ['home', $section]))->assertOk()->assertSee(array_column($sectionFields, 'label'));
        }

        $edits = [];
        foreach (array_keys($fields) as $index => $key) {
            $edits[$key] = "Edit {$index}<";
        }
        $this->saveEverySection($edits);

        $page = $this->get(route('home'))->assertOk();
        foreach ($edits as $key => $text) {
            $this->assertStringContainsString(e($text), $page->getContent(), "{$key} is not shown on the homepage");
        }

        $this->saveEverySection(array_fill_keys(array_keys($edits), ''));
        $this->assertSame(0, SiteSetting::where('group', PageContent::GROUP)->count());
        $this->get(route('home'))->assertSee('World-class education at your doorstep')->assertDontSee('Edit 0');
    }

    public function test_a_homepage_photo_can_be_replaced_positioned_and_restored(): void
    {
        Storage::fake('public');
        $this->put(route('admin.pages.update', ['home', 'leadership']), ['ceo_photo' => UploadedFile::fake()->image('ceo.jpg', 800, 600), 'ceo_photo_position' => '0'])->assertSessionHasNoErrors();
        $path = (new PageContent('home'))->text('ceo_photo');
        Storage::disk('public')->assertExists(substr($path, 8));
        $this->get(route('home'))->assertSee([$path, 'object-position: 0% 50%'], false);

        $this->put(route('admin.pages.update', ['home', 'leadership']), ['ceo_photo_original' => '1'])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing(substr($path, 8));
        $this->get(route('home'))->assertSee('images/ceo.jpg', false);
    }

    public function test_student_links_are_checked_and_shown(): void
    {
        $update = fn (string $links) => $this->put(route('admin.pages.update', ['home', 'students']), ['student_links' => $links]);

        $update('Bad | javascript:alert(1)')->assertSessionHasErrors('student_links');
        $update('No address')->assertSessionHasErrors('student_links');
        $update("VULMS | https://new.example.com/lms\r\n\r\nLibrary | https://library.example.com")->assertSessionHasNoErrors();

        $this->get(route('home'))->assertSee(['https://library.example.com', 'https://new.example.com/lms'])->assertDontSee('khanacademy');
        $this->get(route('contact'))->assertOk()->assertSee('https://new.example.com/lms');
    }

    public function test_slides_are_added_cropped_reordered_hidden_and_deleted(): void
    {
        Storage::fake('public');
        $details = ['alt_text' => '', 'focus_wide' => '10', 'focus_narrow' => '90', 'is_active' => '1'];
        $this->post(route('admin.sliders.store'), [...$details, 'title' => 'No photo'])->assertSessionHasErrors('image');
        foreach (['First', 'Second'] as $title) {
            $this->post(route('admin.sliders.store'), [...$details, 'title' => $title, 'image' => UploadedFile::fake()->image('slide.jpg', 900, 500)])->assertSessionHasNoErrors();
        }
        $this->get(route('home'))->assertSeeInOrder(['data-caption="First"', '--wide: 10%; --narrow: 90%', 'data-caption="Second"'], false);

        [$first, $second] = Slider::orderBy('sort_order')->get();
        $this->put(route('admin.lists.order', 'sliders'), ['ids' => [$second->id, $first->id]])->assertRedirect(route('admin.sliders.index'));
        $this->get(route('admin.sliders.index'))->assertOk()->assertSeeInOrder(['data-sortable', 'Second', 'First', 'Save order']);
        $this->get(route('home'))->assertSeeInOrder(['data-caption="Second"', 'data-caption="First"'], false);

        $this->patch(route('admin.lists.status', ['sliders', $second->id]), ['is_active' => '0'])->assertRedirect(route('admin.sliders.index'));
        $this->get(route('home'))->assertDontSee('data-caption="Second"', false);

        $oldPhoto = substr($first->image_path, 8);
        $this->put(route('admin.sliders.update', $first), [...$details, 'title' => 'First', 'is_active' => null, 'image' => UploadedFile::fake()->image('new.png', 900, 500)])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($oldPhoto);
        $this->get(route('home'))->assertDontSee('data-caption="First"', false);

        $this->delete(route('admin.sliders.destroy', $second), ['permanently' => '1'])->assertRedirect();
        Storage::disk('public')->assertMissing(substr($second->image_path, 8));
        $this->get(route('home'))->assertOk();
    }

    public function test_sections_are_locked_and_saved_one_at_a_time(): void
    {
        $this->get(route('admin.pages.edit', 'home'))->assertOk()->assertSee(array_column(config('pages.home.sections'), 'title'))->assertSee('hero_title')->assertDontSee('visit_title');
        $page = $this->get(route('admin.pages.edit', ['home', 'visit']))->assertOk()->assertSee('visit_title')->assertDontSee('hero_title');
        $this->assertMatchesRegularExpression('/<fieldset[^>]* disabled/', $page->getContent());

        $this->put(route('admin.pages.update', ['home', 'top']), ['hero_title' => 'New headline', 'visit_title' => 'Not this section'])
            ->assertRedirect(route('admin.pages.edit', ['home', 'top']));
        $this->get(route('home'))->assertSee('New headline')->assertDontSee('Not this section');

        $retry = $this->followingRedirects()->from(route('admin.pages.edit', ['home', 'top']))
            ->put(route('admin.pages.update', ['home', 'top']), ['hero_title' => str_repeat('a', 81)])
            ->assertOk()->assertSee('The headline field must not be greater than 80 characters.');
        $this->assertDoesNotMatchRegularExpression('/<fieldset[^>]* disabled/', $retry->getContent());
    }

    public function test_only_content_managers_can_edit_and_unknown_pages_are_not_found(): void
    {
        $this->get(route('admin.pages.edit', 'unknown'))->assertNotFound();
        $this->get(route('admin.pages.edit', ['home', 'unknown']))->assertNotFound();
        $this->put(route('admin.pages.update', ['home', 'unknown']))->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'inquiry_officer', 'is_active' => true]));

        $this->put(route('admin.pages.update', ['home', 'top']), ['hero_title' => 'Nope']);
        $this->assertSame(0, SiteSetting::where('group', PageContent::GROUP)->count());
    }

    /**
     * @param  array<string, string>  $values
     */
    private function saveEverySection(array $values): void
    {
        foreach (config('pages.home.sections') as $section => ['fields' => $fields]) {
            $this->put(route('admin.pages.update', ['home', $section]), array_intersect_key($values, $fields))->assertSessionHasNoErrors()->assertRedirect();
        }
    }

    /**
     * Sections without records are left out of the homepage, so give each one something to show.
     */
    private function fillEveryHomepageSection(): void
    {
        Course::create(['title' => 'Sample course', 'slug' => 'sample-course', 'is_active' => true]);
        ImportantDate::create(['date_label' => '01-JAN-2020', 'title' => 'Sample date', 'is_active' => true]);
        foreach (['gold_medalist', 'position_holder'] as $type) {
            Achiever::create(['name' => 'Sample student', 'type' => $type, 'degree' => 'BS', 'is_active' => true]);
        }
        foreach (['sample-story' => true, 'another-graduate' => false] as $slug => $isFeatured) {
            SuccessStory::create(['name' => 'Sample graduate', 'slug' => $slug, 'image_path' => 'images/none.jpg', 'target_url' => '', 'content' => 'A story.', 'is_featured' => $isFeatured, 'is_active' => true]);
        }
        foreach (range(1, 7) as $number) {
            Event::create(['title' => "Sample event {$number}", 'slug' => "sample-event-{$number}", 'thumbnail_path' => 'images/none.jpg', 'sort_order' => $number, 'is_active' => true]);
        }
    }
}
