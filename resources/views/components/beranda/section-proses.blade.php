{{--
    Beranda · Proses: judul besar, panah lengkung, foto elips + kartu zig-zag.
    Manfaat memakai AcneLens. Cara kerjanya (SURF, HOG, SVM) sudah dibahas di bagian Pendekatan.
--}}
@use('App\Data\Gambar')
@php
    $tahap = [
        ['judul' => 'Langsung pakai', 'isi' => 'Buka di browser lalu unggah foto. Tanpa daftar akun atau instal aplikasi.', 'icon' => 'camera'],
        ['judul' => 'Hasil dalam sekejap', 'isi' => 'Jenis jerawatmu muncul beberapa saat setelah foto diunggah.', 'icon' => 'check'],
        ['judul' => 'Bukan cuma satu jawaban', 'isi' => 'Lihat persentase keyakinan untuk tiap kelas: normal, papula, dan pustula.', 'icon' => 'split'],
        ['judul' => 'Tahu langkah berikutnya', 'isi' => 'Dapat saran perawatan dasar dan kapan sebaiknya ke dokter kulit.', 'icon' => 'shield-plus'],
    ];
    // Bentuk elips miring (kiri-bawah → kanan-atas)
    $maskElips = '-webkit-mask-image:url(/img/elips.svg);mask-image:url(/img/elips.svg);-webkit-mask-size:contain;mask-size:contain;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-position:center;mask-position:center';
@endphp
<section id="proses" class="relative overflow-hidden bg-white pt-24 pb-16 sm:pt-36 sm:pb-20">
    <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
        {{-- ---------- Judul ---------- --}}
        <div class="relative">
            <x-reveal as="h2" varian="lines" class="text-[clamp(40px,7.4vw,108px)] leading-[0.95] font-normal tracking-[-0.035em] text-ink uppercase"><x-baris>Kenali kulitmu</x-baris><x-baris>tanpa harus</x-baris></x-reveal>

            <div class="mt-6 flex flex-col gap-6 md:mt-4 md:flex-row md:items-start md:gap-14">
                <x-reveal :delay="200" class="max-w-[300px] md:pt-6">
                    <p class="text-[15px] leading-relaxed text-muted">
                        AcneLens membantumu memahami jerawat di wajah sebelum memilih perawatan. Ini yang
                        kamu dapat setiap kali memakainya.
                    </p>
                    <div class="mt-6">
                        <x-pill-link :href="route('cek')" varian="garis">Coba sekarang</x-pill-link>
                    </div>
                </x-reveal>
                <x-reveal as="p" varian="lines" :delay="150" class="serif-em text-[clamp(72px,12vw,176px)] leading-[0.9] tracking-[-0.02em] text-ink"><x-baris><span class="garis-tebal pb-1">menebak.</span></x-baris></x-reveal>
            </div>

            {{-- Panah melengkung — digambar saat masuk layar --}}
            <x-reveal varian="fade" class="pointer-events-none absolute -top-16 right-[3%] hidden w-[30%] max-w-[380px] lg:block">
                <svg viewBox="0 0 400 640" fill="none" class="garis-anim h-auto w-full text-ink" aria-hidden="true"><path pathLength="1" d="M6 30 C 150 -6, 330 30, 380 190 C 420 330, 330 520, 170 622" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"></path><path pathLength="1" d="M188 600 L 166 624 L 196 628" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </x-reveal>
        </div>

        {{-- ---------- Panggung: foto elips di tengah, kartu di area kosongnya ---------- --}}
        <div class="relative mt-16 lg:mt-24 lg:pb-28">
            {{-- Foto dalam elips miring — di layar lebar berada DI BELAKANG kartu (70% lebar, tengah) --}}
            <x-reveal varian="scale" class="relative mx-auto mb-10 aspect-[826/725] w-full max-w-[560px] lg:absolute lg:top-[100px] lg:left-1/2 lg:mb-0 lg:aspect-auto lg:h-[760px] lg:w-[70%] lg:max-w-none lg:-translate-x-1/2">
                <div class="absolute inset-0 overflow-hidden bg-[#f0ebe5]" style="{{ $maskElips }}">
                    <x-parallax :speed="0.08" class="absolute -inset-y-[6%] inset-x-0">
                        <x-gambar :src="Gambar::PROSES_SOROTAN" class="object-cover object-[50%_30%]" />
                    </x-parallax>
                </div>
            </x-reveal>

            {{-- Kartu: 2×2 di HP; di layar lebar 2 di kiri-atas & 2 di kanan-bawah (luar elips) --}}
            <div class="relative z-10 grid grid-cols-2 gap-3 sm:gap-5 lg:block">
                <div class="contents lg:flex lg:items-start lg:gap-7">
                    @foreach (array_slice($tahap, 0, 2) as $i => $t)
                        <x-reveal :delay="$i * 120" @class(['[clip-path:none]! lg:w-[320px]', 'lg:mt-[12%]' => $i === 0])>
                            <x-parallax hanya-lebar :speed="$i === 0 ? 0.06 : -0.04">
                                <x-beranda.kartu-proses :judul="$t['judul']" :isi="$t['isi']" :icon="$t['icon']" />
                            </x-parallax>
                        </x-reveal>
                    @endforeach
                </div>
                <div class="contents lg:-mt-[10%] lg:flex lg:items-start lg:justify-end lg:gap-7">
                    @foreach (array_slice($tahap, 2) as $i => $t)
                        <x-reveal :delay="($i + 2) * 120" @class(['[clip-path:none]! lg:w-[320px]', 'lg:mt-[16rem]' => $i === 0])>
                            <x-parallax hanya-lebar :speed="$i === 0 ? -0.03 : 0.05">
                                <x-beranda.kartu-proses :judul="$t['judul']" :isi="$t['isi']" :icon="$t['icon']" />
                            </x-parallax>
                        </x-reveal>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
