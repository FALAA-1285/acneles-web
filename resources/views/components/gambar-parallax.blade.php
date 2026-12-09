{{-- Gambar dengan reveal clip + parallax di dalam bingkai. --}}
@props(['src', 'alt' => '', 'speed' => 0.12, 'priority' => false])
<x-reveal varian="buka" {{ $attributes->class(['relative overflow-hidden bg-[#f0ebe5]']) }}><x-parallax :speed="$speed" class="absolute -inset-y-[14%] inset-x-0"><x-gambar :src="$src" :alt="$alt" :priority="$priority" class="object-cover transition-opacity duration-500 ease-out" /></x-parallax></x-reveal>
