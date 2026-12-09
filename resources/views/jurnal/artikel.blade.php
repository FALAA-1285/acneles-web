{{-- Halaman satu artikel jurnal. $a = artikel ini, $berikutnya = artikel sesudahnya. --}}
@use('App\Data\Jurnal')
<x-layout :judul="$a['judul']" :deskripsi="$a['ringkas']" smooth-scroll>
    <x-site-header aktif="jurnal" varian="hero" />

    <main class="overflow-x-clip">
        <article>
            {{-- ---------- Foto utama satu layar (ber-morph dari kartu) ---------- --}}
            <div class="relative h-[62vh] w-full overflow-hidden lg:h-screen">
                <x-parallax :speed="0.14" class="absolute -inset-y-[12%] inset-x-0">
                    <x-jurnal.foto-jurnal :slug="$a['slug']" :src="$a['gambar']" priority utama class="h-full w-full" />
                </x-parallax>
                <div class="pointer-events-none absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-black/35 to-transparent"></div>
            </div>

            {{-- ---------- Blok judul gelap: menumpuk ke atas foto, bablas ke kanan ---------- --}}
            <div class="relative z-10 -mt-24 sm:-mt-40 lg:-mt-[22vh]">
                <div class="ml-5 bg-[#232323] text-white sm:ml-6 lg:ml-[max(24px,calc((100vw-1280px)/2+24px))]">
                    <div class="max-w-[1000px] px-6 pt-12 pb-14 sm:px-12 sm:pt-16 sm:pb-20 lg:min-h-[44rem] lg:px-20 lg:pt-24">
                        <x-reveal varian="fade">
                            <ul class="flex flex-wrap gap-x-10 gap-y-2 text-sm text-white/65">
                                <li><time datetime="{{ Jurnal::TANGGAL_TULIS_ISO }}">{{ Jurnal::TANGGAL_TULIS }}</time></li>
                                <li>Oleh Tim AcneLens</li>
                                <li>{{ $a['kategori'] }}</li>
                            </ul>
                        </x-reveal>

                        <x-reveal as="h1" varian="lines" :delay="150" class="mt-12 text-[clamp(38px,5.6vw,84px)] leading-[0.95] font-normal tracking-[-0.035em] text-balance lg:mt-16"><x-baris>{{ $a['judul'] }}</x-baris></x-reveal>

                        <x-reveal :delay="350">
                            <p class="mt-10 max-w-[80%] text-[clamp(18px,1.6vw,22px)] leading-[1.35] text-white/65">{{ $a['ringkas'] }}</p>
                            <div class="mt-14 flex flex-wrap items-center gap-5">
                                <span class="border-b border-white/40 pb-0.5 text-xs font-semibold tracking-[0.12em] text-white/80 uppercase">Bagikan</span>
                                <x-jurnal.bagikan :judul="$a['judul']" gelap />
                                <span class="ml-auto text-sm text-white/50">{{ $a['menitBaca'] }} menit baca</span>
                            </div>
                        </x-reveal>
                    </div>
                </div>
            </div>

            {{-- ---------- Tombol ke isi ---------- --}}
            <div class="mx-auto mt-14 flex max-w-[1280px] justify-center px-5 sm:px-6">
                <x-tombol-turun href="#isi" label="Mulai membaca" varian="garis" />
            </div>

            {{-- ---------- Isi artikel + kolom bagikan menempel di kanan ---------- --}}
            <div id="isi" class="relative scroll-mt-24">
                <div class="pointer-events-none absolute inset-y-0 right-[6%] hidden xl:block">
                    <div class="pointer-events-auto sticky top-[30vh] mt-24">
                        <x-jurnal.bagikan :judul="$a['judul']" tegak />
                    </div>
                </div>

                <div class="mx-auto max-w-[60rem] px-5 pt-16 pb-10 sm:px-10 lg:px-20 lg:pt-24">
                    <x-jurnal.isi-artikel :isi="$a['isi']" />

                    {{-- sumber --}}
                    <x-reveal class="mt-16 flex flex-col gap-4 border-y border-ink/10 py-8 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <span class="text-[11px] tracking-[0.12em] text-muted uppercase">Sumber</span>
                            <p class="mt-1 text-[15px] text-ink">{{ $a['sumber'] }}@isset($a['tahun']) · {{ $a['tahun'] }}@endisset</p>
                        </div>
                        <a href="{{ $a['href'] }}" target="_blank" rel="noopener noreferrer" class="link-garis self-start pb-0.5 text-xs font-semibold tracking-[0.1em] text-ink uppercase sm:self-auto">Baca sumber asli ↗</a>
                    </x-reveal>
                    <p class="mt-6 text-xs leading-relaxed text-muted">
                        Ringkasan ini ditulis oleh tim AcneLens berdasarkan sumber di atas dan hanya bersifat
                        informasi umum, bukan pengganti saran dokter.
                    </p>
                    <div class="mt-8 xl:hidden">
                        <x-jurnal.bagikan :judul="$a['judul']" />
                    </div>
                </div>
            </div>
        </article>

        {{-- ---------- Bacaan berikutnya ---------- --}}
        <section class="mx-auto max-w-[1280px] px-5 pt-16 pb-28 sm:px-6 sm:pb-36">
            <div class="h-px bg-ink/10"></div>
            <div class="mt-16 grid grid-cols-1 items-start gap-12 md:grid-cols-12">
                <div class="relative md:col-span-5">
                    <x-reveal as="h2" varian="lines" class="text-center text-[clamp(48px,5.4vw,84px)] leading-[0.82] font-normal tracking-[-0.04em] text-ink md:mt-40"><x-baris><span class="serif-em text-[1.2em]">bacaan</span></x-baris><x-baris><span class="ml-[0.5em]">berikutnya</span></x-baris></x-reveal>
                    <x-reveal varian="fade" class="mt-8 hidden justify-center md:flex">
                        <svg viewBox="0 0 200 120" fill="none" class="garis-anim w-40 text-ink/60" aria-hidden="true"><path pathLength="1" d="M8 20 C 70 0, 150 20, 180 90" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"></path><path pathLength="1" d="M168 80 L 181 93 L 189 76" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </x-reveal>
                </div>

                <x-reveal class="md:col-span-7">
                    <a href="{{ route('jurnal.artikel', $berikutnya['slug']) }}" class="group block">
                        <x-jurnal.foto-jurnal :slug="$berikutnya['slug']" :src="$berikutnya['gambar']" zoom-hover class="aspect-[4/3] w-full" />
                        <h3 class="mt-6 max-w-[36rem] text-[clamp(24px,2.4vw,30px)] leading-[1.2] font-normal tracking-[-0.015em] text-ink decoration-1 underline-offset-[6px] group-hover:underline">{{ $berikutnya['judul'] }}</h3>
                        <p class="mt-3 max-w-[34rem] text-[15px] leading-relaxed text-muted">{{ $berikutnya['ringkas'] }}</p>
                        <span class="mt-6 block text-xs text-muted">{{ Jurnal::TANGGAL_TULIS }}</span>
                    </a>
                </x-reveal>
            </div>
            <div class="mt-20 flex justify-center">
                <a href="{{ route('jurnal') }}" class="link-garis pb-0.5 text-xs font-semibold tracking-[0.12em] text-ink uppercase">Lihat semua jurnal</a>
            </div>
        </section>
    </main>

    <x-footer-situs />
</x-layout>
