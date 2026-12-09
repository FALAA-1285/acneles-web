{{--
    Menambahkan kelas `.is-in` saat elemen masuk viewport (sekali saja) —
    diurus resources/js/motion/reveal.js. Gaya animasinya ada di app.css ([data-reveal="..."]).
    varian: up | fade | buka | scale | lines (untuk "lines", bungkus tiap baris dengan <x-baris>).
--}}
@props(['as' => 'div', 'varian' => 'up', 'delay' => 0])
<{{ $as }} data-reveal="{{ $varian }}" {{ $attributes->merge(['style' => '--reveal-delay:'.$delay.'ms']) }}>{{ $slot }}</{{ $as }}>
