/**
 * Satu sumber posisi scroll untuk semua efek (parallax, hero).
 *
 * Kenapa tidak cukup `window.addEventListener("scroll")`?
 * Lenis menggeser halaman lewat window.scrollTo() di dalam requestAnimationFrame.
 * Event scroll native untuk perubahan itu baru dikirim browser di frame BERIKUTNYA,
 * sehingga parallax selalu tertinggal satu frame dari isi halaman — terlihat
 * sebagai gambar yang "bergetar"/tersendat saat digulir. Dengan berlangganan ke
 * event scroll milik Lenis (dipancarkan sinkron tepat setelah posisi diubah),
 * semua transform dihitung di frame yang sama dengan scroll-nya.
 *
 * Bila Lenis tidak aktif (reduced motion, halaman tanpa smooth scroll), modul ini
 * memakai event scroll native — yang memang dikirim sekali per frame, tepat
 * sebelum callback rAF, jadi tidak perlu rAF tambahan.
 */

/** @typedef {(y: number) => void} Pendengar */

/** @type {Set<Pendengar>} */
const pendengar = new Set();
let lenisAktif = 0;
let nativeTerpasang = false;

function siarkan(y) {
    for (const fn of pendengar) fn(y);
}

function onNativeScroll() {
    if (lenisAktif > 0) return;
    siarkan(window.scrollY);
}

/**
 * Berlangganan posisi scroll. Mengembalikan fungsi untuk berhenti.
 * @param {Pendengar} fn
 * @returns {() => void}
 */
export function pantauGulir(fn) {
    pendengar.add(fn);
    if (!nativeTerpasang) {
        window.addEventListener('scroll', onNativeScroll, { passive: true });
        nativeTerpasang = true;
    }
    return () => {
        pendengar.delete(fn);
        if (pendengar.size === 0 && nativeTerpasang) {
            window.removeEventListener('scroll', onNativeScroll);
            nativeTerpasang = false;
        }
    };
}

/**
 * Dipanggil smooth-scroll.js: selama Lenis hidup, posisi scroll diambil dari Lenis.
 * Mengembalikan { kirim, lepas }: `kirim` dipasang ke lenis.on("scroll").
 */
export function daftarkanLenis() {
    lenisAktif++;
    let lepas = false;
    return {
        /** @param {number} y */
        kirim(y) {
            if (!lepas) siarkan(y);
        },
        lepas() {
            if (lepas) return;
            lepas = true;
            lenisAktif--;
        },
    };
}
