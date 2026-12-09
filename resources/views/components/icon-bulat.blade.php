{{-- Ikon di dalam lingkaran (default putih). size: sm | md | lg. Kelas latar bisa diganti lewat atribut class. --}}
@props(['size' => 'md'])
@php
    $ukuran = ['sm' => 'size-10', 'md' => 'size-12', 'lg' => 'size-14'][$size];
@endphp
<span class="inline-flex shrink-0 items-center justify-center rounded-full text-ink {{ $ukuran }} {{ $attributes->get('class', 'bg-white') }}" {{ $attributes->except('class') }}>{{ $slot }}</span>
