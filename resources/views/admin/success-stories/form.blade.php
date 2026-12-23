@extends('admin.layouts.app')

@section('title', $story->exists ? 'Edit '.$story->name : 'Add graduate')
@section('page-title', $story->exists ? 'Edit graduate' : 'Add graduate')

@section('content')
    <a href="{{ \App\Services\AdminList::url('success-stories') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All success stories</a>

    <form action="{{ $story->exists ? route('admin.success-stories.update', $story) : route('admin.success-stories.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-story-form class="space-y-6">
        @csrf
        @if ($story->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <section class="panel">
                <h2 class="border-b border-line px-5 py-4 text-base font-semibold">Graduate</h2>
                <div class="space-y-5 p-5">
                    <x-admin.field label="Name" name="name" :value="$story->name" required maxlength="150" />
                    <div data-photo data-photo-limit="5" class="space-y-4">
                        <img data-photo-preview="image_focus" src="{{ $story->image_path ? asset($story->image_path) : '' }}" alt="Small photo of the graduate" @if (! $story->image_path) hidden @endif style="object-position: {{ (int) old('image_focus', $story->image_focus) }}% 0%" class="aspect-square w-40 rounded-md bg-canvas object-cover">
                        <x-admin.photo-field name="image" :label="$story->image_path ? 'Change photo' : 'Choose photo'" :required="! $story->exists" />
                        <x-admin.position-field name="image_focus" label="Part of the photo to keep in view" :value="$story->image_focus" />
                    </div>
                    <div data-without-story>
                        <label for="target_url" class="mb-1.5 block font-medium">The photo opens</label>
                        <select id="target_url" name="target_url" class="admin-input">
                            @foreach (\App\Models\SuccessStory::LINKS as $address => $label)
                                <option value="{{ $address }}" @selected((string) old('target_url', $story->target_url) === $address)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('target_url')
                            <p class="mt-1.5 text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <label class="flex min-h-10 items-center gap-2.5 font-medium">
                        <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $story->is_active) class="h-4 w-4 accent-accent"> Show on the website
                    </label>
                </div>
            </section>

            <section class="panel">
                <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3">
                    <h2 class="flex min-h-10 items-center text-base font-semibold">Full story (optional)</h2>
                    @if ($story->is_active && $story->hasArticle())
                        <a href="{{ $story->link() }}" target="_blank" class="admin-btn min-h-10">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
                    @endif
                </div>
                <div class="space-y-5 p-5">
                    <x-admin.field label="Story" name="content" type="textarea" :value="$story->content" rows="10" maxlength="30000" class="max-h-[28rem]" hint="With a story, the graduate gets their own page. Start a new line for each paragraph." />
                    <p data-without-story class="text-muted">Write a story to set its photo and feature it on the homepage.</p>
                    <div data-with-story class="space-y-5">
                    <x-admin.field label="Line under the name" name="subtitle" :value="$story->subtitle" maxlength="150" />
                    <label class="flex min-h-10 items-center gap-2.5 font-medium">
                        <input type="checkbox" name="is_featured" value="1" @checked($errors->any() ? old('is_featured') : $story->is_featured) class="h-4 w-4 accent-accent"> Feature this story on the homepage
                    </label>
                    <div data-photo data-photo-limit="5" class="space-y-4 border-t border-line pt-5">
                        <h3 class="font-medium">Large photo</h3>
                        <x-admin.photo-field name="photo" :label="$story->photo_path ? 'Change large photo' : 'Choose large photo'" />
                        <p class="text-muted">If you don't choose one, the graduate's own photo is used.</p>
                        <div class="grid items-end gap-6 sm:grid-cols-2">
                            @foreach (['photo_focus' => ['Story page', 'aspect-[3/2]', '30%'], 'feature_focus' => ['Homepage', 'aspect-[4/5] max-w-48', '30%']] as $name => [$label, $shape, $height])
                                <div class="space-y-3">
                                    <img data-photo-preview="{{ $name }}" src="{{ $story->image_path ? asset($story->largePhoto()) : '' }}" alt="How the photo is cropped: {{ Str::lower($label) }}" @if (! $story->image_path) hidden @endif style="object-position: {{ (int) old($name, $story->$name) }}% {{ $height }}" class="{{ $shape }} w-full rounded-md bg-canvas object-cover">
                                    <x-admin.position-field :name="$name" :label="$label" :value="$story->$name" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="flex justify-end gap-2">
            <a href="{{ \App\Services\AdminList::url('success-stories') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $story->exists ? 'Save graduate' : 'Add graduate' }}</button>
        </div>
    </form>
@endsection
