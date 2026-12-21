<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        return view('admin.sliders.index', [
            'sliders' => Slider::orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.sliders.form', ['slider' => new Slider()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'alt_text' => ['nullable', 'string', 'max:150'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tooltip' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = 'storage/' . $request->file('image')->store('uploads/sliders', 'public');
        $tooltipPath = $request->hasFile('tooltip')
            ? 'storage/' . $request->file('tooltip')->store('uploads/sliders/tooltips', 'public')
            : null;

        $slider = Slider::create([
            'title' => $data['title'],
            'alt_text' => $data['alt_text'] ?? $data['title'],
            'image_path' => $imagePath,
            'tooltip_path' => $tooltipPath,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('created_slider', $slider, "Added slider: {$slider->title}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.form', ['slider' => $slider]);
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'alt_text' => ['nullable', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tooltip' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'title' => $data['title'],
            'alt_text' => $data['alt_text'] ?? $data['title'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = 'storage/' . $request->file('image')->store('uploads/sliders', 'public');
        }
        if ($request->hasFile('tooltip')) {
            $payload['tooltip_path'] = 'storage/' . $request->file('tooltip')->store('uploads/sliders/tooltips', 'public');
        }

        $slider->update($payload);
        ActivityLogger::log('updated_slider', $slider, "Updated slider: {$slider->title}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    public function destroy(Slider $slider)
    {
        $title = $slider->title;
        $slider->delete();
        ActivityLogger::log('deleted_slider', null, "Deleted slider: {$title}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted.');
    }
}
