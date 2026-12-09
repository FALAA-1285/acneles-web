{{-- Halaman tidak ditemukan (padanan src/app/not-found.tsx). --}}
<x-layout judul="Halaman tidak ditemukan" :halaman="false">
    <x-site-header />
    <main class="mx-auto flex min-h-[70vh] max-w-[1280px] flex-col items-center justify-center px-5 py-24 text-center sm:px-6">
        <h1 class="text-[clamp(52px,9vw,128px)] leading-[0.82] font-normal tracking-[-0.04em] text-ink">
            <span class="serif-em block text-[1.25em]">ups,</span>
            <span class="block uppercase">404</span>
        </h1>
        <p class="mt-8 max-w-[440px] leading-relaxed text-muted">
            Halaman yang kamu cari tidak ada atau sudah dipindahkan. Coba kembali ke beranda, atau
            langsung cek kulitmu.
        </p>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <x-pill-link :href="route('beranda')">Ke beranda</x-pill-link>
            <x-pill-link :href="route('cek')" varian="terang">Cek kulit</x-pill-link>
        </div>
    </main>
    <x-footer-situs tanpa-ajakan />
</x-layout>
