@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="grid gap-4 md:grid-cols-12 lg:gap-5">
        @include('admin.dashboard.welcome')
        @include('admin.dashboard.figures')
        @includeWhen($ranges !== null, 'admin.dashboard.inquiry-chart')
        @include('admin.dashboard.activity-chart')
        @includeWhen($inquiries !== null, 'admin.dashboard.inquiries')
        @include('admin.dashboard.attention')
        @include('admin.dashboard.activity')
        @includeWhen($content, 'admin.dashboard.content')
    </div>
@endsection
