@extends('layouts.app')

@section('title', $event->title . ' - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="himage"></div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-slate-200 pb-4 mb-8 gap-3">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#0066cc]">Campus Life • Event Gallery</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $event->title }}</h1>
            @if ($event->subtitle)
                <p class="text-sm text-slate-500 mt-1">{{ $event->subtitle }}</p>
            @endif
        </div>
        <a href="{{ route('campus.gallery') }}" class="text-sm font-semibold text-[#0066cc] hover:underline">&larr; All Events</a>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Photo Gallery Grid --}}
        <div class="w-full lg:w-[68%]">
            @if ($event->photos->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach ($event->photos as $idx => $photo)
                        <button type="button"
                                onclick="openLightbox({{ $idx }})"
                                class="group relative aspect-[4/3] overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-sm hover:shadow-lg transition cursor-pointer">
                            <img src="{{ asset($photo->image_path) }}"
                                 alt="{{ $event->title }} Photo {{ $idx + 1 }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/25 transition flex items-center justify-center">
                                <i class="fa fa-search-plus text-white text-xl opacity-0 group-hover:opacity-100 transition"></i>
                            </div>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                    <img src="{{ asset($event->thumbnail_path) }}" alt="{{ $event->title }}" class="w-full h-auto object-cover">
                </div>
            @endif
        </div>

        {{-- Event Write-Up Sidebar --}}
        <aside class="w-full lg:w-[32%] space-y-6 [&>aside]:lg:w-full">
            @if ($event->description)
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-3 border-b border-slate-200 pb-2">About This Event</h3>
                    <div class="text-sm text-slate-700 leading-relaxed space-y-3 text-justify">
                        {!! nl2br(e(preg_replace("/(\r?\n){3,}/", "\n\n", trim($event->description)))) !!}
                    </div>
                </div>
            @endif

            @include('partials.sidebar')
        </aside>
    </div>
</section>

{{-- Lightbox Modal --}}
@if ($event->photos->isNotEmpty())
<div id="event-lightbox" class="fixed inset-0 z-[10000] hidden items-center justify-center bg-slate-950/90 backdrop-blur-sm p-4">
    <button type="button" onclick="closeLightbox()" class="absolute top-5 right-6 text-white/80 hover:text-white text-3xl cursor-pointer" aria-label="Close">&times;</button>
    <button type="button" onclick="prevPhoto()" class="absolute left-4 sm:left-8 text-white/80 hover:text-white text-3xl p-2 cursor-pointer" aria-label="Previous"><i class="fa fa-chevron-left"></i></button>
    <img id="lightbox-img" src="" alt="Event Photo" class="max-h-[85vh] max-w-[90vw] rounded-xl shadow-2xl object-contain">
    <button type="button" onclick="nextPhoto()" class="absolute right-4 sm:right-8 text-white/80 hover:text-white text-3xl p-2 cursor-pointer" aria-label="Next"><i class="fa fa-chevron-right"></i></button>
</div>

<script>
    const galleryPhotos = @json($event->photos->pluck('image_path')->map(fn ($p) => asset($p))->values());
    let currentPhoto = 0;
    const lb = document.getElementById('event-lightbox');
    const lbImg = document.getElementById('lightbox-img');

    function openLightbox(idx) {
        currentPhoto = idx;
        lbImg.src = galleryPhotos[currentPhoto];
        lb.classList.remove('hidden');
        lb.classList.add('flex');
    }
    function closeLightbox() {
        lb.classList.add('hidden');
        lb.classList.remove('flex');
    }
    function nextPhoto() {
        openLightbox((currentPhoto + 1) % galleryPhotos.length);
    }
    function prevPhoto() {
        openLightbox((currentPhoto - 1 + galleryPhotos.length) % galleryPhotos.length);
    }
    document.addEventListener('keydown', (e) => {
        if (lb.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextPhoto();
        if (e.key === 'ArrowLeft') prevPhoto();
    });
</script>
@endif
@endsection
