@extends('admin.layouts.app')

@section('title', $editorTitle.': '.$section['title'])
@section('page-title', $editorTitle)

@php([$minor, $main] = collect($section['fields'])->partition(fn (array $field): bool => $field['minor'] ?? false))
@php($isEditing = $errors->hasAny(array_keys($section['fields'])))

@section('content')
    <x-admin.page-editor :editor="$editor" :current="$page.'.'.$sectionKey" :is-overview="$isOverview">
        <section class="panel max-w-3xl">
            <div class="flex items-start justify-between gap-4 border-b border-line px-5 py-4">
                <div>
                    <h2 class="text-base font-semibold">{{ $section['title'] }}</h2>
                    @isset($section['description'])
                        <p class="mt-1 text-muted">{{ $section['description'] }}</p>
                    @endisset
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    @if (session('section_saved'))
                        <p role="status" data-saved class="flex items-center gap-1.5 font-medium text-emerald-800"><x-admin.icon name="check" class="h-4 w-4" /> Saved</p>
                    @endif
                    <button type="button" data-edit aria-label="Edit {{ $section['title'] }}" @if ($isEditing) hidden @endif class="admin-btn min-h-10"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</button>
                </div>
            </div>

            <form action="{{ route('admin.pages.update', [$page, $sectionKey]) }}" method="POST" enctype="multipart/form-data" data-editable>
                @csrf
                @method('PUT')
                <fieldset aria-label="{{ $section['title'] }}" @disabled(! $isEditing) class="min-w-0 space-y-5 p-5">
                    <div data-field-grid class="grid gap-5 sm:grid-cols-2">
                        @foreach ($main->where('type', '!=', 'position') as $key => $field)
                            <div @class(['min-w-0', 'sm:col-span-2' => ! ($field['half'] ?? false)])>@include('admin.pages.field')</div>
                        @endforeach
                    </div>
                    @if ($minor->isNotEmpty())
                        <details class="group border-t border-line pt-3" @if ($errors->hasAny($minor->keys()->all())) open @endif>
                            <summary class="flex min-h-11 list-none items-center justify-between gap-3 font-medium">Buttons and labels <x-admin.icon name="chevron" class="h-4 w-4 text-muted transition-transform group-open:rotate-180" /></summary>
                            <div data-field-grid class="grid gap-5 pt-3 sm:grid-cols-2">
                                @foreach ($minor as $key => $field)
                                    @include('admin.pages.field')
                                @endforeach
                            </div>
                        </details>
                    @endif
                </fieldset>
                <div data-edit-actions @if (! $isEditing) hidden @endif class="sticky bottom-0 flex flex-wrap items-center justify-end gap-x-2 gap-y-3 rounded-b-lg border-t border-line bg-white px-5 py-3">
                    <p class="mr-auto text-muted max-sm:w-full">Clear a box to bring back its original text.</p>
                    <button type="button" data-preview-toggle aria-pressed="false" class="admin-btn min-h-10 aria-pressed:border-accent aria-pressed:text-accent">Preview</button>
                    <button type="button" data-edit-cancel class="admin-btn min-h-10">Cancel</button>
                    <button type="submit" class="admin-btn admin-btn-primary min-h-10">Save</button>
                </div>
            </form>
        </section>
        <x-slot:preview>@include('admin.pages.preview')</x-slot:preview>
    </x-admin.page-editor>
@endsection
