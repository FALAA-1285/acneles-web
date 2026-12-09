{{-- Angka besar + keterangan kecil di halaman Tentang. --}}
@props(['nilai', 'ket', 'besar' => false])
<div>
    <strong @class([
        'block font-normal tracking-[-0.03em] text-ink',
        'text-[clamp(44px,5vw,72px)] leading-none' => $besar,
        'text-[clamp(30px,3vw,40px)] leading-tight' => ! $besar,
    ])>{{ $nilai }}</strong>
    <span class="mt-2 block text-sm leading-snug text-muted">{{ $ket }}</span>
</div>
