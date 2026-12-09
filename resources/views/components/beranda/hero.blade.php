{{--
    Hero beranda: video latar dengan parallax + judul per baris + CTA mengambang.
    Perilakunya (pilih video HP/desktop, jeda saat tak terlihat, parallax, animasi
    setelah preloader) ada di resources/js/komponen/hero.js.
--}}
@use('App\Data\Gambar')
<section id="intro" data-hero
    data-video="{{ Gambar::HERO_VIDEO }}" data-video-mobile="{{ Gambar::HERO_VIDEO_MOBILE }}"
    data-poster="{{ Gambar::HERO_POSTER }}" data-poster-mobile="{{ Gambar::HERO_POSTER_MOBILE }}"
    class="relative flex h-[100dvh] min-h-[560px] w-full items-center justify-center overflow-hidden bg-blush">
    {{-- VIDEO LATAR DENGAN PARALLAX --}}
    <div class="pointer-events-none absolute inset-0 h-full w-full overflow-hidden">
        <div class="absolute inset-0 z-[2] bg-black/30"></div>

        <div data-hero-video class="absolute -top-[12%] left-0 h-[124%] w-full will-change-transform">
            {{-- Poster saja sampai skrip memilih SATU video (HP atau desktop), jadi browser tidak mengunduh keduanya --}}
            <picture>
                <source media="(max-width: 767px)" srcset="{{ Gambar::HERO_POSTER_MOBILE }}">
                <img src="{{ Gambar::HERO_POSTER }}" alt="" class="h-full w-full object-cover">
            </picture>
        </div>
    </div>

    {{-- JUDUL --}}
    <div data-hero-teks class="relative z-[3] mx-auto mb-16 flex max-w-[960px] flex-col items-center px-5 text-center will-change-transform sm:mb-20 md:mb-28 md:px-6">
        <h1 class="text-[clamp(36px,8.5vw,90px)] font-normal leading-[1.08] tracking-[-0.035em] text-white sm:leading-[1.04]">
            <span class="block overflow-hidden">
                <span data-muat="translate-y-0" data-belum="translate-y-[115%]" class="block transition-transform duration-1200 ease-halus motion-reduce:transition-none translate-y-[115%]">Kenali Jenis <span class="serif-em">Jerawatmu</span></span>
            </span>
            <span class="block overflow-hidden">
                <span data-muat="translate-y-0" data-belum="translate-y-[115%]" class="block transition-transform delay-150 duration-1200 ease-halus motion-reduce:transition-none translate-y-[115%]">dari Satu <span class="serif-em">Foto</span></span>
            </span>
        </h1>
    </div>

    {{-- CTA MENGAMBANG --}}
    <div class="absolute bottom-[5%] left-1/2 z-[3] w-[calc(100%-2.5rem)] max-w-[460px] -translate-x-1/2 sm:bottom-[6%]">
        <div data-muat="translate-y-0 scale-100 opacity-100" data-belum="translate-y-8 scale-90 opacity-0" class="transition-all delay-350 duration-1200 ease-halus motion-reduce:transition-none translate-y-8 scale-90 opacity-0">
            <a href="{{ route('cek') }}" class="group relative flex items-center justify-between rounded-full border border-white/60 bg-[#ffffffe6] py-2 pr-2 pl-5 text-ink shadow-[0_20px_50px_rgba(0,0,0,0.25)] transition-all duration-300 hover:bg-white hover:shadow-[0_25px_60px_rgba(0,0,0,0.38)] sm:py-2.5 sm:pr-2.5 sm:pl-7">
                <span class="text-[11px] font-semibold tracking-[0.08em] text-ink uppercase underline decoration-ink/40 underline-offset-4 transition-colors group-hover:decoration-ink sm:text-[13px] sm:tracking-[0.1em]">MULAI CEK KULIT SEKARANG</span>
                <span class="flex size-10 items-center justify-center rounded-full bg-[#3b3b3b] text-white shadow-sm transition-transform duration-300 ease-out group-hover:scale-110 sm:size-12"><x-icon nama="arrow-right" :size="15" /></span>
            </a>
        </div>
    </div>
</section>
