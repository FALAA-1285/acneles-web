{{--
    Halaman daftar jurnal: intro + kolase artikel.

    Pola kolase berulang setiap 5 artikel (layar lebar):
     1 — kiri, setengah lebar, foto tinggi
     2, 3 — berdampingan di kanan, lebih kecil
     4 — kiri, sangat tinggi
     5 — kanan, turun jauh ke bawah
--}}
@php
    $pola = [
        ['kolom' => 'lg:col-span-6', 'foto' => 'aspect-[4/5] lg:aspect-auto lg:h-[38rem]', 'geser' => ''],
        ['kolom' => 'lg:col-span-4 lg:col-start-5', 'foto' => 'aspect-[4/5] lg:aspect-auto lg:h-[28rem]', 'geser' => 'lg:mt-24'],
        ['kolom' => 'lg:col-span-4 lg:col-start-9', 'foto' => 'aspect-[4/5] lg:aspect-auto lg:h-[28rem]', 'geser' => 'lg:mt-24'],
        ['kolom' => 'lg:col-span-5', 'foto' => 'aspect-[4/5] lg:aspect-auto lg:h-[46rem]', 'geser' => 'lg:mt-24'],
        ['kolom' => 'lg:col-span-6 lg:col-start-7', 'foto' => 'aspect-[4/5] lg:aspect-auto lg:h-[36rem]', 'geser' => 'lg:mt-[22rem]'],
    ];
@endphp
<x-layout judul="Jurnal" deskripsi="Bacaan pilihan tentang merawat kulit, mengatasi jerawat, dan penelitian yang menjadi dasar AcneLens." smooth-scroll>
    <x-site-header aktif="jurnal" />

    <main class="overflow-x-clip">
        {{-- ---------- Intro ---------- --}}
        <section class="relative mx-auto max-w-[1280px] px-5 pt-24 text-center sm:px-6 sm:pt-32">
            <x-reveal as="h1" varian="lines" class="text-[clamp(52px,9vw,128px)] leading-[0.82] font-normal tracking-[-0.04em] text-ink"><x-baris><span class="serif-em text-[1.25em]">bacaan</span></x-baris><x-baris><span class="uppercase">jurnal</span></x-baris></x-reveal>
            <x-reveal :delay="250" class="mx-auto mt-8 max-w-[520px]">
                <p class="leading-relaxed text-muted">
                    Bacaan pilihan tentang merawat kulit, mengatasi jerawat, dan penelitian yang menjadi dasar
                    AcneLens. Setiap artikel tertaut ke sumber aslinya.
                </p>
            </x-reveal>

            {{-- Garis lengkung dekoratif + tombol panah ke bawah --}}
            <x-reveal varian="fade" class="pointer-events-none absolute top-[12%] -right-[6%] hidden w-[42%] lg:block">
                <svg viewBox="0 0 600 300" fill="none" class="garis-anim h-auto w-full text-ink/60" aria-hidden="true"><path pathLength="1" d="M10 40 C 180 -10, 420 10, 520 120 C 600 210, 560 290, 470 296" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"></path></svg>
            </x-reveal>
            <x-reveal :delay="400" class="mt-12 flex justify-center">
                <x-tombol-turun href="#daftar" label="Lihat daftar bacaan" />
            </x-reveal>
        </section>

        {{-- ---------- Kolase artikel ---------- --}}
        <section id="daftar" class="mx-auto max-w-[1280px] scroll-mt-24 px-5 pt-20 pb-24 sm:px-6 sm:pt-28 sm:pb-32">
            <div class="grid grid-cols-12 items-start gap-x-8 gap-y-16">
                @foreach ($daftar as $i => $a)
                    @php($p = $pola[$i % count($pola)])
                    <x-reveal :delay="($i % 2) * 120" class="col-span-12 {{ $p['kolom'] }} {{ $p['geser'] }}">
                        <a href="{{ route('jurnal.artikel', $a['slug']) }}" class="group block">
                            <div class="relative">
                                <x-jurnal.foto-jurnal :slug="$a['slug']" :src="$a['gambar']" zoom-hover :priority="$i === 0" class="w-full {{ $p['foto'] }}" />
                                <span class="absolute top-4 left-4 rounded-full bg-white/90 px-3.5 py-1.5 text-[11px] tracking-[0.06em] text-ink uppercase backdrop-blur">{{ $a['kategori'] }}</span>
                            </div>

                            <h2 class="mt-6 max-w-[34rem] text-[clamp(22px,2.2vw,28px)] leading-[1.2] font-normal tracking-[-0.015em] text-ink decoration-1 underline-offset-[6px] group-hover:underline">{{ $a['judul'] }}</h2>
                            <p class="mt-3 max-w-[34rem] text-[15px] leading-relaxed text-muted">{{ $a['ringkas'] }}</p>
                            <div class="mt-6 flex max-w-[34rem] items-center justify-between gap-4 text-xs text-muted">
                                <span>{{ $a['sumber'] }}@isset($a['tahun']) · {{ $a['tahun'] }}@endisset</span>
                                <span class="inline-flex shrink-0 items-center gap-1.5 font-semibold tracking-[0.08em] text-ink uppercase">Baca<span class="transition-transform duration-500 ease-halus group-hover:translate-x-1">→</span></span>
                            </div>
                        </a>
                    </x-reveal>
                @endforeach
            </div>

            <x-reveal class="mt-28 flex flex-col items-center gap-6 border-t border-ink/10 pt-14 text-center">
                <p class="max-w-[560px] text-sm leading-relaxed text-muted">
                    Artikel di atas ditulis oleh pihak lain dan dibuka di situs aslinya. Untuk keluhan kulit yang
                    serius, tetap konsultasikan ke dokter kulit.
                </p>
                <x-pill-link :href="route('cek')">Coba cek kulitmu</x-pill-link>
            </x-reveal>
        </section>
    </main>

    <x-footer-situs />
</x-layout>
