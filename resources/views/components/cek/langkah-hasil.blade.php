{{--
    Langkah 3: hasil klasifikasi + saran. Kedua kemungkinan hasil (berhasil /
    tidak ada jerawat terbaca) dirender di sini; resources/js/cek/cek-kulit.js
    menampilkan salah satunya, mengisi nama kelas, persentase, dan urutan baris.
--}}
@use('App\Data\Kelas')
@props(['demo' => false])
@php
    $saranJerawat = [
        ['judul' => 'Jangan dipencet', 'isi' => 'Memencet jerawat bisa memperparah peradangan dan meninggalkan bekas.', 'icon' => 'ban'],
        ['judul' => 'Bersihkan dengan lembut', 'isi' => 'Cuci wajah dua kali sehari dengan pembersih yang lembut.', 'icon' => 'drop'],
        ['judul' => 'Periksakan bila perlu', 'isi' => 'Temui dokter kulit kalau jerawat makin banyak, terasa sakit, atau tidak membaik.', 'icon' => 'shield-plus'],
    ];
    $saranNormal = [
        ['judul' => 'Rawat seperti biasa', 'isi' => 'Tetap bersihkan wajah dengan lembut dan pakai pelembap.', 'icon' => 'drop'],
        ['judul' => 'Cek area lain', 'isi' => 'Kalau ada bagian lain yang berjerawat, foto dan cek area itu juga.', 'icon' => 'focus'],
    ];
    $saranFotoUlang = [
        ['judul' => 'Foto lebih dekat', 'isi' => 'Pastikan jerawat memenuhi sebagian besar foto.', 'icon' => 'focus'],
        ['judul' => 'Perbaiki cahaya', 'isi' => 'Cari cahaya alami yang merata dan matikan flash.', 'icon' => 'sun'],
    ];
@endphp
<div data-tahap="hasil" hidden class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
    {{-- Foto yang diunggah — menempel saat menggulir di layar lebar --}}
    <div class="lg:sticky lg:top-24 lg:col-span-5">
        <x-reveal varian="scale">
            <div class="relative aspect-[4/5] w-full overflow-hidden rounded-[200px_200px_28px_28px] bg-blush">
                <img data-foto alt="Foto kulit yang diunggah" decoding="async" class="object-cover" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent">
            </div>
        </x-reveal>
        <p data-nama-file class="mt-4 truncate text-center text-xs text-muted"></p>
    </div>

    <div class="flex min-w-0 flex-col gap-6 lg:col-span-7">
        {{-- ===== Hasil: kelas terbaca ===== --}}
        <x-reveal as="section" data-hasil-berhasil data-kartu-kelas aria-labelledby="judul-hasil" class="relative overflow-hidden rounded-[28px] p-[clamp(28px,4vw,48px)]">
            <span class="text-[11px] font-semibold tracking-[0.16em] text-ink/70 uppercase">Langkah 3 · Hasil</span>
            <p class="mt-5 text-ink/80">Kemungkinan besar ini adalah</p>
            <h2 data-judul-hasil data-nama-kelas class="serif-em mt-1 text-[clamp(60px,9vw,120px)] leading-[0.92] tracking-[-0.02em] text-ink"></h2>
            <p data-ringkas-kelas class="mt-4 max-w-[460px] leading-relaxed text-ink/85"></p>
        </x-reveal>

        <x-reveal as="section" data-hasil-berhasil :delay="120" aria-labelledby="judul-keyakinan" class="rounded-[28px] bg-[#faf7f4] p-7 sm:p-8">
            <div class="flex items-baseline justify-between gap-4">
                <h3 id="judul-keyakinan" class="text-xl font-normal tracking-[-0.02em] text-ink">Seberapa <span class="serif-em">yakin</span> sistemnya?</h3>
            </div>
            <div data-peringkat class="mt-6 flex flex-col gap-5">
                {{-- baris diurutkan ulang oleh skrip, dari probabilitas terbesar --}}
                @foreach (Kelas::URUTAN as $id)
                    <div data-baris-kelas="{{ $id }}">
                        <div class="flex items-baseline justify-between text-sm">
                            <span data-utama="font-medium text-ink" data-biasa="text-muted" class="text-muted">{{ Kelas::DATA[$id]['nama'] }}</span>
                            <span data-persen data-utama="text-ink" data-biasa="text-muted" class="font-mono text-muted">0%</span>
                        </div>
                        <div aria-hidden="true" class="relative mt-2 h-px bg-ink/15">
                            <div data-batang data-utama="bg-ink" data-biasa="bg-ink/35" class="absolute inset-y-[-1px] left-0 transition-[width] duration-1000 ease-halus bg-ink/35" style="width:0%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-reveal>

        <section data-hasil-berhasil aria-labelledby="judul-saran" class="mt-4 flex flex-col gap-4">
            <h3 id="judul-saran" class="text-[clamp(26px,3vw,34px)] font-normal tracking-[-0.03em] text-ink">Yang bisa kamu <span class="serif-em">lakukan</span></h3>
            {{-- papula & pustula memakai saran yang sama --}}
            <x-cek.kartu-saran :daftar="$saranJerawat" data-saran="jerawat" />
            <x-cek.kartu-saran :daftar="$saranNormal" data-saran="non_acne" hidden />
        </section>

        {{-- ===== Hasil: tidak ada jerawat terbaca (tidak ada keypoint) ===== --}}
        <x-reveal as="section" data-hasil-kosong hidden aria-labelledby="judul-hasil" class="rounded-[28px] bg-oat p-[clamp(28px,4vw,48px)]">
            <span class="text-[11px] font-semibold tracking-[0.16em] text-ink/70 uppercase">Langkah 3 · Hasil</span>
            <h2 data-judul-hasil class="serif-em mt-5 text-[clamp(52px,7vw,92px)] leading-[0.95] tracking-[-0.02em] text-ink">Tidak ada jerawat terbaca</h2>
            <p class="mt-4 max-w-[480px] leading-relaxed">
                Sistem tidak menemukan titik yang cukup menonjol (det(H) ≥ 1000) di foto ini. Sesuai alur
                jurnal acuan, foto seperti ini dianggap tidak berjerawat. Kalau kamu melihat jerawat di
                fotonya, kemungkinan fotonya kurang jelas: coba foto ulang dari jarak lebih dekat.
            </p>
        </x-reveal>
        <x-cek.kartu-saran :daftar="$saranFotoUlang" data-hasil-kosong hidden />

        <div class="grid grid-cols-[24px_minmax(0,1fr)] gap-3 rounded-[20px] border border-ink/10 px-5 py-4.5">
            <x-icon nama="info" :size="22" class="text-ink" />
            <p class="text-sm leading-normal text-muted">
                Hasil ini bukan diagnosis dokter. AcneLens hanya mengenali tiga kondisi dan bisa keliru,
                terutama pada papula yang kadang terlihat mirip kulit normal.@if ($demo) Saat ini aplikasi berjalan dalam mode demo, jadi hasilnya masih acak.@endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <x-pill-button data-ulang icon="refresh">Cek foto lain</x-pill-button>
            <x-pill-link :href="route('tentang').'#jenis'" varian="terang">Pelajari jenis jerawat</x-pill-link>
        </div>
    </div>
</div>
