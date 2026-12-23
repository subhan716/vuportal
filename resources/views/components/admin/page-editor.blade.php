@props(['page', 'current', 'isOverview' => false])
{{-- The sections of a public page beside the one being edited. Phones show either the list (overview) or the section. --}}

@php($definition = config("pages.{$page}"))
@php($links = [
    ...($page === 'home' ? ['slides' => ['Slides', route('admin.sliders.index')]] : []),
    ...collect($definition['sections'])->map(fn (array $section, string $key): array => [$section['title'], route('admin.pages.edit', [$page, $key])]),
])
<div class="grid gap-x-8 lg:grid-cols-[13rem_minmax(0,1fr)]">
    <nav aria-label="{{ $definition['title'] }} sections" @class(['lg:sticky lg:top-20 lg:self-start', 'max-lg:hidden' => ! $isOverview])>
        <ul class="max-lg:panel max-lg:divide-y max-lg:divide-line lg:space-y-0.5">
            @foreach ($links as $key => [$label, $url])
                <li>
                    <a href="{{ $url }}" @if ($key === $current) aria-current="page" @endif class="section-link">{{ $label }} <x-admin.icon name="chevron" class="h-4 w-4 -rotate-90 text-muted lg:hidden" /></a>
                </li>
            @endforeach
        </ul>
        <a href="{{ route(...(array) ($definition['sections'][$current]['route'] ?? $definition['route'])) }}" target="_blank" class="admin-btn mt-4 min-h-10 max-lg:w-full">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
    </nav>

    <div @class(['min-w-0', 'max-lg:hidden' => $isOverview])>
        <a href="{{ route('admin.pages.edit', $page) }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent lg:hidden"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All {{ Str::lower($definition['title']) }} sections</a>
        {{ $slot }}
    </div>
</div>
