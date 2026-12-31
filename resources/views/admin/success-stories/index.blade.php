@extends('admin.layouts.app')

@section('title', 'Graduate stories')
@section('page-title', 'Graduate stories')

@section('content')
    <x-admin.banner title="Graduate stories" icon="quote" tone="navy" class="mb-5">
        <p class="max-w-xl">Graduates on the homepage. Featured stories are shown large, and everyone else as a small photo below them.</p>
        <x-slot:actions>
            <a href="{{ route('admin.pages.edit', ['home', 'stories']) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="edit" class="h-4 w-4" /> Edit headings</a>
            <a href="{{ route('admin.success-stories.create') }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add graduate</a>
        </x-slot:actions>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :selectable="$stories->isNotEmpty()" cards :action="route('admin.success-stories.index')" label="Search graduates" />

    @if ($stories->isEmpty())
        <x-admin.list-empty :list="$list">There are no graduates yet, so the homepage leaves this section out.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" cards="compact" :items="$stories" name="success-stories" heading="Graduate" :columns="['Story' => '9rem']">
            @foreach ($stories as $story)
                <x-admin.list-row :item="$story" :index="$loop->index" :label="$story->name" :detail="$story->subtitle" :summary="$story->kind()" :cells="[$story->kind()]" :view="$story->hasArticle() ? $story->link() : null"
                                  first="the first graduate on the homepage" :confirm="$story->hasArticle() ? 'The graduate and the full story will be deleted for good.' : 'This graduate will be deleted for good.'">
                    <x-photo :path="$story->image_path" alt="" :widths="[360]" sizes="6rem" draggable="false" :style="'object-position: '.$story->image_focus.'% 0%'" class="h-full w-full object-cover" />
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
