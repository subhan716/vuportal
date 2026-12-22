@extends('layouts.app')

@section('title', 'Welcome Message - Computer Connection Institute VU Sialkot')

@section('hero')
<div class="bg-gradient-to-r from-[#0a192f] via-[#003366] to-[#004b8d] text-white mt-[72px] md:mt-[103px] py-10 px-4 border-b border-slate-800">
    <div class="max-w-7xl mx-auto">
        <span class="text-xs text-sky-300 font-semibold uppercase tracking-wider">About CCI • Orientation</span>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">Welcome Message</h1>
    </div>
</div>
@endsection

@section('content')
<section class="max-w-7xl mx-auto bg-white px-4 sm:px-6 py-10 flex flex-col lg:flex-row gap-8">
    <div class="w-full lg:w-[70%] space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4 text-sm text-slate-700 leading-relaxed">
            <p>Welcome New Students Dear VU Students, <strong>Welcome</strong> and congratulations on your acceptance to the <strong><a href="http://vu.edu.pk/" target="_blank" rel="noopener" class="text-[#0066cc] hover:underline">Virtual University</a> of Pakistan</strong>. We are thrilled that you will be joining our vibrant family! We are committed to helping you create a positive university experience, which we hope will be one of the best experiences of your life!</p>
            <p>Successful students tend to take advantage of the numerous opportunities VU offers. It is our hope you will do the same.</p>
            <p>As a new student at VU, you are bound to have questions. Orientation is designed around you, helping to uncover the answers to the questions you have, and providing you information about campus resources, programs and services. By the time you leave orientation, you’ll be on your way to becoming a successful VU student.</p>
            <p>You will learn a lot about VU at Orientation. The program is an opportunity for you to learn how to navigate campus and will introduce CCI community.</p>
            <p>During the program you will begin to build a network of resources that will help you to start your VU journey on the right path.</p>
            <h3 class="text-base font-bold text-[#0a192f] pt-2">At Orientation you will find out more about:</h3>
            <ul class="list-disc pl-6 font-semibold text-slate-700 space-y-1.5">
                <li>Your major</li>
                <li>Your schedule of classes</li>
                <li>Financial aid and scholarships</li>
                <li>Books &amp; DVDs</li>
                <li>Tutoring</li>
            </ul>
        </div>
    </div>

    @include('partials.sidebar')
</section>
@endsection
