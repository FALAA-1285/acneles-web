{{--
    Halaman cek kulit: unggah → analisis → hasil dalam satu halaman.
    Perpindahan langkah diatur resources/js/cek/cek-kulit.js.
    $demo ditentukan di server (App\Support\Backend): true = backend belum diatur, hasil acak.
--}}
@use('App\Data\Kelas')
@php
    $langkah = [
        ['id' => 'unggah', 'label' => 'Unggah foto'],
        ['id' => 'analisis', 'label' => 'Analisis'],
        ['id' => 'hasil', 'label' => 'Hasil'],
    ];
    // [kata serif, kata kapital, deskripsi] — gaya judul sama dengan halaman Jurnal & Tentang
    $judul = [
        'unggah' => ['cek', 'kulitmu', 'Unggah satu foto close-up kulit wajah. AcneLens akan memperkirakan apakah itu papula, pustula, atau kulit normal.'],
        'analisis' => ['sedang', 'diperiksa', 'Fotomu sedang dibaca tahap demi tahap. Biasanya hanya butuh beberapa detik.'],
        'hasil' => ['hasil', 'pengecekan', 'Ini perkiraan AcneLens untuk fotomu, lengkap dengan saran yang bisa kamu lakukan.'],
    ];
    // data yang dibutuhkan skrip saat menampilkan hasil
    $dataSkrip = [
        'judul' => $judul,
        'kelas' => array_map(fn (array $k): array => ['nama' => $k['nama'], 'ringkas' => $k['ringkas'], 'warna' => $k['warna']], Kelas::DATA),
    ];
@endphp
<x-layout judul="Cek kulit" smooth-scroll>
    <x-site-header aktif="cek" />

    <main class="overflow-x-clip" data-cek data-demo="{{ $demo ? 'true' : 'false' }}" data-url-predict="{{ route('api.predict', absolute: false) }}">
        {{-- ---------- Pembuka: judul besar di tengah ---------- --}}
        <section class="relative mx-auto max-w-[1280px] px-5 pt-24 text-center sm:px-6 sm:pt-32">
            {{-- judul & deskripsi diputar ulang setiap ganti langkah --}}
            <x-reveal as="h1" varian="lines" data-cek-judul class="text-[clamp(52px,9vw,128px)] leading-[0.82] font-normal tracking-[-0.04em] text-ink"><x-baris><span data-judul-serif class="serif-em text-[1.25em]">{{ $judul['unggah'][0] }}</span></x-baris><x-baris><span data-judul-kapital class="uppercase">{{ $judul['unggah'][1] }}</span></x-baris></x-reveal>
            <x-reveal :delay="250" data-cek-deskripsi class="mx-auto mt-8 max-w-[520px]">
                <p class="leading-relaxed text-muted">{{ $judul['unggah'][2] }}</p>
            </x-reveal>
            <x-reveal :delay="350" class="mt-10 flex justify-center">
                <ol class="flex items-center gap-2 sm:gap-3" aria-label="Langkah">
                    @foreach ($langkah as $i => $l)
                        <li class="flex items-center gap-2 sm:gap-3">
                            <span data-langkah
                                data-status-aktif="border-ink bg-ink text-white"
                                data-status-selesai="border-ink/40 text-ink"
                                data-status-nanti="border-ink/15 text-muted"
                                @if ($i === 0) aria-current="step" @endif
                                class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-[11px] font-semibold tracking-[0.08em] uppercase transition-all duration-700 ease-halus sm:px-4 sm:py-2 {{ $i === 0 ? 'border-ink bg-ink text-white' : 'border-ink/15 text-muted' }}">
                                <span class="font-mono">0{{ $i + 1 }}</span>
                                <span data-langkah-label class="{{ $i === 0 ? '' : 'hidden sm:inline' }}">{{ $l['label'] }}</span>
                            </span>
                            @if ($i < count($langkah) - 1)
                                <span data-langkah-garis aria-hidden="true" class="h-px w-5 transition-colors duration-700 sm:w-10 bg-ink/15"></span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </x-reveal>

            {{-- Garis lengkung dekoratif, sama seperti halaman Jurnal --}}
            <x-reveal varian="fade" class="pointer-events-none absolute top-[14%] -right-[6%] hidden w-[38%] lg:block">
                <svg viewBox="0 0 600 300" fill="none" class="garis-anim h-auto w-full text-ink/60" aria-hidden="true"><path pathLength="1" d="M10 40 C 180 -10, 420 10, 520 120 C 600 210, 560 290, 470 296" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"></path></svg>
            </x-reveal>
        </section>

        <div data-cek-konten class="mx-auto max-w-[1280px] scroll-mt-24 px-5 pt-16 pb-8 sm:px-6 sm:pt-24">
            <x-cek.langkah-unggah :demo="$demo" />
            <x-cek.langkah-analisis />
            <x-cek.langkah-hasil :demo="$demo" />
        </div>

        {{-- Bacaan pendukung hanya di langkah pertama --}}
        <x-cek.tips-foto />
        <x-cek.alur-singkat />
        <x-cek.kelas-singkat />
        <div data-info-lain hidden class="h-24 sm:h-32"></div>
    </main>

    <x-footer-situs tanpa-ajakan />

    <script type="application/json" id="data-cek">@json($dataSkrip)</script>
</x-layout>
