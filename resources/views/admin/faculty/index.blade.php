@extends('admin.layouts.app')

@section('title', 'Faculty and staff')
@section('page-title', 'Faculty and staff')

@section('content')
    <x-admin.list-tools :list="$list" :action="route('admin.faculty.index')" label="Search people" :text="['other', 'faculty']">
        <a href="{{ route('admin.faculty.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add person</a>
    </x-admin.list-tools>
    <p class="mb-5 max-w-[80ch] text-muted">In the order the Faculty page shows them.</p>
    @if ($members->isEmpty())
        <x-admin.list-empty :list="$list">Nobody is listed yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$members" name="faculty" heading="Name" :columns="['Email' => 'minmax(0,13rem)']">
            @foreach ($members as $member)
                <x-admin.list-row :item="$member" :index="$loop->index" :label="$member->name" :detail="$member->designation" :summary="$member->email" :cells="[$member->email]"
                                  first="first on the Faculty page" confirm="This person will be deleted for good." />
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
