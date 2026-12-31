@php($user = auth()->user())
<div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4 md:col-span-12">
    <div>
        <h2 class="text-2xl font-bold tracking-tight">{{ $now->hour < 12 ? 'Good morning' : ($now->hour < 17 ? 'Good afternoon' : 'Good evening') }}, {{ $user->name }}</h2>
        <p class="text-muted">{{ $now->format('l, j F Y') }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @if ($user->hasRole('content_manager'))
            @foreach (['Announcement' => ['megaphone', 'admin.announcements.create'], 'Event' => ['camera', 'admin.events.create'], 'Date' => ['calendar', 'admin.important-dates.create']] as $label => [$icon, $route])
                <a href="{{ route($route) }}" class="dash-card inline-flex min-h-10 items-center gap-2 px-4 font-medium max-sm:gap-1 max-sm:px-3 transition-colors hover:text-accent"><x-admin.icon name="plus" class="h-4 w-4 text-accent" /> <span class="sr-only">Add</span> {{ $label }}</a>
            @endforeach
        @else
            <a href="{{ route('admin.inquiries.index') }}" class="dash-card inline-flex min-h-10 items-center gap-2 px-4 font-medium max-sm:gap-1 max-sm:px-3 transition-colors hover:text-accent"><x-admin.icon name="inbox" class="h-4 w-4 text-accent" /> Open inquiries</a>
        @endif
    </div>
</div>
