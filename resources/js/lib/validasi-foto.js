/**
 * Aturan foto yang boleh dikirim — pemeriksaan cepat di browser.
 * Pemeriksaan di server ada di app/Support/ValidasiFoto.php; konstanta di kedua
 * file harus selalu sama.
 */

export const TIPE_FOTO = ['image/jpeg', 'image/png', 'image/webp'];
export const EKSTENSI_FOTO = ['jpg', 'jpeg', 'png', 'webp'];
export const UKURAN_MAKS = 5 * 1024 * 1024; // 5 MB
export const UKURAN_MAKS_TEKS = '5 MB';

export const PESAN_FORMAT = 'Format foto harus JPG, PNG, atau WebP.';
export const PESAN_UKURAN = `Ukuran foto maksimal ${UKURAN_MAKS_TEKS}.`;

/**
 * Pemeriksaan cepat di browser. Mengembalikan pesan galat, atau null bila valid.
 * @param {{ name: string, type: string, size: number }} file
 * @returns {string | null}
 */
export function cekFile(file) {
    const ekstensi = file.name.split('.').pop()?.toLowerCase() ?? '';
    const tipeCocok = TIPE_FOTO.includes(file.type);
    // sebagian browser/OS tidak mengisi file.type, jadi ekstensi dipakai sebagai cadangan
    const ekstensiCocok = file.type === '' && EKSTENSI_FOTO.includes(ekstensi);

    if (!tipeCocok && !ekstensiCocok) return PESAN_FORMAT;
    if (file.size === 0) return 'File foto kosong.';
    if (file.size > UKURAN_MAKS) return PESAN_UKURAN;
    return null;
}
