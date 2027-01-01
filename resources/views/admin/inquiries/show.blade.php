@extends('admin.layouts.app')

@section('title', 'Inquiry from '.$inquiry->name)
@section('page-title', 'Inquiries')

@section('content')
    <div role="status">
        <a href="{{ route('admin.inquiries.index') }}" data-inquiry-notice hidden class="mb-5 flex min-h-11 items-center justify-center rounded-xl border border-accent bg-accent-soft px-4 py-2 font-medium text-accent hover:underline"></a>
    </div>

    <div class="-mt-2 mb-3 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ \App\Services\AdminList::url('inquiries') }}" class="inline-flex min-h-11 items-center gap-1.5 font-medium text-accent"><x-admin.icon name="chevron" class="h-4 w-4 rotate-90" /> {{ isset($filters['status']) ? \App\Models\ContactInquiry::STATUSES[$filters['status']].' inquiries' : 'All inquiries' }}</a>
        <nav aria-label="Other messages" class="flex gap-2">
            @foreach (['Newer' => $newer, 'Older' => $older] as $label => $other)
                @if ($other)
                    <a href="{{ route('admin.inquiries.show', [$other, ...$filters]) }}" class="admin-btn min-h-10">{{ $label }}</a>
                @else
                    <span aria-disabled="true" class="admin-btn min-h-10 opacity-50 hover:bg-surface">{{ $label }}</span>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_24rem]">
        <article class="dash-card min-w-0 overflow-hidden" aria-labelledby="inquiry-name">
            <div class="tone-navy tone-chip p-5 sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h2 id="inquiry-name" class="text-xl font-bold wrap-anywhere">{{ $inquiry->name }}</h2>
                        <p class="text-white/80"><time datetime="{{ $inquiry->receivedAt()->toIso8601String() }}">{{ $inquiry->receivedAt()->format('j F Y, g:i A') }}</time></p>
                    </div>
                    <x-admin.inquiry-status :status="$inquiry->status" class="mt-1" />
                </div>
                <p class="mt-3 flex flex-wrap gap-x-6 gap-y-1 wrap-anywhere"><span>{{ $inquiry->email }}</span>@if ($inquiry->phone)<span>{{ $inquiry->phone }}</span>@endif</p>
            </div>
            <div class="p-5 sm:p-6">
                <p class="text-base leading-relaxed wrap-anywhere whitespace-pre-line">{{ $inquiry->inquiry }}</p>
                <div class="mt-6 flex flex-wrap gap-2 border-t border-line pt-5 max-sm:flex-col">
                    <a href="{{ $inquiry->replyUrl() }}" class="admin-btn admin-btn-primary min-h-11"><x-admin.icon name="mail" /> Reply by email</a>
                    @if ($inquiry->whatsappUrl())
                        <a href="{{ $inquiry->whatsappUrl() }}" target="_blank" rel="noopener" class="admin-btn min-h-11 border-[#0b7a4b] bg-[#0b7a4b] text-white hover:bg-[#096340]"><x-admin.icon name="quote" /> WhatsApp</a>
                    @endif
                    @if ($inquiry->phone)
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $inquiry->phone) }}" class="admin-btn min-h-11"><x-admin.icon name="phone" /> Call</a>
                    @endif
                </div>
            </div>
        </article>

        <x-admin.card title="Follow-up" icon="edit" tone="gold" description="Only admins can see this.">
            <form id="inquiry-form" action="{{ route('admin.inquiries.update', [$inquiry, ...$filters]) }}" method="POST" data-warn-unsaved class="space-y-5">
                @csrf
                @method('PATCH')
                <fieldset>
                    <legend class="mb-1.5 font-medium">Status</legend>
                    <div class="grid grid-cols-3 gap-1 rounded-xl bg-canvas p-1">
                        @foreach (\App\Models\ContactInquiry::STATUSES as $key => $label)
                            <label class="status-choice status-choice-{{ $key }}">
                                <input type="radio" name="status" value="{{ $key }}" @checked(old('status', $inquiry->status) === $key) class="sr-only">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div>
                    <label for="admin_notes" class="mb-1.5 block font-medium">Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="3" maxlength="2000" placeholder="Called back, will visit on Monday" @error('admin_notes') aria-invalid="true" aria-describedby="notes-error" @enderror class="admin-input min-h-24">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                    @error('admin_notes')
                        <p id="notes-error" class="mt-1.5 text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <p data-unsaved role="status" class="text-muted empty:hidden"></p>
            </form>
            <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" data-trash data-confirm-title="Delete the message from {{ $inquiry->name }}?" data-confirm="{{ \App\Services\Trash::NOTICE }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-btn min-h-10 text-red-700"><x-admin.icon name="trash" class="h-4 w-4" /> Delete</button>
                </form>
                <button type="submit" form="inquiry-form" class="admin-btn admin-btn-primary min-h-10">Save changes</button>
            </div>
        </x-admin.card>
    </div>
@endsection
