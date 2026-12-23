@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default'])
{{-- type "textarea" gives a multi-line box --}}

@php($error = $errors->getBag($bag)->first($name))
@php($describedBy = trim(($hint ? "{$name}-hint " : '').($error ? "{$name}-error" : '')))
<div>
    <label for="{{ $name }}" class="mb-1.5 block font-medium">{{ $label }}</label>
    <div class="relative">
        @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($error) aria-invalid="true" @endif
                      {{ $attributes->merge(['rows' => 3])->class('admin-input') }}>{{ old($name, $value) }}</textarea>
        @else
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($error) aria-invalid="true" @endif
               {{ $attributes->class(['admin-input', 'pr-16' => $type === 'password']) }}>
        @endif
        @if ($type === 'password')
            <button type="button" data-password-toggle aria-controls="{{ $name }}" aria-pressed="false" aria-label="Show {{ Str::lower($label) }}" class="absolute inset-y-0 right-0 min-w-14 rounded-r-md px-3 font-medium text-accent">Show</button>
        @endif
    </div>
    @if ($error)
        <p id="{{ $name }}-error" class="mt-1.5 text-red-700">{{ $error }}</p>
    @endif
    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1.5 text-muted">{{ $hint }}</p>
    @endif
</div>
