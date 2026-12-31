<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use App\Services\TextLines;
use App\Services\Trash;
use App\Services\UniqueSlug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $list = new AdminList($request, 'courses');

        return view('admin.courses.index', [
            'list' => $list,
            'courses' => $list->paginate(Course::withCount('modules'), ['title', 'overview']),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $course = Course::create([
            ...$data,
            'slug' => UniqueSlug::for(Course::class, $data['title']),
            'sort_order' => (int) Course::max('sort_order') + 1,
        ]);
        ActivityLogger::log('created_course', $course, "Added course: {$course->title}");

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course saved. Now add its outline.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', ['course' => $course->load('modules')]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validated($request);
        $previous = $course->image_path;

        $course->update($data);
        if ($course->image_path !== $previous) {
            PhotoStorage::delete($previous);
        }
        ActivityLogger::log('updated_course', $course, "Updated course: {$course->title}");

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course saved.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        return redirect()->to(AdminList::url('courses'))->with('success', Trash::deleteOne($request->boolean('permanently'), $course));
    }

    public function storeModule(Request $request, Course $course): RedirectResponse
    {
        $module = $course->modules()->create([
            ...$this->validatedModule($request),
            'sort_order' => (int) $course->modules()->max('sort_order') + 1,
        ]);
        ActivityLogger::log('added_course_module', $course, "Added “{$module->title}” to the {$course->title} outline");

        return $this->backToOutline($course, "“{$module->title}” added.");
    }

    public function updateModule(Request $request, CourseModule $module): RedirectResponse
    {
        abort_if($module->course === null, 404);
        $module->update($this->validatedModule($request));
        ActivityLogger::log('updated_course_module', $module->course, "Updated “{$module->title}” in the {$module->course->title} outline");

        return $this->backToOutline($module->course, "“{$module->title}” saved.");
    }

    /**
     * Save the order of the sections in a course outline.
     */
    public function orderModules(Request $request, Course $course): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array', 'max:100'], 'ids.*' => ['integer']])['ids'];

        ListOrder::arrange(new CourseModule, array_map(intval(...), $ids), $course->modules()->reorder()->getQuery());
        ActivityLogger::log('updated_course_module', $course, "Changed the order of the {$course->title} outline");

        return $this->backToOutline($course, 'Order saved.');
    }

    public function destroyModule(CourseModule $module): RedirectResponse
    {
        abort_if($module->course === null, 404);
        $module->delete();
        ActivityLogger::log('deleted_course_module', $module->course, "Deleted “{$module->title}” from the {$module->course->title} outline");

        return $this->backToOutline($module->course, "“{$module->title}” deleted.");
    }

    private function backToOutline(Course $course, string $message): RedirectResponse
    {
        return redirect()->route('admin.courses.edit', $course)->withFragment('outline')->with('outline_saved', $message);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'duration' => ['nullable', 'string', 'max:80'],
            'overview' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', ...PhotoStorage::RULES],
        ], ['image.*' => PhotoStorage::MESSAGE]);

        if ($request->hasFile('image')) {
            $data['image_path'] = PhotoStorage::store($request->file('image'), 'courses');
        }

        return [...Arr::except($data, 'image'), 'is_active' => $request->boolean('is_active')];
    }

    /**
     * The course details are on the same page, so these errors get their own bag.
     *
     * @return array{title: string, topics: list<string>}
     */
    private function validatedModule(Request $request): array
    {
        $data = $request->validateWithBag('module', [
            'module_title' => ['required', 'string', 'max:150'],
            'module_topics' => ['required', 'string', 'max:10000'],
        ], [], ['module_title' => 'heading', 'module_topics' => 'topics']);

        return ['title' => $data['module_title'], 'topics' => TextLines::items($data['module_topics'])];
    }
}
