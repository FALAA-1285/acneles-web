{{--
    Menggeser isi secara vertikal mengikuti scroll (resources/js/motion/parallax.js).
    speed 0.1–0.3 cocok untuk gambar; nilai negatif = bergerak berlawanan arah.
    hanyaLebar = parallax hanya aktif di layar ≥ 1024px.
--}}
@props(['speed' => 0.15, 'hanyaLebar' => false])
<div data-parallax="{{ $speed }}" @if ($hanyaLebar) data-parallax-lebar @endif {{ $attributes->class(['will-change-transform']) }}>{{ $slot }}</div>
