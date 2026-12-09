# AcneLens Web

Situs web Laravel untuk proyek akhir PCVK Kelompok 7 (TI-3D, Politeknik Negeri Malang):
klasifikasi papula, pustula, dan kulit normal dengan SURF, HOG, dan SVM.

Ini adalah migrasi dari versi Next.js (`../acnelens`). Tampilan, animasi, isi, dan perilaku
`/api/predict` dibuat sama; bedanya, halaman dirender dengan Blade dan interaksi di browser
ditulis dengan JavaScript biasa (tanpa React).

## Menjalankan

Butuh PHP 8.3 atau lebih baru (dengan ekstensi `fileinfo` dan `pdo_sqlite`), Composer, dan
Node.js 20 atau lebih baru.

```bash
composer run setup   # composer install, salin .env, buat APP_KEY, migrasi, npm install, build
composer run dev     # server Laravel + Vite (hot reload)
```

Buka http://localhost:8000.

Tanpa `composer run dev`, jalankan `npm run build` sekali lalu `php artisan serve`. Kalau
perubahan CSS/JS tidak muncul, jalankan `npm run build` ulang: kelas Tailwind hanya dibuat
untuk kelas yang tertulis di `resources/views` dan `resources/js`.

| Perintah                       | Fungsi                                     |
| ------------------------------ | ------------------------------------------ |
| `composer run dev`             | Server pengembangan (Laravel + Vite)       |
| `npm run build`                | Build CSS/JS produksi ke `public/build`    |
| `php artisan test --compact`   | Tes PHP (PHPUnit)                          |
| `npm test`                     | Tes unit JavaScript (Vitest)               |
| `vendor/bin/pint`              | Merapikan format kode PHP                  |

Session dan cache (termasuk batas laju `/api/predict`) disimpan di SQLite
(`database/database.sqlite`), jadi pastikan `php artisan migrate` sudah dijalankan.
`composer run setup` sudah melakukannya.

## Halaman

| Rute             | Isi                                                        |
| ---------------- | ---------------------------------------------------------- |
| `/`              | Beranda                                                    |
| `/cek`           | Unggah foto, proses analisis, dan hasil (satu halaman)     |
| `/jurnal`        | Daftar bacaan                                              |
| `/jurnal/{slug}` | Ringkasan artikel                                          |
| `/tentang`       | Latar belakang, metode, dataset, hasil penelitian, dan tim |
| `/api/predict`   | Proxy ke backend Python (POST, multipart, field `file`)    |

Rute halaman ada di `routes/web.php`, rute API di `routes/api.php`.

## Struktur

```
app/
├── Data/                   isi situs (satu sumber data, dipakai Blade)
│   ├── Gambar.php          semua path gambar/video
│   ├── Kelas.php           nama, warna, dan deskripsi tiap kelas
│   ├── Penelitian.php      angka & tahap dari jurnal acuan
│   ├── Jurnal.php          isi halaman jurnal
│   └── Tentang.php         isi halaman tentang (keterbatasan, tim)
├── Http/
│   ├── Controllers/
│   │   ├── HalamanController.php   beranda, cek, jurnal, artikel, tentang
│   │   └── PredictController.php   proxy + validasi foto + batas laju
│   └── Middleware/HeaderKeamanan.php   CSP & header keamanan lain
└── Support/
    ├── Backend.php         konfigurasi backend (khusus server)
    ├── ValidasiFoto.php    aturan format & ukuran foto (sama dengan versi browser)
    ├── NamaBerkas.php      membersihkan nama file sebelum diteruskan
    └── Format.php          format angka Indonesia (93,33%)
config/acnelens.php         membaca BACKEND_API_URL
resources/
├── css/app.css             tema warna, font, animasi, reveal, transisi halaman
├── views/
│   ├── components/layout.blade.php   kerangka HTML semua halaman
│   ├── components/         potongan yang dipakai ulang (<x-reveal>, <x-pill-link>, …)
│   │   ├── beranda/        section-section beranda
│   │   ├── cek/            alur cek kulit: unggah → analisis → hasil
│   │   ├── jurnal/         foto, isi artikel, tombol bagikan
│   │   └── tentang/        komponen kecil halaman tentang
│   ├── beranda.blade.php, cek.blade.php, tentang.blade.php, jurnal/
│   └── errors/             halaman 404 dan 500
└── js/
    ├── app.js              titik masuk: memasang semua modul di bawah
    ├── motion/             reveal, parallax, smooth scroll, preloader, transisi halaman
    ├── komponen/           header, hero, slider kelas, tombol bagikan
    ├── cek/cek-kulit.js    alur halaman cek kulit
    └── lib/                kirim foto & baca respons, validasi foto (+ tesnya)
```

