{{-- Kartu manfaat di bagian Proses: abu-abu muda, sudut 14px, ikon dalam lingkaran putih besar. --}}
@props(['judul', 'isi', 'icon'])
<div class="group flex w-full flex-col items-center rounded-[14px] bg-[#f5f5f5] px-5 pt-9 pb-7 text-center transition-transform duration-700 ease-halus hover:-translate-y-1.5 sm:px-10 sm:pt-16 sm:pb-12 lg:max-w-[320px]">
    <span class="flex size-20 items-center justify-center rounded-full bg-white text-ink transition-transform duration-700 ease-halus group-hover:scale-105 group-hover:rotate-6 sm:size-28"><x-icon :nama="$icon" :size="30" /></span>
    <h3 class="mx-auto mt-6 text-lg lg:max-w-[80%] leading-tight font-medium tracking-[-0.01em] text-ink sm:mt-8 sm:text-xl">{{ $judul }}</h3>
    <p class="mt-3 text-xs leading-relaxed text-muted sm:mt-5 sm:text-sm">{{ $isi }}</p>
</div>
