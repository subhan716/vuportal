<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Services\ActivityLogger;
use App\Services\ListOrder;
use App\Services\PhotoStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index(): View
    {
        return view('admin.sliders.index', [
            'sliders' => Slider::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sliders.form', ['slider' => new Slider(['is_active' => true, 'focus_wide' => 50, 'focus_narrow' => 50])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, ['required']);

        $slider = Slider::create([
            ...$data,
            'image_path' => PhotoStorage::store($request->file('image'), 'sliders'),
            'sort_order' => (int) Slider::max('sort_order') + 1,
        ]);

        ActivityLogger::log('created_slider', $slider, "Added slide: {$slider->title}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slide added at the end of the slideshow.');
    }

    public function edit(Slider $slider): View
    {
        return view('admin.sliders.form', ['slider' => $slider]);
    }

    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $data = $this->validated($request, ['nullable']);
        $previous = $slider->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = PhotoStorage::store($request->file('image'), 'sliders');
        }

        $slider->update($data);

        if ($slider->image_path !== $previous) {
            PhotoStorage::delete($previous);
        }

        ActivityLogger::log('updated_slider', $slider, "Updated slide: {$slider->title}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slide saved.');
    }

    /**
     * Swap a slide with the one before or after it.
     */
    public function move(Request $request, Slider $slider): RedirectResponse
    {
        ListOrder::step($slider, $request->validate(['direction' => ['required', 'in:up,down']])['direction']);

        return redirect()->route('admin.sliders.index');
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $slider->delete();
        PhotoStorage::delete($slider->image_path);
        ActivityLogger::log('deleted_slider', null, "Deleted slide: {$slider->title}");

        return redirect()->route('admin.sliders.index')->with('success', 'Slide deleted.');
    }

    /**
     * @param  list<string>  $photoRules
     * @return array{title: string, alt_text: string, focus_wide: int, focus_narrow: int, is_active: bool}
     */
    private function validated(Request $request, array $photoRules): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'alt_text' => ['nullable', 'string', 'max:150'],
            'image' => [...$photoRules, ...PhotoStorage::RULES],
            'focus_wide' => ['required', 'integer', 'between:0,100'],
            'focus_narrow' => ['required', 'integer', 'between:0,100'],
        ], [
            'image.*' => PhotoStorage::MESSAGE,
        ], ['title' => 'caption', 'alt_text' => 'photo description']);

        return [
            'title' => $data['title'],
            'alt_text' => $data['alt_text'] ?? $data['title'],
            'focus_wide' => (int) $data['focus_wide'],
            'focus_narrow' => (int) $data['focus_narrow'],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
