{{-- Halaman Tentang: latar belakang, metode, dataset, dan hasil penelitian SURF + HOG + SVM. --}}
@use('App\Data\Gambar')
@use('App\Data\Kelas')
@use('App\Data\Penelitian')
@use('App\Data\Tentang')
@use('App\Support\Format')
@php
    // urutan sesuai label di dataset: 0 normal, 1 papula, 2 pustula
    $urutanLabel = ['non_acne', 'papula', 'pustula'];
    $angkaRingkas = [
        ['nilai' => '3', 'ket' => 'kelas: kulit normal, papula, pustula'],
        ['nilai' => '1.500', 'ket' => 'citra wajah, 500 per kelas'],
        ['nilai' => Format::persen(Penelitian::HASIL_TERBAIK['uji']), 'ket' => 'akurasi uji di jurnal acuan'],
        ['nilai' => 'SURF + HOG', 'ket' => 'fitur yang digabungkan, lalu SVM'],
    ];
    $lesi = [
        ['id' => 'papula', 'isi' => 'Benjolan padat kemerahan tanpa nanah. Umumnya lebih responsif terhadap terapi antiinflamasi topikal seperti retinoid.'],
        ['id' => 'pustula', 'isi' => 'Ada nanah di folikel yang meradang. Sering menandakan peradangan yang lebih lanjut dan bisa memerlukan penanganan berbeda.'],
    ];
