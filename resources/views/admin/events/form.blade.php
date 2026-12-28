@extends('admin.layouts.app')

@section('title', $event->exists ? 'Edit '.$event->title : 'Add event')
@section('page-title', $event->exists ? 'Edit event' : 'Add event')

@section('content')
    <a href="{{ \App\Services\AdminList::url('events') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All events</a>

    <div class="grid items-start gap-6 xl:grid-cols-2">
        <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" class="panel">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif
            <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-3">
                <h2 class="text-base font-semibold">Details</h2>
                @if ($event->is_active)
                    <a href="{{ route('campus.event', $event->slug) }}" target="_blank" class="admin-btn min-h-10">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
                @endif
            </div>
            <div class="space-y-5 p-5">
                <x-admin.field label="Title" name="title" :value="$event->title" required maxlength="180" />
                <x-admin.field label="Longer title (optional)" name="subtitle" :value="$event->subtitle" maxlength="255" hint="Used on the homepage, and under the title on the event's own page." />
                <div class="flex flex-wrap gap-5">
                    <x-admin.field label="Date (optional)" name="starts_on" type="date" :value="$event->starts_on?->format('Y-m-d')" class="w-48" />
                    <x-admin.field label="Last day, if longer" name="ends_on" type="date" :value="$event->ends_on?->format('Y-m-d')" class="w-48" />
                </div>
                <p class="-mt-3 text-muted">Until it is over, the event comes first on the website and is marked as upcoming or happening now. A poster is enough as its first photo.</p>
                <label class="flex min-h-10 items-center gap-2.5 font-medium">
                    <input type="checkbox" name="is_announced" value="1" @checked($errors->any() ? old('is_announced') : $event->is_announced) class="h-4 w-4 accent-accent"> Also open it as a popup on the homepage until it is over
                </label>
                <x-admin.field label="Write-up" name="description" type="textarea" :value="$event->description" rows="8" maxlength="20000" class="max-h-96" hint="Start a new line for each paragraph." />
                @if ($event->exists)
                    <x-admin.field label="Place in the list" name="position" type="number" :value="$position" min="1" :max="$total" class="max-w-28" hint="1 is first. The homepage shows the first 6 with photos and the next 10 as links." />
                    <div>
                        <label class="flex min-h-10 items-center gap-2.5 font-medium">
                            <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $event->is_active) class="h-4 w-4 accent-accent"> Show on the website
                        </label>
                        @error('is_active')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>
            <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
                <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $event->exists ? 'Save details' : 'Continue to photos' }}</button>
            </div>
        </form>

        @if ($event->exists)
            <div class="space-y-6">
                @if ($event->coverPath())
                    <form action="{{ route('admin.events.cover', $event) }}" method="POST" data-cover-form class="panel scroll-mt-20">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="photo" value="" disabled>
                        <h2 class="border-b border-line px-5 py-4 text-base font-semibold">Cover</h2>
                        <div class="grid gap-5 p-5 sm:grid-cols-[14rem_minmax(0,1fr)]">
                            <x-photo :path="$event->coverPath()" alt="Cover photo" :widths="[640]" sizes="320px" data-photo-preview="cover_focus" :style="$event->coverPosition()" class="aspect-[4/5] w-full max-w-56 rounded-md bg-canvas object-cover" />
                            <div class="space-y-4">
                                <x-admin.position-field name="cover_focus" label="Part of the photo to keep in view" :value="$event->cover_focus" />
                                <p data-cover-status role="status" class="text-muted">To use another photo, choose “Make cover” under it below.</p>
                            </div>
                        </div>
                        <div data-cover-actions hidden class="flex justify-end gap-2 border-t border-line px-5 py-3">
                            <button type="button" data-cover-cancel class="admin-btn min-h-10">Cancel</button>
                            <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save cover</button>
                        </div>
                    </form>
                @endif

                <section class="panel">
                    <form action="{{ route('admin.events.photos.store', $event) }}" method="POST" enctype="multipart/form-data" data-gallery-upload class="border-b border-line px-5 py-4">
                        @csrf
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-base font-semibold">Photos <span class="font-normal text-muted tabular-nums">{{ $event->photos->count() }}</span></h2>
                            <label for="photos" class="admin-btn min-h-10 cursor-pointer has-disabled:opacity-60 has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
                                <input id="photos" type="file" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="photos-status" class="sr-only"> <x-admin.icon name="plus" /> Add photos
                            </label>
                        </div>
                        <p id="photos-status" data-upload-status role="status" class="mt-2 {{ $errors->has('photos') ? 'text-red-700' : 'text-muted' }}">{{ $errors->first('photos') ?: 'Choose as many as you like. You can check them before saving.' }}</p>
                        <div data-upload-actions hidden>
                            <ul data-upload-previews aria-label="Photos to save" class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3"></ul>
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" data-upload-cancel class="admin-btn min-h-10">Cancel</button>
                                <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save photos</button>
                            </div>
                        </div>
                    </form>
                    @if ($event->photos->isNotEmpty())
                        <ul class="grid grid-cols-2 gap-4 p-5 sm:grid-cols-3">
                            @foreach ($event->photos as $photo)
                                <li>
                                    <x-photo :path="$photo->image_path" :alt="'Photo '.$loop->iteration" :widths="[640]" sizes="200px" class="aspect-[3/2] w-full rounded-md bg-canvas object-cover" />
                                    <div class="mt-1 flex items-center justify-between">
                                        @if ($photo->image_path === $event->coverPath())
                                            <span class="flex min-h-10 items-center gap-1 font-medium"><x-admin.icon name="check" class="h-4 w-4" /> Cover</span>
                                        @else
                                            <button type="button" data-make-cover="{{ $photo->id }}" data-photo-url="{{ asset($photo->image_path) }}" aria-label="Make photo {{ $loop->iteration }} the cover" class="min-h-10 font-medium text-accent hover:underline">Make cover</button>
                                        @endif
                                        <form action="{{ route('admin.events.photos.destroy', $photo) }}" method="POST" data-confirm="It will be removed from this event." data-confirm-title="Delete this photo?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Delete photo {{ $loop->iteration }}" class="min-h-10 font-medium text-red-700 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        @endif
    </div>
@endsection
