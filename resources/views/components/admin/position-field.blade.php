@props(['name', 'label', 'value' => 50])

<div>
    <label for="{{ $name }}" class="mb-1 block font-medium">{{ $label }}</label>
    <input id="{{ $name }}" type="range" name="{{ $name }}" min="0" max="100" value="{{ old($name, $value) }}" data-photo-position class="h-8 w-full cursor-pointer accent-accent">
    <div class="flex justify-between text-xs text-muted" aria-hidden="true"><span>Left</span><span>Right</span></div>
    @error($name)
        <p class="mt-1.5 text-red-700">{{ $message }}</p>
    @enderror
</div>
