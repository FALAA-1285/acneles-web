{{-- Beranda · Pendekatan: judul besar, gambar berlapis, 4 pilar. --}}
@use('App\Data\Gambar')
@php
    $pilar = [
        [
            'icon' => Gambar::IKON['surf'],
            'judul' => 'Mencari titik penting',
            'isi' => 'Sistem menandai bagian kulit yang paling menonjol, seperti tonjolan atau perubahan warna. Metode yang dipakai bernama SURF.',
        ],
        [
            'icon' => Gambar::IKON['hog'],
            'judul' => 'Membaca tekstur',
            'isi' => 'Di sekitar titik tersebut, sistem membaca pola garis dan tepi jerawat dengan metode HOG.',
        ],
        [
            'icon' => Gambar::IKON['svm'],
            'judul' => 'Menentukan jenisnya',
            'isi' => 'Model SVM lalu memasukkan hasil bacaan tadi ke salah satu kelas: kulit normal, papula, atau pustula.',
        ],
        [
            'icon' => Gambar::IKON['transparan'],
            'judul' => 'Mudah ditelusuri',
            'isi' => 'Metodenya cukup sederhana, jadi kita bisa melihat bagian foto mana yang memengaruhi hasil akhirnya.',
        ],
    ];
@endphp
<section id="pendekatan" class="relative overflow-hidden py-24 sm:py-36">
    <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-12">
            {{-- Teks --}}
            <div class="relative lg:col-span-6">
                <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5.6vw,76px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Cara AcneLens</x-baris><x-baris>mengenali</x-baris><x-baris><span class="serif-em garis-gambar">jerawatmu</span></x-baris></x-reveal>
                <x-reveal :delay="200" class="mt-7 max-w-[460px]">
                    <p class="text-base leading-relaxed text-muted sm:text-lg">
                        Foto yang kamu unggah diproses dalam beberapa tahap. Sistem mencari bagian kulit
                        yang paling menonjol, membaca teksturnya, lalu membandingkannya dengan pola yang
                        sudah dipelajari dari foto-foto contoh.
                    </p>
                </x-reveal>
                <x-garis-lengkung class="pointer-events-none absolute -right-4 -bottom-28 hidden w-36 text-ink/50 lg:block" />
            </div>

            {{-- Komposisi gambar berlapis --}}
            <div class="relative lg:col-span-6">
                <div class="relative mx-auto aspect-[4/5] w-[78%] max-w-[440px]">
                    <x-gambar-parallax :src="Gambar::PENDEKATAN_UTAMA" :speed="0.1" priority class="h-full w-full rounded-[200px_200px_28px_28px]" />
                </div>
                <div class="absolute bottom-[-8%] left-0 aspect-square w-[34%]">
                    <x-gambar-parallax :src="Gambar::PENDEKATAN_KECIL" :speed="-0.08" class="h-full w-full rounded-full border-[6px] border-white" />
                </div>
                <x-parallax :speed="-0.25" class="pointer-events-none absolute -top-10 -right-6 w-[34%] opacity-80">
                    <div class="animate-melayang">
                        <img alt="" loading="lazy" width="320" height="320" decoding="async" src="{{ Gambar::DAUN }}" style="color:transparent;width:100%;height:auto">
                    </div>
                </x-parallax>
            </div>
        </div>

        {{-- 4 pilar --}}
        <div class="mt-28 grid grid-cols-1 border-t border-ink/10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pilar as $i => $p)
                <x-reveal :delay="$i * 110" class="group flex flex-col gap-5 border-b border-ink/10 py-10 sm:px-6 sm:[&:nth-child(odd)]:border-r lg:border-r lg:last:border-r-0 lg:first:pl-0">
                    <div class="flex items-center justify-between">
                        <span class="flex size-14 items-center justify-center rounded-full bg-[#f6efe9] transition-transform duration-700 ease-halus group-hover:-translate-y-1 group-hover:rotate-6">
                            <img alt="" loading="lazy" width="26" height="26" decoding="async" src="{{ $p['icon'] }}" style="color:transparent;width:26px;height:26px">
                        </span>
                        <span class="font-mono text-xs text-muted">0{{ $i + 1 }}</span>
                    </div>
                    <h3 class="serif-em text-[28px] leading-tight text-ink">{{ $p['judul'] }}</h3>
                    <p class="text-sm leading-relaxed text-muted">{{ $p['isi'] }}</p>
                </x-reveal>
            @endforeach
        </div>
    </div>
</section>
