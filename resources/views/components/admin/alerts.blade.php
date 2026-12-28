{{-- What happened to the last thing that was saved. Errors list every reason, also of boxes further down the page. --}}
@php($reasons = collect($errors->getBags())->flatMap->all()->unique()->values())
@foreach (array_filter(['success' => session('success'), 'error' => session('error') ?? ($reasons->isNotEmpty() ? 'Not saved yet. '.($reasons->count() === 1 ? $reasons[0] : 'Please correct these, then save again:') : null)]) as $type => $message)
    <div data-alert role="{{ $type === 'success' ? 'status' : 'alert' }}" @class(['panel mb-5 flex items-start gap-2 py-2 pr-2 pl-4', 'border-emerald-300 bg-emerald-50 text-emerald-900' => $type === 'success', 'border-red-300 bg-red-50 text-red-800' => $type === 'error'])>
        <x-admin.icon :name="$type === 'success' ? 'check' : 'alert'" class="mt-2.5" />
        <div class="min-w-0 flex-1 py-2 wrap-anywhere">
            <p class="font-medium">{{ $message }}</p>
            @if ($type === 'error' && ! session('error') && $reasons->count() > 1)
                <ul class="mt-1 list-disc space-y-0.5 pl-5">
                    @foreach ($reasons as $reason)
                        <li>{{ $reason }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <button type="button" data-alert-close aria-label="Close this message" class="grid h-10 w-10 shrink-0 place-items-center rounded-md hover:bg-black/5"><x-admin.icon name="close" /></button>
    </div>
@endforeach
