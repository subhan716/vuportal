<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\FacultyMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPeopleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_a_new_achiever_goes_first_and_appears_on_the_site(): void
    {
        $this->createAchiever('Older Medalist');
        $details = ['type' => 'gold_medalist', 'name' => 'New Medalist', 'degree' => 'Gold medalist in BSCS', 'convocation_group' => '12th Convocation', 'cgpa' => '3.90', 'photo_focus' => '80', 'is_active' => '1'];
        $this->post(route('admin.achievers.store'), [...$details, 'cgpa' => '5'])->assertSessionHasErrors('cgpa');
        $this->post(route('admin.achievers.store'), [...$details, 'image' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasNoErrors();
        $achiever = Achiever::where('name', 'New Medalist')->sole();

        $this->get(route('campus.gold-medalists'))->assertOk()->assertSeeInOrder(['12th', 'object-position: 80% 15%', 'New Medalist', '3.90', 'Older Medalist'], false);
        $this->get('/')->assertSee(['New Medalist', '12th Convocation']);
        $this->get(route('admin.achievers.edit', $achiever))->assertOk()->assertSee('<option value="'.e($achiever->convocation_group).'">', false);
        $this->put(route('admin.lists.order', 'achievers'), ['ids' => [Achiever::where('name', 'Older Medalist')->value('id'), $achiever->id]])->assertRedirect();
        $this->get(route('admin.achievers.index'))->assertOk()->assertSeeInOrder(['Older Medalist', 'New Medalist']);

        $photo = str_replace('storage/', '', $achiever->image_path);
        $this->put(route('admin.achievers.update', $achiever), [...$details, 'type' => 'position_holder'])->assertSessionHasNoErrors();
        $this->get(route('campus.position-holders'))->assertSee('New Medalist');
        $this->get(route('campus.gold-medalists'))->assertDontSee('New Medalist');
        Storage::disk('public')->assertExists($photo);

        $this->delete(route('admin.achievers.destroy', $achiever))->assertRedirect(route('admin.achievers.index', ['type' => 'position_holder']));
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_achievers_are_listed_from_the_latest_convocation(): void
    {
        $add = fn (string $name, string $convocation) => $this->post(route('admin.achievers.store'), ['type' => 'position_holder', 'name' => $name, 'degree' => '2nd position in BBA', 'convocation_group' => $convocation, 'photo_focus' => '50', 'is_active' => '1'])->assertSessionHasNoErrors();
        $add('Sixth A', '6th convocation');
        $add('First A', '1st convocation');
        $add('Tenth A', '10th convocation');
        $add('Sixth B', '6th convocation');
        $this->createAchiever('A Medalist');
        $names = ['Tenth A', 'Sixth B', 'Sixth A', 'First A'];
        $this->get(route('campus.position-holders'))->assertSeeInOrder($names);
        $this->get('/')->assertSeeInOrder($names);

        $moved = Achiever::where('name', 'First A')->sole();
        $this->put(route('admin.achievers.update', $moved), [...$moved->only(['type', 'name', 'degree']), 'convocation_group' => '12th convocation', 'photo_focus' => '50', 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->get(route('campus.position-holders'))->assertSeeInOrder(['First A', 'Tenth A']);
    }

    public function test_the_migration_puts_the_latest_convocations_first(): void
    {
        foreach (['1st convocation' => 'First', '2nd convocation' => 'Second', '10th convocation' => 'Tenth'] as $convocation => $name) {
            foreach (['A', 'B'] as $letter) {
                Achiever::create(['type' => 'position_holder', 'name' => "{$name} {$letter}", 'convocation_group' => $convocation, 'sort_order' => Achiever::count() + 1, 'is_active' => true]);
            }
        }

        (require glob(database_path('migrations/*_put_latest_convocations_first.php'))[0])->up();

        $this->assertSame(['Tenth A', 'Tenth B', 'Second A', 'Second B', 'First A', 'First B'], Achiever::active()->pluck('name')->all());
    }

    public function test_reordering_one_list_leaves_the_other_alone(): void
    {
        $this->createAchiever('Medalist A', 1);
        $this->createAchiever('Medalist B', 2);
        $this->createAchiever('Holder A', 7, 'position_holder');

        $ids = fn (string ...$names): array => array_map(fn (string $name): int => Achiever::where('name', $name)->value('id'), $names);
        $this->put(route('admin.lists.order', 'achievers'), ['ids' => $ids('Medalist B', 'Holder A', 'Medalist A')])->assertRedirect(route('admin.achievers.index', ['type' => 'gold_medalist']));

        $this->assertSame(['Medalist B', 'Medalist A'], Achiever::where('type', 'gold_medalist')->orderBy('sort_order')->pluck('name')->all());
        $this->assertSame(7, Achiever::where('name', 'Holder A')->value('sort_order'));
    }

    public function test_staff_can_be_added_reordered_and_hidden(): void
    {
        foreach (['First Person', 'Second Person'] as $name) {
            $this->post(route('admin.faculty.store'), ['name' => $name, 'designation' => 'Lecturer', 'is_active' => '1'])->assertSessionHasNoErrors();
        }
        [$first, $second] = FacultyMember::orderBy('sort_order')->get();
        $this->patch(route('admin.lists.top', ['faculty', $second->id]))->assertRedirect();
        $this->get(route('campus.faculty'))->assertOk()->assertSeeInOrder(['Second Person', 'First Person']);

        $this->put(route('admin.faculty.update', $first), ['name' => 'First Person', 'designation' => 'Lecturer', 'email' => 'not-an-email'])->assertSessionHasErrors('email');
        $this->put(route('admin.faculty.update', $first), ['name' => 'First Person', 'designation' => 'Lecturer'])->assertSessionHasNoErrors();
        $this->get(route('campus.faculty'))->assertDontSee('First Person');
        $this->get(route('admin.faculty.index'))->assertOk()->assertSee(['Lecturer', 'Hidden']);
        $this->get(route('admin.faculty.edit', $first))->assertOk();
    }

    private function createAchiever(string $name, int $order = 1, string $type = 'gold_medalist'): Achiever
    {
        return Achiever::create(['type' => $type, 'name' => $name, 'degree' => 'Gold medalist in MBA', 'convocation_group' => '11th Convocation', 'sort_order' => $order, 'is_active' => true]);
    }
}
