{{--
    Ikon garis 24×24 (padanan src/components/icons.tsx di versi Next.js).
    Pemakaian: <x-icon nama="arrow-right" :size="14" class="..." />
--}}
@props(['nama', 'size' => 18])
@php
    $isi = [
        'arrow-right' => '<path d="M5 12h14"></path><path d="M13 6l6 6-6 6"></path>',
        'upload' => '<path d="M12 16V4"></path><path d="M7 9l5-5 5 5"></path><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"></path>',
        'image' => '<rect x="3" y="5" width="18" height="14" rx="3"></rect><circle cx="9" cy="10" r="2"></circle><path d="M21 16l-5-5-8 8"></path>',
        'camera' => '<path d="M4 8h3l2-3h6l2 3h3a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"></path><circle cx="12" cy="13" r="3.5"></circle>',
        'check' => '<path d="M5 12.5l4.5 4.5L19 7"></path>',
        'close' => '<path d="M6 6l12 12"></path><path d="M18 6L6 18"></path>',
        'focus' => '<path d="M4 8V5a1 1 0 0 1 1-1h3"></path><path d="M16 4h3a1 1 0 0 1 1 1v3"></path><path d="M20 16v3a1 1 0 0 1-1 1h-3"></path><path d="M8 20H5a1 1 0 0 1-1-1v-3"></path><circle cx="12" cy="12" r="3"></circle>',
        'sun' => '<circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path>',
        'ban' => '<circle cx="12" cy="12" r="8"></circle><path d="M6.5 6.5l11 11"></path>',
        'shield' => '<path d="M12 3l7 3v5c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6z"></path>',
        'shield-plus' => '<path d="M12 3l7 3v5c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6z"></path><path d="M12 9v6"></path><path d="M9 12h6"></path>',
        'drop' => '<path d="M12 3c3 4 6 7.5 6 11a6 6 0 0 1-12 0c0-3.5 3-7 6-11z"></path>',
        'info' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path>',
        'refresh' => '<path d="M20 12a8 8 0 1 1-2.3-5.6"></path><path d="M20 4v5h-5"></path>',
        // ikon klasifikasi: dua kelompok titik yang dipisah garis
        'split' => '<path d="M4 20L20 4"></path><circle cx="7" cy="8" r="1.6"></circle><circle cx="10" cy="5" r="1.6"></circle><circle cx="15" cy="18" r="1.6"></circle><circle cx="18" cy="14" r="1.6"></circle>',
    ];
@endphp
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>{!! $isi[$nama] !!}</svg>
