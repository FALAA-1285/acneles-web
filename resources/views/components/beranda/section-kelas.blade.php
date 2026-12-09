{{-- Beranda · Kelas: gambar sorotan + slider kartu tiga kondisi kulit. --}}
@use('App\Data\Gambar')
<section id="explore" class="relative overflow-hidden bg-white py-24 sm:py-32">
    {{-- ---------- Judul tengah ---------- --}}
    <div class="relative mx-auto max-w-[1280px] px-5 text-center sm:px-6">
        <x-reveal as="h2" varian="lines" class="text-[clamp(44px,6.4vw,92px)] leading-[0.92] font-normal tracking-[-0.03em] text-ink"><x-baris><span class="uppercase">Kenali</span></x-baris><x-baris><span class="serif-em">kondisi kulitmu</span></x-baris></x-reveal>

        {{-- ikon panah belok-ke-bawah di pojok kanan --}}
        <x-reveal varian="fade" :delay="300" class="absolute right-5 bottom-2 hidden sm:right-6 md:block">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="text-ink"><path d="M3 4h7a5 5 0 0 1 5 5v11m0 0-4-4m4 4 4-4" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        </x-reveal>
    </div>

    {{-- ---------- Terbelah: foto menempel tepi kiri | judul + kartu ---------- --}}
    <div class="mt-14 grid grid-cols-1 items-center gap-12 sm:mt-20 lg:grid-cols-2 lg:gap-0">
        <x-reveal varian="buka" class="relative aspect-[4/3] w-full overflow-hidden bg-[#f0ebe5] sm:aspect-[16/11] lg:aspect-auto lg:h-[92vh] lg:max-h-[880px] lg:min-h-[620px]">
            <x-parallax :speed="0.1" class="absolute -inset-y-[12%] inset-x-0">
                <x-gambar :src="Gambar::KELAS_SOROTAN" alt="Close-up wajah dengan kulit berbintik dan lembap" class="object-cover" />
            </x-parallax>
        </x-reveal>

        <div class="min-w-0 pl-5 sm:pl-6 lg:pl-[clamp(40px,6vw,104px)]">
            <x-beranda.slider-kelas>
                <x-slot:judul>
                    <x-reveal varian="lines" as="h3" class="text-[clamp(40px,4.6vw,68px)] leading-[0.98] font-normal tracking-[-0.03em] text-ink"><x-baris>Tiga <span class="serif-em">kondisi</span></x-baris></x-reveal>
                </x-slot:judul>

                {{-- urutan tampil: normal → papula → pustula --}}
                @foreach (['non_acne', 'papula', 'pustula'] as $id)
                    <x-beranda.kartu-kelas :id="$id" />
                @endforeach
            </x-beranda.slider-kelas>

            <x-reveal :delay="150" class="mt-8 pr-5 sm:pr-6">
                <p class="max-w-[440px] text-sm leading-relaxed text-muted">
                    AcneLens membedakan dua jenis jerawat yang meradang, papula dan pustula, serta kulit yang
                    tidak berjerawat. <a href="{{ route('tentang') }}#jenis" class="link-garis font-medium text-ink">Lihat penjelasannya</a>
                </p>
            </x-reveal>
        </div>
    </div>
</section>
