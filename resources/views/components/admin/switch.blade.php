@props(['name', 'label', 'on', 'off', 'checked' => false])
{{-- An on/off switch that is saved with its form. "on" and "off" say what each state means. --}}

<label class="group flex cursor-pointer items-center justify-between gap-4">
    <span>
        <span class="block font-medium">{{ $label }}</span>
        <span class="hidden text-muted group-has-checked:block">{{ $on }}</span>
        <span class="text-muted group-has-checked:hidden">{{ $off }}</span>
    </span>
    <span class="relative inline-flex shrink-0">
        <input type="checkbox" role="switch" name="{{ $name }}" value="1" @checked($checked) class="peer h-6 w-11 cursor-pointer appearance-none rounded-full bg-[#7b8494] transition-colors checked:bg-emerald-700">
        <span aria-hidden="true" class="pointer-events-none absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></span>
    </span>
</label>
