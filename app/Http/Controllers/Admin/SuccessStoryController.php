<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SuccessStoryController extends Controller
{
    public function index()
    {
        return view('admin.success-stories.index', [
            'stories' => SuccessStory::orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.success-stories.form', ['story' => new SuccessStory()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'target_url' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = 'storage/' . $request->file('image')->store('uploads/stories', 'public');

        $story = SuccessStory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . time(),
            'target_url' => $data['target_url'],
            'content' => $data['content'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('created_success_story', $story, "Added story: {$story->name}");

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story added.');
    }

    public function edit(SuccessStory $successStory)
    {
        return view('admin.success-stories.form', ['story' => $successStory]);
    }

    public function update(Request $request, SuccessStory $successStory)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'target_url' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'name' => $data['name'],
            'target_url' => $data['target_url'],
            'content' => $data['content'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = 'storage/' . $request->file('image')->store('uploads/stories', 'public');
        }

        $successStory->update($payload);
        ActivityLogger::log('updated_success_story', $successStory, "Updated story: {$successStory->name}");

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story updated.');
    }

    public function destroy(SuccessStory $successStory)
    {
        $name = $successStory->name;
        $successStory->delete();
        ActivityLogger::log('deleted_success_story', null, "Deleted story: {$name}");

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story deleted.');
    }
}
