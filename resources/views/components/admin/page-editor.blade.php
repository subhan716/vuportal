@props(['editor', 'current', 'isOverview' => false])
{{-- The sections of an editor beside the one being edited. Phones show either the list (overview) or the section. --}}

@php(['title' => $title, 'icon' => $icon] = \App\Services\AdminMenu::EDITORS[$editor])
@php($links = [
    ...($editor === 'home' ? ['slides' => ['title' => 'Slides', 'url' => route('admin.sliders.index')]] : []),
    ...\App\Services\AdminMenu::sections($editor, auth()->user()),
])
@php([$page, $section] = $current === 'slides' ? ['home', 'top'] : explode('.', $current))
<x-admin.banner :title="$title" :icon="$icon" tone="navy" data-editor-banner @class(['mb-5', 'max-lg:hidden' => ! $isOverview])>
    <p>Choose a part of the page, then change its text and photos.</p>
    <x-slot:actions>
        <a href="{{ route(...(array) (config("pages.{$page}.sections.{$section}.route") ?? config("pages.{$page}.route"))) }}" target="_blank" class="banner-btn">Open this page <x-admin.icon name="external" class="h-4 w-4" /></a>
    </x-slot:actions>
</x-admin.banner>
<div data-page-editor class="grid gap-x-5 lg:grid-cols-[14rem_minmax(0,1fr)]">
    <nav aria-label="{{ $title }} sections" @class(['lg:sticky lg:top-20 lg:self-start', 'max-lg:hidden' => ! $isOverview])>
        <ul class="dash-card max-lg:divide-y max-lg:divide-line lg:space-y-0.5 lg:p-2">
            @foreach ($links as $key => $link)
                <li>
                    <a href="{{ $link['url'] }}" @if ($key === $current) aria-current="page" @endif class="section-link">{{ $link['title'] }} <x-admin.icon name="chevron" class="h-4 w-4 -rotate-90 text-muted lg:hidden" /></a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div @class(['min-w-0', 'max-lg:hidden' => $isOverview])>
        <a href="{{ route('admin.pages.edit', $editor) }}" class="-mt-2 mb-2 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent lg:hidden"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All of {{ $title }}</a>
        {{ $slot }}
    </div>
    {{ $preview ?? '' }}
</div>
