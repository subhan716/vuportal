@extends('admin.layouts.app')

@section('title', 'Faculty and staff')
@section('page-title', 'Faculty and staff')

@section('content')
    <x-admin.banner title="Faculty and staff" icon="users" tone="navy" class="mb-5">
        <p>Everyone on the Faculty page, in the order it shows them.</p>
        <x-slot:actions>
            <a href="{{ route('admin.pages.edit', ['other', 'faculty']) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="edit" class="h-4 w-4" /> Edit headings</a>
            <a href="{{ route('admin.faculty.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add person</a>
        </x-slot:actions>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :selectable="$members->isNotEmpty()" :action="route('admin.faculty.index')" label="Search people" />

    @if ($members->isEmpty())
        <x-admin.list-empty :list="$list">Nobody is listed yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$members" name="faculty" heading="Name" :columns="['Job title' => 'minmax(0,14rem)', 'Email' => 'minmax(0,14rem)']">
            @foreach ($members as $member)
                <x-admin.list-row :item="$member" :index="$loop->index" :label="$member->name" :summary="collect([$member->designation, $member->email])->filter()->join(', ')" :cells="[$member->designation, $member->email]"
                                  first="first on the Faculty page" confirm="This person will be deleted for good." />
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
