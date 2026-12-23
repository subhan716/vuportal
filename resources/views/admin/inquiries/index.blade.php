@extends('admin.layouts.app')

@section('title', $selected ? 'Inquiry from '.$selected->name : 'Inquiries')
@section('page-title', 'Inquiries')

@section('content')
    <div role="status">
        <a href="{{ route('admin.inquiries.index') }}" data-inquiry-notice hidden class="mb-5 flex min-h-11 items-center justify-center rounded-lg border border-accent bg-accent-soft px-4 py-2 font-medium text-accent hover:underline"></a>
    </div>

    @if ($totals->sum() === 0)
        <div class="panel px-6 py-16 text-center">
            <h2 class="text-base font-semibold">No inquiries yet</h2>
            <p class="mx-auto mt-1 max-w-sm text-muted">Messages people send from the website's Contact page will appear here.</p>
            <a href="{{ route('contact') }}" target="_blank" class="admin-btn mt-5 min-h-10">Open the Contact page <x-admin.icon name="external" class="h-4 w-4" /></a>
        </div>
    @else
        <div class="{{ $selected ? 'max-lg:hidden' : '' }}">
            <div class="mb-5 flex flex-wrap items-center gap-x-6 gap-y-3">
                <nav aria-label="Filter by status" class="no-scrollbar flex max-w-full gap-1 overflow-x-auto">
                    @foreach (['' => 'All', ...\App\Models\ContactInquiry::STATUSES] as $key => $label)
                        <a href="{{ route('admin.inquiries.index', array_filter([...$filters, 'status' => $key])) }}" @if (($filters['status'] ?? '') === $key) aria-current="true" @endif
                           class="flex min-h-10 items-center gap-1.5 rounded-md px-3 font-medium whitespace-nowrap text-muted hover:text-ink aria-[current=true]:bg-white aria-[current=true]:text-ink aria-[current=true]:shadow-sm">{{ $label }} <span class="font-normal text-muted tabular-nums">{{ $key === '' ? $totals->sum() : $totals->get($key, 0) }}</span></a>
                    @endforeach
                </nav>
                <form action="{{ route('admin.inquiries.index') }}" method="GET" role="search" class="flex min-w-0 flex-1 basis-64 gap-2">
                    @isset($filters['status'])
                        <input type="hidden" name="status" value="{{ $filters['status'] }}">
                    @endisset
                    <label for="inquiry-search" class="sr-only">Search inquiries</label>
                    <input id="inquiry-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Name, email, phone or message" class="admin-input min-h-10 min-w-0 flex-1 py-1.5">
                    <button type="submit" class="admin-btn min-h-10">Search</button>
                </form>
                <a href="{{ route('admin.inquiries.export', $filters) }}" class="admin-btn min-h-10">Export to Excel</a>
            </div>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-[20rem_minmax(0,1fr)] xl:grid-cols-[24rem_minmax(0,1fr)]">
            <section aria-label="Messages" class="{{ $selected ? 'max-lg:hidden' : '' }}">
                <ul class="panel overflow-hidden">
                    @forelse ($inquiries as $inquiry)
                        <li class="border-line not-last:border-b">
                            <a href="{{ route('admin.inquiries.show', [$inquiry, ...$filters, ...($inquiries->currentPage() > 1 ? ['page' => $inquiries->currentPage()] : [])]) }}" @if ($selected?->is($inquiry)) aria-current="true" @endif
                               class="block px-4 py-3 -outline-offset-2 hover:bg-canvas aria-[current=true]:bg-accent-soft">
                                <span class="flex items-baseline justify-between gap-3">
                                    <span class="truncate {{ $inquiry->status === 'new' ? 'font-semibold' : 'font-medium' }}">{{ $inquiry->name }}</span>
                                    <x-admin.time :at="$inquiry->created_at" class="shrink-0 text-xs text-muted" />
                                </span>
                                <span class="mt-0.5 line-clamp-2 wrap-anywhere text-muted">{{ $inquiry->inquiry }}</span>
                                <x-admin.inquiry-status :status="$inquiry->status" class="mt-2" />
                            </a>
                        </li>
                    @empty
                        <li class="px-4 py-10 text-center text-muted">
                            {{ isset($filters['search']) ? 'Nothing matches "'.$filters['search'].'".' : 'Nothing here right now.' }}
                            <a href="{{ route('admin.inquiries.index') }}" class="mt-2 block font-medium text-accent hover:underline">Show all inquiries</a>
                        </li>
                    @endforelse
                </ul>
                <div class="mt-4">{{ $inquiries->links('vendor.pagination.admin', ['compact' => true]) }}</div>
            </section>

            @if ($selected)
                <article class="min-w-0 lg:sticky lg:top-20" aria-labelledby="inquiry-name">
                    <a href="{{ $inquiries->url($inquiries->currentPage()) }}" class="mb-3 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent lg:hidden"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All inquiries</a>
                    <div class="panel">
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-4">
                                <h2 id="inquiry-name" class="min-w-0 text-lg font-semibold wrap-anywhere">{{ $selected->name }}</h2>
                                <x-admin.inquiry-status :status="$selected->status" class="mt-0.5" />
                            </div>
                            <p class="text-muted">{{ $selected->receivedAt()->format('j F Y, g:i A') }}</p>
                            <p class="mt-3 wrap-anywhere">{{ $selected->email }}@if ($selected->phone)<br>{{ $selected->phone }}@endif</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ $selected->replyUrl() }}" class="admin-btn admin-btn-primary min-h-10">Reply by email</a>
                                @if ($selected->whatsappUrl())
                                    <a href="{{ $selected->whatsappUrl() }}" target="_blank" rel="noopener" class="admin-btn min-h-10">WhatsApp</a>
                                @endif
                                @if ($selected->phone)
                                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $selected->phone) }}" class="admin-btn min-h-10">Call</a>
                                @endif
                            </div>
                        </div>
                        <p class="border-y border-line px-5 py-6 text-base leading-relaxed wrap-anywhere whitespace-pre-line">{{ $selected->inquiry }}</p>
                        <form id="inquiry-form" action="{{ route('admin.inquiries.update', [$selected, ...$filters]) }}" method="POST" class="space-y-5 p-5">
                            @csrf
                            @method('PATCH')
                            <fieldset>
                                <legend class="mb-1.5 font-medium">Status</legend>
                                <div class="flex flex-wrap gap-2">
                                    @foreach (\App\Models\ContactInquiry::STATUSES as $key => $label)
                                        <label class="admin-btn min-h-10 cursor-pointer has-checked:border-accent has-checked:bg-accent-soft has-checked:text-accent has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
                                            <input type="radio" name="status" value="{{ $key }}" @checked(old('status', $selected->status) === $key) class="accent-accent">
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                            <div>
                                <label for="admin_notes" class="mb-1.5 block font-medium">Notes</label>
                                <textarea id="admin_notes" name="admin_notes" rows="3" maxlength="2000" aria-describedby="notes-hint" @error('admin_notes') aria-invalid="true" @enderror class="admin-input">{{ old('admin_notes', $selected->admin_notes) }}</textarea>
                                <p id="notes-hint" class="mt-1.5 {{ $errors->has('admin_notes') ? 'text-red-700' : 'text-muted' }}">{{ $errors->first('admin_notes') ?: 'Only admins can see these.' }}</p>
                            </div>
                        </form>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-3">
                            <form action="{{ route('admin.inquiries.destroy', [$selected, ...$filters]) }}" method="POST" data-confirm="The message from {{ $selected->name }} and its notes will be deleted.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn min-h-10 text-red-700">Delete</button>
                            </form>
                            <button type="submit" form="inquiry-form" class="admin-btn admin-btn-primary min-h-10">Save changes</button>
                        </div>
                    </div>
                </article>
            @else
                <p class="panel flex min-h-64 items-center justify-center p-6 text-center text-muted max-lg:hidden">Choose a message to read it.</p>
            @endif
        </div>
    @endif
@endsection
