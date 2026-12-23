<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Services\ActivityLogger;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use App\Services\TextLines;
use App\Services\UniqueSlug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class DegreeFacultyController extends Controller
{
    /**
     * Faculties and degree levels together: the same programs, listed by subject and by level.
     */
    public function index(): View
    {
        return view('admin.degrees.index', [
            'faculties' => DegreeFaculty::orderBy('sort_order')->orderBy('id')->get(),
            'levels' => DegreeLevel::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.degrees.faculty', ['faculty' => new DegreeFaculty(['is_active' => true, 'photo_focus' => 50, 'subjects' => [], 'levels' => []])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, 'required');
        $faculty = DegreeFaculty::create([
            ...$data,
            'slug' => UniqueSlug::for(DegreeFaculty::class, $data['name']),
            'sort_order' => (int) DegreeFaculty::max('sort_order') + 1,
        ]);
        ActivityLogger::log('created_degree_faculty', $faculty, "Added faculty: {$faculty->name}");

        return redirect()->route('admin.degree-faculties.index')->with('success', "“{$faculty->name}” added.");
    }

    public function edit(DegreeFaculty $degreeFaculty): View
    {
        return view('admin.degrees.faculty', ['faculty' => $degreeFaculty]);
    }

    public function update(Request $request, DegreeFaculty $degreeFaculty): RedirectResponse
    {
        $data = $this->validated($request, 'nullable');
        $previous = $degreeFaculty->only(array_keys(Arr::only($data, ['photo_path', 'poster_path'])));

        $degreeFaculty->update($data);
        array_map(PhotoStorage::delete(...), $previous);
        ActivityLogger::log('updated_degree_faculty', $degreeFaculty, "Updated faculty: {$degreeFaculty->name}");

        return redirect()->route('admin.degree-faculties.index')->with('success', "“{$degreeFaculty->name}” saved.");
    }

    public function move(Request $request, DegreeFaculty $degreeFaculty): RedirectResponse
    {
        ListOrder::step($degreeFaculty, $request->validate(['direction' => ['required', 'in:up,down']])['direction']);

        return redirect()->route('admin.degree-faculties.index');
    }

    public function destroy(DegreeFaculty $degreeFaculty): RedirectResponse
    {
        $degreeFaculty->delete();
        array_map(PhotoStorage::delete(...), [$degreeFaculty->photo_path, $degreeFaculty->poster_path]);
        ActivityLogger::log('deleted_degree_faculty', null, "Deleted faculty: {$degreeFaculty->name}");

        return redirect()->route('admin.degree-faculties.index')->with('success', "“{$degreeFaculty->name}” deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, string $photoRule): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'photo_alt' => ['nullable', 'string', 'max:200'],
            'photo_focus' => ['required', 'integer', 'between:0,100'],
            'subjects' => ['required', 'string', 'max:2000'],
            'levels' => ['required', 'string', 'max:1000'],
            'photo' => [$photoRule, ...PhotoStorage::RULES],
            'poster' => ['nullable', ...PhotoStorage::RULES],
        ], ['photo.*' => PhotoStorage::MESSAGE, 'poster.*' => PhotoStorage::MESSAGE], ['levels' => 'degree levels', 'photo_alt' => 'photo description']);

        foreach (['photo', 'poster'] as $file) {
            if ($request->hasFile($file)) {
                $data["{$file}_path"] = PhotoStorage::store($request->file($file), 'faculties');
            }
        }

        if ($request->boolean('remove_poster') && ! $request->hasFile('poster')) {
            $data['poster_path'] = null;
        }

        return [
            ...Arr::except($data, ['photo', 'poster']),
            'subjects' => TextLines::items($data['subjects']),
            'levels' => TextLines::items($data['levels']),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
