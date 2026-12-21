@extends('admin.layouts.app')
@section('title', $member->exists ? 'Edit Faculty' : 'Add Faculty')
@section('page-title', $member->exists ? 'Edit Faculty Member' : 'Add Faculty Member')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ $member->exists ? route('admin.faculty.update', $member) : route('admin.faculty.store') }}" method="POST" class="space-y-4">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Designation</label>
            <input type="text" name="designation" value="{{ old('designation', $member->designation) }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Qualification</label>
                <input type="text" name="qualification" value="{{ old('qualification', $member->qualification) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Campus</label>
                <select name="campus" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach (['Both', 'Railway Road', 'Shahabpura'] as $c)
                        <option value="{{ $c }}" @selected(old('campus', $member->campus) === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Department / Area</label>
            <input type="text" name="department" value="{{ old('department', $member->department) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $member->email) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>
        <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->exists ? $member->is_active : true))>
            <span>Active</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold cursor-pointer">Save</button>
            <a href="{{ route('admin.faculty.index') }}" class="px-5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Cancel</a>
        </div>
    </form>
</div>
@endsection
