<x-layout smooth-scroll>
    <x-site-header aktif="beranda" varian="hero" />
    <main class="overflow-x-clip">
        {{-- 1. Hero video + judul per baris --}}
        <x-beranda.hero />
        {{-- 2. Pendekatan: judul besar, gambar berlapis, 4 pilar --}}
        <x-beranda.section-pendekatan />
        {{-- 3. Kelas: gambar sorotan sticky + slider kartu --}}
        <x-beranda.section-kelas />
        {{-- 3b. Tahapan: judul besar, panah lengkung, foto oval + kartu zig-zag --}}
        <x-beranda.section-proses />
        {{-- 4. Etos: latar tekstur + 2 poin --}}
        <x-beranda.section-etos />
        {{-- 5. Metode: grid setengah gambar / setengah teks --}}
        <x-beranda.section-metode />
        {{-- 6. Ajakan: banner penuh dengan latar parallax --}}
        <x-beranda.section-ajakan />
        {{-- 7. Panduan: 1 kartu besar + 2 kartu --}}
        <x-beranda.section-panduan />
    </main>
    {{-- 9. Footer: foto parallax, kartu ajakan gelap, kolom link --}}
    <x-footer-situs />
</x-layout>
