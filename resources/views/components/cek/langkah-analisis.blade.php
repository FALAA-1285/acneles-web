{{--
    Langkah 2: foto dengan garis pindai + daftar tahap pemrosesan.
    Backend hanya mengirim hasil akhir, jadi tahap di layar dimajukan dengan timer
    oleh resources/js/cek/cek-kulit.js. Markup di sini = keadaan awal (tahap 1 berjalan).
--}}
@use('App\Data\Penelitian')
@php
    // sumber yang sama dengan halaman Tentang (#alur)
    $tahap = Penelitian::TAHAP_METODE;
    $jumlah = count($tahap);
@endphp
<div data-tahap="analisis" hidden class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
    {{-- Foto dengan garis pindai --}}
    <x-reveal varian="scale" class="lg:col-span-6">
        <div class="relative mx-auto aspect-[4/5] w-full max-w-[520px] overflow-hidden rounded-[200px_200px_28px_28px] bg-blush">
            <img data-foto alt="Foto yang sedang diperiksa" decoding="async" class="object-cover" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent">
            <div class="absolute inset-0 bg-black/10"></div>
            <div data-garis-pindai aria-hidden="true" class="absolute inset-x-0 h-[2px] bg-white/90 shadow-[0_0_28px_10px_rgba(255,255,255,0.35)] motion-safe:animate-pindai" style="top:50%"></div>
            <span class="absolute bottom-5 left-1/2 inline-flex max-w-[80%] -translate-x-1/2 items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-xs font-semibold text-ink backdrop-blur">
                <span data-titik-status data-selesai="bg-emerald-500" data-berjalan="bg-ink motion-safe:animate-pulse" class="size-2 shrink-0 rounded-full bg-ink motion-safe:animate-pulse"></span>
                <span data-teks-status class="truncate">Sedang diperiksa…</span>
            </span>
        </div>
    </x-reveal>

    <div class="flex min-w-0 flex-col gap-8 lg:col-span-6">
        <x-reveal>
            <span class="text-[11px] font-semibold tracking-[0.16em] text-muted uppercase">Langkah 2</span>
            <h2 class="mt-3 text-[clamp(32px,4vw,52px)] leading-[1.04] font-normal tracking-[-0.035em] text-ink"><span data-sudah-selesai hidden>Pemeriksaan <span class="serif-em">selesai</span></span><span data-belum-selesai>Fotomu sedang <span class="serif-em">diperiksa</span></span></h2>
            <p class="mt-4 leading-relaxed text-muted">
                Ada {{ $jumlah }} tahap yang dijalankan sebelum jenis jerawatnya ditentukan. Urutan di
                bawah adalah gambaran prosesnya, bukan laporan langsung dari server.
            </p>
        </x-reveal>

        {{-- Progres: garis tipis seperti slider di beranda --}}
        <div class="flex flex-col gap-3">
            <div class="flex items-baseline justify-between">
                <span data-teks-tahap class="text-[11px] font-semibold tracking-[0.14em] text-muted uppercase">Tahap 1 dari {{ $jumlah }}</span>
                <span data-teks-persen class="font-mono text-sm text-ink">0%</span>
            </div>
            <div data-progres role="progressbar" aria-label="Kemajuan pemeriksaan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" class="relative h-px bg-ink/15">
                <div data-progres-isi class="absolute inset-y-[-1px] left-0 bg-ink transition-[width] duration-700 ease-halus" style="width:0%"></div>
            </div>
        </div>

        <ol class="flex flex-col border-t border-ink/10" aria-live="polite">
            @foreach ($tahap as $i => $t)
                <li data-tahap-item
                    data-status-selesai="opacity-100" data-status-berjalan="opacity-100" data-status-menunggu="opacity-45"
                    class="grid grid-cols-[36px_minmax(0,1fr)_auto] items-center gap-4 border-b border-ink/10 py-3.5 transition-opacity duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-45' }}">
                    <span data-lingkaran
                        data-status-selesai="bg-ink text-white"
                        data-status-berjalan="border border-ink bg-white"
                        data-status-menunggu="border border-ink/25 font-mono text-xs text-muted"
                        class="inline-flex size-9 items-center justify-center rounded-full transition-all duration-500 ease-halus {{ $i === 0 ? 'border border-ink bg-white' : 'border border-ink/25 font-mono text-xs text-muted' }}">
                        <x-icon nama="check" :size="15" data-ikon-selesai hidden />
                        <span data-ikon-berjalan @if ($i !== 0) hidden @endif class="size-2 rounded-full bg-ink motion-safe:animate-pulse"></span>
                        <span data-ikon-menunggu @if ($i === 0) hidden @endif>0{{ $i + 1 }}</span>
                    </span>

                    <div class="min-w-0">
                        <strong class="block font-medium text-ink">{{ $t['judul'] }}</strong>
                        <span class="text-xs text-muted">{{ $t['teknis'] }}</span>
                    </div>

                    <span data-label-berjalan @if ($i !== 0) hidden @endif class="rounded-full bg-[#f6efe9] px-3 py-1 text-[11px] font-semibold tracking-[0.06em] text-ink uppercase">Berjalan</span>
                    <span data-label-lain @if ($i === 0) hidden @endif class="text-[11px] tracking-[0.06em] text-muted uppercase">Menunggu</span>
                </li>
            @endforeach
        </ol>

        <button type="button" data-batal class="link-garis cursor-pointer self-start pb-0.5 text-xs font-semibold tracking-[0.1em] text-ink uppercase">Batalkan</button>
        <p data-membuka hidden class="inline-flex items-center gap-2 text-xs font-semibold tracking-[0.1em] text-ink uppercase">Membuka hasil<x-icon nama="arrow-right" :size="14" /></p>
    </div>
</div>
