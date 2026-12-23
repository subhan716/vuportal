@props(['user'])
{{-- Super admins are always on, so nobody can lock the whole panel --}}

@if ($user->role === 'super_admin')
    <span class="inline-flex min-h-7 items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 text-xs font-medium text-emerald-900"><span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-emerald-700"></span>On</span>
@else
    <x-admin.status-toggle :action="route('admin.users.status', $user)" :label="$user->name" :active="$user->is_active" :states="['On', 'Off']" :verbs="['Turn on', 'Turn off']"
                           :questions="['Turn this account on?', 'Turn this account off?']" :messages="[$user->name.' will be able to sign in again with the same password.', $user->name.' will be signed out and cannot sign in until you turn the account on again.']" />
@endif
