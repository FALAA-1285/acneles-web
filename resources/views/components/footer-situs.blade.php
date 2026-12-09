{{--
    Footer situs: pita foto parallax, kartu ajakan gelap, kolom link.
    tanpaAjakan: sembunyikan pita foto + kartu "Siap cek kulitmu?" — dipakai di
    halaman cek (pengunjung sudah berada di sana) dan halaman 404.
--}}
@props(['tanpaAjakan' => false])
@php
    $kolom = [
        [
            'judul' => 'Jelajahi',
            'isi' => [
                ['label' => 'Beranda', 'href' => route('beranda')],
                ['label' => 'Cek kulit', 'href' => route('cek')],
                ['label' => 'Jurnal', 'href' => route('jurnal')],
                ['label' => 'Tentang', 'href' => route('tentang')],
            ],
        ],
        [
            'judul' => 'Metode',
            'isi' => [['label' => 'Grayscale'], ['label' => 'SURF'], ['label' => 'HOG'], ['label' => 'SVM linear']],
        ],
        [
            'judul' => 'Akademik',
            'isi' => [
                ['label' => 'Kelompok 7 · TI-3D'],
                ['label' => 'Pengolahan Citra & Visi Komputer'],
                ['label' => 'Politeknik Negeri Malang'],
            ],
        ],
    ];
@endphp
<footer @class(['relative bg-white pb-10 text-ink', 'border-t border-ink/10 pt-20' => $tanpaAjakan])>
    {{-- Pita foto besar dengan parallax --}}
    @unless ($tanpaAjakan)
        <div class="relative h-[60vh] overflow-hidden bg-[#2a2a2a] sm:h-[75vh] lg:h-[90vh]">
            <x-parallax :speed="0.15" class="absolute -inset-y-[15%] inset-x-0">
                <x-gambar :src="\App\Data\Gambar::FOOTER" class="object-cover brightness-[1.05]" />
            </x-parallax>
        </div>
    @endunless

    <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-12 md:items-end md:gap-6">
            {{-- Kartu gelap yang menumpuk di atas foto --}}
            @unless ($tanpaAjakan)
                <x-reveal class="relative z-10 -mt-32 md:order-2 md:col-span-6 md:col-start-7 md:-mt-[38vh] lg:col-span-5 lg:col-start-8">
                    <div class="flex flex-col items-center bg-[#232323] px-6 pt-14 pb-10 text-center text-white sm:px-12 sm:pt-20">
                        <h2 class="text-[clamp(40px,5.4vw,72px)] leading-[0.88] font-normal tracking-[-0.03em] uppercase">Siap cek<br><span class="serif-em normal-case">kulitmu?</span></h2>
                        <p class="mt-6 max-w-[320px] text-sm leading-relaxed text-white/60">
                            Unggah satu foto close-up, lalu AcneLens akan memberi tahu jenis jerawatnya.
                        </p>

                        <a href="{{ route('cek') }}" class="group mt-10 flex flex-col items-center gap-4">
                            <span class="flex size-[72px] items-center justify-center rounded-full bg-[#787878] text-white transition-all duration-700 ease-halus group-hover:scale-110 group-hover:bg-white group-hover:text-ink sm:size-[104px]"><x-icon nama="arrow-right" :size="22" /></span>
                            <span class="link-garis pb-0.5 text-xs font-semibold tracking-[0.12em] text-white/60 uppercase transition-colors duration-500 group-hover:text-white">Mulai cek</span>
                        </a>

                        <div class="mt-14 h-px w-full bg-white/15 sm:mt-20"></div>
                        <p class="mt-6 max-w-[360px] text-xs leading-relaxed text-white/45">
                            Hasil aplikasi bukan diagnosis medis. Periksakan ke dokter kulit bila jerawat meluas atau
                            terasa nyeri.
                        </p>
                    </div>
                </x-reveal>
            @endunless

            {{-- Kolom link --}}
            <div class="grid grid-cols-2 gap-x-6 gap-y-10 pb-2 md:order-1 md:col-span-6 md:grid-cols-3 lg:col-span-6">
                @foreach ($kolom as $i => $k)
                    <x-reveal :delay="$i * 90" @class(['col-span-2 md:col-span-1' => $i === 2])>
                        <h3 class="mb-4 text-[11px] font-semibold tracking-[0.14em] text-muted uppercase">{{ $k['judul'] }}</h3>
                        <ul class="flex flex-col gap-3">
                            @foreach ($k['isi'] as $x)
                                <li class="text-[15px]">
                                    @isset($x['href'])
                                        <a href="{{ $x['href'] }}" class="link-garis text-ink">{{ $x['label'] }}</a>
                                    @else
                                        <span class="text-ink/70">{{ $x['label'] }}</span>
                                    @endisset
                                </li>
                            @endforeach
                        </ul>
                    </x-reveal>
                @endforeach
            </div>
        </div>

        {{-- Baris bawah --}}
        <div class="mt-16 flex flex-col gap-6 border-t border-ink/10 pt-8 md:flex-row md:items-end md:justify-between">
            <div>
                <a href="{{ route('beranda') }}" class="text-ink"><x-wordmark class="text-[28px]" /></a>
                <p class="mt-2 max-w-[280px] text-xs leading-relaxed text-muted">
                    Klasifikasi papula, pustula, dan kulit normal dari satu foto.
                </p>
            </div>
            <div class="flex flex-col gap-3 text-xs text-muted md:flex-row md:items-center md:gap-8">
                <span>© 2026 AcneLens</span>
                <ul class="flex flex-wrap gap-5">
                    <li><a href="{{ route('tentang') }}" class="underline underline-offset-4 hover:text-ink">Tentang proyek</a></li>
                    <li><a href="{{ route('jurnal') }}" class="underline underline-offset-4 hover:text-ink">Jurnal</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
