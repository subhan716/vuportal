@extends('admin.layouts.app')

@section('title', $date->exists ? 'Edit Notice' : 'Add Notice')
@section('page-title', $date->exists ? 'Edit Notice' : 'Add Notice')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ $date->exists ? route('admin.important-dates.update', $date) : route('admin.important-dates.store') }}" method="POST" class="space-y-4">
        @csrf
        @if ($date->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Date Label (e.g. 06-JUL-2026)</label>
            <input type="text" name="date_label" value="{{ old('date_label', $date->date_label) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Notice Title</label>
            <input type="text" name="title" value="{{ old('title', $date->title) }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">External URL (optional)</label>
            <input type="url" name="url" value="{{ old('url', $date->url) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $date->sort_order ?? 0) }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
        </div>
        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $date->exists ? $date->is_active : true))>
            <span>Active</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold cursor-pointer">Save</button>
            <a href="{{ route('admin.important-dates.index') }}" class="px-5 py-2 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">Cancel</a>
        </div>
    </form>
</div>
@endsection
