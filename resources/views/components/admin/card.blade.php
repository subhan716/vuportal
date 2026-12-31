@props(['title', 'icon', 'tone', 'description' => null])
{{-- One part of a form, with a colored icon. "actions" holds what is on the right of the title. --}}

<section {{ $attributes->class('dash-card p-5 sm:p-6') }}>
    <div class="mb-5 flex flex-wrap items-center gap-x-3 gap-y-2">
        <span class="tone-{{ $tone }} tone-chip grid h-10 w-10 shrink-0 place-items-center rounded-xl"><x-admin.icon :name="$icon" /></span>
        <div class="min-w-0 flex-1">
            <h2 class="text-base font-semibold">{{ $title }}</h2>
            @if ($description)
                <p class="text-muted">{{ $description }}</p>
            @endif
        </div>
        {{ $actions ?? '' }}
    </div>
    {{ $slot }}
</section>
