/**
 * Mulai mengunduh gambar `loading="lazy"` lebih awal — sekitar dua tinggi layar
 * sebelum terlihat.
 *
 * Jarak lazy-load bawaan browser berbeda-beda: Chrome cukup jauh, tetapi Safari
 * dan Firefox baru mengunduh saat gambar hampir masuk layar, jadi gambar sering
 * baru muncul setelah area kosongnya sudah terlihat. Mengganti atribut
 * `loading` menjadi "eager" membuat browser langsung melanjutkan unduhan yang
 * sedang ditunda, tanpa mengubah src.
 *
 * Gambar di bagian bawah halaman tetap malas dimuat sampai pengguna mendekat,
 * jadi muatan awal halaman tidak bertambah.
 */
const JARAK = '200% 0px 200% 0px';

/**
 * @param {ParentNode} [akar]
 * @returns {() => void}
 */
export function muatGambarLebihAwal(akar = document) {
    if (typeof IntersectionObserver === 'undefined') return () => {};

    const io = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                const img = /** @type {HTMLImageElement} */ (entry.target);
                img.loading = 'eager';
                io.unobserve(img);
            }
        },
        { rootMargin: JARAK },
    );

    /** @param {ParentNode} root */
    const amati = (root) => {
        root.querySelectorAll('img[loading="lazy"]').forEach((img) => io.observe(img));
    };
    amati(akar);

    // Gambar yang dirender belakangan (mis. setelah state halaman cek berubah)
    const mo = new MutationObserver((mutations) => {
        for (const m of mutations) {
            for (const node of m.addedNodes) {
                if (!(node instanceof Element)) continue;
                if (node instanceof HTMLImageElement && node.loading === 'lazy') io.observe(node);
                else amati(node);
            }
        }
    });
    mo.observe(document.body, { childList: true, subtree: true });

    return () => {
        io.disconnect();
        mo.disconnect();
    };
}
