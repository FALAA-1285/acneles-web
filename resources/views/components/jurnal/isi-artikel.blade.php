{{-- Merender blok isi artikel (lihat App\Data\Jurnal) dengan tipografi bergaya editorial. --}}
@props(['isi'])
@php($nomorParagraf = 0)
@foreach ($isi as $b)
    @switch($b['t'])
        @case('p')
            @php($pertama = $nomorParagraf++ === 0)
            <x-reveal as="p" @class([
                'mb-7 text-[18px] leading-[1.75] text-body',
                'first-letter:float-left first-letter:mt-1 first-letter:mr-3 first-letter:font-serif first-letter:text-[72px] first-letter:leading-[0.8] first-letter:text-ink first-letter:italic' => $pertama,
            ])>{{ $b['teks'] }}</x-reveal>
            @break
        @case('h2')
            <x-reveal as="h2" class="mt-24 mb-14 text-[clamp(40px,5.2vw,68px)] leading-[0.95] font-normal tracking-[-0.03em] text-ink">{{ $b['teks'] }} @if (! empty($b['miring']))<em class="serif-em">{{ $b['miring'] }}</em>@endif</x-reveal>
            @break
        @case('h3')
            <x-reveal as="h3" class="mt-12 mb-5 text-[26px] leading-tight font-normal tracking-[-0.02em] text-ink">{{ $b['teks'] }}</x-reveal>
            @break
        @case('gambar')
            <figure class="my-20 -mx-5 sm:-mx-10 lg:-mx-28">
                <x-reveal varian="buka" class="relative aspect-[16/10] overflow-hidden bg-[#f0ebe5]">
                    <x-parallax :speed="0.08" class="absolute -inset-y-[10%] inset-x-0">
                        <x-gambar :src="$b['src']" class="object-cover" />
                    </x-parallax>
                </x-reveal>
                @if (! empty($b['keterangan']))
                    <figcaption class="mt-4 px-5 text-sm text-muted sm:px-10 lg:px-28">{{ $b['keterangan'] }}</figcaption>
                @endif
            </figure>
            @break
        @case('kutipan')
            <x-reveal as="blockquote" class="my-16 border-l border-ink/20 pl-7 sm:pl-10">
                <p class="serif-em text-[clamp(28px,3.4vw,40px)] leading-[1.15] text-ink">“{{ $b['teks'] }}”</p>
            </x-reveal>
            @break
        @case('daftar')
            <x-reveal as="ol" class="mb-8 flex flex-col border-t border-ink/10">
                @foreach ($b['isi'] as $j => $item)
                    <li class="grid grid-cols-[44px_minmax(0,1fr)] items-baseline gap-3 border-b border-ink/10 py-5 text-[17px] leading-relaxed text-ink"><span class="font-mono text-xs text-muted">0{{ $j + 1 }}</span>{{ $item }}</li>
                @endforeach
            </x-reveal>
            @break
    @endswitch
@endforeach
