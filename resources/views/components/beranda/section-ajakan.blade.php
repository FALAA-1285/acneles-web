{{-- Beranda · Ajakan: banner penuh layar dengan latar parallax. --}}
@use('App\Data\Gambar')
<section id="ajakan" class="relative flex min-h-[80vh] items-center overflow-hidden bg-ink text-white">
    <x-parallax :speed="0.18" class="absolute -inset-y-[18%] inset-x-0">
        <x-gambar :src="Gambar::AJAKAN" class="object-cover" />
    </x-parallax>
    <div class="absolute inset-0 bg-black/35"></div>

    <div class="relative mx-auto w-full max-w-[1280px] px-5 py-28 text-center sm:px-6">
        <x-reveal as="h2" varian="lines" class="mx-auto max-w-[900px] text-[clamp(40px,7vw,104px)] leading-[0.98] font-normal tracking-[-0.04em]"><x-baris>Coba cek</x-baris><x-baris><span class="serif-em">kulitmu</span> sekarang</x-baris></x-reveal>
        <x-reveal :delay="200" class="mx-auto mt-6 max-w-[440px]">
            <p class="leading-relaxed text-white/80">
                Tidak perlu daftar akun. Cukup siapkan satu foto close-up kulit wajah dengan cahaya yang cukup terang.
            </p>
            <div class="mt-10">
                <x-pill-link :href="route('cek')" varian="kaca">Mulai cek kulit</x-pill-link>
            </div>
        </x-reveal>
    </div>
</section>
