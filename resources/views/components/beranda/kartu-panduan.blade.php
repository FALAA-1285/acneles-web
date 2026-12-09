{{-- Kartu panduan di beranda. besar = kartu utama di kiri. --}}
@props(['p', 'gambar', 'besar' => false])
<a href="{{ $p['href'] }}" @class(['group block', 'lg:grid lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1fr)] lg:items-center lg:gap-6' => ! $besar])>
    <div @class(['relative overflow-hidden rounded-[24px] bg-[#f0ebe5]', 'aspect-[16/10]' => $besar, 'aspect-[4/3] lg:aspect-[4/5]' => ! $besar])>
        <x-gambar :src="$gambar" class="object-cover transition-transform duration-[1.2s] ease-halus group-hover:scale-105" />
    </div>
    <div class="{{ $besar ? 'mt-5' : 'mt-5 lg:mt-0' }}">
        <span class="text-[11px] font-semibold tracking-[0.14em] text-muted uppercase">{{ $p['label'] }}</span>
        <h3 @class(['mt-2 font-medium tracking-[-0.02em] text-ink', 'text-2xl sm:text-3xl' => $besar, 'text-lg' => ! $besar])><span class="link-garis">{{ $p['judul'] }}</span></h3>
        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $p['isi'] }}</p>
    </div>
</a>
