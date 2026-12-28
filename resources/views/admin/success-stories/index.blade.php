@extends('admin.layouts.app')

@section('title', 'Graduate stories')
@section('page-title', 'Graduate stories')

@section('content')
    <x-admin.list-tools :list="$list" :action="route('admin.success-stories.index')" label="Search graduates" :text="['home', 'stories']">
        <a href="{{ route('admin.success-stories.create') }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add graduate</a>
    </x-admin.list-tools>
    <p class="mb-5 max-w-[80ch] text-muted">Graduates on the homepage. Featured stories are shown large, and everyone else as a small photo below them.</p>
    @if ($stories->isEmpty())
        <x-admin.list-empty :list="$list">There are no graduates yet, so the homepage leaves this section out.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$stories" name="success-stories" heading="Graduate" :columns="['Story' => '9rem']">
            @foreach ($stories as $story)
                @php($kind = ! $story->hasArticle() ? 'Photo only' : ($story->is_featured ? 'Featured story' : 'Full story'))
                <x-admin.list-row :item="$story" :index="$loop->index" :label="$story->name" :summary="$kind" :cells="[$kind]" :view="$story->hasArticle() ? $story->link() : null"
                                  first="the first graduate on the homepage" :confirm="$story->hasArticle() ? 'The graduate and the full story will be deleted for good.' : 'This graduate will be deleted for good.'">
                    <x-photo :path="$story->image_path" alt="" :widths="[360]" sizes="64px" draggable="false" :style="'object-position: '.$story->image_focus.'% 0%'" class="h-full w-full object-cover" />
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
