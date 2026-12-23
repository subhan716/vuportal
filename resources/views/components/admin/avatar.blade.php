@props(['user' => null])
{{-- An admin's photo, or the first letter of their name --}}

@if ($user?->avatar_path)
    <img src="{{ asset($user->avatar_path) }}" alt="" {{ $attributes->class('h-9 w-9 shrink-0 rounded-full object-cover') }}>
@else
    <span aria-hidden="true" {{ $attributes->class('flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent-soft font-semibold text-accent') }}>{{ $user ? Str::upper(Str::substr($user->name, 0, 1)) : '–' }}</span>
@endif
