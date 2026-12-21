@extends('admin.layouts.app')
@section('title', $achiever->exists ? 'Edit Achiever' : 'Add Achiever')
@section('page-title', $achiever->exists ? 'Edit Achiever' : 'Add Achiever')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ $achiever->exists ? route('admin.achievers.update', $achiever) : route('admin.achievers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if ($achiever->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Type</label>
            <select name="type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="gold_medalist" @selected(old('type', $achiever->type) === 'gold_medalist')>Gold Medalist</option>
                <option value="position_holder" @selected(old('type', $achiever->type) === 'position_holder')>Position Holder</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Student Name</label>
            <input type="text" name="name" value="{{ old('name', $achiever->name) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Convocation Group</label>
            <input type="text" name="convocation_group" value="{{ old('convocation_group', $achiever->convocation_group) }}" placeholder="e.g. 11th Convocation" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Degree / Program</label>
            <input type="text" name="degree" value="{{ old('degree', $achiever->degree) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">CGPA</label>
                <input type="text" name="cgpa" value="{{ old('cgpa', $achiever->cgpa) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $achiever->sort_order ?? 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Photo</label>
            <input type="file" name="image" accept="image/*" class="w-full text-xs">
        </div>
        <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $achiever->exists ? $achiever->is_active : true))>
            <span>Active</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold cursor-pointer">Save</button>
            <a href="{{ route('admin.achievers.index') }}" class="px-5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Cancel</a>
        </div>
    </form>
</div>
@endsection
