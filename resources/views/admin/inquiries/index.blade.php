@extends('admin.layouts.app')

@section('title', $selected ? 'Inquiry from '.$selected->name : 'Inquiries')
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
        <div class="{{ $selected ? 'max-lg:hidden' : '' }}">
            <nav aria-label="Filter by status" class="grid grid-cols-2 gap-3 md:grid-cols-4 lg:gap-5">
                @foreach (['' => ['All inquiries', 'navy', 'inbox'], 'new' => ['New', 'blue', 'megaphone'], 'in_progress' => ['In progress', 'gold', 'history'], 'resolved' => ['Resolved', 'teal', 'check']] as $key => [$label, $tone, $icon])
                    <a href="{{ route('admin.inquiries.index', array_filter([...$filters, 'status' => $key])) }}" @if (($filters['status'] ?? '') === $key) aria-current="true" @endif class="tone-{{ $tone }} status-card">
                        <span class="tone-chip grid h-10 w-10 shrink-0 place-items-center rounded-xl"><x-admin.icon :name="$icon" /></span>
                        <span class="min-w-0"><span class="block text-xl leading-6 font-bold tabular-nums">{{ number_format($key === '' ? $totals->sum() : $totals->get($key, 0)) }}</span><span class="block truncate">{{ $label }}</span></span>
                    </a>
                @endforeach
            </nav>
            <div class="my-5 flex flex-wrap items-center gap-3">
                <form action="{{ route('admin.inquiries.index') }}" method="GET" role="search" class="flex min-w-0 flex-1 basis-64 gap-2">
                    @isset($filters['status'])
                        <input type="hidden" name="status" value="{{ $filters['status'] }}">
                    @endisset
                    <label for="inquiry-search" class="sr-only">Search inquiries</label>
                    <input id="inquiry-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Name, email, phone or message" class="admin-input min-h-10 min-w-0 flex-1 py-1.5">
                    <button type="submit" class="admin-btn min-h-10">Search</button>
                </form>
                <a href="{{ route('admin.inquiries.export', $filters) }}" class="admin-btn min-h-10"><x-admin.icon name="file" class="h-4 w-4" /> Export to Excel</a>
            </div>
        </div>

        <div class="grid items-start gap-5 lg:grid-cols-[20rem_minmax(0,1fr)] xl:grid-cols-[24rem_minmax(0,1fr)]">
            <section aria-label="Messages" class="{{ $selected ? 'max-lg:hidden' : '' }}">
                <ul class="dash-card space-y-1 p-2">
                    @forelse ($inquiries as $inquiry)
                        <li>
                            <a href="{{ route('admin.inquiries.show', [$inquiry, ...$filters, ...($inquiries->currentPage() > 1 ? ['page' => $inquiries->currentPage()] : [])]) }}" @if ($selected?->is($inquiry)) aria-current="true" @endif class="message-link">
                                <span aria-hidden="true" class="message-avatar message-{{ $inquiry->status }}">{{ Str::upper(Str::substr($inquiry->name, 0, 1)) }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-baseline justify-between gap-2">
                                        <span class="truncate {{ $inquiry->status === 'new' ? 'font-bold' : 'font-medium' }}">{{ $inquiry->name }}</span>
                                        <x-admin.time :at="$inquiry->created_at" class="shrink-0 text-xs text-muted" />
                                    </span>
                                    <span class="line-clamp-2 wrap-anywhere text-muted">{{ $inquiry->inquiry }}</span>
                                    <x-admin.inquiry-status :status="$inquiry->status" class="mt-1.5" />
                                </span>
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
                <article class="min-w-0 space-y-5 lg:sticky lg:top-20" aria-labelledby="inquiry-name">
                    <a href="{{ $inquiries->url($inquiries->currentPage()) }}" class="mb-1 inline-flex min-h-11 items-center gap-1.5 font-medium text-accent lg:hidden"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> All inquiries</a>
                    <div class="dash-card overflow-hidden">
                        <div class="tone-navy tone-chip p-5 sm:p-6">
                            <div class="flex items-start gap-4">
                                <span aria-hidden="true" class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-white/20 text-xl font-bold">{{ Str::upper(Str::substr($selected->name, 0, 1)) }}</span>
                                <div class="min-w-0 flex-1">
                                    <h2 id="inquiry-name" class="text-xl font-bold wrap-anywhere">{{ $selected->name }}</h2>
                                    <p class="text-white/80">{{ $selected->receivedAt()->format('j F Y, g:i A') }}</p>
                                </div>
                                <x-admin.inquiry-status :status="$selected->status" class="mt-1" />
                            </div>
                            <p class="mt-4 flex flex-wrap gap-x-6 gap-y-1 wrap-anywhere"><span>{{ $selected->email }}</span>@if ($selected->phone)<span>{{ $selected->phone }}</span>@endif</p>
                        </div>
                        <div class="p-5 sm:p-6">
                            <p class="rounded-2xl rounded-tl-sm bg-canvas px-5 py-4 text-base leading-relaxed wrap-anywhere whitespace-pre-line">{{ $selected->inquiry }}</p>
                            <div class="mt-5 grid gap-2 sm:auto-cols-fr sm:grid-flow-col">
                                <a href="{{ $selected->replyUrl() }}" class="admin-btn admin-btn-primary min-h-11"><x-admin.icon name="mail" /> Reply by email</a>
                                @if ($selected->whatsappUrl())
                                    <a href="{{ $selected->whatsappUrl() }}" target="_blank" rel="noopener" class="admin-btn min-h-11 border-[#0b7a4b] bg-[#0b7a4b] text-white hover:bg-[#096340]"><x-admin.icon name="quote" /> WhatsApp</a>
                                @endif
                                @if ($selected->phone)
                                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $selected->phone) }}" class="admin-btn min-h-11"><x-admin.icon name="phone" /> Call</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <x-admin.card title="Follow-up" icon="edit" tone="gold" description="Only admins can see the status and notes.">
                        <form id="inquiry-form" action="{{ route('admin.inquiries.update', [$selected, ...$filters]) }}" method="POST" class="space-y-5">
                            @csrf
                            @method('PATCH')
                            <fieldset>
                                <legend class="mb-1.5 font-medium">Status</legend>
                                <div class="grid grid-cols-3 gap-1 rounded-xl bg-canvas p-1">
                                    @foreach (\App\Models\ContactInquiry::STATUSES as $key => $label)
                                        <label class="status-choice status-choice-{{ $key }}">
                                            <input type="radio" name="status" value="{{ $key }}" @checked(old('status', $selected->status) === $key) class="sr-only">
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                            <div>
                                <label for="admin_notes" class="mb-1.5 block font-medium">Notes</label>
                                <textarea id="admin_notes" name="admin_notes" rows="3" maxlength="2000" placeholder="Called back, will visit on Monday" @error('admin_notes') aria-invalid="true" aria-describedby="notes-error" @enderror class="admin-input min-h-24">{{ old('admin_notes', $selected->admin_notes) }}</textarea>
                                @error('admin_notes')
                                    <p id="notes-error" class="mt-1.5 text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </form>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                            <form action="{{ route('admin.inquiries.destroy', [$selected, ...$filters]) }}" method="POST" data-trash data-confirm-title="Delete the message from {{ $selected->name }}?" data-confirm="{{ \App\Services\Trash::NOTICE }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn min-h-10 text-red-700"><x-admin.icon name="trash" class="h-4 w-4" /> Delete</button>
                            </form>
                            <button type="submit" form="inquiry-form" class="admin-btn admin-btn-primary min-h-10">Save changes</button>
                        </div>
                    </x-admin.card>
                </article>
            @else
                <div class="dash-card flex min-h-80 flex-col items-center justify-center p-6 text-center max-lg:hidden">
                    <span class="tone-blue tone-chip grid h-14 w-14 place-items-center rounded-2xl"><x-admin.icon name="inbox" class="h-6! w-6!" /></span>
                    <p class="mt-4 text-base font-semibold">Choose a message to read it</p>
                    <p class="text-muted">You can reply by email, WhatsApp or phone from there.</p>
                </div>
            @endif
        </div>
    @endif
@endsection
