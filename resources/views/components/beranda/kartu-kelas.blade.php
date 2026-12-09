{{-- Satu kartu kelas di slider beranda. --}}
@use('App\Data\Gambar')
@use('App\Data\Kelas')
@props(['id'])
@php
    $k = Kelas::DATA[$id];
    [$gambar1, $gambar2] = Gambar::KELAS[$id];
@endphp
<a href="{{ route('tentang') }}#jenis" data-slide class="group flex w-[78vw] shrink-0 snap-start flex-col sm:w-[320px] lg:w-[340px]">
    <div class="relative aspect-[4/5] overflow-hidden rounded-[20px] bg-[#f0ebe5]">
        <x-gambar :src="$gambar1" :alt="'Contoh '.mb_strtolower($k['nama'])" class="object-cover transition-transform duration-[1.2s] ease-halus group-hover:scale-105" />
        <x-gambar :src="$gambar2" fetchpriority="low" class="object-cover opacity-0 transition-[opacity,transform] duration-[1.2s] ease-halus group-hover:scale-105 group-hover:opacity-100" />
        <span class="absolute right-4 bottom-4 flex size-11 translate-y-2 items-center justify-center rounded-full bg-white text-ink opacity-0 shadow-sm transition-all duration-500 ease-halus max-sm:translate-y-0 max-sm:opacity-100 group-hover:translate-y-0 group-hover:opacity-100"><x-icon nama="arrow-right" :size="14" /></span>
    </div>

    <div class="flex items-baseline justify-between gap-4 pt-5">
        <h3 class="text-[26px] leading-none font-normal tracking-[-0.02em] text-ink"><span class="serif-em">{{ $k['nama'] }}</span></h3>
        <span class="font-mono text-xs text-muted">0{{ $k['label'] }}</span>
    </div>
    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $k['ringkas'] }}</p>
</a>
