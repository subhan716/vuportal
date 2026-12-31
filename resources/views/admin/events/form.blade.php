@extends('admin.layouts.app')

@section('title', $event->exists ? 'Edit '.$event->title : 'Add event')
@section('page-title', $event->exists ? 'Edit event' : 'Add event')

@section('content')
    <a href="{{ \App\Services\AdminList::url('events') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All events</a>

    <x-admin.banner :title="$event->title ?? 'New event'" icon="camera" tone="navy" :photo="$event->exists ? $event->coverPath() : null" :photo-style="$event->exists ? $event->coverPosition() : null" preview="title">
        @if ($event->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $event->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $event->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            @if ($event->starts_on)
                <span class="banner-pill"><x-admin.icon name="calendar" class="h-4 w-4" /> {{ $event->dateLabel() }}</span>
            @endif
            <a href="#event-photos" class="banner-pill hover:bg-white/30"><x-admin.icon name="image" class="h-4 w-4" /> {{ $event->photos->count() }} {{ Str::plural('photo', $event->photos->count()) }}</a>
        @else
            Start with the details. The photos come next.
        @endif
        @if ($event->is_active)
            <x-slot:actions>
                <a href="{{ route('campus.event', $event->slug) }}" target="_blank" class="banner-btn">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_24rem]">
        <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" data-warn-unsaved data-live-preview class="min-w-0">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif
            <div class="space-y-5">
                <x-admin.card title="Details" icon="edit" tone="blue" description="What the event is called and what happened.">
                    <div class="space-y-5">
                        <x-admin.field label="Title" name="title" :value="$event->title" required maxlength="180" />
                        <x-admin.field label="Longer title (optional)" name="subtitle" :value="$event->subtitle" maxlength="255" hint="Used on the homepage, and under the title on the event's own page." />
                        <x-admin.field label="Write-up" name="description" type="textarea" :value="$event->description" rows="8" maxlength="20000" class="max-h-96 min-h-40" hint="Start a new line for each paragraph." />
                    </div>
                </x-admin.card>

                <x-admin.card title="Date" icon="calendar" tone="gold" description="Until it is over, the event comes first on the website and is marked as upcoming or happening now.">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.field label="Date (optional)" name="starts_on" type="date" :value="$event->starts_on?->format('Y-m-d')" />
                        <x-admin.field label="Last day, if longer" name="ends_on" type="date" :value="$event->ends_on?->format('Y-m-d')" />
                    </div>
                    <div class="mt-5 rounded-xl bg-canvas p-4">
                        <x-admin.switch name="is_announced" label="Popup on the homepage" on="Opens on the homepage until the event is over." off="No popup. A poster is enough as the event's first photo if you want one." :checked="$errors->any() ? old('is_announced') : $event->is_announced" />
                    </div>
                </x-admin.card>

                @if ($event->exists)
                    <x-admin.card title="On the website" icon="eye" tone="teal">
                        <div class="grid items-start gap-5 sm:grid-cols-[minmax(0,1fr)_11rem]">
                            <div class="rounded-xl bg-canvas p-4">
                                <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this event." off="Only admins can see this event." :checked="$errors->any() ? old('is_active') : $event->is_active" />
                                @error('is_active')
                                    <p class="mt-2 text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <x-admin.field label="Place in the list" name="position" type="number" :value="$position" min="1" :max="$total" />
                        </div>
                        <p class="mt-3 text-muted">Place 1 is first. The homepage shows the first 6 with photos and the next 10 as links.</p>
                    </x-admin.card>
                @endif
            </div>
            <x-admin.save-bar :cancel="\App\Services\AdminList::url('events')" :label="$event->exists ? 'Save details' : 'Continue to photos'" />
        </form>

        @if (! $event->exists)
            <x-admin.card title="How it works" icon="info" tone="navy">
                <ol class="space-y-4">
                    @foreach (['Fill in the details' => 'Only the title is needed.', 'Add the photos' => 'You go there as soon as the details are saved.', 'Show it on the website' => 'The event stays hidden until you switch it on.'] as $step => $explanation)
                        <li class="flex gap-3">
                            <span aria-hidden="true" class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-accent-soft font-semibold text-accent">{{ $loop->iteration }}</span>
                            <div><p class="font-medium">{{ $step }}</p><p class="text-muted">{{ $explanation }}</p></div>
                        </li>
                    @endforeach
                </ol>
            </x-admin.card>
        @elseif ($event->coverPath())
            <form action="{{ route('admin.events.cover', $event) }}" method="POST" data-cover-form class="scroll-mt-20 xl:sticky xl:top-20">
                @csrf
                @method('PUT')
                <input type="hidden" name="photo" value="" disabled>
                <x-admin.card title="Cover" icon="image" tone="navy" description="The photo on the event's card.">
                    <div class="grid gap-5 sm:grid-cols-[14rem_minmax(0,1fr)] xl:grid-cols-1">
                        <x-photo :path="$event->coverPath()" alt="Cover photo" :widths="[640]" sizes="336px" data-photo-preview="cover_focus" :style="$event->coverPosition()" class="aspect-[4/5] w-full rounded-xl bg-canvas object-cover xl:aspect-square" />
                        <div class="space-y-3">
                            <x-admin.position-field name="cover_focus" label="Part of the photo to keep in view" :value="$event->cover_focus" />
                            <p data-cover-status role="status" class="text-muted">To use another photo, choose “Make cover” on it below.</p>
                            <div data-cover-actions hidden class="flex justify-end gap-2">
                                <button type="button" data-cover-cancel class="admin-btn min-h-10">Cancel</button>
                                <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save cover</button>
                            </div>
                        </div>
                    </div>
                </x-admin.card>
            </form>
        @endif
    </div>

    @if ($event->exists)
        <x-admin.card id="event-photos" title="Photos" icon="camera" tone="navy" :description="$event->photos->count().' '.Str::plural('photo', $event->photos->count()).' in the gallery'" class="mt-5 scroll-mt-20">
            <form action="{{ route('admin.events.photos.store', $event) }}" method="POST" enctype="multipart/form-data" data-gallery-upload>
                @csrf
                <label for="photos" data-drop-zone class="drop-zone">
                    <input id="photos" type="file" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="photos-status" class="sr-only">
                    <span class="tone-navy tone-chip grid h-11 w-11 place-items-center rounded-full"><x-admin.icon name="plus" /></span>
                    <span class="font-semibold">Add photos</span>
                    <span class="text-muted max-sm:hidden">Drop them here, or click to choose</span>
                </label>
                <p id="photos-status" data-upload-status role="status" class="mt-3 text-center {{ $errors->has('photos') ? 'text-red-700' : 'text-muted' }}">{{ $errors->first('photos') ?: 'Choose as many as you like. You can check them before saving.' }}</p>
                <div data-upload-actions hidden>
                    <ul data-upload-previews aria-label="Photos to save" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4"></ul>
                    <div class="mt-4 flex justify-end gap-2">
                        <button type="button" data-upload-cancel class="admin-btn min-h-10">Cancel</button>
                        <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save photos</button>
                    </div>
                </div>
            </form>
            @if ($event->photos->isNotEmpty())
                <ul class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($event->photos as $photo)
                        @php($isCover = $photo->image_path === $event->coverPath())
                        <li @class(['photo-tile', 'photo-tile-cover' => $isCover])>
                            <x-photo :path="$photo->image_path" :alt="'Photo '.$loop->iteration" :widths="[640]" sizes="(min-width: 64rem) 18rem, 45vw" class="aspect-[4/3] w-full object-cover" />
                            <div class="photo-tile-bar">
                                @if ($isCover)
                                    <span class="flex min-h-10 items-center gap-1 font-semibold"><x-admin.icon name="check" class="h-4 w-4" /> Cover</span>
                                @else
                                    <button type="button" data-make-cover="{{ $photo->id }}" data-photo-url="{{ asset($photo->image_path) }}" aria-label="Make photo {{ $loop->iteration }} the cover" class="min-h-10 font-medium hover:underline">Make cover</button>
                                @endif
                                <form action="{{ route('admin.events.photos.destroy', $photo) }}" method="POST" data-confirm="It will be removed from this event." data-confirm-title="Delete this photo?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Delete photo {{ $loop->iteration }}" class="min-h-10 font-medium hover:underline">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>
    @endif
@endsection
