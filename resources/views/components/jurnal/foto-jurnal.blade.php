{{--
    Foto jurnal yang "membesar" mulus antara kartu daftar dan halaman artikel
    (View Transitions — lihat resources/js/motion/transisi-halaman.js).
    utama = foto utama di halaman artikel (pasangan saat kembali ke daftar).
--}}
@props(['slug', 'src', 'priority' => false, 'zoomHover' => false, 'utama' => false])
<div data-vt-foto="{{ $slug }}" @if ($utama) data-vt-utama @endif {{ $attributes->class(['relative overflow-hidden bg-[#f0ebe5]']) }}><x-gambar :src="$src" :priority="$priority" @class(['object-cover', 'scale-110 transition-transform duration-[1.2s] ease-halus group-hover:scale-100' => $zoomHover]) /></div>
