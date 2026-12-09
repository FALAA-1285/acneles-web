{{-- 300 titik = 300 citra uji. Titik berwarna = salah klasifikasi. --}}
@use('App\Data\Penelitian')
@php
    ['total' => $total, 'papulaJadiNormal' => $papulaJadiNormal, 'papulaJadiPustula' => $papulaJadiPustula] = Penelitian::KESALAHAN_UJI;
    $benar = $total - $papulaJadiNormal - $papulaJadiPustula;
    $titik = [
        ...array_fill(0, $benar, 'bg-ink/15'),
        ...array_fill(0, $papulaJadiNormal, 'bg-[#d98f96]'),
        ...array_fill(0, $papulaJadiPustula, 'bg-[#b8925f]'),
    ];
@endphp
<div>
    <div class="grid grid-cols-[repeat(20,minmax(0,1fr))] gap-1.5 sm:grid-cols-[repeat(30,minmax(0,1fr))]" role="img" aria-label="{{ $benar }} dari {{ $total }} citra uji benar, {{ $papulaJadiNormal }} papula terbaca kulit normal, {{ $papulaJadiPustula }} papula terbaca pustula">
        @foreach ($titik as $warna)<span class="aspect-square rounded-full {{ $warna }}"></span>@endforeach
    </div>
    <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted">
        <span class="inline-flex items-center gap-2"><span class="size-2.5 rounded-full bg-ink/15"></span> {{ $benar }} benar</span>
        <span class="inline-flex items-center gap-2"><span class="size-2.5 rounded-full bg-[#d98f96]"></span> {{ $papulaJadiNormal }} papula → kulit normal</span>
        <span class="inline-flex items-center gap-2"><span class="size-2.5 rounded-full bg-[#b8925f]"></span> {{ $papulaJadiPustula }} papula → pustula</span>
    </div>
</div>
