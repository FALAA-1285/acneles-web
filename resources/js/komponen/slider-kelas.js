import { gantiKelas } from '../lib/dom';

/**
 * Slider kartu kelas di beranda (markup: components/beranda/slider-kelas.blade.php):
 * tombol panah bulat besar menggeser kartu, garis progres tipis di bawahnya.
 */
export function pasangSliderKelas() {
    document.querySelectorAll('[data-slider-kelas]').forEach((akar) => {
        const track = /** @type {HTMLElement} */ (akar.querySelector('[data-slider-track]'));
        const tombol = /** @type {HTMLButtonElement} */ (akar.querySelector('[data-slider-tombol]'));
        const panah = /** @type {HTMLElement} */ (akar.querySelector('[data-slider-panah]'));
        const progres = /** @type {HTMLElement} */ (akar.querySelector('[data-slider-progres]'));
        let diUjung = false;

        const sync = () => {
            const max = track.scrollWidth - track.clientWidth;
            const nilai = max > 0 ? track.scrollLeft / max : 1;
            diUjung = track.scrollLeft >= max - 4;

            progres.style.width = `${Math.max(14, nilai * 100)}%`;
            tombol.setAttribute('aria-label', diUjung ? 'Kembali ke kartu pertama' : 'Kartu berikutnya');
            gantiKelas(panah, diUjung, 'rotate-180', '');
        };
        sync();
        track.addEventListener('scroll', sync, { passive: true });
        window.addEventListener('resize', sync);

        tombol.addEventListener('click', () => {
            // di ujung kanan → kembali ke awal
            if (diUjung) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                return;
            }
            const kartu = /** @type {HTMLElement | null} */ (track.querySelector('[data-slide]'));
            track.scrollBy({ left: kartu ? kartu.offsetWidth + 20 : track.clientWidth * 0.8, behavior: 'smooth' });
        });
    });
}
