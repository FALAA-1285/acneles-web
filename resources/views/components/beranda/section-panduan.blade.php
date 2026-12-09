{{-- Beranda · Panduan: 1 kartu besar + 2 kartu. Semuanya mengarah ke halaman yang sudah ada. --}}
@use('App\Data\Gambar')
@php
    $panduan = [
        [
            'label' => 'Tips foto',
            'judul' => 'Tips memotret kulit supaya hasilnya akurat',
            'isi' => 'Gunakan cahaya yang merata, ambil foto dari jarak dekat, dan pastikan gambarnya tidak buram.',
            'href' => route('cek'),
        ],
        [
            'label' => 'Jenis jerawat',
            'judul' => 'Apa bedanya papula dan pustula?',
            'isi' => 'Keduanya sama-sama meradang. Bedanya, pustula punya titik putih atau kuning berisi nanah di tengahnya.',
            'href' => route('tentang').'#jenis',
        ],
        [
            'label' => 'Kesehatan kulit',
            'judul' => 'Kapan perlu ke dokter kulit?',
            'isi' => 'Saat jerawat terasa sakit, makin menyebar, atau tidak membaik setelah beberapa minggu.',
            'href' => route('tentang'),
        ],
    ];
@endphp
<section id="panduan" class="py-24 sm:py-36">
    <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="mb-14 flex flex-wrap items-end justify-between gap-6">
            <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5.6vw,76px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Baca dulu</x-baris><x-baris><span class="serif-em garis-gambar">sebelum mulai</span></x-baris></x-reveal>
            <x-reveal :delay="150">
                <x-pill-link :href="route('jurnal')" varian="garis">Lihat semua</x-pill-link>
            </x-reveal>
        </div>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            <x-reveal class="lg:col-span-7">
                <x-beranda.kartu-panduan :p="$panduan[0]" :gambar="Gambar::JURNAL[0]" besar />
            </x-reveal>
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1 lg:content-between lg:gap-8">
                <x-reveal :delay="120">
                    <x-beranda.kartu-panduan :p="$panduan[1]" :gambar="Gambar::JURNAL[1]" />
                </x-reveal>
                <x-reveal :delay="220">
                    <x-beranda.kartu-panduan :p="$panduan[2]" :gambar="Gambar::JURNAL[2]" />
                </x-reveal>
            </div>
        </div>
    </div>
</section>
