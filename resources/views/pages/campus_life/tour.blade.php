@extends('layouts.app')

@section('title', 'Virtual Tour - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">Campus Life • Virtual Tour</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">
            {{ $campus === 'shahabpura' ? 'Shahabpura Campus Overview' : 'Railway Road Campus Overview' }}
        </h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="text-base font-bold text-[#0a192f] mb-3">Campus Video Tour</h2>
            <div class="aspect-video w-full overflow-hidden rounded-xl bg-slate-900">
                <iframe class="w-full h-full"
                    src="{{ $campus === 'shahabpura' ? 'https://player.vimeo.com/video/120782658' : 'https://player.vimeo.com/video/121854587' }}"
                    allowfullscreen></iframe>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="text-base font-bold text-[#0a192f] mb-3">Find Us on Google Maps</h2>
            <div class="aspect-video w-full overflow-hidden rounded-xl bg-slate-100">
                <iframe class="w-full h-full border-0"
                    src="{{ $campus === 'shahabpura'
                        ? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3365.292802754006!2d74.52575107559599!3d32.491602398517536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391eeb7ad6c54e3d%3A0xeed0d92de797ebc4!2sPSKTEXM%20-%20Computer%20Connection%2C%20Virtual%20University%20Sialkot%20Campus!5e0!3m2!1sen!2s!4v1694763645273!5m2!1sen!2s'
                        : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d885.7610267948997!2d74.53718429129042!3d32.494575687539594!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0000000000000000%3A0x3faa35bf467aba4c!2sComputer+Connection!5e1!3m2!1sen!2s!4v1450106873284' }}"
                    loading="lazy" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
