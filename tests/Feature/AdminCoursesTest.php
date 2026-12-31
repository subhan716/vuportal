<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCoursesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'content_manager', 'is_active' => true]));
    }

    public function test_a_course_and_its_outline_can_be_built_and_edited(): void
    {
        $details = ['title' => 'Office Skills', 'duration' => '2 months', 'overview' => 'Everyday software.', 'is_active' => '1'];
        $this->post(route('admin.courses.store'), [...$details, 'image' => UploadedFile::fake()->image('course.jpg')])->assertSessionHasNoErrors();
        $course = Course::where('slug', 'office-skills')->sole();
        Storage::disk('public')->assertExists(str_replace('storage/', '', $course->image_path));

        foreach (['Word' => "Typing\r\n\r\n Tables ", 'Excel' => 'Formulas'] as $title => $topics) {
            $this->post(route('admin.courses.modules.store', $course), ['module_title' => $title, 'module_topics' => $topics])->assertSessionHasNoErrors();
        }
        [$word, $excel] = $course->modules()->get();
        $this->assertSame(['Typing', 'Tables'], $word->topics);

        $other = $this->createCourse('Other')->modules()->create(['title' => 'Elsewhere', 'topics' => ['Topic'], 'sort_order' => 7]);
        $this->get(route('admin.courses.edit', $course))->assertSee(['data-sortable', 'Save order']);
        $this->put(route('admin.courses.modules.order', $course), ['ids' => [$other->id, $excel->id, $word->id]])->assertRedirect();
        $this->assertSame(7, $other->refresh()->sort_order);
        $this->put(route('admin.courses.modules.update', $word), ['module_title' => 'MS Word', 'module_topics' => 'Mail merge'])->assertSessionHasNoErrors();
        $this->get(route('programs.show', 'office-skills'))->assertOk()->assertSeeInOrder(['Excel', 'Formulas', 'MS Word', 'Mail merge'])->assertDontSee('Tables');
        $this->get(route('admin.courses.edit', [$course, 'section' => $word->id]))->assertOk()->assertSee('Save section');

        $this->put(route('admin.courses.modules.update', $word), ['module_title' => '', 'module_topics' => ''])->assertSessionHasErrors(['module_title', 'module_topics'], null, 'module');
        $this->put(route('admin.courses.update', $course), [...$details, 'is_active' => null])->assertSessionHasNoErrors();
        $this->get(route('programs.show', 'office-skills'))->assertNotFound();
    }

    public function test_courses_can_be_reordered_and_deleted_with_their_own_modules_only(): void
    {
        [$first, $second] = [$this->createCourse('First'), $this->createCourse('Second')];
        $first->modules()->create(['title' => 'Kept', 'topics' => ['A'], 'sort_order' => 1]);
        $second->modules()->create(['title' => 'Gone', 'topics' => ['B'], 'sort_order' => 1]);

        $this->patch(route('admin.lists.top', ['courses', $second->id]))->assertRedirect();
        $this->get(route('admin.courses.index'))->assertOk()->assertSeeInOrder(['Second', 'First']);
        $this->assertSame(1, $first->modules()->sole()->sort_order);

        $this->delete(route('admin.courses.destroy', $second), ['permanently' => '1'])->assertRedirect();
        $this->assertDatabaseMissing('course_modules', ['title' => 'Gone']);
        $this->assertDatabaseHas('course_modules', ['title' => 'Kept']);
    }

    private function createCourse(string $title): Course
    {
        return Course::create(['title' => $title, 'slug' => strtolower($title), 'sort_order' => Course::count() + 1, 'is_active' => true]);
    }
}
