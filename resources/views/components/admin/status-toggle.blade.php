@props([
    'action', 'label', 'active',
    'states' => ['Shown', 'Hidden'],
    'verbs' => ['Show', 'Hide'],
    'questions' => ['Show this on the website?', 'Hide this from the website?'],
    'messages' => ["Visitors will be able to see “{$label}” straight away.", "Visitors will no longer see “{$label}”. Nothing is deleted, and you can show it again at any time."],
])
{{-- The state as a button that switches it after a confirmation. Each pair is for on, then off. --}}

@php($next = $active ? 1 : 0)
<form action="{{ $action }}" method="POST" data-confirm-safe data-confirm-title="{{ $questions[$next] }}" data-confirm-action="{{ $verbs[$next] }}" data-confirm="{{ $messages[$next] }}">
    @csrf
    @method('PATCH')
    <input type="hidden" name="is_active" value="{{ $active ? 0 : 1 }}">
    <button type="submit" aria-label="{{ $label }}: {{ Str::lower($states[1 - $next]) }}. {{ $verbs[$next] }}" title="Click to {{ Str::lower($verbs[$next]) }}"
            class="inline-flex min-h-7 items-center gap-1.5 rounded-full px-2.5 text-xs font-medium hover:ring-1 {{ $active ? 'bg-emerald-100 text-emerald-900 hover:ring-emerald-700' : 'bg-amber-100 text-amber-900 hover:ring-amber-700' }}">
        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $active ? 'bg-emerald-700' : 'bg-amber-700' }}"></span>{{ $states[$active ? 0 : 1] }}
    </button>
</form>
