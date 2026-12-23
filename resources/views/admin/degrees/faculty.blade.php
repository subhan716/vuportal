@extends('admin.layouts.app')

@section('title', $faculty->exists ? 'Edit '.$faculty->name : 'Add faculty')
@section('page-title', $faculty->exists ? 'Edit faculty' : 'Add faculty')

@section('content')
    <a href="{{ route('admin.degree-faculties.index') }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> Degree programs</a>

    <form action="{{ $faculty->exists ? route('admin.degree-faculties.update', $faculty) : route('admin.degree-faculties.store') }}" method="POST" enctype="multipart/form-data" data-warn-unsaved class="panel max-w-5xl">
        @csrf
        @if ($faculty->exists)
            @method('PUT')
        @endif
        <div class="grid gap-x-8 gap-y-6 p-5 lg:grid-cols-2">
            <div class="space-y-5">
                <x-admin.field label="Name" name="name" :value="$faculty->name" required maxlength="100" />
                <x-admin.field label="Subjects" name="subjects" type="textarea" :value="implode(PHP_EOL, $faculty->subjects)" required rows="5" maxlength="2000" hint="One subject per line." />
                <x-admin.field label="Degree levels" name="levels" type="textarea" :value="implode(PHP_EOL, $faculty->levels)" required rows="5" maxlength="1000" hint="One level per line, for example BS." />
                <label class="flex min-h-10 items-center gap-2.5 font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $faculty->is_active) class="h-4 w-4 accent-accent"> Show on the website
                </label>
            </div>
            <div class="space-y-6">
                <div data-photo data-photo-limit="5" class="space-y-4">
                    <h2 class="font-medium">Photo</h2>
                    <img data-photo-preview="photo_focus" src="{{ $faculty->photo_path ? asset($faculty->photo_path) : '' }}" alt="Faculty photo" @if (! $faculty->photo_path) hidden @endif style="object-position: {{ (int) old('photo_focus', $faculty->photo_focus) }}% 50%" class="aspect-[3/2] w-full max-w-72 rounded-md bg-canvas object-cover">
                    <x-admin.photo-field name="photo" :label="$faculty->exists ? 'Change photo' : 'Choose photo'" :required="! $faculty->exists" />
                    <x-admin.position-field name="photo_focus" label="Part of the photo to keep in view" :value="$faculty->photo_focus" />
                    <x-admin.field label="Photo description" name="photo_alt" :value="$faculty->photo_alt" maxlength="200" hint="Read aloud to visitors who cannot see the photo." />
                </div>
                <div data-photo data-photo-limit="5" class="space-y-4 border-t border-line pt-5">
                    <h2 class="font-medium">Poster (optional)</h2>
                    <img data-photo-preview src="{{ $faculty->poster_path ? asset($faculty->poster_path) : '' }}" alt="Faculty poster" @if (! $faculty->poster_path) hidden @endif class="max-h-56 rounded-md border border-line bg-canvas">
                    <x-admin.photo-field name="poster" :label="$faculty->poster_path ? 'Change poster' : 'Choose poster'" />
                    @if ($faculty->poster_path)
                        <label class="flex min-h-10 items-center gap-2.5">
                            <input type="checkbox" name="remove_poster" value="1" @checked(old('remove_poster')) class="h-4 w-4 accent-accent"> Remove this poster from the website
                        </label>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-2 border-t border-line px-5 py-3">
            <a href="{{ route('admin.degree-faculties.index') }}" class="admin-btn min-h-10">Cancel</a>
            <button type="submit" class="admin-btn admin-btn-primary min-h-10">{{ $faculty->exists ? 'Save faculty' : 'Add faculty' }}</button>
        </div>
    </form>
@endsection
