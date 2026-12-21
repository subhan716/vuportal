@extends('admin.layouts.app')

@section('title', $story->exists ? 'Edit Story' : 'Add Story')
@section('page-title', $story->exists ? 'Edit Success Story' : 'Add Success Story')

@section('content')
@if ($errors->any())
    <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
@endif

<form action="{{ $story->exists ? route('admin.success-stories.update', $story) : route('admin.success-stories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($story->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-slate-900">Student Information</h2>
                <p class="text-xs text-slate-500">Name, link destination, and story details</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Student Name</label>
                <input type="text" name="name" value="{{ old('name', $story->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Target URL</label>
                <input type="text" name="target_url" value="{{ old('target_url', $story->target_url ?? '/campus-life/gold-medalists') }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Photo &amp; Publishing</h2>
            <img id="story-preview" src="{{ $story->exists && $story->image_path ? asset($story->image_path) : '' }}" alt=""
                 class="{{ $story->exists && $story->image_path ? '' : 'hidden' }} w-full h-40 object-cover object-top rounded-xl border border-slate-200">

            <label class="block border-2 border-dashed border-slate-300 hover:border-[#0066cc] rounded-xl p-4 text-center cursor-pointer transition bg-slate-50/50">
                <i class="fa fa-cloud-upload text-xl text-[#0066cc] mb-1"></i>
                <div class="text-xs font-bold text-slate-700">Upload Student Photo</div>
                <div class="text-[11px] text-slate-400">JPG, PNG, WEBP up to 5MB</div>
                <input type="file" name="image" accept="image/*" {{ $story->exists ? '' : 'required' }} class="hidden"
                       onchange="const f=this.files[0]; if(f){const img=document.getElementById('story-preview'); img.src=URL.createObjectURL(f); img.classList.remove('hidden');}">
            </label>

            <div class="grid grid-cols-2 gap-3 items-center">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $story->sort_order ?? 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 pt-5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $story->exists ? $story->is_active : true))>
                    <span>Published</span>
                </label>
            </div>

            <div class="flex gap-2.5 pt-2">
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm transition cursor-pointer">Save Story</button>
                <a href="{{ route('admin.success-stories.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Back</a>
            </div>
        </div>
    </div>
</form>
@endsection
