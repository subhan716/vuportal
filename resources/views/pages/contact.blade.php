@extends('layouts.app')

@section('title', $labels->text('contact_seo_title'))
@section('description', $labels->text('contact_seo_description'))

@section('hero')
    <x-page-hero :title="$labels->text('contact_title')" :lead="$labels->text('contact_lead')" :photo="$labels->text('contact_photo')" :alt="$labels->text('contact_photo_alt')" :focus="$labels->text('contact_photo_position').'%'" />
@endsection

@section('content')
    <x-section-nav group="about" />

    <section id="inquiry-form" class="shell section-space grid gap-x-10 gap-y-16 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <h2 class="heading-section text-ink">{{ $labels->text('contact_form_title') }}</h2>

            <x-alert class="mt-8" />

            <form action="{{ route('contact.store') }}" method="POST" data-send-once data-offline="You are offline, so your message was not sent. It is still here. Try again when the internet is back." class="mt-8 grid gap-6 sm:grid-cols-2">
                @csrf
                <div class="hidden" aria-hidden="true"><label>Leave this empty <input type="text" name="contact_reference" tabindex="-1" autocomplete="off"></label></div>
                @php($firstError = $errors->keys()[0] ?? null)
                @foreach ([
                    ['name', $labels->text('contact_name_label'), 'text', 'name', 120, true],
                    ['phone', $labels->text('contact_phone_label'), 'tel', 'tel', 50, false],
                    ['email', $labels->text('contact_email_label'), 'email', 'email', 150, true],
                    ['inquiry', $labels->text('contact_inquiry_label'), 'textarea', 'off', 2000, true],
                ] as [$field, $label, $type, $autocomplete, $maxLength, $required])
                    <div @class(['sm:col-span-2' => in_array($field, ['email', 'inquiry'])])>
                        <label for="{{ $field }}" class="block text-base font-medium text-ink">{{ $label }} @unless ($required)<span class="font-normal text-prose">{{ $labels->text('contact_optional') }}</span>@endunless</label>
                        @if ($type === 'textarea')
                            <textarea id="{{ $field }}" name="{{ $field }}" rows="7" maxlength="{{ $maxLength }}" @required($required) @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror @if ($firstError === $field) autofocus @endif class="form-field mt-2">{{ old($field) }}</textarea>
                        @else
                            <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $maxLength }}" @required($required) @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror @if ($firstError === $field) autofocus @endif class="form-field mt-2">
                        @endif
                        @error($field)
                            <p id="{{ $field }}-error" class="mt-2 text-[15px] font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
                <div class="flex flex-wrap gap-3 sm:col-span-2">
                    <p role="alert" data-send-error hidden class="w-full border-l-4 border-red-700 bg-red-50 px-5 py-4 text-base font-medium text-red-800"></p>
                    <button type="submit" class="btn cursor-pointer bg-ink text-white hover:bg-vu disabled:opacity-60">{{ $labels->text('contact_submit') }} <x-arrow /></button>
                    <button type="reset" class="btn cursor-pointer border border-ink text-ink hover:bg-ink hover:text-white">{{ $labels->text('contact_reset') }}</button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4 lg:col-start-9">
            <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">{{ $labels->text('contact_details_title') }}</h2>
            <dl class="mt-5 border-b border-rule text-base">
                @foreach ([
                    ...array_map(fn (array $campus): array => [$campus['name'], $campus['phones'], ''], $contact['campuses']),
                    [$labels->text('contact_mobile_label'), $contact['mobile'], $contact['whatsapp']],
                    [$labels->text('label_email'), $contact['email'], 'mailto:'.$contact['email']],
                    [$labels->text('contact_vu_email_label'), $contact['vu_email'], 'mailto:'.$contact['vu_email']],
                ] as [$label, $value, $url])
                    <div class="border-t border-rule py-3">
                        <dt class="text-[15px] text-prose">{{ $label }}</dt>
                        <dd class="font-medium text-ink">
                            @if (is_array($value))
                                <x-phones :numbers="$value" link="inline-flex min-h-8 items-center transition-colors hover:text-vu hover:underline" />
                            @else
                                <a href="{{ $url }}" @if (str_starts_with($url, 'https')) target="_blank" rel="noopener" @endif class="inline-flex min-h-8 items-center transition-colors hover:text-vu hover:underline">{{ $value }}</a>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="border-t border-rule">
        <div class="shell section-space">
            <h2 data-reveal="up" class="heading-section mb-10 text-ink lg:mb-14">{{ $labels->text('contact_campuses_title') }}</h2>
            @include('partials.campus-contacts')
        </div>
    </section>

    @include('partials.page-notices')
@endsection
