@extends('admin.layouts.app')

@section('title', 'Inquiries')
@section('page-title', 'Inquiries')

@section('content')
    <div role="status">
        <a href="{{ route('admin.inquiries.index') }}" data-inquiry-notice hidden class="mb-5 flex min-h-11 items-center justify-center rounded-xl border border-accent bg-accent-soft px-4 py-2 font-medium text-accent hover:underline"></a>
    </div>

    @if ($totals->sum() === 0)
        <div class="dash-card px-6 py-16 text-center">
            <span class="tone-blue tone-chip mx-auto grid h-14 w-14 place-items-center rounded-2xl"><x-admin.icon name="inbox" class="h-6! w-6!" /></span>
            <h2 class="mt-4 text-lg font-semibold">No inquiries yet</h2>
            <p class="mx-auto mt-1 max-w-sm text-muted">Messages people send from the website's Contact page will appear here.</p>
            <a href="{{ route('contact') }}" target="_blank" class="admin-btn mt-5 min-h-10">Open the Contact page <x-admin.icon name="external" class="h-4 w-4" /></a>
        </div>
    @else
        <x-admin.banner title="Inquiries" icon="inbox" tone="navy" class="mb-5">
            <nav aria-label="Filter by status" class="flex flex-wrap gap-1 rounded-xl bg-white/15 p-1">
                @foreach (['' => 'All', ...\App\Models\ContactInquiry::STATUSES] as $key => $label)
                    <a href="{{ route('admin.inquiries.index', array_filter([...$list->query(), 'status' => $key])) }}" @if (($list->chosen['status'] ?? '') === $key) aria-current="page" @endif class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 font-medium hover:bg-white/15 aria-[current=page]:bg-white aria-[current=page]:text-[#0a192f]">{{ $label }} <span class="tabular-nums opacity-75">{{ number_format($key === '' ? $totals->sum() : $totals->get($key, 0)) }}</span></a>
                @endforeach
            </nav>
            <x-slot:actions>
                <a href="{{ route('admin.inquiries.export', $list->query()) }}" class="banner-btn banner-btn-quiet"><x-admin.icon name="file" class="h-4 w-4" /> Export to Excel</a>
            </x-slot:actions>
        </x-admin.banner>
        <x-admin.list-tools :list="$list" tabs="status" :selectable="$inquiries->isNotEmpty()" :action="route('admin.inquiries.index')" label="Name, email, phone or message" />

        @if ($inquiries->isEmpty())
            <x-admin.list-empty :list="$list">Nothing here right now.</x-admin.list-empty>
        @else
            <div data-order-group>
                <div class="dash-card overflow-hidden">
                    <table class="w-full table-fixed text-left">
                        <thead class="border-b border-line text-xs text-muted max-md:sr-only">
                            <tr class="[&>th]:px-4 [&>th]:py-2.5 [&>th]:font-medium">
                                <th scope="col" class="w-14">Sr#</th>
                                <th scope="col" class="w-48 xl:w-52">From</th>
                                <th scope="col">Message</th>
                                <th scope="col" class="w-36 xl:w-28">Status</th>
                                <th scope="col" class="w-44 md:max-xl:hidden">Received</th>
                                <th scope="col" class="w-44 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($inquiries as $inquiry)
                                @php($isNew = $inquiry->status === 'new')
                                <tr data-label="{{ $inquiry->name }}" class="list-row hover:bg-canvas/60 max-md:flex max-md:flex-wrap max-md:items-center max-md:gap-x-3 max-md:gap-y-1 max-md:px-4 max-md:py-3 md:[&>td]:px-4 md:[&>td]:py-1.5">
                                    <td class="text-muted tabular-nums max-md:self-start">{{ $inquiries->firstItem() + $loop->index }}</td>
                                    <td class="max-md:min-w-0 max-md:flex-1">
                                        <div class="flex items-center gap-2">
                                            <label class="row-select -my-1 -ml-2 h-10 w-9 shrink-0 cursor-pointer place-items-center"><input type="checkbox" name="ids[]" value="{{ $inquiry->id }}" form="selected-rows" autocomplete="off" aria-label="Select {{ $inquiry->name }}" class="h-5 w-5 cursor-pointer accent-accent"></label>
                                            <div class="row-main min-w-0">
                                                <p class="truncate {{ $isNew ? 'font-bold' : 'font-medium' }}">{{ $inquiry->name }}</p>
                                                <p class="truncate text-xs text-muted">{{ $inquiry->phone ?: $inquiry->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="max-md:w-full"><p class="wrap-anywhere max-md:line-clamp-2 md:truncate {{ $isNew ? '' : 'text-muted' }}">{{ Str::limit(Str::squish($inquiry->inquiry), 200) }}</p></td>
                                    <td>
                                        <x-admin.inquiry-status :status="$inquiry->status" />
                                        {{-- Small laptops have no room for a column with the time --}}
                                        <x-admin.time :at="$inquiry->created_at" class="hidden text-xs text-muted md:max-xl:block" />
                                    </td>
                                    <td class="text-muted md:max-xl:hidden"><x-admin.time :at="$inquiry->created_at" /></td>
                                    <td class="text-right max-md:ml-auto">
                                        <div class="row-actions flex justify-end gap-2">
                                            <a href="{{ route('admin.inquiries.show', [$inquiry, ...$list->query()]) }}" class="admin-btn min-h-9 px-3 py-1">View<span class="sr-only"> the message from {{ $inquiry->name }}</span></a>
                                            <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" data-trash data-confirm-title="Delete the message from {{ $inquiry->name }}?" data-confirm="{{ \App\Services\Trash::NOTICE }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-btn min-h-9 px-3 py-1 text-red-700">Delete<span class="sr-only"> the message from {{ $inquiry->name }}</span></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <x-admin.select-bar :action="route('admin.inquiries.selected')" :buttons="['in_progress' => 'In progress', 'resolved' => 'Resolved', 'delete' => 'Delete']" />
            </div>
        @endif
        <div class="mt-5">{{ $inquiries->links('vendor.pagination.admin') }}</div>
    @endif
@endsection
