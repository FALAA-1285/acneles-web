{{--
    Langkah 1: pilih / seret foto. Isi yang bergantung pada state (ada foto, sedang
    diseret, galat) diatur resources/js/cek/cek-kulit.js lewat atribut data-*:
    - data-ada-foto / data-tanpa-foto : tampil hanya bila ada / belum ada foto
    - data-seret / data-diam          : kelas saat foto sedang diseret / tidak
--}}
@use('App\Support\ValidasiFoto')
@props(['demo' => false])
@php
    $tips = ['Foto dari dekat', 'Cahaya merata', 'Tanpa filter', 'Tidak buram'];
@endphp
<div data-tahap="unggah" class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
    {{-- ---------- Bingkai lengkung: tempat seret / pratinjau ---------- --}}
    <x-reveal varian="scale" class="relative lg:col-span-6">
        <div class="relative mx-auto w-full max-w-[460px]">
            <div data-bingkai
                data-status-foto="bg-blush shadow-[0_30px_70px_-30px_rgba(37,37,37,0.45)]"
                data-status-seret="scale-[1.02] bg-[#ecd9d7]"
                data-status-kosong="bg-blush"
                class="relative aspect-[4/5] w-full overflow-hidden rounded-t-full rounded-b-[28px] transition-all duration-700 ease-halus bg-blush">
                {{-- garis putus-putus di dalam bingkai (hanya saat kosong) --}}
                <span data-garis-putus aria-hidden="true" data-seret="border-ink" data-diam="border-ink/25" class="pointer-events-none absolute inset-3 rounded-t-full rounded-b-[20px] border-[1.5px] border-dashed transition-colors duration-500 border-ink/25"></span>
                {{-- foto pratinjau disisipkan skrip tepat sebelum tombol hapus --}}
                <button type="button" data-hapus-foto hidden aria-label="Hapus foto" class="absolute top-[18%] right-4 inline-flex size-10 cursor-pointer items-center justify-center rounded-full bg-white/90 text-ink backdrop-blur transition-transform duration-500 ease-halus hover:scale-110"><x-icon nama="close" :size="15" /></button>
                <label data-label-kosong for="pilih-foto" class="absolute inset-0 flex cursor-pointer flex-col items-center justify-center gap-4 px-6 text-center">
                    <span data-ikon-unggah data-seret="-translate-y-2 scale-110" data-diam="animate-melayang" class="inline-flex size-16 items-center justify-center rounded-full bg-white text-ink shadow-[0_12px_30px_-12px_rgba(37,37,37,0.35)] transition-transform duration-700 ease-halus animate-melayang"><x-icon nama="upload" :size="24" /></span>
                    <span class="text-[clamp(24px,2.4vw,32px)] leading-tight font-normal tracking-[-0.02em] text-ink"><span data-teks-seret hidden>Lepaskan <span class="serif-em">di sini</span></span><span data-teks-diam><span class="md:hidden">Ketuk untuk <span class="serif-em">memilih</span></span><span class="hidden md:inline">Seret foto <span class="serif-em">ke sini</span></span></span></span>
                    <span class="text-[11px] tracking-[0.12em] text-muted uppercase">JPG / PNG / WEBP · maks {{ ValidasiFoto::UKURAN_MAKS_TEKS }}</span>
                </label>
            </div>
        </div>
    </x-reveal>

    {{-- ---------- Aksi ---------- --}}
    <x-reveal :delay="150" class="flex flex-col gap-8 lg:col-span-6">
        <div>
            <x-eyebrow>Langkah 1 dari 3</x-eyebrow>
            <h2 class="mt-4 text-[clamp(36px,4.6vw,64px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><span data-ada-foto hidden>Foto siap <span class="serif-em">diperiksa</span></span><span data-tanpa-foto>Pilih foto <span class="serif-em">kulitmu</span></span></h2>
            <p data-petunjuk class="mt-5 max-w-[460px] leading-relaxed text-muted">Pilih foto dari galeri, ambil langsung dengan kamera, atau seret fotonya ke dalam bingkai.</p>
        </div>

        <div data-ada-foto hidden class="flex items-center gap-3 border-y border-ink/10 py-4">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-ink text-white"><x-icon nama="check" :size="15" /></span>
            <div class="min-w-0 flex-1">
                <strong data-nama-file class="block truncate text-sm font-medium text-ink"></strong>
                <span data-ukuran-file class="text-xs text-muted"></span>
            </div>
            <label for="pilih-foto" class="link-garis cursor-pointer pb-0.5 text-[11px] font-semibold tracking-[0.1em] text-ink uppercase">Ganti</label>
        </div>
        <div data-tanpa-foto class="grid max-w-[520px] grid-cols-1 gap-3 sm:grid-cols-2">
            <label for="pilih-foto" class="group inline-flex min-h-14 cursor-pointer items-center justify-center gap-2.5 rounded-full bg-ink px-6 text-xs font-semibold tracking-[0.1em] text-white uppercase transition-all duration-500 ease-halus hover:shadow-[0_16px_40px_rgba(0,0,0,0.18)] has-focus-visible:outline-2"><x-icon nama="image" />Dari galeri</label>
            <label for="ambil-foto" class="inline-flex min-h-14 cursor-pointer items-center justify-center gap-2.5 rounded-full border border-ink/20 px-6 text-xs font-semibold tracking-[0.1em] text-ink uppercase transition-colors duration-500 ease-halus hover:border-ink has-focus-visible:outline-2"><x-icon nama="camera" />Pakai kamera</label>
        </div>

        <input id="pilih-foto" type="file" accept="image/png, image/jpeg, image/webp" class="sr-only">
        <input id="ambil-foto" type="file" accept="image/*" capture="environment" class="sr-only">

        <p data-galat hidden role="alert" class="flex items-center gap-2 rounded-2xl bg-rose px-4 py-3 text-sm text-ink"><x-icon nama="info" /><span data-galat-teks></span></p>

        <x-pill-button data-periksa data-ada-foto hidden class="w-full max-w-[520px]">Periksa foto</x-pill-button>

        {{-- Tips ringkas — penjelasan lengkap ada di bagian #tips di bawah --}}
        <ul class="grid max-w-[520px] grid-cols-2 border-t border-ink/15" aria-label="Tips foto">
            @foreach ($tips as $i => $t)
                <li @class(['flex items-center gap-2.5 border-b border-ink/15 py-3.5 text-sm text-ink', 'pr-4' => $i % 2 === 0, 'pl-4' => $i % 2 !== 0])><x-icon nama="check" :size="14" class="shrink-0 text-ink/60" />{{ $t }}</li>
            @endforeach
        </ul>

        <div class="flex flex-col gap-2.5">
            <p class="inline-flex items-center gap-2 text-xs text-muted"><x-icon nama="shield" :size="14" />Fotomu hanya dipakai untuk pengecekan ini.</p>
            @if ($demo)
                <p class="text-xs text-muted">Mode demo: server belum terhubung, jadi hasilnya masih acak.</p>
            @endif
            <a href="#tips" class="link-garis self-start pb-0.5 text-[11px] font-semibold tracking-[0.1em] text-ink uppercase">Lihat tips memotret</a>
        </div>
    </x-reveal>
</div>
