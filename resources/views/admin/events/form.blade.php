@extends('admin.layouts.app')

@section('title', $event->exists ? 'Edit Event' : 'Add Event')
@section('page-title', $event->exists ? 'Edit Event: ' . $event->title : 'Create Campus Event')

@section('content')
<div class="space-y-6">
    @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column: Event Details --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-bold text-slate-900">Event Information</h2>
                    <p class="text-xs text-slate-500">Title, subtitle, and full event write-up</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Event Title</label>
                        <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Subtitle</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $event->subtitle) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Event Description</label>
                    <textarea name="description" rows="8"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm leading-relaxed focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">{{ old('description', $event->description) }}</textarea>
                </div>
            </div>

            {{-- Right Column: Media & Publishing --}}
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
                    <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Cover &amp; Publishing</h2>

                    @if ($event->exists && $event->thumbnail_path)
                        <img id="thumb-preview" src="{{ asset($event->thumbnail_path) }}" alt="" class="w-full h-36 object-cover rounded-xl border border-slate-200">
                    @else
                        <img id="thumb-preview" src="" alt="" class="hidden w-full h-36 object-cover rounded-xl border border-slate-200">
                    @endif

                    <label class="block border-2 border-dashed border-slate-300 hover:border-[#0066cc] rounded-xl p-4 text-center cursor-pointer transition bg-slate-50/50">
                        <i class="fa fa-cloud-upload text-xl text-[#0066cc] mb-1"></i>
                        <div class="text-xs font-bold text-slate-700">Upload Cover Thumbnail</div>
                        <div class="text-[11px] text-slate-400">JPG, PNG, WEBP up to 5MB</div>
                        <input type="file" name="thumbnail" accept="image/*" {{ $event->exists ? '' : 'required' }} class="hidden"
                               onchange="const f=this.files[0]; if(f){const img=document.getElementById('thumb-preview'); img.src=URL.createObjectURL(f); img.classList.remove('hidden');}">
                    </label>

                    <label class="block border-2 border-dashed border-slate-300 hover:border-[#0066cc] rounded-xl p-4 text-center cursor-pointer transition bg-slate-50/50">
                        <i class="fa fa-images text-xl text-indigo-600 mb-1"></i>
                        <div class="text-xs font-bold text-slate-700">Add Gallery Photos</div>
                        <div class="text-[11px] text-slate-400">Select multiple images</div>
                        <input type="file" name="photos[]" accept="image/*" multiple class="hidden">
                    </label>

                    <div class="grid grid-cols-2 gap-3 items-center pt-1">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $event->sort_order ?? 0) }}"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        </div>
                        <label class="flex items-center gap-2 text-xs font-bold text-slate-700 pt-5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->exists ? $event->is_active : true)) class="rounded border-slate-300">
                            <span>Published</span>
                        </label>
                    </div>

                    <div class="flex gap-2.5 pt-2">
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                            <i class="fa fa-save mr-1"></i> Save Event
                        </button>
                        <a href="{{ route('admin.events.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if ($event->exists && $event->photos->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Gallery Photos ({{ $event->photos->count() }})</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                @foreach ($event->photos as $photo)
                    <div class="relative group rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                        <img src="{{ asset($photo->image_path) }}" alt="" class="w-full h-24 object-cover">
                        <form action="{{ route('admin.events.photos.destroy', $photo) }}" method="POST" onsubmit="return confirm('Remove this photo?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs shadow opacity-90 hover:opacity-100 cursor-pointer">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
