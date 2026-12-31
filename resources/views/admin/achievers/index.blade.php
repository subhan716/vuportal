@extends('admin.layouts.app')

@section('title', 'Medalists and positions')
@section('page-title', 'Medalists and positions')

@section('content')
    <x-admin.banner title="Medalists and positions" icon="award" tone="navy" class="mb-5">
        <nav aria-label="Kinds of achiever" class="flex flex-wrap gap-1 rounded-xl bg-white/15 p-1">
            @foreach (\App\Models\Achiever::TYPES as $key => $label)
                <a href="{{ route('admin.achievers.index', ['type' => $key]) }}" @if ($type === $key) aria-current="page" @endif class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 font-medium hover:bg-white/15 aria-[current=page]:bg-white aria-[current=page]:text-[#0a192f]">{{ $label }} <span class="tabular-nums opacity-75">{{ $counts[$key] ?? 0 }}</span></a>
            @endforeach
        </nav>
        <x-slot:actions>
            <a href="{{ route('admin.pages.edit', ['other', $type === 'gold_medalist' ? 'medalists' : 'positions']) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="edit" class="h-4 w-4" /> Edit headings</a>
            <a href="{{ route('admin.achievers.create', ['type' => $type]) }}" class="banner-btn"><x-admin.icon name="plus" class="h-4 w-4" /> Add student</a>
        </x-slot:actions>
    </x-admin.banner>
    <x-admin.list-tools :list="$list" :selectable="$achievers->isNotEmpty()" cards :action="route('admin.achievers.index')" label="Search students" :keep="['type' => $type]" />

    @if ($achievers->isEmpty())
        <x-admin.list-empty :list="$list">Nobody is listed here yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" cards="compact" :items="$achievers" name="achievers" heading="Name" :columns="['Convocation' => '9.5rem', 'CGPA' => '3.5rem']">
            @foreach ($achievers as $achiever)
                @php($convocation = Str::ucfirst($achiever->convocation_group ?? ''))
                <x-admin.list-row :item="$achiever" :index="$loop->index" :label="$achiever->name" :detail="$achiever->degree" :summary="collect([$convocation, $achiever->cgpa ? 'CGPA '.$achiever->cgpa : null])->filter()->join(', ')" :cells="[$convocation, $achiever->cgpa]"
                                  first="first in this list" confirm="This achiever will be deleted for good.">
                    <x-photo :path="$achiever->photoPath()" alt="" :widths="[320]" sizes="6rem" draggable="false" :style="'object-position: '.$achiever->photo_focus.'% 15%'" class="h-full w-full object-cover" />
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
        <p class="mt-4 text-muted">{{ $type === 'gold_medalist' ? 'The first 8 are shown on the homepage. All of them are on the Gold medalists page, grouped by convocation.' : 'The first 12 are shown on the homepage, or 6 on phones. All of them are on the Position holders page, grouped by convocation.' }}</p>
    @endif
@endsection
