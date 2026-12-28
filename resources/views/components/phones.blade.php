{{-- Phone numbers below each other, each with its own link to call it --}}
@props(['numbers', 'link' => ''])

<ul {{ $attributes }}>
    @foreach ($numbers as $number)
        <li><a href="tel:{{ $number['tel'] }}" class="whitespace-nowrap {{ $link }}">{{ $number['label'] }}</a></li>
    @endforeach
</ul>
