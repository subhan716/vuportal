<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\SuccessStory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminListsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    /**
     * @return array<string, array{string, class-string<Model>, string, array<string, string>}>
     */
    public static function lists(): array
    {
        return [
            'courses' => ['courses', Course::class, 'title', []],
            'events' => ['events', Event::class, 'title', ['thumbnail_path' => '']],
            'achievers' => ['achievers', Achiever::class, 'name', ['type' => 'gold_medalist']],
            'success stories' => ['success-stories', SuccessStory::class, 'name', ['image_path' => 'images/none.jpg', 'target_url' => '']],
            'faculty' => ['faculty', FacultyMember::class, 'name', ['designation' => 'Lecturer']],
        ];
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array<string, string>  $attributes
     */
    #[DataProvider('lists')]
    public function test_a_list_has_pages_a_search_and_a_status_filter(string $list, string $model, string $title, array $attributes): void
    {
        foreach (range(1, 12) as $number) {
            $record = [...$attributes, $title => sprintf('Item %02d', $number), 'sort_order' => $number, 'is_active' => $number !== 3];
            $model::create(in_array('slug', (new $model)->getFillable(), true) ? [...$record, 'slug' => "item-{$number}"] : $record);
        }
        $index = fn (array $query = []): string => route("admin.{$list}.index", $query);

        $this->get($index())->assertOk()->assertSee(['Item 01', 'Item 10', '1 to 10 of 12', 'aria-label="Page 2"'], false)->assertDontSee('Item 11');
        $this->get($index(['search' => 'item 1']))->assertSee(['Item 10', 'Item 11', 'Item 12', '3 in total'])->assertDontSee('Item 01');
        $this->get($index(['search' => '%']))->assertSee('Nothing matches your search and filters.');
        $this->get($index(['status' => 'hidden']))->assertSee('Item 03')->assertDontSee(['Item 01', 'Move Item 03']);
        $this->get('/admin/'.$list.'?search[]=x&status[]=y&page=99')->assertOk()->assertSee('Item 12');

        $third = $model::where($title, 'Item 03')->sole();
        $this->patch(route('admin.lists.status', [$list, $third->id]), ['is_active' => '1'])->assertRedirect();
        $this->assertSame($list !== 'events', $third->fresh()->is_active);
        $this->patch(route('admin.lists.status', [$list, $third->id]), ['is_active' => '0'])->assertRedirect();
        $this->assertFalse($third->fresh()->is_active);

        $this->get($index(['page' => 2]))->assertSee(['Item 11', 'Item 12'])->assertDontSee('Item 10');
        foreach ([11, 12] as $number) {
            $record = $model::where($title, "Item {$number}")->sole();
            $this->followingRedirects()->delete(route("admin.{$list}.destroy", $record))->assertOk()->assertSee($number === 11 ? 'Item 12' : 'Item 10');
        }
    }

    public function test_achievers_filter_by_convocation_and_stories_by_kind(): void
    {
        $this->patch('/admin/lists/users/1/status', ['is_active' => '0'])->assertNotFound();

        foreach (['11th Convocation' => 'Newer Student', '1st convocation' => 'Older Student'] as $convocation => $name) {
            Achiever::create(['type' => 'gold_medalist', 'name' => $name, 'convocation_group' => $convocation, 'is_active' => true]);
        }
        foreach (['Featured Person' => ['content' => 'Story.', 'is_featured' => true], 'Written Person' => ['content' => 'Story.'], 'Photo Person' => []] as $name => $details) {
            SuccessStory::create([...$details, 'name' => $name, 'slug' => strtok($name, ' '), 'image_path' => 'images/none.jpg', 'target_url' => '', 'is_active' => true]);
        }

        $this->get(route('admin.achievers.index', ['convocation' => '1st convocation']))->assertSee('Older Student')->assertDontSee('Newer Student');
        $this->get(route('admin.success-stories.index', ['kind' => 'featured']))->assertSee('Featured Person')->assertDontSee(['Written Person', 'Photo Person']);
        $this->get(route('admin.success-stories.index', ['kind' => 'story']))->assertSee(['Featured Person', 'Written Person'])->assertDontSee('Photo Person');
        $this->get(route('admin.success-stories.index', ['kind' => 'photo']))->assertSee('Photo Person')->assertDontSee('Written Person');
    }
}
