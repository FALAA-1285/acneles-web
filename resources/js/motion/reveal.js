/*
 * Menambahkan kelas `.is-in` saat elemen [data-reveal] masuk viewport (sekali saja).
 * Gaya animasinya ada di resources/css/app.css ([data-reveal="..."]).
 * Di Blade, elemen ini dibuat lewat komponen <x-reveal> dan <x-baris>.
 *
 * Semua elemen memakai SATU IntersectionObserver bersama.
 * Menggunakan rootMargin positif (250px di bawah) agar elemen mulai dibuka dan
 * gambar mulai diunduh SEBELUM masuk ke viewport. Hal ini mencegah gambar
 * telat terender saat pengguna menggulir.
 *
 * Listener scroll sengaja tidak dipakai untuk pemeriksaan frame-per-frame agar
 * tidak memicu layout thrashing (getBoundingClientRect pada puluhan elemen sekaligus).
 */

/** @type {Set<Element>} */
const menunggu = new Set();
/** @type {IntersectionObserver | null} */
let observerBersama = null;
let frame = 0;

/** @param {Element} el */
function buka(el) {
    el.classList.add('is-in');
    menunggu.delete(el);
    observerBersama?.unobserve(el);
}

function periksa() {
    frame = 0;
    if (menunggu.size === 0) return;
    const batas = window.innerHeight + 250;
    // Buka elemen yang sudah berada di dalam atau dekat viewport (mis. anchor link / reload)
    const siap = [...menunggu].filter((el) => {
        const top = el.getBoundingClientRect().top;
        return top < batas;
    });
    siap.forEach(buka);
}

function jadwalkanPeriksa() {
    if (!frame) frame = requestAnimationFrame(periksa);
}

/**
 * Mulai mengamati satu elemen.
 * @param {Element} el
 */
export function amati(el) {
    if (typeof IntersectionObserver === 'undefined') {
        el.classList.add('is-in');
        return;
    }
    observerBersama ??= new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) buka(entry.target);
            }
        },
        // Margin 250px di bawah agar konten siap sebelum terlihat pengguna
        { rootMargin: '250px 0px 50px 0px', threshold: 0 },
    );

    menunggu.add(el);
    observerBersama.observe(el);
    // Periksa sekali saat dipasang (untuk elemen yang berada di atas viewport awal)
    jadwalkanPeriksa();
}

/**
 * Berhenti mengamati satu elemen.
 * @param {Element} el
 */
export function lepas(el) {
    menunggu.delete(el);
    observerBersama?.unobserve(el);
}

/**
 * Amati semua [data-reveal] di dalam `akar`. Elemen di dalam bagian yang sedang
 * disembunyikan ([hidden]) dilewati — dipasang nanti saat bagiannya ditampilkan.
 * @param {ParentNode} [akar]
 */
export function pasangReveal(akar = document) {
    akar.querySelectorAll('[data-reveal]').forEach((el) => {
        if (!el.closest('[hidden]')) amati(el);
    });
}

/**
 * Ulang animasi semua [data-reveal] di dalam `akar` (termasuk `akar` sendiri) —
 * padanan komponen React yang dipasang ulang. Panggil SAAT bagian itu masih
 * tersembunyi, lalu tampilkan, lalu panggil pasangReveal(akar).
 * @param {Element} akar
 */
export function setelUlangReveal(akar) {
    const semua = [...akar.querySelectorAll('[data-reveal]')];
    if (akar.matches('[data-reveal]')) semua.push(akar);
    for (const el of semua) {
        lepas(el);
        el.classList.remove('is-in');
    }
}

/**
 * Ganti elemen yang SEDANG terlihat dengan salinan segar lalu amati lagi, supaya
 * animasinya diputar ulang dari awal tanpa transisi mundur — padanan `key` yang
 * berubah di React. Mengembalikan elemen baru.
 * @template {Element} T
 * @param {T} el
 * @returns {T}
 */
export function putarUlang(el) {
    lepas(el);
    const baru = /** @type {T} */ (el.cloneNode(true));
    baru.classList.remove('is-in');
    baru.querySelectorAll('.is-in').forEach((anak) => anak.classList.remove('is-in'));
    el.replaceWith(baru);
    amati(baru);
    return baru;
}
