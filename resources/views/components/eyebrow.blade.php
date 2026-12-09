@props(['terang' => false])
<span @class(['text-[11px] font-semibold tracking-[0.16em] uppercase', 'text-white/70' => $terang, 'text-muted' => ! $terang])>{{ $slot }}</span>
