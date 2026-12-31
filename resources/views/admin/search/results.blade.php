@php($number = 0)
@if ($isClose && $groups !== [])
    <p class="px-3 pt-2 pb-1 wrap-anywhere text-muted">Nothing matches “{{ $search }}”. These are the closest.</p>
@elseif ($corrected)
    <p class="px-3 pt-2 pb-1 wrap-anywhere text-muted">Results for <strong class="font-semibold text-ink">{{ $corrected }}</strong></p>
@endif
@forelse ($groups as $heading => $items)
    <div role="group" aria-labelledby="quick-group-{{ $loop->index }}" class="not-first:mt-2">
        <p id="quick-group-{{ $loop->index }}" class="px-3 pt-2 pb-1 text-xs font-medium text-muted">{{ $heading }}</p>
        @foreach ($items as $item)
            <a href="{{ $item['url'] }}" role="option" id="quick-option-{{ $number++ }}" aria-selected="false" tabindex="-1" class="quick-option">
                <x-admin.icon :name="$item['icon']" class="text-muted" />
                <span class="min-w-0 flex-1">
                    <span data-title class="block truncate">@foreach (App\Services\SiteSearch::highlight($item['title'], $item['marks']) as [$part, $isMatch])<span @class(['font-semibold' => $isMatch])>{{ $part }}</span>@endforeach</span>
                    @if ($item['detail'])
                        <span class="block truncate text-muted">{{ $item['detail'] }}</span>
                    @endif
                </span>
                @if ($item['isHidden'])
                    <span class="shrink-0 rounded-full bg-canvas px-2 text-xs leading-5 text-muted">Hidden</span>
                @endif
            </a>
        @endforeach
    </div>
@empty
    <p class="px-3 py-8 text-center wrap-anywhere text-muted">Nothing matches “{{ $search }}”.</p>
@endforelse
