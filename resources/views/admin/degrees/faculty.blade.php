@extends('admin.layouts.app')

@section('title', $faculty->exists ? 'Edit '.$faculty->name : 'Add faculty')
@section('page-title', $faculty->exists ? 'Edit faculty' : 'Add faculty')

@section('content')
    <a href="{{ route('admin.degree-faculties.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Degree programs</a>

    <x-admin.banner :title="$faculty->name ?? 'New faculty'" icon="graduation" tone="navy" :photo="$faculty->photo_path" :photo-style="'object-position: '.$faculty->photo_focus.'% 50%'" preview="name">
        @if ($faculty->exists)
            <span class="banner-pill"><span aria-hidden="true" class="h-2 w-2 rounded-full {{ $faculty->is_active ? 'bg-emerald-400' : 'bg-amber-400' }}"></span> {{ $faculty->is_active ? 'Shown on the website' : 'Hidden' }}</span>
            <span class="banner-pill">{{ count($faculty->subjects) }} {{ Str::plural('subject', count($faculty->subjects)) }}</span>
        @else
            A group of subjects, shown with its photo on the homepage.
        @endif
    </x-admin.banner>

    <form action="{{ $faculty->exists ? route('admin.degree-faculties.update', $faculty) : route('admin.degree-faculties.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved data-live-preview class="mt-5">
        @csrf
        @if ($faculty->exists)
            @method('PUT')
        @endif
        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_24rem]">
            <div class="min-w-0 space-y-5">
                <x-admin.card title="Details" icon="edit" tone="blue">
                    <div class="space-y-5">
                        <x-admin.field label="Name" name="name" :value="$faculty->name" required maxlength="100" />
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-admin.field label="Subjects" name="subjects" type="textarea" :value="implode(PHP_EOL, $faculty->subjects)" required rows="5" maxlength="2000" class="min-h-36" hint="One subject per line." />
                            <x-admin.field label="Degree levels" name="levels" type="textarea" :value="implode(PHP_EOL, $faculty->levels)" required rows="5" maxlength="1000" class="min-h-36" hint="One level per line, for example BS." />
                        </div>
                        <div class="rounded-xl bg-canvas p-4">
                            <x-admin.switch name="is_active" label="Show on the website" on="Visitors can see this faculty." off="Only admins can see this faculty." :checked="$errors->any() ? old('is_active') : $faculty->is_active" />
                        </div>
                    </div>
                </x-admin.card>
                <x-admin.card title="Poster (optional)" icon="file" tone="gold" description="Shown on the Admissions page.">
                    <div data-photo data-photo-limit="5" class="flex flex-wrap items-center gap-5">
                        <img data-photo-preview src="{{ $faculty->poster_path ? asset($faculty->poster_path) : '' }}" alt="Faculty poster" @if (! $faculty->poster_path) hidden @endif class="max-h-40 rounded-xl border border-line bg-canvas">
                        <div class="space-y-2">
                            <x-admin.photo-field name="poster" :label="$faculty->poster_path ? 'Change poster' : 'Choose poster'" />
                        @if ($faculty->poster_path)
                            <label class="flex min-h-10 items-center gap-2.5">
                                <input type="checkbox" name="remove_poster" value="1" @checked(old('remove_poster')) class="h-4 w-4 accent-accent"> Remove this poster from the website
                            </label>
                        @endif
                        </div>
                    </div>
                </x-admin.card>
            </div>
            <x-admin.card title="Photo" icon="image" tone="teal" description="Shown on the homepage.">
                <div data-photo data-photo-limit="5" class="space-y-4">
                    <img data-photo-preview="photo_focus" src="{{ $faculty->photo_path ? asset($faculty->photo_path) : '' }}" alt="Faculty photo" @if (! $faculty->photo_path) hidden @endif style="object-position: {{ (int) old('photo_focus', $faculty->photo_focus) }}% 50%" class="aspect-[3/2] w-full rounded-xl bg-canvas object-cover">
                    <x-admin.photo-field name="photo" :label="$faculty->exists ? 'Change photo' : 'Choose photo'" :required="! $faculty->exists" />
                    <x-admin.position-field name="photo_focus" label="Part of the photo to keep in view" :value="$faculty->photo_focus" />
                    <x-admin.field label="Photo description" name="photo_alt" :value="$faculty->photo_alt" maxlength="200" hint="Read aloud to visitors who cannot see the photo." />
                </div>
            </x-admin.card>
        </div>
        <x-admin.save-bar :cancel="route('admin.degree-faculties.index')" :label="$faculty->exists ? 'Save faculty' : 'Add faculty'" />
    </form>
@endsection
