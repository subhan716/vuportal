<ul class="space-y-0.5">
    @foreach ($links as $link)
        <li>
            <a href="{{ $link['url'] }}" class="side-link" @if ($link['active']) aria-current="page" @endif>
                <x-admin.icon :name="$link['icon']" /> {{ $link['label'] }}
                @if ($link['route'] === 'admin.inquiries.index')
                    <span data-inquiry-badge data-check-url="{{ route('admin.inquiries.check', ['after' => (int) \App\Models\ContactInquiry::max('id')]) }}" @if ($newInquiries === 0) hidden @endif class="ml-auto rounded-full bg-accent-fill px-2 text-xs leading-5 font-semibold text-white tabular-nums"><span data-count>{{ $newInquiries }}</span><span class="sr-only"> new</span></span>
                @endif
            </a>
        </li>
    @endforeach
</ul>
