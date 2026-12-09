{{-- Beranda · Etos: latar tekstur + 2 poin yang perlu diketahui. --}}
@use('App\Data\Gambar')
@use('App\Data\Penelitian')
@use('App\Support\Format')
@php
    $etos = [
        [
            'icon' => Gambar::IKON['akurasi'],
            'judul' => 'Seberapa akurat?',
            'isi' => 'Pada penelitian yang kami jadikan acuan, metode yang sama menebak dengan benar '.Format::persen(Penelitian::HASIL_TERBAIK['uji']).' dari '.Penelitian::KESALAHAN_UJI['total'].' foto uji. Hasil di aplikasi ini bisa sedikit berbeda, tergantung kualitas foto.',
        ],
        [
            'icon' => Gambar::IKON['hasil'],
            'judul' => 'Bukan pengganti dokter',
            'isi' => 'AcneLens hanya memperkirakan jenis jerawat dari foto. Kalau jerawat terasa sakit, makin banyak, atau tidak kunjung membaik, sebaiknya periksakan ke dokter kulit.',
        ],
    ];
@endphp
<section id="ethos" class="relative overflow-hidden py-24 sm:py-36">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden opacity-[0.08]">
        <x-gambar :src="Gambar::TEKSTUR" class="object-cover" />
    </div>
    <div class="relative mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-16 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5.6vw,80px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Hal yang</x-baris><x-baris>perlu kamu</x-baris><x-baris><span class="serif-em">ketahui</span></x-baris></x-reveal>

                <div class="mt-14 grid grid-cols-1 gap-10 sm:grid-cols-2">
                    @foreach ($etos as $i => $e)
                        <x-reveal :delay="150 + $i * 120" class="border-t border-ink/15 pt-6">
                            <img alt="" loading="lazy" width="36" height="36" decoding="async" src="{{ $e['icon'] }}" style="color:transparent;width:36px;height:36px">
                            <h3 class="mt-5 text-xl font-medium tracking-[-0.02em] text-ink">{{ $e['judul'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $e['isi'] }}</p>
                        </x-reveal>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <x-gambar-parallax :src="Gambar::ETOS" :speed="0.12" class="aspect-[3/4] w-full rounded-t-full rounded-b-[28px]" />
            </div>
        </div>
    </div>
</section>
