<?php

namespace Tests\Feature;

use App\Models\SuccessStory;
use App\Models\User;
use Database\Seeders\PortalDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSuccessStoriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    private const array DETAILS = ['name' => 'Sample Graduate', 'image_focus' => '90', 'photo_focus' => '70', 'feature_focus' => '60', 'is_active' => '1'];

    public function test_a_graduate_gets_a_page_once_a_story_is_written(): void
    {
        $this->post(route('admin.success-stories.store'), self::DETAILS)->assertSessionHasErrors('image');
        $this->post(route('admin.success-stories.store'), [...self::DETAILS, 'target_url' => '/campus-life/gold-medalists', 'image' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasNoErrors();
        $story = SuccessStory::sole();
        $this->get('/')->assertOk()->assertSee(['Sample Graduate', 'object-position: 90% 0%'], false);
        $this->get('/success-stories/sample-graduate')->assertNotFound();

        $this->put(route('admin.success-stories.update', $story), [...self::DETAILS, 'is_featured' => '1'])->assertSessionHasErrors('content');
        $this->put(route('admin.success-stories.update', $story), [...self::DETAILS, 'is_featured' => '1', 'subtitle' => 'Class of 2020', 'content' => "First part.\r\n\r\nSecond part.", 'photo' => UploadedFile::fake()->image('b.jpg')])->assertSessionHasNoErrors();
        $story->refresh();

        $this->get('/success-stories/sample-graduate')->assertOk()->assertSee('Class of 2020')->assertSee(['<p', 'First part.', 'Second part.', $story->photo_path, 'object-position: 70% 30%'], false);
        $this->get('/')->assertSee(['First part.', 'object-position: 60% 30%'], false);
        $this->get(route('search', ['query' => 'sample graduate']))->assertSee('/success-stories/sample-graduate', false);

        $this->put(route('admin.success-stories.update', $story), [...self::DETAILS, 'is_active' => null, 'content' => 'First part.'])->assertSessionHasNoErrors();
        $this->get('/success-stories/sample-graduate')->assertNotFound();
        $this->get('/')->assertDontSee('Sample Graduate');
    }

    public function test_a_new_database_gets_the_original_stories_at_their_original_addresses(): void
    {
        $this->seed(PortalDataSeeder::class);

        $this->assertSame(['sakeela', 'haroon', 'rashid-ali', 'ahmed-habib'], SuccessStory::active()->withArticle()->pluck('slug')->all());
        $this->get('/other_page/success_stories/haroon.html')->assertRedirect('/success-stories/haroon');
        $this->get('/success-stories/haroon')->assertOk()->assertSee('Politecnico di Torino')->assertSee('Shakila Naheed');
        $this->get('/')->assertOk()->assertSee(['The journey had not been so easy', 'Rashid Ali a young']);
        $this->get(route('admin.success-stories.index'))->assertOk()->assertSee(['Featured story', 'Photo only']);
        $this->get(route('admin.success-stories.edit', SuccessStory::where('slug', 'sakeela')->sole()))->assertOk()->assertSee('armed with new knowledge');
    }
}
