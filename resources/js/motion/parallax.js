import { pantauGulir } from './gulir';

/**
 * Menggeser isi secara vertikal relatif terhadap posisi elemen di viewport.
 * Dipasang ke setiap elemen [data-parallax] (komponen Blade <x-parallax>).
 * `data-parallax` = speed: 0.1–0.3 cocok untuk gambar; nilai negatif = bergerak
 * berlawanan arah. `data-parallax-lebar` = hanya aktif di layar ≥ 1024px.
 *
 * - Posisi elemen diukur sekali (saat mendekati layar / ukuran berubah), bukan
 *   setiap scroll, supaya tidak ada forced reflow.
 * - Posisi scroll diambil dari pantauGulir() sehingga transform ditulis di frame
 *   yang sama dengan scroll Lenis (tidak tertinggal satu frame → tidak bergetar).
 *
 * @param {HTMLElement} el
 * @param {number} speed
 * @param {boolean} hanyaLebar
 */
function pasangSatu(el, speed, hanyaLebar) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (hanyaLebar && !window.matchMedia('(min-width: 1024px)').matches) return;

    let visible = false;
    let lastY = NaN;

    // Ukuran ter-cache; posisi dihitung relatif dokumen (tanpa transform parallax)
    let docTop = 0;
    let elHeight = 0;
    let sisa = 0;
    let vh = window.innerHeight;

    const ukur = () => {
        const rect = el.getBoundingClientRect();
        // rect sudah termasuk geseran parallax yang sedang dipasang — kurangi agar
        // yang tersimpan adalah posisi asli elemen di dokumen
        docTop = rect.top + window.scrollY - (Number.isNaN(lastY) ? 0 : lastY);
        elHeight = rect.height;
        vh = window.innerHeight;
        const parent = el.parentElement;
        sisa = parent ? (el.offsetHeight - parent.clientHeight) / 2 : 0;
    };

    /** @param {number} scrollY */
    const terapkan = (scrollY) => {
        const offset = docTop - scrollY + elHeight / 2 - vh / 2;
        let y = -offset * speed;
        if (sisa > 0) y = Math.max(-sisa, Math.min(sisa, y));
        // Abaikan perubahan subpixel (hemat repaint)
        if (Math.abs(y - lastY) < 0.1) return;
        lastY = y;
        el.style.transform = `translate3d(0, ${y.toFixed(2)}px, 0)`;
    };

    /** @param {number} scrollY */
    const onGulir = (scrollY) => {
        if (visible) terapkan(scrollY);
    };

    const io = new IntersectionObserver(
        ([entry]) => {
            visible = entry.isIntersecting;
            if (visible) {
                ukur();
                terapkan(window.scrollY);
            }
        },
        { rootMargin: '200px 0px 200px 0px' },
    );
    io.observe(el.parentElement ?? el);

    // Ukur ulang bila tata letak berubah (font termuat, resize, konten di atasnya berubah)
    let rafUkur = 0;
    const jadwalUkur = () => {
        if (rafUkur) return;
        rafUkur = requestAnimationFrame(() => {
            rafUkur = 0;
            ukur();
            terapkan(window.scrollY);
        });
    };
    const ro = new ResizeObserver(jadwalUkur);
    ro.observe(document.body);
    window.addEventListener('resize', jadwalUkur, { passive: true });

    pantauGulir(onGulir);

    ukur();
    terapkan(window.scrollY);
}

/** @param {ParentNode} [akar] */
export function pasangParallax(akar = document) {
    akar.querySelectorAll('[data-parallax]').forEach((el) => {
        const speed = Number(el.getAttribute('data-parallax'));
        pasangSatu(/** @type {HTMLElement} */ (el), Number.isFinite(speed) ? speed : 0.15, el.hasAttribute('data-parallax-lebar'));
    });
}
