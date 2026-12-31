@extends('admin.layouts.app')

@section('title', $story->exists ? 'Edit '.$story->name : 'Add graduate')
@section('page-title', $story->exists ? 'Edit graduate' : 'Add graduate')

@section('content')
    <a href="{{ \App\Services\AdminList::url('success-stories') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All graduates</a>

    <x-admin.banner :title="$story->name ?? 'New graduate'" icon="quote" tone="navy" preview="name">
        @if ($story->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $story->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $story->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            <span class="banner-pill">{{ $story->kind() }}</span>
        @else
            A name and a photo are enough. A full story is optional.
        @endif
        @if ($story->is_active && $story->hasArticle())
            <x-slot:actions>
                <a href="{{ $story->link() }}" target="_blank" class="banner-btn">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <form action="{{ $story->exists ? route('admin.success-stories.update', $story) : route('admin.success-stories.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview data-story-form class="mt-5">
        @csrf
        @if ($story->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="min-w-0 space-y-5">
                <x-admin.card title="Graduate and story" icon="edit" tone="blue">
                    <div class="space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-admin.field label="Name" name="name" :value="$story->name" required maxlength="150" />
                            <div data-with-story><x-admin.field label="Line under the name (optional)" name="subtitle" :value="$story->subtitle" maxlength="150" /></div>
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
                        </div>
                        <x-admin.field label="Full story (optional)" name="content" type="textarea" :value="$story->content" rows="7" maxlength="30000" class="max-h-80 min-h-44" hint="With a story, the graduate gets their own page. Start a new line for each paragraph." />
                        <div class="grid gap-4 rounded-xl bg-canvas p-4">
                            <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this graduate." off="Only admins can see this graduate." :checked="(bool) ($errors->any() ? old('is_active') : $story->is_active)" />
                            <div data-with-story><x-admin.switch name="is_featured" label="Feature on the homepage" on="Shown large, with the start of the story." off="Shown as a small photo." :checked="(bool) ($errors->any() ? old('is_featured') : $story->is_featured)" /></div>
                        </div>
                    </div>
                </x-admin.card>

                <x-admin.card title="Large photo (optional)" icon="image" tone="gold" description="For the story page and the homepage feature. Without one, the graduate's own photo is used." data-with-story>
                    <div data-photo data-photo-limit="5" class="space-y-5">
                        <div class="grid items-end gap-5 sm:grid-cols-2">
                            @foreach (['photo_focus' => ['Story page', 'aspect-[3/2]'], 'feature_focus' => ['Homepage', 'aspect-[4/5]']] as $name => [$label, $shape])
                                <div class="space-y-3">
                                    <img data-photo-preview="{{ $name }}" src="{{ $story->image_path ? asset($story->largePhoto()) : '' }}" alt="How the photo is cropped: {{ Str::lower($label) }}" @if (! $story->image_path) hidden @endif style="object-position: {{ (int) old($name, $story->$name) }}% 30%" class="{{ $shape }} h-40 rounded-xl bg-canvas object-cover">
                                    <x-admin.position-field :name="$name" :label="$label" :value="$story->$name" />
                                </div>
                            @endforeach
                        </div>
                        <x-admin.photo-field name="photo" :label="$story->photo_path ? 'Change large photo' : 'Choose large photo'" />
                    </div>
                </x-admin.card>
            </div>

            <x-admin.card title="Photo" icon="graduation" tone="teal" description="The small photo on the homepage.">
                <div data-photo data-photo-limit="5" class="space-y-4">
                    <img data-photo-preview="image_focus" src="{{ $story->image_path ? asset($story->image_path) : '' }}" alt="Small photo of the graduate" @if (! $story->image_path) hidden @endif style="object-position: {{ (int) old('image_focus', $story->image_focus) }}% 0%" class="aspect-square w-48 rounded-xl bg-canvas object-cover">
                    <x-admin.photo-field name="image" :label="$story->image_path ? 'Change photo' : 'Choose photo'" :required="! $story->exists" />
                    <x-admin.position-field name="image_focus" label="Part of the photo to keep in view" :value="$story->image_focus" />
                </div>
            </x-admin.card>
        </div>
        <x-admin.save-bar :cancel="\App\Services\AdminList::url('success-stories')" :label="$story->exists ? 'Save graduate' : 'Add graduate'" />
    </form>
@endsection
