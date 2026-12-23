<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use App\Services\UniqueSlug;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class SuccessStoryController extends Controller
{
    public function index(Request $request): View
    {
        $list = new AdminList($request, 'success-stories', [
            'kind' => ['label' => 'Kind', 'all' => 'All graduates', 'options' => ['story' => 'With a full story', 'featured' => 'Featured', 'photo' => 'Photo only']],
            'status' => AdminList::STATUS,
        ]);

        $query = match ($list->chosen['kind'] ?? null) {
            'story' => SuccessStory::withArticle(),
            'featured' => SuccessStory::withArticle()->where('is_featured', true),
            'photo' => SuccessStory::where(fn (Builder $query) => $query->whereNull('content')->orWhere('content', '')),
            default => SuccessStory::query(),
        };

        return view('admin.success-stories.index', ['list' => $list, 'stories' => $list->paginate($query, ['name', 'subtitle', 'content'])]);
    }

    public function create(): View
    {
        return view('admin.success-stories.form', [
            'story' => new SuccessStory(['is_active' => true, 'image_focus' => 50, 'photo_focus' => 50, 'feature_focus' => 50, 'target_url' => '']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, 'required');
        $story = SuccessStory::create([...$data, 'slug' => UniqueSlug::for(SuccessStory::class, $data['name'])]);
        ListOrder::place($story, 1);
        ActivityLogger::log('created_success_story', $story, "Added story: {$story->name}");

        return redirect()->route('admin.success-stories.index')->with('success', "“{$story->name}” added at the top of the list.");
    }

    public function edit(SuccessStory $successStory): View
    {
        return view('admin.success-stories.form', ['story' => $successStory]);
    }

    public function update(Request $request, SuccessStory $successStory): RedirectResponse
    {
        $data = $this->validated($request, 'nullable');
        $previous = $successStory->only(array_keys(Arr::only($data, ['image_path', 'photo_path'])));

        $successStory->update($data);
        array_map(PhotoStorage::delete(...), $previous);
        ActivityLogger::log('updated_success_story', $successStory, "Updated story: {$successStory->name}");

        return redirect()->to(AdminList::url('success-stories'))->with('success', "“{$successStory->name}” saved.");
    }

    public function destroy(SuccessStory $successStory): RedirectResponse
    {
        $successStory->delete();
        array_map(PhotoStorage::delete(...), [$successStory->image_path, $successStory->photo_path]);
        ActivityLogger::log('deleted_success_story', null, "Deleted story: {$successStory->name}");

        return redirect()->to(AdminList::url('success-stories'))->with('success', "“{$successStory->name}” deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, string $imageRule): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'image' => [$imageRule, ...PhotoStorage::RULES],
            'image_focus' => ['required', 'integer', 'between:0,100'],
            'target_url' => ['nullable', Rule::in(array_keys(SuccessStory::LINKS))],
            'content' => ['nullable', 'required_if_accepted:is_featured', 'string', 'max:30000'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'photo' => ['nullable', ...PhotoStorage::RULES],
            'photo_focus' => ['required', 'integer', 'between:0,100'],
            'feature_focus' => ['required', 'integer', 'between:0,100'],
        ], [
            'image.required' => 'Choose a photo.',
            'image.*' => PhotoStorage::MESSAGE,
            'photo.*' => PhotoStorage::MESSAGE,
            'content.required_if_accepted' => 'Write the story first. Only a graduate with a story can be featured.',
        ]);

        foreach (['image' => 'image_path', 'photo' => 'photo_path'] as $file => $column) {
            if ($request->hasFile($file)) {
                $data[$column] = PhotoStorage::store($request->file($file), 'stories');
            }
        }

        return [
            ...Arr::except($data, ['image', 'photo']),
            'target_url' => $data['target_url'] ?? '',
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }
}
