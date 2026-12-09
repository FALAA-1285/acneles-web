{{-- Bagian pendukung (hanya di langkah 1): yang terjadi pada foto. --}}
@use('App\Data\Gambar')
@php
    $alur = [
        ['judul' => 'Kamu mengunggah foto', 'isi' => 'Format JPG, PNG, atau WebP, maksimal 5 MB. Foto dipakai hanya untuk pengecekan ini.'],
        ['judul' => 'Sistem membaca kulitnya', 'isi' => 'Foto diubah ke hitam-putih, lalu titik penting (SURF) dan teksturnya (HOG) dibaca.'],
        ['judul' => 'Hasil dan saran muncul', 'isi' => 'SVM menentukan kelasnya, lengkap dengan persentase keyakinan dan saran perawatan dasar.'],
    ];
@endphp
<section data-info-unggah class="relative overflow-hidden bg-blush py-24 sm:py-32">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden opacity-[0.07]">
        <x-gambar :src="Gambar::TEKSTUR" class="object-cover" />
    </div>
    <div class="relative mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="text-center">
            <x-reveal varian="fade"><x-eyebrow>Di balik layar</x-eyebrow></x-reveal>
            <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(40px,6.4vw,96px)] leading-[0.95] font-normal tracking-[-0.035em] text-ink"><x-baris><span class="uppercase">Yang terjadi pada</span></x-baris><x-baris><span class="serif-em">fotomu</span></x-baris></x-reveal>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-10 md:grid-cols-3">
            @foreach ($alur as $i => $a)
                <x-reveal :delay="$i * 120" class="border-t border-ink/20 pt-6">
                    <span class="serif-em text-[56px] leading-none text-ink/30">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-2xl font-medium tracking-[-0.02em] text-ink">{{ $a['judul'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $a['isi'] }}</p>
                </x-reveal>
            @endforeach
        </div>

        <x-reveal :delay="200" class="mt-14 flex justify-center">
            <x-pill-link :href="route('tentang').'#alur'" varian="garis">Lihat metodenya</x-pill-link>
        </x-reveal>
    </div>
</section>
