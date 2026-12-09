{{-- Beranda · Metode: grid setengah-setengah, gambar penuh di kiri, teks di kanan. --}}
@use('App\Data\Gambar')
<section id="metode" class="bg-blush">
    <div class="grid grid-cols-1 lg:grid-cols-2">
        <x-gambar-parallax :src="Gambar::METODE" :speed="0.1" class="aspect-[4/3] w-full lg:aspect-auto lg:min-h-[720px]" />
        <div class="flex items-center px-5 py-20 sm:px-12 lg:px-20">
            <div class="max-w-[480px]">
                <x-reveal varian="fade"><x-eyebrow>Dasar penelitian</x-eyebrow></x-reveal>
                <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(34px,4.2vw,56px)] leading-[1.04] font-normal tracking-[-0.03em] text-ink"><x-baris>Mengikuti</x-baris><x-baris><span class="serif-em">penelitian</span></x-baris><x-baris>yang sudah ada</x-baris></x-reveal>
                <x-reveal :delay="180">
                    <p class="mt-6 leading-relaxed text-muted">
                        Langkah-langkah di AcneLens mengikuti sebuah jurnal tentang klasifikasi jerawat.
                        Karena memakai cara yang sama, hasil kami bisa dibandingkan dengan hasil yang
                        dilaporkan di jurnal tersebut.
                    </p>
                    <div class="mt-10">
                        <x-pill-link :href="route('tentang')">Baca selengkapnya</x-pill-link>
                    </div>
                </x-reveal>
            </div>
        </div>
    </div>
</section>
