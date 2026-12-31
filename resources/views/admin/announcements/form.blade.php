@extends('admin.layouts.app')

@section('title', $announcement->exists ? 'Edit '.$announcement->title : 'Add announcement')
@section('page-title', $announcement->exists ? 'Edit announcement' : 'Add announcement')

@section('content')
    @php($isChecked = fn (string $name): bool => (bool) ($errors->any() ? old($name) : $announcement->$name))
    @php($chosenKind = old('kind', $announcement->kind))
    <a href="{{ \App\Services\AdminList::url('announcements') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All announcements</a>

    <x-admin.banner :title="$announcement->title ?? 'New announcement'" icon="megaphone" tone="navy" preview="title">
        @if ($announcement->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $announcement->state() === 'live' ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $announcement->stateLabel() }}</span>
        @else
            Keep it short. People read a popup in a few seconds.
        @endif
        @if ($announcement->exists)
            <x-slot:actions>
                <a href="{{ route('home', ['announcement' => $announcement->id]) }}" target="_blank" class="banner-btn">Preview what is saved <x-admin.icon name="external" class="h-4 w-4" /></a>
            </x-slot:actions>
        @endif
    </x-admin.banner>

    <form action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview data-photo data-photo-limit="5" class="group/picture mt-5">
        @csrf
        @if ($announcement->exists)
            @method('PUT')
        @endif

        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="min-w-0 space-y-5">
                <x-admin.card title="What is it about?" icon="megaphone" tone="navy" description="This sets the label, icon and color that visitors see.">
                    <fieldset class="grid gap-3 sm:grid-cols-2">
                        <legend class="sr-only">Kind of announcement</legend>
                        @foreach (\App\Models\Announcement::KINDS as $kind => $look)
                            <label class="choice-card">
                                <input type="radio" name="kind" value="{{ $kind }}" @checked($chosenKind === $kind) class="sr-only">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-[#0a192f]" style="background: {{ $look['accent'] }}"><x-admin.icon :name="$look['icon']" /></span>
                                <span><span class="block font-medium">{{ $look['label'] }}</span><span class="block text-muted">{{ $look['example'] }}</span></span>
                            </label>
                        @endforeach
                    </fieldset>
                </x-admin.card>

                <x-admin.card title="Message" icon="edit" tone="blue">
                    <div class="space-y-5">
                        <x-admin.field label="Title" name="title" :value="$announcement->title" required maxlength="120" placeholder="Campus closed for Eid" />
                        <x-admin.field label="Text (optional)" name="body" type="textarea" :value="$announcement->body" rows="4" maxlength="600" class="min-h-28" hint="Start a new line for each paragraph." />
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-admin.field label="Date and time (optional)" name="when_text" :value="$announcement->when_text" maxlength="80" placeholder="Monday 11 January, 10:00 am" />
                            <x-admin.field label="Place (optional)" name="where_text" :value="$announcement->where_text" maxlength="80" placeholder="Railway Road Campus" />
                        </div>
                        <div class="rounded-xl bg-canvas p-4">
                            <x-admin.switch name="show_campuses" label="Campus addresses and phone numbers" on="Both campuses are listed, except with a finished poster." off="Not shown." :checked="$isChecked('show_campuses')" />
                        </div>
                    </div>
                </x-admin.card>

                <x-admin.card title="Picture (optional)" icon="image" tone="teal" description="The popup is designed around the kind of picture you choose.">
                    <div class="space-y-5">
                        <fieldset class="grid gap-3 sm:grid-cols-2">
                            <legend class="mb-1.5 font-medium">What kind of picture is it?</legend>
                            @foreach (['photo' => ['A photo', 'Of the campus, students or an event. The website adds the logo, your title, the text and the campuses, so it looks like a poster.'], 'poster' => ['A finished poster', 'It already has its text on it. It fills the popup on its own, with only the button below it. On phones, a wide poster also gets the title and date below it. Upright posters look best.']] as $value => [$label, $detail])
                                <label class="choice-card items-start!">
                                    <input type="radio" name="image_style" value="{{ $value }}" @checked(old('image_style', $announcement->image_style) === $value) class="mt-1 h-4 w-4 shrink-0 accent-accent">
                                    <span><span class="block font-medium">{{ $label }}</span><span class="mt-0.5 block text-muted">{{ $detail }}</span></span>
                                </label>
                            @endforeach
                        </fieldset>
                        <x-admin.photo-field name="image" :label="$announcement->image_path ? 'Change picture' : 'Choose picture'" />
                        <img data-photo-preview="image_focus" src="{{ $announcement->image_path ? asset($announcement->image_path) : '' }}" alt="The picture as it is cropped in the popup" @if (! $announcement->image_path) hidden @endif style="object-position: {{ (int) old('image_focus', $announcement->image_focus) }}% 50%"
                             class="max-h-96 rounded-xl bg-canvas object-contain group-has-[input[value=photo]:checked]/picture:aspect-[36/26] group-has-[input[value=photo]:checked]/picture:w-full group-has-[input[value=photo]:checked]/picture:max-w-sm group-has-[input[value=photo]:checked]/picture:object-cover">
                        <div class="max-w-sm group-has-[input[value=poster]:checked]/picture:hidden">
                            <x-admin.position-field name="image_focus" label="Part of the photo to keep in view" :value="$announcement->image_focus" />
                        </div>
                        @if ($announcement->image_path)
                            <label class="flex min-h-10 items-center gap-2.5 font-medium">
                                <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 accent-accent"> Remove the picture
                            </label>
                        @endif
                    </div>
                </x-admin.card>

                <x-admin.card title="Button (optional)" icon="external" tone="blue" description="Takes people to more information.">
                    <div class="group/link grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="link_page" class="mb-1.5 block font-medium">The button opens</label>
                            <select id="link_page" name="link_page" class="admin-input">
                                <option value="">No button</option>
                                @foreach (\App\Models\Announcement::LINK_PAGES as $page => ['label' => $label])
                                    <option value="{{ $page }}" @selected(old('link_page', $announcement->link_page) === $page)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="group-has-[option[value='']:checked]/link:hidden">
                            <x-admin.field label="Text on the button" name="button_label" :value="$announcement->button_label" maxlength="40" placeholder="Read more" />
                        </div>
                        <div class="hidden group-has-[option[value=other]:checked]/link:block sm:col-span-2">
                            <x-admin.field label="Web address" name="link_url" type="url" :value="$announcement->link_url" maxlength="255" placeholder="https://" />
                        </div>
                    </div>
                </x-admin.card>

                <x-admin.card title="On the website" icon="calendar" tone="gold" description="The days visitors see it. Both days are included.">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-admin.field label="First day" name="starts_on" type="date" :value="$announcement->starts_on?->format('Y-m-d')" required />
                        <x-admin.field label="Last day" name="ends_on" type="date" :value="$announcement->ends_on?->format('Y-m-d')" required />
                    </div>
                    <div class="mt-5 space-y-4 rounded-xl bg-canvas p-4">
                        <x-admin.switch name="in_popup" label="Popup" on="Opens with the homepage, then again after 5 minutes if they refresh or come back." off="No popup." :checked="$isChecked('in_popup')" />
                        <x-admin.switch name="in_bar" label="Bar" on="A colored bar under the homepage slideshow." off="No bar." :checked="$isChecked('in_bar')" />
                        @error('in_popup')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mt-3 rounded-xl bg-canvas p-4">
                        <x-admin.switch name="is_active" label="Show on the website" on="Visitors see it on the days above." off="Only admins can see it." :checked="$isChecked('is_active')" />
                    </div>
                </x-admin.card>
            </div>

            <aside aria-label="Rough preview of the popup" class="xl:sticky xl:top-20">
                <p class="mb-2 font-medium">Preview <span class="font-normal text-muted">(roughly, as you type)</span></p>
                <div class="group/preview overflow-hidden rounded-2xl bg-[#0a192f] text-white shadow-xl">
                    <img data-photo-preview="image_focus" src="{{ $announcement->image_path ? asset($announcement->image_path) : '' }}" alt="" @if (! $announcement->image_path) hidden @endif style="object-position: {{ (int) old('image_focus', $announcement->image_focus) }}% 50%"
                         class="w-full group-has-[input[value=photo]:checked]/picture:aspect-[36/26] group-has-[input[value=photo]:checked]/picture:object-cover">
                    <div class="p-6 group-has-[input[value=poster]:checked]/picture:group-has-[img:not([hidden])]/preview:hidden">
                        @foreach (\App\Models\Announcement::KINDS as $kind => $look)
                            <p data-preview-for="{{ $kind }}" @if ($chosenKind !== $kind) hidden @endif class="flex items-center gap-2 font-semibold" style="color: {{ $look['accent'] }}"><x-admin.icon :name="$look['icon']" /> {{ $look['label'] }}</p>
                        @endforeach
                        <p data-preview-text="title" data-preview-empty="Your title" class="mt-3 text-2xl leading-tight font-bold wrap-anywhere">{{ old('title', $announcement->title) ?: 'Your title' }}</p>
                        @foreach (['when_text' => 'calendar', 'where_text' => 'pin'] as $name => $icon)
                            <p @if (blank(old($name, $announcement->$name))) hidden @endif class="mt-3 flex gap-2 text-white/90"><x-admin.icon :name="$icon" class="mt-0.5" /> <span data-preview-text="{{ $name }}" class="min-w-0 wrap-anywhere">{{ old($name, $announcement->$name) }}</span></p>
                        @endforeach
                        <div @if (blank(old('body', $announcement->body))) hidden @endif class="mt-3"><p data-preview-text="body" class="line-clamp-6 wrap-anywhere whitespace-pre-line text-white/80">{{ old('body', $announcement->body) }}</p></div>
                    </div>
                    <div class="hidden px-6 pb-6 group-has-[select_option:not([value='']):checked]/picture:block group-has-[input[value=poster]:checked]/picture:pt-6"><span data-preview-text="button_label" data-preview-empty="Read more" class="inline-block rounded bg-white px-4 py-2 font-semibold text-[#0a192f]">{{ old('button_label', $announcement->button_label) ?: 'Read more' }}</span></div>
                </div>
            </aside>
        </div>
        <x-admin.save-bar :cancel="\App\Services\AdminList::url('announcements')" :label="$announcement->exists ? 'Save announcement' : 'Add announcement'" />
    </form>
@endsection
