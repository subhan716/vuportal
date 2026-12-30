@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="grid gap-5 lg:grid-cols-12">
        @include('admin.dashboard.welcome')
        @include('admin.dashboard.figures')
        @includeUnless($content, 'admin.dashboard.attention')
        @include('admin.dashboard.chart')
        @includeWhen($content, 'admin.dashboard.attention')
        @includeWhen($content, 'admin.dashboard.content')
        @includeWhen($inquiries !== null, 'admin.dashboard.inquiries')
        @include('admin.dashboard.activity')
        @includeWhen($events?->isNotEmpty(), 'admin.dashboard.events')
    </div>
@endsection
