{{-- Tombol panah bulat yang menggulir ke bagian lain di halaman yang sama. href harus diawali "#". --}}
@props(['href', 'label', 'varian' => 'gelap'])
<a href="{{ $href }}" aria-label="{{ $label }}" @class([
    'flex size-16 items-center justify-center rounded-full transition-all duration-700 ease-halus hover:scale-110',
    'bg-ink text-white' => $varian === 'gelap',
    'border border-ink/20 text-ink hover:bg-ink hover:text-white' => $varian !== 'gelap',
])><svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v16m0 0-6-6m6 6 6-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
