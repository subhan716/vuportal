@props(['action', 'label', 'first' => false, 'last' => false])

<div class="flex shrink-0 flex-col">
    @foreach (['up' => [$first, 'rotate-180'], 'down' => [$last, '']] as $direction => [$isAtEnd, $turn])
        <form action="{{ $action }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="direction" value="{{ $direction }}">
            <button type="submit" aria-label="Move {{ $label }} {{ $direction }}" @disabled($isAtEnd) class="grid h-8 w-9 place-items-center rounded text-muted hover:bg-canvas hover:text-ink disabled:opacity-25"><x-admin.icon name="chevron" class="h-4 w-4 {{ $turn }}" /></button>
        </form>
    @endforeach
</div>
