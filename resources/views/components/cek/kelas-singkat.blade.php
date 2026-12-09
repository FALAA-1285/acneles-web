{{-- Bagian pendukung (hanya di langkah 1): tiga kondisi yang dikenali. --}}
@use('App\Data\Gambar')
@use('App\Data\Kelas')
<section data-info-unggah class="py-24 sm:py-32">
    <div class="mx-auto max-w-[1280px] px-5 sm:px-6">
        <div class="grid grid-cols-1 gap-14 lg:grid-cols-12 lg:items-center">
            <div class="relative lg:col-span-5">
                <x-reveal as="h2" varian="lines" class="text-[clamp(38px,5vw,68px)] leading-[1.02] font-normal tracking-[-0.035em] text-ink"><x-baris>Tiga kondisi</x-baris><x-baris>yang <span class="serif-em">dikenali</span></x-baris></x-reveal>
                <x-reveal :delay="150">
                    <p class="mt-6 max-w-[420px] leading-relaxed text-muted">
                        AcneLens hanya membedakan tiga kondisi ini. Jerawat jenis lain, seperti komedo atau
                        nodul, belum bisa dikenali.
                    </p>
                </x-reveal>
                <x-garis-lengkung class="pointer-events-none absolute -right-2 -bottom-24 hidden w-28 text-ink/50 lg:block" />
            </div>

            <div class="grid grid-cols-3 gap-3 lg:col-span-7">
                @foreach (['papula', 'pustula', 'non_acne'] as $i => $id)
                    @php($k = Kelas::DATA[$id])
                    <x-reveal :delay="$i * 120">
                        <a href="{{ route('tentang') }}#jenis" class="group block">
                            <div class="relative aspect-[3/4] overflow-hidden rounded-[999px_999px_20px_20px] bg-[#f0ebe5]">
                                <x-gambar :src="Gambar::KELAS[$id][0]" :alt="'Contoh '.mb_strtolower($k['nama'])" class="object-cover transition-transform duration-[1.2s] ease-halus group-hover:scale-105" />
                            </div>
                            <h3 class="serif-em mt-4 text-[20px] leading-none text-ink sm:text-[26px]">{{ $k['nama'] }}</h3>
                            <p class="mt-2 hidden text-sm leading-relaxed text-muted sm:block">{{ $k['ringkas'] }}</p>
                        </a>
                    </x-reveal>
                @endforeach
            </div>
        </div>
    </div>
</section>
