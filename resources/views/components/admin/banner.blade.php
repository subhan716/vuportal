@props(['title', 'icon', 'tone', 'photo' => null, 'photoStyle' => null, 'preview' => null])
{{-- The colored top of an admin page. "tone" is one of the tone-* colors, "photo" fills the right side, and "preview" is
     the form field the title follows while it is typed. The slot holds the line below, and "actions" the buttons. --}}

<section {{ $attributes->class("tone-{$tone} banner") }}>
    @if ($photo)
        <div aria-hidden="true" class="banner-photo"><x-photo :path="$photo" alt="" :widths="[960]" sizes="50rem" eager :style="$photoStyle" class="h-full w-full object-cover" /></div>
    @else
        <x-admin.icon :name="$icon" class="absolute -right-4 -bottom-10 h-48! w-48! text-white/10" />
    @endif
    <div class="relative flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
        <div class="min-w-0 max-w-2xl">
            <h2 @if ($preview) data-preview-text="{{ $preview }}" data-preview-empty="{{ $title }}" @endif class="text-2xl font-bold tracking-tight wrap-anywhere sm:text-3xl">{{ $title }}</h2>
            <div class="mt-2 flex flex-wrap items-center gap-2 text-white/90">{{ $slot }}</div>
        </div>
        @isset($actions)
            <div class="flex flex-wrap gap-2">{{ $actions }}</div>
        @endisset
    </div>
</section>
