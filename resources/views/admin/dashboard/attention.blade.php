<section class="panel" aria-labelledby="attention-heading">
    <h2 id="attention-heading" class="border-b border-line px-4 py-3 font-semibold">Needs attention</h2>
    @forelse ($attention as $task)
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 border-line px-4 py-3 not-last:border-b">
            <x-admin.icon name="alert" class="text-amber-600" />
            <p class="min-w-0 flex-1 basis-52">{{ $task['text'] }}</p>
            <a href="{{ $task['url'] }}" class="admin-btn">{{ $task['action'] }}</a>
        </div>
    @empty
        <p class="flex items-center gap-2 px-4 py-5 text-muted"><x-admin.icon name="check" class="text-emerald-600" /> Nothing needs your attention.</p>
    @endforelse
</section>
