@props(['title', 'description' => null])

<section class="grid gap-x-10 gap-y-4 border-line py-8 not-last:border-b first:pt-0 lg:grid-cols-[16rem_minmax(0,1fr)]">
    <div>
        <h2 class="text-base font-semibold">{{ $title }}</h2>
        @if ($description)
            <p class="mt-1 text-muted">{{ $description }}</p>
        @endif
    </div>
    <div class="panel">{{ $slot }}</div>
</section>
