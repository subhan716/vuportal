@props(['status'])

@php($color = ['new' => 'bg-accent-soft text-accent', 'in_progress' => 'bg-amber-100 text-amber-900', 'resolved' => 'bg-emerald-100 text-emerald-900'][$status] ?? 'bg-canvas text-muted')
<span {{ $attributes->class("inline-block shrink-0 rounded-full px-2.5 text-xs leading-6 font-medium whitespace-nowrap {$color}") }}>{{ \App\Models\ContactInquiry::STATUSES[$status] ?? $status }}</span>
