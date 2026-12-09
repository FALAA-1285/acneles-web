{{--
    Pengganti <Image fill> dari next/image: gambar mengisi penuh induknya
    (induk harus relative/absolute). priority = gambar utama di atas lipatan:
    dimuat segera dan di-preload di <head>.
--}}
@props(['src', 'alt' => '', 'priority' => false])
@if ($priority)
    @push('preload')
        <link rel="preload" as="image" href="{{ $src }}" fetchpriority="high">
    @endpush
@endif
<img alt="{{ $alt }}" loading="{{ $priority ? 'eager' : 'lazy' }}" @if ($priority) fetchpriority="high" @endif decoding="async" {{ $attributes }} src="{{ $src }}" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent">
