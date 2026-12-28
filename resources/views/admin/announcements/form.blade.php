@extends('admin.layouts.app')

@section('title', $announcement->exists ? 'Edit '.$announcement->title : 'Add announcement')
@section('page-title', $announcement->exists ? 'Edit announcement' : 'Add announcement')

@section('content')
    @php($isChecked = fn (string $name): bool => (bool) ($errors->any() ? old($name) : $announcement->$name))
    <div class="-mt-2 mb-2 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ \App\Services\AdminList::url('announcements') }}" class="inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All announcements</a>
        @if ($announcement->exists)
            <a href="{{ route('home', ['announcement' => $announcement->id]) }}" target="_blank" class="admin-btn min-h-10">Preview what is saved <x-admin.icon name="external" class="h-4 w-4" /></a>
        @endif
    </div>

    <form action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl">
        @csrf
        @if ($announcement->exists)
            @method('PUT')
        @endif

        <x-admin.form-section title="What is it about?" description="This sets the label, icon and colour that visitors see.">
            <fieldset class="grid gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">
                <legend class="sr-only">Kind of announcement</legend>
                @foreach (\App\Models\Announcement::KINDS as $kind => $look)
                    <label class="flex cursor-pointer items-center gap-3 rounded-md border border-line p-3 has-checked:border-accent has-checked:ring-1 has-checked:ring-accent has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
                        <input type="radio" name="kind" value="{{ $kind }}" @checked(old('kind', $announcement->kind) === $kind) class="sr-only">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-[#0a192f]" style="background: {{ $look['accent'] }}"><x-admin.icon :name="$look['icon']" /></span>
                        <span><span class="block font-medium">{{ $look['label'] }}</span><span class="block text-muted">{{ $look['example'] }}</span></span>
                    </label>
                @endforeach
            </fieldset>
        </x-admin.form-section>

        <x-admin.form-section title="Message" description="Keep it short. People read a popup in a few seconds.">
            <div class="space-y-5 p-5">
                <x-admin.field label="Title" name="title" :value="$announcement->title" required maxlength="120" placeholder="Campus closed for Eid" />
                <x-admin.field label="Text (optional)" name="body" type="textarea" :value="$announcement->body" rows="4" maxlength="600" hint="Start a new line for each paragraph." />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Date and time (optional)" name="when_text" :value="$announcement->when_text" maxlength="80" placeholder="Monday 11 January, 10:00 am" />
                    <x-admin.field label="Place (optional)" name="where_text" :value="$announcement->where_text" maxlength="80" placeholder="Railway Road Campus" />
                </div>
                <label class="flex min-h-10 items-center gap-2.5 font-medium">
                    <input type="checkbox" name="show_campuses" value="1" @checked($isChecked('show_campuses')) class="h-4 w-4 accent-accent"> Show the address and phone numbers of both campuses (not with a finished poster)
                </label>
            </div>
        </x-admin.form-section>

        <x-admin.form-section title="Picture" description="Choose the kind that matches your picture, and the popup is designed around it.">
            @php($style = old('image_style', $announcement->image_style))
            <div data-photo data-photo-limit="5" class="group/picture space-y-5 p-5">
                <fieldset class="grid gap-3 sm:grid-cols-2">
                    <legend class="mb-1.5 font-medium">What kind of picture is it?</legend>
                    @foreach (['photo' => ['A photo', 'Of the campus, students or an event. The website adds the logo, your title, the text and the campuses, so it looks like a poster.'], 'poster' => ['A finished poster', 'It already has its text on it. It fills the popup on its own, with only the button below it. On phones, a wide poster also gets the title and date below it. Upright posters look best.']] as $value => [$label, $detail])
                        <label class="flex cursor-pointer items-start gap-3 rounded-md border border-line p-4 has-checked:border-accent has-checked:ring-1 has-checked:ring-accent has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
                            <input type="radio" name="image_style" value="{{ $value }}" @checked($style === $value) class="mt-1 h-4 w-4 shrink-0 accent-accent">
                            <span><span class="block font-medium">{{ $label }}</span><span class="mt-0.5 block text-muted">{{ $detail }}</span></span>
                        </label>
                    @endforeach
                </fieldset>
                <x-admin.photo-field name="image" :label="$announcement->image_path ? 'Change picture' : 'Choose picture'" />
                <img data-photo-preview="image_focus" src="{{ $announcement->image_path ? asset($announcement->image_path) : '' }}" alt="The picture as it is cropped in the popup" @if (! $announcement->image_path) hidden @endif style="object-position: {{ (int) old('image_focus', $announcement->image_focus) }}% 50%"
                     class="max-h-96 rounded-md bg-canvas object-contain group-has-[input[value=photo]:checked]/picture:aspect-[36/26] group-has-[input[value=photo]:checked]/picture:w-full group-has-[input[value=photo]:checked]/picture:max-w-sm group-has-[input[value=photo]:checked]/picture:object-cover">
                <div class="max-w-sm group-has-[input[value=poster]:checked]/picture:hidden">
                    <x-admin.position-field name="image_focus" label="Part of the photo to keep in view" :value="$announcement->image_focus" />
                </div>
                @if ($announcement->image_path)
                    <label class="flex min-h-10 items-center gap-2.5 font-medium">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 accent-accent"> Remove the picture
                    </label>
                @endif
            </div>
        </x-admin.form-section>

        <x-admin.form-section title="On the website" description="The days visitors see it. Both days are included.">
            <div class="space-y-5 p-5">
                <div class="flex flex-wrap gap-5">
                    <x-admin.field label="First day" name="starts_on" type="date" :value="$announcement->starts_on?->format('Y-m-d')" required class="w-52" />
                    <x-admin.field label="Last day" name="ends_on" type="date" :value="$announcement->ends_on?->format('Y-m-d')" required class="w-52" />
                </div>
                <fieldset>
                    <legend class="mb-1.5 font-medium">Show it as</legend>
                    <label class="flex min-h-10 items-center gap-2.5">
                        <input type="checkbox" name="in_popup" value="1" @checked($isChecked('in_popup')) @error('in_popup') aria-invalid="true" aria-describedby="in_popup-error" @enderror class="h-4 w-4 accent-accent"> A popup when the homepage opens, then again after 5 minutes if they refresh or come back
                    </label>
                    <label class="flex min-h-10 items-center gap-2.5">
                        <input type="checkbox" name="in_bar" value="1" @checked($isChecked('in_bar')) class="h-4 w-4 accent-accent"> A coloured bar under the homepage slideshow
                    </label>
                    @error('in_popup')
                        <p id="in_popup-error" class="text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>
                <label class="flex min-h-10 items-center gap-2.5 font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked($isChecked('is_active')) class="h-4 w-4 accent-accent"> Show on the website
                </label>
            </div>
        </x-admin.form-section>

        <x-admin.form-section title="Button (optional)" description="Takes people to more information.">
            <div class="group/link space-y-5 p-5">
                <div>
                    <label for="link_page" class="mb-1.5 block font-medium">The button opens</label>
                    <select id="link_page" name="link_page" class="admin-input max-w-sm">
                        <option value="">No button</option>
                        @foreach (\App\Models\Announcement::LINK_PAGES as $page => ['label' => $label])
                            <option value="{{ $page }}" @selected(old('link_page', $announcement->link_page) === $page)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="hidden group-has-[option[value=other]:checked]/link:block">
                    <x-admin.field label="Web address" name="link_url" type="url" :value="$announcement->link_url" maxlength="255" placeholder="https://" />
                </div>
                <div class="group-has-[option[value='']:checked]/link:hidden">
                    <x-admin.field label="Text on the button" name="button_label" :value="$announcement->button_label" maxlength="40" placeholder="Read more" class="max-w-sm" />
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
                <a href="{{ \App\Services\AdminList::url('announcements') }}" class="admin-btn min-h-10">Cancel</a>
                <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $announcement->exists ? 'Save announcement' : 'Add announcement' }}</button>
            </div>
        </x-admin.form-section>
    </form>
@endsection
