import { gantiKelas } from '../lib/dom';

/**
 * Tombol bagikan artikel: WhatsApp, X, dan salin tautan
 * (markup: components/jurnal/bagikan.blade.php). URL diambil saat diklik.
 */
export function pasangBagikan() {
    document.querySelectorAll('[data-bagikan]').forEach((akar) => {
        const judul = akar.getAttribute('data-bagikan') ?? '';
        const status = /** @type {HTMLElement} */ (akar.querySelector('[data-status-salin]'));
        /** @type {ReturnType<typeof setTimeout> | undefined} */
        let timer;

        /** @param {boolean} tersalin */
        const tampilkan = (tersalin) => {
            status.textContent = tersalin ? 'Tersalin' : '';
            gantiKelas(status, tersalin, 'translate-y-0 opacity-100', 'translate-y-1 opacity-0');
        };

        akar.querySelectorAll('[data-aksi]').forEach((tombol) => {
            tombol.addEventListener('click', async () => {
                const aksi = tombol.getAttribute('data-aksi');

                if (aksi === 'salin') {
                    try {
                        await navigator.clipboard.writeText(window.location.href);
                        tampilkan(true);
                        clearTimeout(timer);
                        timer = setTimeout(() => tampilkan(false), 1800);
                    } catch {
                        // clipboard tidak tersedia (mis. bukan HTTPS) — abaikan
                    }
                    return;
                }

                const url = encodeURIComponent(window.location.href);
                const teks = encodeURIComponent(judul);
                const tujuan =
                    aksi === 'wa'
                        ? `https://wa.me/?text=${teks}%20${url}`
                        : `https://twitter.com/intent/tweet?text=${teks}&url=${url}`;
                window.open(tujuan, '_blank', 'noopener,noreferrer');
            });
        });
    });
}
