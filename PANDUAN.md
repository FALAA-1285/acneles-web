# Panduan melanjutkan proyek AcneLens

AcneLens terdiri dari dua folder yang berdampingan:

| Folder | Isi | Panduan |
| --- | --- | --- |
| `acneles-web/` | Situs Laravel (halaman, animasi, proxy `/api/predict`) | `README.md` |
| `acnelens-ml/` | Notebook penelitian, pelatihan model, server prediksi Python | `../acnelens-ml/README.md` |

```
Browser ──► Laravel :8000 /api/predict ──► Python :5000 /predict ──► model SVM
```

## Menjalankan semuanya

```bash
# Terminal 1: model
cd acnelens-ml
pip install -r requirements.txt
python latih.py          # sekali saja, membuat model/acnelens_svm.joblib
python server.py         # http://127.0.0.1:5000

# Terminal 2: situs
cd acneles-web
composer run setup       # sekali saja
# isi BACKEND_API_URL=http://127.0.0.1:5000 di .env
composer run dev         # http://localhost:8000
```

Kalau `BACKEND_API_URL` kosong atau server Python mati, situs tetap jalan dalam **mode demo**
(hasil acak) atau menampilkan pesan galat. Isi `BACKEND_API_URL` di file `.env`, jangan sebagai
variabel di command line: `php artisan serve` tidak meneruskan variabel itu ke Laravel.

## Mau mengubah apa, di mana?

| Ingin mengubah | Lokasi |
| --- | --- |
| Teks/angka penelitian, akurasi yang ditampilkan | `acneles-web/app/Data/Penelitian.php` |
| Nama, warna, deskripsi kelas | `acneles-web/app/Data/Kelas.php` |
| Artikel jurnal | `acneles-web/app/Data/Jurnal.php` |
| Gambar/video | `acneles-web/app/Data/Gambar.php` + file di `public/img` |
| Tampilan halaman | `acneles-web/resources/views/` (lalu `npm run build`) |
| Alur unggah → analisis → hasil | `acneles-web/resources/js/cek/cek-kulit.js` |
| Validasi & proxy ke model | `acneles-web/app/Http/Controllers/PredictController.php` |
| Langkah fitur (SURF, HOG, praproses) | `acnelens-ml/acnelens_ml/fitur.py` (lalu latih ulang) |
| Jenis model / parameter SVM | `acnelens-ml/latih.py` |
| Respons API model | `acnelens-ml/server.py` |

## Tes

```bash
cd acneles-web && php artisan test --compact && npm test   # 34 tes PHP + 14 tes JS
cd acnelens-ml && python -m pytest -q                       # 9 tes server model
```

## Hal yang perlu diputuskan tim

1. **Akurasi model.** Model yang benar-benar dilatih saat ini akurasinya **62,33%** di data uji
   (notebook asli juga 60,33%). Situs masih menulis "92,00% akurasi uji model AcneLens"
   (`AKURASI_APLIKASI` di `app/Data/Penelitian.php`, tampil di halaman Tentang). Angka jurnal
   93,33% tetap benar karena berlabel "jurnal acuan". Pilih: perbaiki model dulu, atau ubah
   angka di situs agar jujur.
2. **Rumus SURF di notebook** menghitung Dxx sama dengan Dyy. Detail dan cara memperbaikinya ada
   di `../acnelens-ml/README.md` bagian "Yang bisa dikerjakan selanjutnya".
