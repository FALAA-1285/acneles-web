{{-- Deretan kartu saran di langkah hasil. $daftar: list of {judul, isi, icon}. --}}
@props(['daftar'])
<div {{ $attributes->class(['grid grid-cols-[repeat(auto-fit,minmax(190px,1fr))] gap-3']) }}>
    @foreach ($daftar as $i => $s)
        <x-reveal :delay="$i * 90" class="group flex flex-col gap-3 rounded-[24px] bg-[#faf7f4] p-6 transition-transform duration-700 ease-halus hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <x-icon-bulat size="sm" class="bg-white transition-transform duration-700 ease-halus group-hover:rotate-6"><x-icon :nama="$s['icon']" /></x-icon-bulat>
                <span class="font-mono text-xs text-muted">0{{ $i + 1 }}</span>
            </div>
            <strong class="serif-em mt-1 text-[22px] leading-tight font-normal text-ink">{{ $s['judul'] }}</strong>
            <span class="text-sm leading-normal text-muted">{{ $s['isi'] }}</span>
        </x-reveal>
    @endforeach
</div>
