<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\ActivityLog;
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
        foreach (range(1, 14) as $number) {
            $record = [...$attributes, $title => sprintf('Item %02d', $number), 'sort_order' => $number, 'is_active' => $number !== 3];
            $model::create(in_array('slug', (new $model)->getFillable(), true) ? [...$record, 'slug' => "item-{$number}"] : $record);
        }
        $index = fn (array $query = []): string => route("admin.{$list}.index", $query);

        $this->get($index())->assertOk()->assertSee(['Item 01', 'Item 12', '1 to 12 of 14', 'aria-label="Page 2"'], false)->assertDontSee('Item 13');
        $this->get($index(['search' => 'item 1']))->assertSee(['Item 10', 'Item 11', 'Item 14', '5 in total'])->assertDontSee('Item 01');
        $this->get($index(['search' => '%']))->assertSee('Nothing matches your search and filters.');
        $this->get($index(['status' => 'hidden']))->assertSee('Item 03')->assertDontSee(['Item 01', 'Move Item 03']);
        $this->get('/admin/'.$list.'?search[]=x&status[]=y&page=99')->assertOk()->assertSee('Item 14');

        $third = $model::where($title, 'Item 03')->sole();
        $this->patch(route('admin.lists.status', [$list, $third->id]), ['is_active' => '1'])->assertRedirect();
        $this->assertSame($list !== 'events', $third->fresh()->is_active);
        $this->patch(route('admin.lists.status', [$list, $third->id]), ['is_active' => '0'])->assertRedirect();
        $this->assertFalse($third->fresh()->is_active);

        $this->get($index(['page' => 2]))->assertSee(['Item 13', 'Item 14'])->assertDontSee('Item 12');
        foreach ([13, 14] as $number) {
            $record = $model::where($title, "Item {$number}")->sole();
            $this->followingRedirects()->delete(route("admin.{$list}.destroy", $record))->assertOk()->assertSee($number === 13 ? 'Item 14' : 'Item 12');
        }
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array<string, string>  $attributes
     */
    #[DataProvider('lists')]
    public function test_several_rows_are_shown_hidden_and_deleted_together(string $list, string $model, string $title, array $attributes): void
    {
        $hasCover = $list === 'events' ? ['thumbnail_path' => 'images/none.jpg'] : [];
        [$first, $second, $other] = array_map(function (int $number) use ($attributes, $hasCover, $model, $title): Model {
            $record = [...$attributes, ...$hasCover, $title => "Item {$number}", 'is_active' => true];

            return $model::create(in_array('slug', (new $model)->getFillable(), true) ? [...$record, 'slug' => "item-{$number}"] : $record);
        }, [1, 2, 3]);
        $change = fn (string $action) => $this->followingRedirects()->patch(route('admin.lists.selected', $list), ['ids' => [$first->id, $second->id], 'action' => $action])->assertOk();

        $this->get(route("admin.{$list}.index"))->assertSee(['data-select-start', 'aria-label="Select Item 1"'], false);

        $change('hide')->assertSee('now hidden.');
        $this->assertSame([false, false, true], [$first->fresh()->is_active, $second->fresh()->is_active, $other->fresh()->is_active]);
        $change('show')->assertSee('now shown');
        $this->assertTrue($first->fresh()->is_active && $second->fresh()->is_active);

        $change('delete')->assertSee('moved to Recently deleted.');
        $this->assertSoftDeleted($first);
        $this->assertSoftDeleted($second);
        $this->assertNotSoftDeleted($other);
        $this->assertStringEndsWith(': Item 1, Item 2', ActivityLog::latest('id')->value('description'));
        $change('delete')->assertSee('These items were already deleted.');
    }

    public function test_selected_events_without_a_photo_stay_hidden(): void
    {
        [$ready, $empty] = array_map(fn (string $path): Event => Event::create(['title' => "Event {$path}", 'slug' => "event-{$path}", 'thumbnail_path' => $path, 'is_active' => false]), ['photo.jpg', '']);

        $this->followingRedirects()->patch(route('admin.lists.selected', 'events'), ['ids' => [$ready->id, $empty->id], 'action' => 'show'])
            ->assertSee(['1 event now shown on the website.', '1 event stayed hidden. Add at least one photo first']);
        $this->assertTrue($ready->fresh()->is_active);
        $this->assertFalse($empty->fresh()->is_active);
    }

    public function test_a_selection_needs_rows_a_known_action_and_a_list_that_has_it(): void
    {
        $this->patch(route('admin.lists.selected', 'events'), ['action' => 'hide'])->assertSessionHasErrors('ids');
        $this->patch(route('admin.lists.selected', 'events'), ['ids' => [1], 'action' => 'rename'])->assertSessionHasErrors('action');
        $this->patch(route('admin.lists.selected', 'sliders'), ['ids' => [1], 'action' => 'hide'])->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => 'inquiry_officer', 'is_active' => true]));
        $this->patch(route('admin.lists.selected', 'events'), ['ids' => [1], 'action' => 'delete'])->assertForbidden();
    }

    public function test_only_lists_with_photos_can_be_shown_as_cards(): void
    {
        Event::create(['title' => 'Without photos', 'slug' => 'without-photos', 'thumbnail_path' => '']);
        Achiever::create(['type' => 'gold_medalist', 'name' => 'Some Student']);
        SuccessStory::create(['name' => 'Some Graduate', 'slug' => 'some-graduate', 'image_path' => 'images/none.jpg', 'target_url' => '']);
        FacultyMember::create(['name' => 'Some Teacher', 'designation' => 'Lecturer']);
        Course::firstOrCreate(['slug' => 'some-course'], ['title' => 'Some Course']);

        foreach (['events' => 'wide', 'achievers' => 'compact', 'courses' => 'compact', 'success-stories' => 'compact'] as $list => $shape) {
            $this->get(route("admin.{$list}.index"))->assertOk()->assertSee(['data-view-button="table"', 'data-view="cards" data-shape="'.$shape.'"'], false);
        }
        $this->get(route('admin.events.index'))->assertSee('row-no-photo');
        $this->get(route('admin.faculty.index'))->assertOk()->assertDontSee(['data-view', 'row-no-photo']);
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
