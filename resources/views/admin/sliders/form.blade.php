@extends('admin.layouts.app')

@section('title', $slider->exists ? 'Edit slide' : 'Add slide')
@section('page-title', $slider->exists ? 'Edit slide' : 'Add slide')

@section('content')
    <form action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl">
        @csrf
        @if ($slider->exists)
            @method('PUT')
        @endif

        <div>
        <x-admin.form-section title="Photo" description="Screens have different shapes, so the edges get cropped. Move each control until the important part is in view.">
            <div data-photo data-photo-limit="5" class="space-y-5 p-5">
                <x-admin.photo-field name="image" :label="$slider->exists ? 'Change photo' : 'Choose photo'" :required="! $slider->exists" />
                <div class="grid items-end gap-6 sm:grid-cols-[minmax(0,1fr)_11rem]">
                    @foreach (['focus_wide' => ['Computers', 'aspect-[12/5]'], 'focus_narrow' => ['Phones', 'aspect-[9/10] max-sm:max-w-44']] as $name => [$label, $shape])
                        <div class="space-y-3">
                            <div class="{{ $shape }} overflow-hidden rounded-md bg-canvas">
                                <img data-photo-preview="{{ $name }}" src="{{ $slider->image_path ? asset($slider->image_path) : '' }}" alt="How the slide is cropped on {{ Str::lower($label) }}" @if (! $slider->image_path) hidden @endif
                                     style="object-position: {{ (int) old($name, $slider->$name) }}% 50%" class="h-full w-full object-cover">
                            </div>
                            <x-admin.position-field :name="$name" :label="$label" :value="$slider->$name" />
                        </div>
                    @endforeach
                </div>
            </div>
        </x-admin.form-section>

        <x-admin.form-section title="Details">
            <div class="space-y-5 p-5">
                <x-admin.field label="Caption" name="title" :value="$slider->title" required maxlength="150" hint="Shown under the headline while this slide plays." />
                <x-admin.field label="Photo description" name="alt_text" :value="$slider->alt_text" maxlength="150" hint="Read aloud to visitors who cannot see the photo. If empty, the caption is used." />
                <label class="flex min-h-10 items-center gap-2.5 font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $slider->is_active) class="h-4 w-4 accent-accent"> Show this slide on the homepage
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
                <a href="{{ route('admin.sliders.index') }}" class="admin-btn min-h-10">Cancel</a>
                <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $slider->exists ? 'Save slide' : 'Add slide' }}</button>
            </div>
        </x-admin.form-section>
        </div>
    </form>
@endsection
