/**
 * Transisi antar halaman memakai View Transitions lintas dokumen
 * (`@view-transition { navigation: auto }` di app.css) — pengganti
 * <ViewTransition> React di versi Next.js.
 *
 * Halaman lama/baru dianimasikan lewat CSS (::view-transition-old/new(root)).
 * File ini hanya mengurus foto jurnal yang "membesar" mulus dari kartu daftar ke
 * foto utama artikel (dan sebaliknya):
 *
 * 1. Saat halaman akan ditinggalkan (`pageswap`), foto [data-vt-foto] yang
 *    terlihat di layar dan cocok dengan tujuan diberi view-transition-name,
 *    lalu slug-nya dicatat di sessionStorage.
 * 2. Di halaman baru, skrip di <head> (partials/skrip-kepala.blade.php) membaca
 *    slug itu saat `pagereveal` dan memberi nama yang sama ke foto pasangannya.
 *
 * Seperti di React, pasangan hanya dibentuk bila kedua foto ada di dalam layar.
 * Browser yang belum mendukung fitur ini tetap berpindah halaman seperti biasa.
 */

const KUNCI = 'vt_foto';

/** @param {Element} el */
function diLayar(el) {
    const r = el.getBoundingClientRect();
    return r.bottom > 0 && r.right > 0 && r.top < window.innerHeight && r.left < window.innerWidth;
}

function bersihkanNama() {
    document.querySelectorAll('[data-vt-foto]').forEach((el) => {
        /** @type {HTMLElement} */ (el).style.removeProperty('view-transition-name');
        /** @type {HTMLElement} */ (el).style.removeProperty('view-transition-class');
    });
}

/**
 * Slug artikel bila `url` adalah halaman /jurnal/{slug}, string kosong bila
 * halaman daftar /jurnal, atau null untuk halaman lain.
 * @param {URL} url
 * @returns {string | null}
 */
function slugTujuan(url) {
    const jalur = url.pathname.replace(/\/+$/, '');
    if (jalur === '/jurnal') return '';
    const cocok = jalur.match(/^\/jurnal\/([^/]+)$/);
    return cocok ? decodeURIComponent(cocok[1]) : null;
}

export function pasangTransisiHalaman() {
    window.addEventListener('pageswap', (e) => {
        bersihkanNama();
        try {
            sessionStorage.removeItem(KUNCI);
        } catch {}

        if (!e.viewTransition || !e.activation?.entry?.url) return;
        const tujuan = new URL(e.activation.entry.url);
        if (tujuan.origin !== location.origin) return;

        const slug = slugTujuan(tujuan);
        if (slug === null) return;

        const kandidat = [...document.querySelectorAll('[data-vt-foto]')].filter(diLayar);
        // ke artikel: foto kartu artikel itu; ke daftar: foto utama artikel ini
        const foto =
            slug === ''
                ? kandidat.find((el) => el.hasAttribute('data-vt-utama'))
                : kandidat.find((el) => el.getAttribute('data-vt-foto') === slug);
        if (!foto) return;

        const slugFoto = foto.getAttribute('data-vt-foto') ?? '';
        /** @type {HTMLElement} */ (foto).style.setProperty('view-transition-name', `jurnal-${slugFoto}`);
        /** @type {HTMLElement} */ (foto).style.setProperty('view-transition-class', 'morph');
        try {
            sessionStorage.setItem(KUNCI, slugFoto);
        } catch {}
    });

    // Halaman dipulihkan dari back/forward cache: buang nama sisa transisi sebelumnya
    window.addEventListener('pageshow', (e) => {
        if (e.persisted) bersihkanNama();
    });
}
