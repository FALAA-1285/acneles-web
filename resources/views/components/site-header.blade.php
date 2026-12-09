{{--
    Header situs + panel menu HP. Perilakunya di resources/js/komponen/site-header.js.

    Props:
    - aktif  : beranda | cek | jurnal | tentang — kosongkan untuk halaman di luar menu (mis. 404)
    - varian : standar | hero — "hero": menempel di atas, transparan di atas foto/video,
               putih setelah di-scroll, dan sembunyi saat menggulir ke bawah

    Kelas yang berubah sesuai state ditulis sebagai pasangan atribut:
    data-terang / data-gelap (teks putih di atas hero ↔ teks gelap) dan
    data-buka / data-tutup (menu HP terbuka ↔ tertutup). Kelas di atribut class
    adalah keadaan awal saat halaman dimuat.
--}}
@props(['aktif' => null, 'varian' => 'standar'])
@php
    $menu = [
        ['href' => route('beranda'), 'label' => 'Beranda', 'id' => 'beranda', 'no' => '01'],
        ['href' => route('cek'), 'label' => 'Cek kulit', 'id' => 'cek', 'no' => '02'],
        ['href' => route('jurnal'), 'label' => 'Jurnal', 'id' => 'jurnal', 'no' => '03'],
        ['href' => route('tentang'), 'label' => 'Tentang', 'id' => 'tentang', 'no' => '04'],
    ];
    $isHero = $varian === 'hero';
    // Putih (teks terang) hanya saat di atas hero dan belum di-scroll
    $terang = $isHero;
    $pilih = fn (string $kelasTerang, string $kelasGelap): string => $terang ? $kelasTerang : $kelasGelap;
    // Garis bawah tipis yang "tergambar" dari kiri saat hover; penuh saat halaman aktif
    $garisLink = 'relative before:pointer-events-none before:absolute before:top-full before:left-0 before:mt-1 before:h-px before:w-full before:bg-current before:transition-transform before:duration-500 before:ease-halus';
@endphp
<header data-site-header data-varian="{{ $varian }}"
    data-sembunyi="-translate-y-[120%]" data-tampil="translate-y-0"
    @if ($isHero) data-terang="bg-transparent" data-gelap="bg-white shadow-[0_0_10px_2px_rgba(184,184,184,0.17)]" @endif
    style="view-transition-name:site-header"
    @class([
        'top-0 right-0 left-0 z-50 transition-[background-color,box-shadow,transform] duration-[800ms] ease-halus translate-y-0',
        'fixed bg-transparent' => $isHero,
        'sticky bg-white' => ! $isHero,
    ])>
    <nav aria-label="Navigasi utama" class="relative mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-5 py-4 sm:px-6 sm:py-5">
        {{-- Hamburger — kiri di HP --}}
        <button type="button" data-tombol-menu aria-label="Buka menu" aria-expanded="false" aria-controls="menu-mobile" class="relative z-[60] flex h-10 w-9 cursor-pointer flex-col items-start justify-center gap-[5px] md:hidden">
            <span data-terang="bg-white" data-gelap="bg-ink" data-buka="translate-y-[3.5px] scale-x-80 rotate-[40deg]" data-tutup="" class="block h-[2px] w-[30px] transition-all duration-700 ease-halus {{ $pilih('bg-white', 'bg-ink') }}"></span>
            <span data-terang="bg-white" data-gelap="bg-ink" data-buka="-translate-y-[3.5px] scale-x-80 -rotate-[40deg]" data-tutup="" class="block h-[2px] w-[30px] transition-all duration-700 ease-halus {{ $pilih('bg-white', 'bg-ink') }}"></span>
        </button>

        {{-- Logo — tengah di HP, kiri di desktop --}}
        <a href="{{ route('beranda') }}" data-logo data-terang="text-white" data-gelap="text-ink" class="relative z-[60] no-underline transition-colors duration-700 ease-halus max-md:absolute max-md:left-1/2 max-md:-translate-x-1/2 {{ $pilih('text-white', 'text-ink') }}"><x-wordmark /></a>

        {{-- Menu desktop — di tengah --}}
        <ul class="absolute left-1/2 hidden -translate-x-1/2 items-center gap-12 md:flex">
            @foreach ($menu as $m)
                @php($aktifIni = $m['id'] === $aktif)
                <li>
                    <a href="{{ $m['href'] }}" @if ($aktifIni) aria-current="page" @endif data-terang="text-white" data-gelap="text-ink" class="{{ $garisLink }} text-xs font-semibold tracking-[0.06em] whitespace-nowrap uppercase transition-colors duration-700 ease-halus {{ $pilih('text-white', 'text-ink') }} {{ $aktifIni ? 'before:origin-left before:scale-x-100' : 'before:origin-right before:scale-x-0 hover:before:origin-left hover:before:scale-x-100' }}">{{ $m['label'] }}</a>
                </li>
            @endforeach
        </ul>

        {{-- CTA — kanan --}}
        <div class="relative z-[60] flex min-h-10 items-center">
            @if ($aktif !== 'cek')
                <a href="{{ route('cek') }}" data-terang="bg-white text-ink" data-gelap="bg-ink text-white" class="group inline-flex items-center gap-2.5 rounded-full py-1.5 pr-1.5 pl-4 text-[11px] font-semibold tracking-[0.08em] uppercase transition-colors duration-700 ease-halus sm:gap-3 sm:pl-5 sm:text-xs {{ $pilih('bg-white text-ink', 'bg-ink text-white') }}">
                    <span class="hidden sm:inline">Mulai cek</span>
                    <span class="sm:hidden">Cek</span>
                    <span aria-hidden="true" data-terang="bg-ink/25" data-gelap="bg-white/30" class="h-4 w-px {{ $pilih('bg-ink/25', 'bg-white/30') }}"></span>
                    <span data-terang="bg-ink text-white" data-gelap="bg-white text-ink" class="inline-flex size-7 items-center justify-center rounded-full transition-transform duration-500 ease-halus group-hover:-rotate-45 sm:size-8 {{ $pilih('bg-ink text-white', 'bg-white text-ink') }}"><x-icon nama="arrow-right" :size="13" /></span>
                </a>
            @endif
        </div>
    </nav>
</header>

{{-- Panel menu HP: putih, meluncur dari kiri --}}
<div id="menu-mobile" aria-hidden="true" data-buka="translate-x-0" data-tutup="pointer-events-none -translate-x-full" class="fixed inset-0 z-40 flex flex-col bg-white px-5 pt-[16vh] pb-10 transition-transform duration-[800ms] ease-halus md:hidden pointer-events-none -translate-x-full">
    <ul class="flex flex-col gap-1">
        @foreach ($menu as $m)
            @php($aktifIni = $m['id'] === $aktif)
            <li data-menu-item data-buka="translate-y-0 opacity-100" data-tutup="translate-y-4 opacity-0" class="transition-all duration-700 ease-halus translate-y-4 opacity-0" style="transition-delay:0ms">
                <a href="{{ $m['href'] }}" tabindex="-1" class="flex items-baseline justify-between border-b border-ink/10 py-4">
                    <span @class(['text-[40px] leading-none font-normal tracking-[-0.03em]', 'serif-em text-ink' => $aktifIni, 'text-ink/80' => ! $aktifIni])>{{ $m['label'] }}</span>
                    <span class="font-mono text-xs text-muted">{{ $m['no'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    <p class="mt-auto max-w-[260px] text-xs leading-relaxed text-muted">
        Klasifikasi papula, pustula, dan kulit normal dari satu foto.
    </p>
</div>
