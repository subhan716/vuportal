<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achiever;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class AchieverController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $q = trim((string) $request->query('q', ''));
        $query = Achiever::orderBy('sort_order');
        if (in_array($type, ['gold_medalist', 'position_holder'], true)) {
            $query->where('type', $type);
        }
        if ($q !== '') {
            $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('degree', 'like', "%{$q}%"));
        }

        return view('admin.achievers.index', [
            'achievers' => $query->paginate(10)->withQueryString(),
            'type' => $type,
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('admin.achievers.form', ['achiever' => new Achiever()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:gold_medalist,position_holder'],
            'name' => ['required', 'string', 'max:150'],
            'convocation_group' => ['nullable', 'string', 'max:100'],
            'degree' => ['nullable', 'string', 'max:180'],
            'cgpa' => ['nullable', 'string', 'max:20'],
            'position_title' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $achiever = Achiever::create([
            'type' => $data['type'],
            'name' => $data['name'],
            'convocation_group' => $data['convocation_group'] ?? null,
            'degree' => $data['degree'] ?? null,
            'cgpa' => $data['cgpa'] ?? null,
            'position_title' => $data['position_title'] ?? null,
            'image_path' => $request->hasFile('image') ? 'storage/' . $request->file('image')->store('uploads/achievers', 'public') : null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('created_achiever', $achiever, "Added achiever: {$achiever->name}");

        return redirect()->route('admin.achievers.index')->with('success', 'Achiever added.');
    }

    public function edit(Achiever $achiever)
    {
        return view('admin.achievers.form', ['achiever' => $achiever]);
    }

    public function update(Request $request, Achiever $achiever)
    {
        $data = $request->validate([
            'type' => ['required', 'in:gold_medalist,position_holder'],
            'name' => ['required', 'string', 'max:150'],
            'convocation_group' => ['nullable', 'string', 'max:100'],
            'degree' => ['nullable', 'string', 'max:180'],
            'cgpa' => ['nullable', 'string', 'max:20'],
            'position_title' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'type' => $data['type'],
            'name' => $data['name'],
            'convocation_group' => $data['convocation_group'] ?? null,
            'degree' => $data['degree'] ?? null,
            'cgpa' => $data['cgpa'] ?? null,
            'position_title' => $data['position_title'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = 'storage/' . $request->file('image')->store('uploads/achievers', 'public');
        }

        $achiever->update($payload);
        ActivityLogger::log('updated_achiever', $achiever, "Updated achiever: {$achiever->name}");

        return redirect()->route('admin.achievers.index')->with('success', 'Achiever updated.');
    }

    public function destroy(Achiever $achiever)
    {
        $name = $achiever->name;
        $achiever->delete();
        ActivityLogger::log('deleted_achiever', null, "Deleted achiever: {$name}");

        return redirect()->route('admin.achievers.index')->with('success', 'Achiever deleted.');
    }
}
