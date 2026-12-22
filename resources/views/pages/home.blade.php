@extends('layouts.app')

@section('title', 'Computer Connection Institute | Virtual University Sialkot')

@section('hero')
    @include('partials.home.hero')
@endsection

@section('content')
    @includeWhen($notice, 'partials.home.notice')
    @include('partials.home.about')
    @include('partials.home.programs')
    @includeWhen($courses->isNotEmpty(), 'partials.home.courses')
    @includeWhen($medalists->isNotEmpty(), 'partials.home.achievers')
    @includeWhen($stories->isNotEmpty(), 'partials.home.stories')
    @includeWhen($events->isNotEmpty(), 'partials.home.campus-life')
    @include('partials.home.leadership')
    @include('partials.home.student-info')
    @include('partials.home.contact')
@endsection
