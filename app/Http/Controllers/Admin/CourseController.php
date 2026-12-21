<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        return view('admin.courses.index', [
            'courses' => Course::withCount('modules')->orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.courses.form', ['course' => new Course()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'overview' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $course = Course::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'overview' => $data['overview'] ?? null,
            'duration' => $data['duration'] ?? null,
            'image_path' => $request->hasFile('image') ? 'storage/' . $request->file('image')->store('uploads/courses', 'public') : null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('created_course', $course, "Added course: {$course->title}");

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $course->load('modules');
        return view('admin.courses.form', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'overview' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'title' => $data['title'],
            'overview' => $data['overview'] ?? null,
            'duration' => $data['duration'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = 'storage/' . $request->file('image')->store('uploads/courses', 'public');
        }

        $course->update($payload);
        ActivityLogger::log('updated_course', $course, "Updated course: {$course->title}");

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    public function storeModule(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'topics' => ['required', 'array', 'min:1'],
            'topics.*' => ['required', 'string', 'max:255'],
        ]);

        $topics = array_values(array_filter(array_map('trim', $data['topics'])));
        CourseModule::create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'topics' => $topics,
            'sort_order' => ($course->modules()->max('sort_order') ?? 0) + 1,
        ]);

        ActivityLogger::log('added_course_module', $course, "Added module '{$data['title']}' to {$course->title}");

        return back()->with('success', 'Course module added.');
    }

    public function destroyModule(CourseModule $module)
    {
        $module->delete();
        ActivityLogger::log('deleted_course_module', null, 'Deleted course module');

        return back()->with('success', 'Course module removed.');
    }

    public function destroy(Course $course)
    {
        $title = $course->title;
        $course->delete();
        ActivityLogger::log('deleted_course', null, "Deleted course: {$title}");

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.');
    }
}