@endphp
<x-layout judul="Tentang" deskripsi="Latar belakang, metode, dataset, dan hasil penelitian SURF + HOG + SVM yang menjadi dasar AcneLens." smooth-scroll>
    <x-site-header aktif="tentang" />

    <main class="overflow-x-clip">
        {{-- ---------- 1. Intro ---------- --}}
        <section class="relative mx-auto max-w-[1280px] px-5 pt-24 text-center sm:px-6 sm:pt-32">
            <x-reveal as="h1" varian="lines" class="text-[clamp(52px,9vw,128px)] leading-[0.82] font-normal tracking-[-0.04em] text-ink"><x-baris><span class="serif-em text-[1.25em]">tentang</span></x-baris><x-baris><span class="uppercase">acnelens</span></x-baris></x-reveal>
            <x-reveal :delay="250" class="mx-auto mt-8 max-w-[560px]">
                <p class="leading-relaxed text-muted">
                    AcneLens adalah aplikasi web yang memperkirakan jenis jerawat dari satu foto kulit wajah:
                    papula, pustula, atau kulit normal. Cara kerjanya mengikuti penelitian tentang gabungan
                    fitur SURF dan HOG yang diklasifikasikan dengan Support Vector Machine.
                </p>
            </x-reveal>

            <x-reveal varian="fade" class="pointer-events-none absolute top-[12%] -left-[6%] hidden w-[38%] lg:block">
                <svg viewBox="0 0 600 300" fill="none" class="garis-anim h-auto w-full text-ink/60" aria-hidden="true"><path pathLength="1" d="M590 40 C 420 -10, 180 10, 80 120 C 0 210, 40 290, 130 296" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"></path></svg>
            </x-reveal>
            <x-reveal :delay="400" class="mt-12 flex justify-center">
                <x-tombol-turun href="#latar" label="Baca latar belakang" />
            </x-reveal>
        </section>

        {{-- Foto lebar + angka ringkas --}}
        <section class="mx-auto max-w-[1280px] px-5 pt-16 sm:px-6 sm:pt-24">
            <x-gambar-parallax :src="Gambar::TENTANG['hero']" alt="Close-up mata dan kulit pipi" :speed="0.1" priority class="aspect-[4/3] w-full rounded-[28px] sm:aspect-[16/9] lg:aspect-[21/9]" />
            <div class="mt-12 grid grid-cols-2 gap-x-8 gap-y-10 lg:grid-cols-4">
                @foreach ($angkaRingkas as $i => $a)
                    <x-reveal :delay="$i * 90" class="border-t border-ink/15 pt-5">
                        <x-tentang.angka :nilai="$a['nilai']" :ket="$a['ket']" />
                    </x-reveal>
                @endforeach
            </div>
        </section>

        {{-- ---------- 2. Latar belakang ---------- --}}
        <section id="latar" class="scroll-mt-24 py-24 sm:py-36">
            <div class="mx-auto grid max-w-[1280px] grid-cols-1 items-center gap-14 px-5 sm:px-6 lg:grid-cols-12">
                <div class="relative lg:col-span-6">
                    <x-reveal varian="fade"><x-eyebrow>Latar belakang</x-eyebrow></x-reveal>
                    <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(38px,5.2vw,72px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Mirip di mata,</x-baris><x-baris>beda</x-baris><x-baris><span class="serif-em garis-gambar">penanganannya</span></x-baris></x-reveal>
                    <x-reveal :delay="180" class="mt-7 max-w-[500px] space-y-4 leading-relaxed text-muted">
                        <p>
                            Acne vulgaris adalah peradangan kronis pada kelenjar minyak dan folikel rambut yang
                            paling sering dialami remaja dan dewasa muda. Selain mengganggu penampilan, jerawat
                            yang meradang lama bisa meninggalkan noda gelap atau bekas permanen.
                        </p>
                        <p>
                            Papula dan pustula sama-sama lesi yang meradang dan tampak mirip, padahal
                            penanganannya bisa berbeda. Salah mengenali jenisnya dapat membuat penanganan
                            terlambat. Karena itu, alat bantu yang bisa membedakan keduanya secara konsisten
                            berguna untuk skrining awal.
                        </p>
                    </x-reveal>
                    <x-garis-lengkung class="pointer-events-none absolute -right-4 -bottom-24 hidden w-32 text-ink/50 lg:block" />
                </div>

                <div class="lg:col-span-6">
                    <x-gambar-parallax :src="Gambar::TENTANG['cermin']" alt="Perempuan memeriksa kulit pipinya di cermin" :speed="0.12" class="aspect-[4/5] w-full rounded-t-full rounded-b-[28px]" />
                </div>
            </div>

            {{-- Papula vs pustula --}}
            <div class="mx-auto mt-20 grid max-w-[1280px] grid-cols-1 gap-5 px-5 sm:px-6 md:grid-cols-2">
                @foreach ($lesi as $i => $k)
                    <x-reveal :delay="$i * 120" class="rounded-[28px] p-8 sm:p-10 {{ Kelas::DATA[$k['id']]['warna'] }}">
                        <span class="text-[11px] font-semibold tracking-[0.16em] text-ink/60 uppercase">Lesi meradang</span>
                        <h3 class="serif-em mt-3 text-[40px] leading-none text-ink">{{ Kelas::DATA[$k['id']]['nama'] }}</h3>
                        <p class="mt-4 max-w-[440px] leading-relaxed text-ink/80">{{ $k['isi'] }}</p>
                    </x-reveal>
                @endforeach
            </div>
        </section>

        {{-- ---------- 3. Celah penelitian ---------- --}}
        <section id="celah" class="relative overflow-hidden bg-blush py-24 sm:py-36">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden opacity-[0.07]">
                <x-gambar :src="Gambar::TEKSTUR" class="object-cover" />
            </div>
            <div class="relative mx-auto max-w-[1280px] px-5 sm:px-6">
                <div class="text-center">
                    <x-reveal varian="fade"><x-eyebrow>Celah penelitian</x-eyebrow></x-reveal>
                    <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(40px,6.4vw,96px)] leading-[0.95] font-normal tracking-[-0.035em] text-ink"><x-baris><span class="uppercase">Kenapa memilih</span></x-baris><x-baris><span class="serif-em">SURF + HOG?</span></x-baris></x-reveal>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-10 md:grid-cols-3">
                    @foreach (Penelitian::CELAH as $i => $c)
                        <x-reveal :delay="$i * 120" class="border-t border-ink/20 pt-6">
                            <span class="text-[11px] font-semibold tracking-[0.16em] text-muted uppercase">Pendekatan lain</span>
                            <h3 class="mt-3 text-2xl font-medium tracking-[-0.02em] text-ink">{{ $c['judul'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-muted">{{ $c['isi'] }}</p>
                        </x-reveal>
                    @endforeach
                </div>

                <x-reveal :delay="200" class="mt-16 rounded-[28px] bg-white p-8 sm:p-12">
                    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-center">
                        <h3 class="text-[clamp(28px,3vw,40px)] leading-[1.1] font-normal tracking-[-0.02em] text-ink lg:col-span-5">Kontribusi <span class="serif-em">penelitian</span></h3>
                        <p class="leading-relaxed text-muted lg:col-span-7">
                            Menggabungkan lokasi struktur lokal lesi dari SURF dengan pola tekstur tepi dari HOG,
                            lalu menguji secara sistematis pengaruh interpolasi, ukuran cell HOG, dan kernel SVM.
                            Kestabilan fitur juga dinilai lewat similarity antara citra asli dan citra hasil
                            transformasi.
                        </p>
                    </div>
                </x-reveal>
            </div>
        </section>

        {{-- ---------- 4. Tiga kelas ---------- --}}
        <section id="jenis" class="scroll-mt-24 py-24 sm:py-36">
            <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-8">
                    <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5.6vw,76px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Tiga kelas yang</x-baris><x-baris><span class="serif-em">dikenali</span></x-baris></x-reveal>
                    <x-reveal :delay="150" class="max-w-[380px]">
                        <p class="text-sm leading-relaxed text-muted">
                            Setiap kelas berisi 500 citra wajah. Label angka di bawah adalah label yang dipakai
                            saat melatih model.
                        </p>
                    </x-reveal>
                </div>

                <div class="mt-14 grid grid-cols-1 gap-x-6 gap-y-14 md:grid-cols-3">
                    @foreach ($urutanLabel as $i => $id)
                        @php($k = Kelas::DATA[$id])
                        <x-reveal :delay="$i * 120" @class(['md:mt-16' => $i === 1])>
                            <div class="group relative aspect-[4/5] overflow-hidden rounded-[20px] bg-[#f0ebe5]">
                                <x-gambar :src="Gambar::KELAS[$id][0]" :alt="'Contoh '.mb_strtolower($k['nama'])" class="object-cover transition-transform duration-[1.2s] ease-halus group-hover:scale-105" />
                            </div>
                            <div class="mt-5 flex items-baseline justify-between gap-4">
                                <h3 class="serif-em text-[32px] leading-none text-ink">{{ $k['nama'] }}</h3>
                                <span class="font-mono text-xs text-muted">label {{ $k['label'] }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-muted">{{ $k['detail'] }}</p>
                        </x-reveal>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ---------- 5. Alur sistem ---------- --}}
        <section id="alur" class="bg-[#faf7f4] py-24 sm:py-36">
            <div class="mx-auto grid max-w-[1280px] grid-cols-1 gap-14 px-5 sm:px-6 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28">
                        <x-reveal varian="fade"><x-eyebrow>Metode</x-eyebrow></x-reveal>
                        <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(38px,5vw,68px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Dari satu foto</x-baris><x-baris>jadi <span class="serif-em">jawaban</span></x-baris></x-reveal>
                        <x-reveal :delay="150">
                            <p class="mt-6 max-w-[420px] leading-relaxed text-muted">
                                Proses pelatihan dan pengujian melewati tahap yang sama. Bedanya, saat pengujian
                                model yang sudah dilatih langsung menebak kelasnya.
                            </p>
                        </x-reveal>
                        <x-gambar-parallax :src="Gambar::TENTANG['tekstur']" alt="Makro tekstur kulit" :speed="0.1" class="mt-10 hidden aspect-[4/5] w-full max-w-[420px] rounded-[28px] lg:block" />
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <ol class="border-t border-ink/15">
                        @foreach (Penelitian::TAHAP_METODE as $i => $a)
                            <x-reveal as="li" :delay="($i % 3) * 80" class="grid grid-cols-[56px_1fr] gap-4 border-b border-ink/15 py-8 sm:grid-cols-[88px_1fr] sm:py-10">
                                <span class="serif-em text-[40px] leading-none text-ink/30 sm:text-[56px]">{{ $i + 1 }}</span>
                                <div>
                                    <h3 class="text-xl font-medium tracking-[-0.02em] text-ink sm:text-2xl">{{ $a['judul'] }}</h3>
                                    <span class="mt-1 block font-mono text-xs text-muted">{{ $a['teknis'] }}</span>
                                    <p class="mt-3 leading-relaxed text-muted">{{ $a['isi'] }}</p>
                                </div>
                            </x-reveal>
                        @endforeach
                    </ol>
                    <x-reveal class="mt-10 rounded-[24px] bg-white p-7 sm:p-8">
                        <p class="text-sm leading-relaxed text-muted">
                            <strong class="font-medium text-ink">Saat foto diuji:</strong> kalau tidak ada
                            keypoint yang memenuhi det(H) ≥ 1000, foto dianggap tidak berjerawat (di aplikasi tampil
                            sebagai &ldquo;tidak ada jerawat terbaca&rdquo;). Kalau ada, SVM menentukan kelasnya.
                        </p>
                    </x-reveal>
                </div>
            </div>
        </section>

        {{-- ---------- 6. Dataset ---------- --}}
        <section id="dataset" class="bg-blush">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <x-gambar-parallax :src="Gambar::TENTANG['riset']" alt="Meja kerja dengan keyboard dan buku catatan" :speed="0.1" class="aspect-[4/3] w-full lg:aspect-auto lg:min-h-[760px]" />
                <div class="flex items-center px-5 py-20 sm:px-12 lg:px-20">
                    <div class="w-full max-w-[520px]">
                        <x-reveal varian="fade"><x-eyebrow>Dataset</x-eyebrow></x-reveal>
                        <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(34px,4.2vw,56px)] leading-[1.04] font-normal tracking-[-0.03em] text-ink"><x-baris>1.500 citra,</x-baris><x-baris><span class="serif-em">seimbang</span> tiap kelas</x-baris></x-reveal>

                        <x-reveal :delay="150" class="mt-10 grid grid-cols-2 gap-x-8 gap-y-8">
                            <x-tentang.angka nilai="1.200" ket="data latih (80%)" />
                            <x-tentang.angka nilai="300" ket="data uji (20%)" />
                            <x-tentang.angka nilai="500" ket="citra per kelas" />
                            <x-tentang.angka nilai="256×300" ket="piksel, ukuran seragam" />
                        </x-reveal>

                        <x-reveal :delay="250" class="mt-12 border-t border-ink/15">
                            @foreach (Penelitian::DATASET as $d)
                                <a href="{{ $d['href'] }}" target="_blank" rel="noreferrer" class="group flex items-center justify-between gap-4 border-b border-ink/15 py-4">
                                    <span>
                                        <span class="block font-medium text-ink">{{ $d['kelas'] }}</span>
                                        <span class="text-sm text-muted">{{ $d['sumber'] }}</span>
                                    </span>
                                    <span class="shrink-0 font-mono text-xs text-muted transition-transform duration-500 ease-halus group-hover:translate-x-1">label {{ $d['label'] }} ↗</span>
                                </a>
                            @endforeach
                        </x-reveal>
                    </div>
                </div>
            </div>
        </section>

        {{-- ---------- 7. Parameter yang diuji ---------- --}}
        <section id="parameter" class="py-24 sm:py-36">
            <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
                <div class="text-center">
                    <x-reveal varian="fade"><x-eyebrow>Pengujian</x-eyebrow></x-reveal>
                    <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(40px,6.4vw,96px)] leading-[0.95] font-normal tracking-[-0.035em] text-ink"><x-baris><span class="uppercase">Tiga hal yang</span></x-baris><x-baris><span class="serif-em">dicoba-coba</span></x-baris></x-reveal>
                    <x-reveal :delay="150" class="mx-auto mt-6 max-w-[520px]">
                        <p class="leading-relaxed text-muted">
                            Semua kombinasi diuji untuk mencari pengaturan yang paling akurat. Pilihan yang
                            dipakai AcneLens ditandai gelap.
                        </p>
                    </x-reveal>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-5 md:grid-cols-3">
                    @foreach (Penelitian::PARAMETER as $i => $p)
                        <x-reveal :delay="$i * 120" class="flex flex-col rounded-[28px] bg-mist p-8">
                            <h3 class="text-xl font-medium tracking-[-0.02em] text-ink">{{ $p['nama'] }}</h3>
                            <div class="mt-5 flex flex-wrap gap-2">
                                @foreach ($p['variasi'] as $v)
                                    <span @class(['rounded-full px-4 py-1.5 text-sm', 'bg-ink text-white' => $v === $p['terbaik'], 'border border-ink/15 text-ink' => $v !== $p['terbaik']])>{{ $v }}</span>
                                @endforeach
                            </div>
                            <p class="mt-6 text-sm leading-relaxed text-muted">{{ $p['alasan'] }}</p>
                        </x-reveal>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ---------- 8. Hasil ---------- --}}
        <section id="hasil" class="bg-ink py-24 text-white sm:py-36">
            <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
                <div class="grid grid-cols-1 gap-14 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-6">
                        <x-reveal varian="fade"><x-eyebrow terang>Hasil</x-eyebrow></x-reveal>
                        <x-reveal as="h2" varian="lines" class="mt-4 text-[clamp(38px,5.2vw,72px)] leading-[1.02] font-normal tracking-[-0.035em]"><x-baris>Lanczos3, cell 8×8,</x-baris><x-baris>kernel <span class="serif-em">linear</span></x-baris></x-reveal>
                        <x-reveal :delay="150">
                            <p class="mt-6 max-w-[460px] leading-relaxed text-white/70">
                                Kombinasi ini memberi akurasi tertinggi. Lanczos3 menjaga ketajaman tepi, cell 8×8
                                menyeimbangkan detail dan kestabilan, dan fitur gabungannya cukup terpisah secara
                                linear.
                            </p>
                        </x-reveal>
                    </div>
                    <x-reveal :delay="200" class="grid grid-cols-2 gap-8 lg:col-span-6">
                        <div class="border-t border-white/20 pt-5">
                            <strong class="block text-[clamp(52px,6vw,88px)] leading-none font-normal tracking-[-0.04em]">{{ Format::persen(Penelitian::HASIL_TERBAIK['uji']) }}</strong>
                            <span class="mt-2 block text-sm text-white/60">akurasi data uji</span>
                        </div>
                        <div class="border-t border-white/20 pt-5">
                            <strong class="block text-[clamp(52px,6vw,88px)] leading-none font-normal tracking-[-0.04em]">{{ Format::persen(Penelitian::HASIL_TERBAIK['latih']) }}</strong>
                            <span class="mt-2 block text-sm text-white/60">akurasi data latih</span>
                        </div>
                    </x-reveal>
                </div>

                {{-- Similarity fitur --}}
                <div class="mt-20 grid grid-cols-1 gap-10 md:grid-cols-2">
                    @foreach (Penelitian::SIMILARITY as $i => $s)
                        <x-reveal :delay="$i * 120">
                            <div class="flex items-baseline justify-between">
                                <span class="text-lg font-medium">Similarity {{ $s['fitur'] }}</span>
                                <span class="font-mono text-sm text-white/70">{{ Format::angka($s['nilai'], 4) }}</span>
                            </div>
                            <div class="mt-3 h-1.5 rounded-full bg-white/10">
                                <div class="h-full rounded-full bg-sand" style="width:{{ $s['nilai'] * 100 }}%"></div>
                            </div>
                            <p class="mt-3 text-sm text-white/60">{{ $s['arti'] }}</p>
                        </x-reveal>
                    @endforeach
                </div>
                <x-reveal class="mt-6">
                    <p class="max-w-[760px] text-xs leading-relaxed text-white/50">
                        Similarity mengukur seberapa mirip fitur citra asli dengan fitur citra yang sudah
                        ditransformasi CLAHE. Nilai mendekati 1 berarti fiturnya stabil.
                    </p>
                </x-reveal>

                <x-reveal class="mt-16 flex flex-col gap-6 rounded-[28px] bg-white/[0.06] p-8 sm:flex-row sm:items-center sm:justify-between sm:p-10">
                    <div class="max-w-[560px]">
                        <span class="text-[11px] font-semibold tracking-[0.16em] text-white/60 uppercase">Dari jurnal ke aplikasi</span>
                        <p class="mt-3 leading-relaxed text-white/80">
                            Model yang kami latih ulang untuk AcneLens memakai alur dan pengaturan yang sama.
                            Hasilnya sedikit di bawah angka jurnal.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <strong class="block text-[clamp(40px,4vw,56px)] leading-none font-normal tracking-[-0.03em]">{{ Format::angka(Penelitian::AKURASI_APLIKASI, 2) }}%</strong>
                        <span class="mt-2 block text-sm text-white/60">akurasi uji model AcneLens</span>
                    </div>
                </x-reveal>
            </div>
        </section>

        {{-- Tabel akurasi + sebaran kesalahan --}}
        <section class="py-24 sm:py-36">
            <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
                <x-reveal as="h2" varian="lines" class="text-[clamp(34px,4.2vw,56px)] leading-[1.04] font-normal tracking-[-0.03em] text-ink"><x-baris>Akurasi tiap <span class="serif-em">kombinasi</span></x-baris></x-reveal>
                <x-reveal :delay="120">
                    <p class="mt-4 max-w-[560px] text-sm leading-relaxed text-muted">
                        Angka atas adalah akurasi data uji, angka bawah akurasi data latih. Kernel polynomial
                        dan RBF baru menyusul kernel linear pada cell 32×32.
                    </p>
                </x-reveal>

                <x-reveal :delay="200" class="mt-10 overflow-x-auto rounded-[24px] border border-line">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead class="bg-mist text-xs tracking-[0.08em] text-muted uppercase">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Kernel</th>
                                <th class="px-5 py-4 font-semibold">Interpolasi</th>
                                @foreach (Penelitian::CELLSIZE as $c)
                                    <th class="px-5 py-4 text-right font-semibold">Cell {{ $c }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (Penelitian::AKURASI as $r => $b)
                                @php($awalKernel = $r === 0 || Penelitian::AKURASI[$r - 1]['kernel'] !== $b['kernel'])
                                <tr @class(['border-t border-line' => $awalKernel])>
                                    <td class="px-5 py-3.5 font-medium text-ink">{{ $awalKernel ? $b['kernel'] : '' }}</td>
                                    <td class="px-5 py-3.5 text-muted">{{ $b['interpolasi'] }}</td>
                                    @foreach ($b['nilai'] as $c => [$uji, $latih])
                                        @php($terbaik = $b['kernel'] === Penelitian::TERBAIK['kernel'] && $b['interpolasi'] === Penelitian::TERBAIK['interpolasi'] && $c === Penelitian::TERBAIK['cell'])
                                        <td class="px-3 py-2 text-right">
                                            <span @class(['inline-block rounded-xl px-2.5 py-1.5', 'bg-ink text-white' => $terbaik])>
                                                <span @class(['block', 'text-ink' => ! $terbaik])>{{ Format::persen($uji) }}</span>
                                                <span @class(['block text-xs', 'text-white/60' => $terbaik, 'text-muted' => ! $terbaik])>{{ Format::persen($latih) }}</span>
                                            </span>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-reveal>
                <p class="mt-3 text-xs text-muted">
                    Sumber: Tabel 4 pada jurnal acuan. Baris RBF + Lanczos3 tidak dicantumkan di jurnal.
                </p>

                <div class="mt-24 grid grid-cols-1 gap-14 lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <x-reveal as="h3" varian="lines" class="text-[clamp(30px,3.4vw,44px)] leading-[1.05] font-normal tracking-[-0.03em] text-ink"><x-baris>20 dari 300</x-baris><x-baris>foto <span class="serif-em">meleset</span></x-baris></x-reveal>
                        <x-reveal :delay="150">
                            <p class="mt-5 leading-relaxed text-muted">
                                Semua kesalahan terjadi pada papula. Warna dan tonjolannya bisa samar sehingga mirip
                                kulit normal, atau mirip pustula yang ringan.
                            </p>
                        </x-reveal>
                    </div>
                    <x-reveal :delay="200" class="lg:col-span-8">
                        <x-tentang.titik-uji />
                    </x-reveal>
                </div>
            </div>
        </section>

        {{-- ---------- 9. Keterbatasan & pengembangan ---------- --}}
        <section id="keterbatasan" class="relative overflow-hidden bg-[#faf7f4] py-24 sm:py-36">
            <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
                <div class="grid grid-cols-1 gap-14 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5.2vw,72px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Yang masih</x-baris><x-baris><span class="serif-em">dikembangkan</span></x-baris></x-reveal>
                        <x-reveal :delay="150">
                            <p class="mt-6 max-w-[420px] leading-relaxed text-muted">
                                Metode ini ringan dan mudah ditelusuri, tetapi tetap punya batas. Ini yang perlu
                                kamu ketahui, dan yang ingin kami perbaiki.
                            </p>
                        </x-reveal>
                        <x-reveal :delay="250" class="mt-10 rounded-[24px] bg-white p-7">
                            <span class="text-[11px] font-semibold tracking-[0.16em] text-muted uppercase">Rencana berikutnya</span>
                            <ul class="mt-4 space-y-3">
                                @foreach (Tentang::RENCANA as $r)
                                    <li class="flex gap-3 text-sm leading-relaxed text-ink"><span class="mt-2 size-1.5 shrink-0 rounded-full bg-ink"></span>{{ $r }}</li>
                                @endforeach
                            </ul>
                        </x-reveal>
                    </div>
                    <div class="grid grid-cols-1 gap-x-10 gap-y-12 sm:grid-cols-2 lg:col-span-7">
                        @foreach (Tentang::KETERBATASAN as $i => $k)
                            <x-reveal :delay="($i % 2) * 120" class="border-t border-ink/15 pt-6">
                                <h3 class="text-xl font-medium tracking-[-0.02em] text-ink">{{ $k['judul'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $k['isi'] }}</p>
                            </x-reveal>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ---------- 10. Tim & acuan ---------- --}}
        <section id="tim" class="py-24 sm:py-36">
            <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-8">
                    <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5.6vw,76px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Tim <span class="serif-em">pengembang</span></x-baris></x-reveal>
                    <x-reveal :delay="150" class="max-w-[380px]">
                        <p class="text-sm leading-relaxed text-muted">
                            AcneLens dibuat oleh Kelompok 7 kelas TI-3D untuk mata kuliah Pengolahan Citra dan
                            Visi Komputer, Politeknik Negeri Malang.
                        </p>
                    </x-reveal>
                </div>

                <div class="mt-14 grid grid-cols-1 gap-5 md:grid-cols-3">
                    @foreach (Tentang::TIM as $i => $t)
                        <x-reveal :delay="$i * 120" class="flex flex-col rounded-[28px] bg-mist p-8">
                            <span aria-hidden="true" class="inline-flex size-16 items-center justify-center rounded-full text-lg font-medium text-ink {{ $t['warna'] }}">{{ $t['inisial'] }}</span>
                            <strong class="mt-8 text-xl font-medium tracking-[-0.02em] text-ink">{{ $t['nama'] }}</strong>
                            <span class="mt-2 text-sm leading-relaxed text-muted">{{ $t['tugas'] }}</span>
                        </x-reveal>
                    @endforeach
                </div>

                {{-- Jurnal acuan --}}
                <x-reveal class="mt-20 grid grid-cols-1 gap-8 border-t border-ink/15 pt-12 lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <x-eyebrow>Jurnal acuan</x-eyebrow>
                        <p class="mt-4 text-sm leading-relaxed text-muted">{{ Penelitian::JURNAL_ACUAN['penulis'] }}<br>{{ Penelitian::JURNAL_ACUAN['instansi'] }}</p>
                    </div>
                    <div class="lg:col-span-8">
                        <p class="serif-em text-[clamp(24px,2.6vw,34px)] leading-[1.2] text-ink">{{ Penelitian::JURNAL_ACUAN['judul'] }}</p>
                        <p class="mt-4 text-sm leading-relaxed text-muted">{{ Penelitian::JURNAL_ACUAN['terbitan'] }}</p>
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <x-pill-link :href="'https://doi.org/'.Penelitian::JURNAL_ACUAN['doi']" varian="terang">Buka jurnal</x-pill-link>
                            <span class="font-mono text-xs text-muted">doi:{{ Penelitian::JURNAL_ACUAN['doi'] }}</span>
                        </div>
                    </div>
                </x-reveal>
            </div>
        </section>

        {{-- ---------- 11. Ajakan ---------- --}}
        <x-beranda.section-ajakan />
    </main>

    <x-footer-situs />
</x-layout>
