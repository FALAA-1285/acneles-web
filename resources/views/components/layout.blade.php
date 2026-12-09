{{--
    Kerangka semua halaman (padanan src/app/layout.tsx).

    Props:
    - judul        : judul tab → "Judul · AcneLens"; kosongkan untuk "AcneLens"
    - deskripsi    : meta description (default: deskripsi situs)
    - smoothScroll : aktifkan Lenis + muat gambar lebih awal (resources/js/motion/smooth-scroll.js)
    - halaman      : bungkus isi dengan <div> halaman (dimatikan di halaman galat, sama seperti versi lama)
--}}
@props([
    'judul' => null,
    'deskripsi' => 'Klasifikasi jerawat papula, pustula, dan kulit normal dari foto kulit menggunakan SURF, HOG, dan SVM.',
    'smoothScroll' => false,
    'halaman' => true,
])
<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul ? $judul.' · AcneLens' : 'AcneLens' }}</title>
    <meta name="description" content="{{ $deskripsi }}">
    <link rel="icon" href="/favicon.ico" sizes="any">
    @include('partials.skrip-kepala')
    {{-- Tanpa JavaScript, animasi reveal tidak pernah dipicu — tampilkan kontennya langsung --}}
    <noscript><style>[data-reveal],[data-reveal="buka"]>*,[data-reveal] .baris>span{opacity:1!important;transform:none!important;clip-path:none!important}</style></noscript>
    @stack('preload')
    {{-- Ambil halaman lain lebih dulu saat link disentuh/di-hover, seperti prefetch <Link> Next.js --}}
    <script type="speculationrules">
        {"prefetch":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":"/api/*"}}]},"eagerness":"moderate"}]}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans" @if ($smoothScroll) data-smooth-scroll @endif>
    <x-preloader />
    @if ($halaman)
        <div>{{ $slot }}</div>
    @else
        {{ $slot }}
    @endif
</body>
</html>
