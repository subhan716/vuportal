@props(['name', 'label', 'photo' => null, 'original' => null, 'required' => false, 'limit' => 5])
{{-- The slot holds the previews: images marked data-photo-preview --}}

@php($error = $errors->first($name))
<div>
    <label for="{{ $name }}" class="admin-btn min-h-10 cursor-pointer has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
        <input id="{{ $name }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" data-photo-input aria-describedby="{{ $name }}-hint" @required($required) @if ($error) aria-invalid="true" @endif class="sr-only">
        {{ $label }}
    </label>
    @if ($original)
        <label class="ml-3 inline-flex min-h-10 items-center gap-2">
            <input type="checkbox" name="{{ $name }}_original" value="1" data-photo-original="{{ asset($original) }}" class="h-4 w-4 accent-accent"> Use the original photo
        </label>
    @endif
    <p id="{{ $name }}-hint" data-photo-hint aria-live="polite" class="mt-2 {{ $error ? 'text-red-700' : 'text-muted' }}">{{ $error ?: "JPG, PNG or WebP, up to {$limit} MB." }}</p>
</div>
