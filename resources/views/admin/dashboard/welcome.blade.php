@php($user = auth()->user())
<section class="relative isolate overflow-hidden rounded-lg bg-[#0f1d31] text-white lg:col-span-12">
    <div aria-hidden="true" class="absolute inset-y-0 right-0 -z-10 w-3/5 max-md:hidden">
        <x-photo path="images/events/orientation-fall-2017-33/04.jpg" alt="" :widths="[960]" sizes="45rem" eager class="h-full w-full object-cover object-[45%_40%]" />
        <span class="absolute inset-0 bg-linear-to-r from-[#0f1d31] via-[#0f1d31]/80 to-[#0f1d31]/35"></span>
    </div>
    <div class="px-5 py-6 sm:px-7 sm:py-8">
        <p class="text-[#b4c0d1]">{{ $now->format('l, j F Y') }}</p>
        <h2 class="mt-1 text-2xl font-semibold tracking-tight">{{ $now->hour < 12 ? 'Good morning' : ($now->hour < 17 ? 'Good afternoon' : 'Good evening') }}, {{ $user->name }}</h2>
        <div class="mt-5 flex flex-wrap gap-2">
            @if ($user->hasRole('content_manager'))
                @foreach (['Add announcement' => ['megaphone', 'admin.announcements.create'], 'Add event' => ['camera', 'admin.events.create'], 'Add date' => ['calendar', 'admin.important-dates.create']] as $label => [$icon, $route])
                    <a href="{{ route($route) }}" class="inline-flex min-h-10 items-center gap-2 rounded-md px-3.5 font-medium focus-visible:outline-white {{ $loop->first ? 'bg-white text-ink hover:bg-accent-soft' : 'border border-white/35 bg-[#0f1d31]/50 hover:bg-white/15' }}"><x-admin.icon :name="$icon" class="h-4 w-4" /> {{ $label }}</a>
                @endforeach
            @else
                <a href="{{ route('admin.inquiries.index') }}" class="inline-flex min-h-10 items-center gap-2 rounded-md bg-white px-3.5 font-medium text-ink hover:bg-accent-soft focus-visible:outline-white"><x-admin.icon name="inbox" class="h-4 w-4" /> Open inquiries</a>
            @endif
        </div>
    </div>
</section>
