<aside class="w-full lg:w-[24%] bg-white">
    <h3 class="text-black text-xl font-semibold mb-3" style="font-family: Calibri, sans-serif;">Important Dates</h3>

    <div class="cci-ticker-wrap h-[170px] overflow-hidden border border-gray-100 rounded p-2 bg-white">
        <div class="cci-ticker-track space-y-3 uppercase text-[14px]" style="font-family: Calibri, sans-serif; color: blue;">
            @foreach ([1, 2] as $loopPass)
                @foreach ($importantDates as $item)
                    <p class="leading-snug">
                        @if ($item->url)
                            <a href="{{ $item->url }}" target="_blank" rel="noopener" class="text-blue-700 hover:text-black font-semibold">
                                {{ $item->title }}
                            </a>
                        @else
                            @if ($item->date_label)
                                <strong class="block text-blue-800">{{ $item->date_label }}</strong>
                            @endif
                            <span>{{ $item->title }}</span>
                        @endif
                    </p>
                @endforeach
            @endforeach
        </div>
    </div>

    <div class="mt-4 rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
        <iframe
            src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fpskt01&tabs=&width=340&height=130&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=false"
            class="w-full h-[130px] border-0 overflow-hidden"
            scrolling="no"
            frameborder="0"
            allowfullscreen="true"
            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
            title="VU Sialkot Facebook Page">
        </iframe>
    </div>

    <div class="mt-4">
        <a href="{{ route('about.page', 'harassment-policy') }}" class="text-sm font-bold text-[#333] hover:text-[#009ae1] uppercase">
            HEC POLICY ON PROTECTION AGAINST SEXUAL HARASSMENT
        </a>
    </div>
</aside>
