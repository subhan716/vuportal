@extends('layouts.app')

@section('title', $content->text('seo_title'))
@section('description', $content->text('seo_description'))

@section('hero')
    @include('partials.home.hero')
@endsection

@section('content')
    @includeWhen($announcement, 'partials.home.announcement')
    @includeWhen($notice && ! $announcement, 'partials.home.notice')
    @include('partials.home.about')
    @include('partials.home.programs')
    @include('partials.home.courses')
    @includeWhen($medalists->isNotEmpty(), 'partials.home.achievers')
    @includeWhen($stories->isNotEmpty() || $graduates->isNotEmpty(), 'partials.home.stories')
    @includeWhen($events->isNotEmpty(), 'partials.home.campus-life')
    @include('partials.home.leadership')
    @include('partials.home.student-info')
    @include('partials.home.contact')
    @includeWhen($popup, 'partials.home.popup')
@endsection
