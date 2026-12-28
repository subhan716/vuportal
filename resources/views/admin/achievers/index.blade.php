@extends('admin.layouts.app')

@section('title', 'Medalists and positions')
@section('page-title', 'Medalists and positions')

@section('content')
    <nav aria-label="Kinds of achiever" class="mb-4 flex gap-2">
        @foreach (\App\Models\Achiever::TYPES as $key => $label)
            <a href="{{ route('admin.achievers.index', ['type' => $key]) }}" @if ($type === $key) aria-current="page" @endif class="admin-btn min-h-10 aria-[current=page]:border-accent aria-[current=page]:text-accent">{{ $label }} <span class="text-muted tabular-nums">{{ $counts[$key] ?? 0 }}</span></a>
        @endforeach
    </nav>
    <x-admin.list-tools :list="$list" :action="route('admin.achievers.index')" label="Search students" :text="['other', $type === 'gold_medalist' ? 'medalists' : 'positions']" :keep="['type' => $type]">
        <a href="{{ route('admin.achievers.create', ['type' => $type]) }}" class="admin-btn admin-btn-primary min-h-10"><x-admin.icon name="plus" /> Add student</a>
    </x-admin.list-tools>
    <p class="mb-5 text-muted">{{ $type === 'gold_medalist' ? 'The first 8 are shown on the homepage. All of them are on the Gold medalists page, grouped by convocation.' : 'Shown on the homepage and on the Position holders page, grouped by convocation.' }}</p>

    @if ($achievers->isEmpty())
        <x-admin.list-empty :list="$list">Nobody is listed here yet.</x-admin.list-empty>
    @else
        <x-admin.list-table :list="$list" :items="$achievers" name="achievers" heading="Name" :columns="['Convocation' => '9.5rem', 'CGPA' => '3.5rem']">
            @foreach ($achievers as $achiever)
                @php($convocation = Str::ucfirst($achiever->convocation_group ?? ''))
                <x-admin.list-row :item="$achiever" :index="$loop->index" :label="$achiever->name" :detail="$achiever->degree" :summary="collect([$convocation, $achiever->cgpa ? 'CGPA '.$achiever->cgpa : null])->filter()->join(', ')" :cells="[$convocation, $achiever->cgpa]"
                                  first="first in this list" confirm="This achiever will be deleted for good.">
                    @if ($achiever->image_path)
                        <x-photo :path="$achiever->image_path" alt="" :widths="[320]" sizes="96px" draggable="false" :style="'object-position: '.$achiever->photo_focus.'% 15%'" class="h-full w-full object-cover" />
                    @endif
                </x-admin.list-row>
            @endforeach
        </x-admin.list-table>
    @endif
@endsection
