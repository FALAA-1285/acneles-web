{{-- Ditampilkan bila terjadi galat tak terduga saat merender halaman (padanan src/app/error.tsx). --}}
<x-layout :halaman="false">
    <x-site-header />
    <main class="mx-auto flex min-h-[70vh] max-w-[1280px] flex-col items-center justify-center px-5 py-24 text-center sm:px-6">
        <h1 class="text-[clamp(52px,9vw,128px)] leading-[0.82] font-normal tracking-[-0.04em] text-ink">
            <span class="serif-em block text-[1.25em]">maaf,</span>
            <span class="block uppercase">ada kendala</span>
        </h1>
        <p class="mt-8 max-w-[440px] leading-relaxed text-muted">
            Terjadi kesalahan saat memuat halaman ini. Coba muat ulang, atau kembali ke beranda.
        </p>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <x-pill-button icon="refresh" onclick="location.reload()">Coba lagi</x-pill-button>
            <x-pill-link :href="route('beranda')" varian="terang">Ke beranda</x-pill-link>
        </div>
    </main>
</x-layout>
