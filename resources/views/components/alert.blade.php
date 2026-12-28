{{-- The message after a visitor sends a form: what was done, or why it was not. --}}
@if (session('success'))
    <p role="status" {{ $attributes->class('border-l-4 border-gold bg-paper px-5 py-4 text-base font-medium text-ink') }}>{{ session('success') }}</p>
@elseif (session('error') || $errors->any())
    <p role="alert" {{ $attributes->class('border-l-4 border-red-700 bg-red-50 px-5 py-4 text-base font-medium text-red-800') }}>{{ session('error') ?? 'Your message was not sent yet. Please correct the '.($errors->count() === 1 ? 'box' : 'boxes').' marked in red below.' }}</p>
@endif
