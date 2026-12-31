@extends('admin.layouts.app')

@section('title', $slider->exists ? 'Edit slide' : 'Add slide')
@section('page-title', $slider->exists ? 'Edit slide' : 'Add slide')

@section('content')
    <a href="{{ route('admin.sliders.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All slides</a>

    <x-admin.banner :title="$slider->title ?? 'New slide'" icon="image" tone="navy" preview="title">
        @if ($slider->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $slider->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $slider->is_active ? 'Shown on the homepage' : 'Hidden' }}</span>
        @else
            New slides go to the end of the slideshow. You can drag them earlier afterwards.
        @endif
    </x-admin.banner>

    <form action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview class="mt-5">
        @csrf
        @if ($slider->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <x-admin.card title="Photo" icon="image" tone="teal" description="Screens have different shapes, so the edges get cropped. Move each control until the important part is in view." class="min-w-0">
                <div data-photo data-photo-limit="5" class="space-y-5">
                    <div class="grid items-end gap-5 sm:grid-cols-[minmax(0,1fr)_11rem]">
                        @foreach (['focus_wide' => ['Computers', 'aspect-[12/5]'], 'focus_narrow' => ['Phones', 'aspect-[9/10] max-sm:max-w-44']] as $name => [$label, $shape])
                            <div class="space-y-3">
                                <div class="{{ $shape }} overflow-hidden rounded-xl bg-canvas">
                                    <img data-photo-preview="{{ $name }}" src="{{ $slider->image_path ? asset($slider->image_path) : '' }}" alt="How the slide is cropped on {{ Str::lower($label) }}" @if (! $slider->image_path) hidden @endif
                                         style="object-position: {{ (int) old($name, $slider->$name) }}% 50%" class="h-full w-full object-cover">
                                </div>
                                <x-admin.position-field :name="$name" :label="$label" :value="$slider->$name" />
                            </div>
                        @endforeach
                    </div>
                    <x-admin.photo-field name="image" :label="$slider->exists ? 'Change photo' : 'Choose photo'" :required="! $slider->exists" />
                </div>
            </x-admin.card>
            <x-admin.card title="Details" icon="edit" tone="blue">
                <div class="space-y-5">
                    <x-admin.field label="Caption" name="title" :value="$slider->title" required maxlength="150" hint="Shown under the headline while this slide plays." />
                    <x-admin.field label="Photo description" name="alt_text" :value="$slider->alt_text" maxlength="150" hint="Read aloud to visitors who cannot see the photo. If empty, the caption is used." />
                    <div class="rounded-xl bg-canvas p-4">
                        <x-admin.switch name="is_active" label="Show on the homepage" on="This slide plays." off="This slide is skipped." :checked="(bool) ($errors->any() ? old('is_active') : $slider->is_active)" />
                    </div>
                </div>
            </x-admin.card>
        </div>
        <x-admin.save-bar :cancel="route('admin.sliders.index')" :label="$slider->exists ? 'Save slide' : 'Add slide'" />
    </form>
@endsection
