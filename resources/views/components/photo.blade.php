@props(['path', 'alt', 'sizes' => '100vw', 'widths' => [480, 800, 1200], 'eager' => false])

@php($srcset = \App\Services\ResponsiveImage::srcset($path, $widths))
<img src="{{ asset($path) }}"
     @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
     alt="{{ $alt }}"
     @if ($eager) fetchpriority="high" @else loading="lazy" @endif
     decoding="async"
     {{ $attributes }}>
