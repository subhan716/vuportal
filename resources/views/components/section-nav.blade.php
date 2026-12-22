@props(['group', 'current' => null])

@php($section = collect(app(\App\Services\PortalLayout::class)->navigation())->firstWhere('id', $group))
<nav aria-label="{{ $section['label'] }} pages" class="border-b border-rule bg-white">
    <ul data-section-tabs class="shell no-scrollbar flex gap-x-8 overflow-x-auto">
        @foreach ($section['columns'][0]['links'] as $link)
            <li class="shrink-0">
                <a href="{{ $link['url'] }}" @if ($link['url'] === ($current ?? url()->current())) aria-current="page" @endif class="section-tab flex min-h-14 items-center text-base font-medium text-prose">{{ $link['label'] }}</a>
            </li>
        @endforeach
    </ul>
</nav>
