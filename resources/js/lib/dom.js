/**
 * Pembantu kecil untuk mengganti kelas Tailwind sesuai state — padanan
 * `className={kondisi ? "a b" : "c d"}` di React.
 */

/** @param {string | undefined | null} teks */
function pecah(teks) {
    return (teks ?? '').split(/\s+/).filter(Boolean);
}

/**
 * Pasang `kelasYa` bila kondisi benar, `kelasTidak` bila salah.
 * @param {Element} el
 * @param {boolean} kondisi
 * @param {string} [kelasYa]
 * @param {string} [kelasTidak]
 */
export function gantiKelas(el, kondisi, kelasYa = '', kelasTidak = '') {
    el.classList.remove(...pecah(kondisi ? kelasTidak : kelasYa));
    el.classList.add(...pecah(kondisi ? kelasYa : kelasTidak));
}

/**
 * Pasang kelas milik satu status dari beberapa kemungkinan, mis.
 * { aktif: "bg-ink text-white", nanti: "text-muted" }.
 * @param {Element} el
 * @param {string} status
 * @param {Record<string, string>} peta
 */
export function pasangKelasStatus(el, status, peta) {
    for (const kelas of Object.values(peta)) el.classList.remove(...pecah(kelas));
    el.classList.add(...pecah(peta[status]));
}

/**
 * Pakai pasangan atribut data-<ya> / data-<tidak> di elemen sebagai daftar kelas.
 * Contoh: <span data-terang="bg-white" data-gelap="bg-ink">.
 * @param {ParentNode} akar
 * @param {string} ya nama atribut data untuk kondisi benar (tanpa "data-")
 * @param {string} tidak nama atribut data untuk kondisi salah
 * @param {boolean} kondisi
 */
export function gantiKelasData(akar, ya, tidak, kondisi) {
    akar.querySelectorAll(`[data-${ya}], [data-${tidak}]`).forEach((el) => {
        gantiKelas(el, kondisi, el.getAttribute(`data-${ya}`) ?? '', el.getAttribute(`data-${tidak}`) ?? '');
    });
}