Interaksi di browser dipasang lewat atribut `data-*` di Blade, misalnya `data-reveal`,
`data-parallax`, atau `data-tahap="hasil"`. Cari nama atributnya di `resources/js` untuk
menemukan kode yang mengaturnya.

## Backend

Selama `BACKEND_API_URL` kosong, aplikasi berjalan dalam **mode demo**: hasil prediksi
diacak dan ada keterangan di layar.

Kalau backend sudah siap, isi `.env`:

```
BACKEND_API_URL=http://127.0.0.1:5000
```

Backend Python ada di folder `../acnelens-ml` (`python server.py`, port 5000). Panduan
lengkap melanjutkan proyek ada di `PANDUAN.md`. `php artisan serve` sudah memakai port 8000,
jadi jalankan backend Python di port lain (contoh di atas memakai 5000). Isi variabel ini di
`.env`, bukan di command line, karena `php artisan serve` tidak meneruskannya. `NEXT_PUBLIC_API_URL` (nama lama dari versi Next.js) masih
dibaca sebagai cadangan, tetapi sebaiknya tidak dipakai. Kalau konfigurasi di-cache
(`php artisan config:cache`), jalankan perintah itu ulang setelah mengubah `.env`.

Browser mengirim `POST /api/predict`. Route ini:

1. menolak permintaan bila backend belum diatur (503) atau terlalu sering (429, 12/menit per IP);
2. memeriksa ukuran (maks 5 MB) dan isi file (harus benar-benar JPG, PNG, atau WebP);
3. meneruskan file ke `POST {BACKEND_API_URL}/predict` (form-data field `file`), batas waktu 30 detik;
4. mengembalikan galat sebagai `{ "error": "...", "kode": "..." }` tanpa detail internal.

PHP harus menerima upload minimal 5 MB. Periksa `upload_max_filesize` dan `post_max_size`
di `php.ini` (nilai bawaan PHP hanya 2M dan 8M); kalau terlalu kecil, foto besar ditolak
sebelum sampai ke validasi aplikasi.

Respons backend yang diharapkan:

```json
{ "label": "pustula", "probabilities": { "papula": 0.11, "pustula": 0.86, "non_acne": 0.03 } }
```

`label` harus sama dengan kelas berprobabilitas tertinggi dan total probabilitas ≈ 1;
kalau tidak, respons dianggap rusak.

Kalau SURF tidak menemukan keypoint dengan det(H) ≥ 1000 (foto dianggap tidak berjerawat):

```json
{ "label": null, "reason": "no_keypoint" }
```

Catatan untuk backend:

- Supaya SVM bisa mengeluarkan probabilitas, latih dengan `SVC(kernel="linear", probability=True)`.
- Praproses di backend harus sama persis dengan saat pelatihan (grayscale, resize 256 × 300, Lanczos3).

## Sumber data & aset

- Angka penelitian diambil dari jurnal acuan (A. Luthfi & M. Ali, JARPET Vol. 6 No. 1, 2026,
  doi:10.25077/jarpet.v6i1.147). File PDF-nya tidak disimpan di repo.
- Sumber foto tercatat di `public/img/SUMBER.md`.
