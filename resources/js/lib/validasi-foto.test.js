import { describe, expect, it } from 'vitest';
import { cekFile, PESAN_FORMAT, PESAN_UKURAN, UKURAN_MAKS } from './validasi-foto';

const file = (name, type, size = 1000) => ({ name, type, size });

describe('cekFile (browser)', () => {
    it('menerima JPG, PNG, dan WebP', () => {
        expect(cekFile(file('a.jpg', 'image/jpeg'))).toBeNull();
        expect(cekFile(file('a.png', 'image/png'))).toBeNull();
        expect(cekFile(file('a.webp', 'image/webp'))).toBeNull();
    });

    it('memakai ekstensi hanya bila browser tidak mengisi tipe', () => {
        expect(cekFile(file('a.jpeg', ''))).toBeNull();
        expect(cekFile(file('a.gif', ''))).toBe(PESAN_FORMAT);
    });

    it('menolak tipe lain walau namanya berakhiran .jpg', () => {
        expect(cekFile(file('foto.jpg', 'image/heic'))).toBe(PESAN_FORMAT);
        expect(cekFile(file('dok.pdf', 'application/pdf'))).toBe(PESAN_FORMAT);
    });

    it('menolak file kosong dan yang melebihi batas ukuran', () => {
        expect(cekFile(file('a.jpg', 'image/jpeg', 0))).not.toBeNull();
        expect(cekFile(file('a.jpg', 'image/jpeg', UKURAN_MAKS))).toBeNull();
        expect(cekFile(file('a.jpg', 'image/jpeg', UKURAN_MAKS + 1))).toBe(PESAN_UKURAN);
    });
});
