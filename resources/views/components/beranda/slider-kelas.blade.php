{{--
    Judul blok + tombol panah bulat besar (menggeser kartu) + deretan kartu yang
    "bocor" ke tepi kanan layar, dengan garis progres tipis di bawahnya.
    Slot `judul` = judul blok; slot utama = kartu-kartu (masing-masing ber-atribut data-slide).
    Perilakunya di resources/js/komponen/slider-kelas.js.
--}}
<div data-slider-kelas>
    <div class="flex items-end justify-between gap-6 pr-5 sm:pr-6 lg:pr-[max(24px,calc((100vw-1280px)/2+24px))]">
        {{ $judul }}
        <button type="button" data-slider-tombol aria-label="Kartu berikutnya" class="group flex size-14 shrink-0 cursor-pointer items-center justify-center rounded-full bg-ink text-white transition-all duration-700 ease-halus hover:scale-110 sm:size-16">
            <span data-slider-panah class="transition-transform duration-700 ease-halus"><x-icon nama="arrow-right" :size="20" /></span>
        </button>
    </div>

    <div data-slider-track role="region" aria-label="Daftar kondisi kulit" tabindex="0" data-lenis-prevent-wheel class="tanpa-scrollbar mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pr-5 pb-2 sm:pr-6">
        {{ $slot }}
    </div>

    <div class="mt-8 mr-5 h-px bg-ink/15 sm:mr-6 lg:mr-[max(24px,calc((100vw-1280px)/2+24px))]">
        <div data-slider-progres class="h-full bg-ink transition-[width] duration-500 ease-halus" style="width:14%"></div>
    </div>
</div>
