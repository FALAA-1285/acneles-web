{{-- Bagian pendukung di bawah area unggah (hanya tampil di langkah 1): tips memotret. --}}
@use('App\Data\Gambar')
@php
    $tips = [
        ['gambar' => Gambar::CEK_TIPS['dekat'], 'judul' => 'Foto dari dekat', 'isi' => 'Arahkan kamera ke area yang berjerawat sampai memenuhi sebagian besar foto.'],
        ['gambar' => Gambar::CEK_TIPS['cahaya'], 'judul' => 'Cari cahaya alami', 'isi' => 'Berdiri dekat jendela supaya cahayanya merata. Matikan flash agar kulit tidak mengilap.'],
        ['gambar' => Gambar::CEK_TIPS['bersih'], 'judul' => 'Wajah bersih, tanpa filter', 'isi' => 'Bersihkan riasan dan jangan pakai filter atau mode kecantikan. Pastikan fotonya tidak buram.'],
    ];
@endphp
<section id="tips" data-info-unggah class="scroll-mt-24 py-24 sm:py-32">
    <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-8">
            <div class="relative">
                <x-reveal varian="fade"><x-eyebrow>Sebelum memotret</x-eyebrow></x-reveal>
                <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(38px,5.6vw,76px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Foto yang baik,</x-baris><x-baris>hasil yang <span class="serif-em garis-gambar">tepat</span></x-baris></x-reveal>
            </div>
            <x-reveal :delay="150" class="max-w-[380px]">
                <p class="text-sm leading-relaxed text-muted">
                    Model membaca tekstur dan tepi jerawat. Foto yang buram atau gelap membuat bagian itu
                    sulit terbaca, jadi tiga hal ini paling berpengaruh.
                </p>
            </x-reveal>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-x-6 gap-y-14 md:grid-cols-3">
            @foreach ($tips as $i => $t)
                <x-reveal :delay="$i * 120" @class(['md:mt-16' => $i === 1])>
                    <div class="group relative aspect-[4/5] overflow-hidden rounded-[20px] bg-[#f0ebe5]">
                        <x-gambar :src="$t['gambar']" class="object-cover transition-transform duration-[1.2s] ease-halus group-hover:scale-105" />
                    </div>
                    <div class="mt-5 flex items-baseline justify-between gap-4">
                        <h3 class="serif-em text-[30px] leading-none text-ink">{{ $t['judul'] }}</h3>
                        <span class="font-mono text-xs text-muted">0{{ $i + 1 }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $t['isi'] }}</p>
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>
