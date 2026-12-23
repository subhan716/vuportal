@extends('layouts.app')

@section('title', 'Contact Us - Computer Connection Institute VU Sialkot')

@section('hero')
    <x-page-hero title="Contact us" lead="Visit either campus, or send us a question." photo="data1/images/slider01.jpg" alt="Curved glass front of the Virtual University building at City Tower, Sialkot" focus="55%" />
@endsection

@section('content')
    <x-section-nav group="about" />

    <section id="inquiry-form" class="shell section-space grid gap-x-10 gap-y-16 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <h2 class="heading-section text-ink">Send an inquiry</h2>

            @if (session('success'))
                <p role="status" class="mt-8 border-l-4 border-gold bg-paper px-5 py-4 text-base font-medium text-ink">{{ session('success') }}</p>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="mt-8 grid gap-6 sm:grid-cols-2">
                @csrf
                @php($firstError = $errors->keys()[0] ?? null)
                @foreach ([
                    ['name', 'Complete name', 'text', 'name', 120, true],
                    ['phone', 'Contact no.', 'tel', 'tel', 50, false],
                    ['email', 'Email address', 'email', 'email', 150, true],
                    ['inquiry', 'Inquiry', 'textarea', 'off', 2000, true],
                ] as [$field, $label, $type, $autocomplete, $maxLength, $required])
                    <div @class(['sm:col-span-2' => in_array($field, ['email', 'inquiry'])])>
                        <label for="{{ $field }}" class="block text-base font-medium text-ink">{{ $label }} @unless ($required)<span class="font-normal text-prose">(optional)</span>@endunless</label>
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
                    <button type="submit" class="btn cursor-pointer bg-ink text-white hover:bg-vu">Submit <x-arrow /></button>
                    <button type="reset" class="btn cursor-pointer border border-ink text-ink hover:bg-ink hover:text-white">Reset</button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4 lg:col-start-9">
            <h2 class="font-display text-2xl font-medium tracking-[-0.03em] text-ink">Call, message or email</h2>
            <dl class="mt-5 border-b border-rule text-base">
                @foreach ([
                    ...array_map(fn (array $campus): array => [$campus['name'], $campus['phone'], 'tel:'.$campus['tel']], $contact['campuses']),
                    ['Mobile and WhatsApp', $contact['mobile'], $contact['whatsapp']],
                    ['Email', $contact['email'], 'mailto:'.$contact['email']],
                    ['VU email', $contact['vu_email'], 'mailto:'.$contact['vu_email']],
                ] as [$label, $value, $url])
                    <div class="border-t border-rule py-3">
                        <dt class="text-[15px] text-prose">{{ $label }}</dt>
                        <dd class="font-medium text-ink">
                            <a href="{{ $url }}" @if (str_starts_with($url, 'https')) target="_blank" rel="noopener" @endif class="inline-flex min-h-8 items-center transition-colors hover:text-vu hover:underline">{{ $value }}</a>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="border-t border-rule">
        <div class="shell section-space">
            <h2 data-reveal="up" class="heading-section mb-10 text-ink lg:mb-14">Our campuses</h2>
            @include('partials.campus-contacts')
        </div>
    </section>

    @include('partials.page-notices')
@endsection
