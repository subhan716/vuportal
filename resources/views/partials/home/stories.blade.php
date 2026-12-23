<section id="stories" class="bg-white">
    <div class="shell section-space">
        <h2 data-reveal="up" class="heading-section text-ink">{{ $content->text('stories_title') }}</h2>

        <div class="mt-12 space-y-16 lg:mt-20 lg:space-y-28">
            @foreach ($stories as $story)
                <article class="group relative grid items-center gap-8 lg:grid-cols-12 lg:gap-x-10">
                    <div data-reveal="image" @class(['lg:col-span-5' => $loop->odd, 'lg:order-2 lg:col-span-4 lg:col-start-8' => $loop->even])>
                        <div class="reveal-frame overflow-hidden">
                            <x-photo :path="$story->largePhoto()" :alt="'Portrait of '.$story->name" :widths="[640, 1000]" sizes="(min-width: 1024px) 800px, 150vw"
                                     class="zoom aspect-[4/5] w-full object-cover" :style="'object-position: '.$story->feature_focus.'% 30%'" />
                        </div>
                    </div>
                    <div data-reveal="up" @class(['lg:col-span-6 lg:col-start-7' => $loop->odd, 'lg:order-1 lg:col-span-6' => $loop->even])>
                        <h3 class="font-display text-[clamp(1.875rem,1.4rem+2vw,3rem)] leading-[1.05] font-medium tracking-[-0.035em] text-ink">
                            <a href="{{ $story->link() }}" class="after:absolute after:inset-0">{{ $story->name }}</a>
                        </h3>
                        <p class="lede mt-6 max-w-[56ch] text-prose">{{ $story->excerpt() }}</p>
                        <p class="mt-7 text-base text-vu"><span class="text-link">{{ $content->text('stories_link') }}</span></p>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($graduates->isNotEmpty())
            <div class="mt-20 border-t border-rule pt-10 lg:mt-28">
                <h3 class="font-display text-2xl font-medium tracking-[-0.02em] text-ink">{{ $content->text('graduates_title') }}</h3>
                <ul data-reveal="up" class="mt-8 grid grid-cols-3 gap-x-4 gap-y-7 sm:grid-cols-5 sm:gap-x-6 lg:grid-cols-7">
                    @foreach ($graduates as $graduate)
                        <li>
                            <a @if ($graduate->link()) href="{{ url($graduate->link()) }}" @endif class="group block text-base leading-snug font-medium text-ink transition-colors hover:text-vu">
                                <span class="mb-3 block overflow-hidden"><x-photo :path="$graduate->image_path" alt="" :widths="[360]" sizes="180px" class="zoom aspect-square w-full object-cover" :style="'object-position: '.$graduate->image_focus.'% 0%'" /></span>
                                {{ $graduate->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
