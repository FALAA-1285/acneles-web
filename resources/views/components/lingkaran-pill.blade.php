{{-- Lingkaran berisi ikon di ujung kanan <x-pill-link> / <x-pill-button>. --}}
@props(['varian' => 'gelap', 'icon' => null, 'putar' => false])
@php
    $warna = [
        'gelap' => 'bg-white text-ink',
        'terang' => 'bg-ink text-white',
        'garis' => 'bg-ink text-white',
        'kaca' => 'bg-ink text-white',
    ][$varian];
@endphp
<span @class(['inline-flex size-10 shrink-0 items-center justify-center rounded-full transition-transform duration-500 ease-halus group-hover:scale-110', 'group-hover:-rotate-45' => $putar, $warna])>@if ($icon)<x-icon :nama="$icon" />@else<x-icon nama="arrow-right" :size="14" />@endif</span>
