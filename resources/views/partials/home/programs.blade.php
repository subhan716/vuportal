<section id="programs" class="on-ink bg-ink text-white">
    <div class="shell section-space">
        <div data-reveal="up" class="grid gap-6 lg:grid-cols-12 lg:items-end">
            <h2 class="heading-section lg:col-span-7">{{ $content->text('programs_title') }}</h2>
            <p class="lede text-mist lg:col-span-4 lg:col-start-9">{{ App\Services\Highlight::first($content->text('programs_text')) }}</p>
        </div>

        <ul data-explorer class="relative mt-12 border-t border-white/20 lg:mt-20 lg:min-h-[640px]">
            @foreach ($faculties as $faculty)
                <li id="faculty-{{ $faculty['slug'] }}" class="border-b border-white/20 lg:w-[48%]">
                    <h3>
                        <button type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="panel-{{ $faculty['slug'] }}"
                                class="explorer-button flex min-h-20 w-full cursor-pointer items-center justify-between gap-4 text-left font-display text-[clamp(1.5rem,1.1rem+1.7vw,2.5rem)] leading-tight font-medium tracking-[-0.03em] lg:min-h-[7.9rem]">
                            {{ $faculty['name'] }}
                            <span class="plus relative h-4 w-4 shrink-0 before:absolute before:inset-x-0 before:top-1/2 before:h-px before:bg-current after:absolute after:inset-y-0 after:left-1/2 after:w-px after:bg-current lg:hidden" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div id="panel-{{ $faculty['slug'] }}" data-open="{{ $loop->first ? 'true' : 'false' }}" class="explorer-panel">
                        <div class="flex min-h-0 flex-col overflow-hidden">
                            <div class="group relative aspect-[3/2] shrink-0 overflow-hidden lg:aspect-auto lg:min-h-0 lg:flex-1">
                                <x-photo :path="$faculty->photo_path" :alt="$faculty->photo_alt ?? ''" :style="'object-position: '.$faculty->photo_focus.'% 50%'" :widths="[640, 1000, 1429]" sizes="(min-width: 1024px) 640px, 100vw" class="zoom absolute inset-0 h-full w-full object-cover" />
                            </div>
                            <dl class="grid gap-5 pt-6 pb-8 text-base sm:grid-cols-2 lg:pb-0">
                                <div>
                                    <dt class="text-[15px] text-gold">{{ $content->text('programs_subjects_label') }}</dt>
                                    <dd class="mt-1 leading-relaxed">{{ implode(', ', $faculty['subjects']) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[15px] text-gold">{{ $content->text('programs_offered_label') }}</dt>
                                    <dd class="mt-1 leading-relaxed">{{ implode(', ', $faculty['levels']) }}</dd>
                                </div>
                                @if ($faculty->poster_path)
                                <div class="sm:col-span-2"><a href="{{ asset($faculty->poster_path) }}" target="_blank" class="text-link">{{ $content->text('programs_poster_link', [':faculty' => $faculty['name']]) }}</a></div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-20 grid gap-8 lg:mt-28 lg:grid-cols-12 lg:gap-x-10">
            <div data-reveal="up" class="lg:col-span-4">
                <h3 class="font-display text-[clamp(1.625rem,1.3rem+1.2vw,2.25rem)] leading-tight font-medium tracking-[-0.03em]">{{ $content->text('programs_levels_title') }}</h3>
                <dl class="mt-6 space-y-4 text-base">
                    @foreach ($admissions->pairs('routes') as $route => $description)
                        <div>
                            <dt class="font-medium">{{ $route }}</dt>
                            <dd class="text-mist">{{ $description }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
            <div data-reveal="up" class="border-t border-white/20 lg:col-span-7 lg:col-start-6">
                @foreach ($degreeLevels as $level)
                    <details class="group border-b border-white/20" name="program-levels">
                        <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-4 text-lg font-medium transition-colors hover:text-gold">
                            {{ $level['name'] }}
                            <span class="flex items-center gap-4 text-[15px] font-normal text-mist">{{ $content->text('programs_count', [':count' => count($level['programs'])]) }}
                                <svg class="h-3 w-3 transition-transform duration-300 group-open:rotate-180" viewBox="0 0 10 10" fill="none" stroke="currentColor" aria-hidden="true"><path d="M1 3l4 4 4-4"/></svg>
                            </span>
                        </summary>
                        <ul class="gap-x-10 pb-4 text-base text-slate-200 sm:columns-2">
                            @foreach ($level->programLinks() as $program)
                                <li class="break-inside-avoid py-1.5">@if ($program['url'])<a href="{{ $program['url'] }}" target="_blank" rel="noopener" class="underline underline-offset-4 transition-colors hover:text-gold">{{ $program['name'] }}</a>@else{{ $program['name'] }}@endif</li>
                            @endforeach
                        </ul>
                        @if ($level['url'])
                            <p class="pb-6 text-base"><a href="{{ $level['url'] }}" target="_blank" rel="noopener" class="text-link">{{ $content->text('programs_level_link') }}</a></p>
                        @endif
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
