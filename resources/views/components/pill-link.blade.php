{{--
    Tombol pill berisi teks dan panah di dalam lingkaran (berupa link).
    varian: gelap (latar gelap) · terang (putih bergaris tepi) ·
            garis (transparan bergaris tepi, untuk latar berwarna) · kaca (putih transparan di atas foto)
    icon: nama ikon <x-icon> pengganti panah (tanpa icon, panah berputar saat hover).
--}}
@props(['href', 'varian' => 'gelap', 'icon' => null])
@php
    $pill = [
        'gelap' => 'bg-ink text-white',
        'terang' => 'border border-ink/20 bg-white text-ink hover:border-ink',
        'garis' => 'border border-ink/25 text-ink hover:border-ink',
        'kaca' => 'bg-white/90 text-ink backdrop-blur-xl',
    ][$varian];
@endphp
<a href="{{ $href }}" {{ $attributes->class(['group inline-flex min-h-14 items-center justify-between gap-5 rounded-full py-2 pr-2 pl-6 text-xs font-semibold tracking-[0.1em] uppercase transition-all duration-500 ease-halus hover:shadow-[0_16px_40px_rgba(0,0,0,0.14)]', $pill]) }}><span class="link-garis pb-0.5">{{ $slot }}</span><x-lingkaran-pill :varian="$varian" :icon="$icon" :putar="! $icon" /></a>
