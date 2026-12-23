@extends('admin.layouts.app')
@section('title', 'Site Settings')
@section('page-title', 'Site Settings')

@section('content')
@if ($errors->any())
    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs max-w-3xl">
        {{ $errors->first() }}
    </div>
@endif

<div class="max-w-3xl">
    {{-- Settings Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 mb-5" id="settings-tabs">
        @foreach ($settings as $group => $items)
            <button type="button"
                    data-tab="{{ $group }}"
                    class="settings-tab-btn px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer {{ $loop->first ? 'bg-[#003366] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#0066cc] hover:text-[#0066cc]' }}">
                {{ $group }}
            </button>
        @endforeach
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
        @csrf
        @foreach ($settings as $group => $items)
            <div data-panel="{{ $group }}"
                 class="settings-tab-panel bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 {{ $loop->first ? '' : 'hidden' }}">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#003366] border-b border-slate-100 pb-2">{{ $group }} Settings</h2>
                <div class="{{ $group === 'stats' ? 'grid grid-cols-1 sm:grid-cols-2 gap-4' : 'space-y-4' }}">
                    @foreach ($items as $s)
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ $s->label }}</label>
                            @if ($s->type === 'textarea')
                                <textarea name="settings[{{ $s->key }}]" rows="{{ min(16, max(4, 2 + (int) ceil(mb_strlen((string) $s->value) / 80) + substr_count((string) $s->value, "\n"))) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">{{ old("settings.{$s->key}", $s->value) }}</textarea>
                            @elseif ($s->type === 'number')
                                <input type="number" name="settings[{{ $s->key }}]" value="{{ old("settings.{$s->key}", $s->value) }}"
                                       min="0" required
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                            @else
                                <input type="{{ str_contains($s->key, 'email') ? 'email' : 'text' }}" name="settings[{{ $s->key }}]" value="{{ old("settings.{$s->key}", $s->value) }}"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm cursor-pointer transition">
            Save All Settings
        </button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btns = document.querySelectorAll('.settings-tab-btn');
        const panels = document.querySelectorAll('.settings-tab-panel');
        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                btns.forEach((b) => {
                    const active = b.dataset.tab === target;
                    b.className = active
                        ? 'settings-tab-btn px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer bg-[#003366] text-white shadow-sm'
                        : 'settings-tab-btn px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer bg-white border border-slate-200 text-slate-600 hover:border-[#0066cc] hover:text-[#0066cc]';
                });
                panels.forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== target));
            });
        });
    });
</script>
@endsection
