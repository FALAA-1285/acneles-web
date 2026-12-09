import { gantiKelas, gantiKelasData, pasangKelasStatus } from '../lib/dom';
import { URUTAN_KELAS } from '../lib/kelas';
import { GalatPrediksi, kirimFoto, persenBulat } from '../lib/predict';
import { cekFile } from '../lib/validasi-foto';
import { pasangReveal, putarUlang, setelUlangReveal } from '../motion/reveal';

/**
 * Alur cek kulit dalam satu halaman: unggah → analisis → hasil.
 * Port dari src/components/cek/cek-kulit.tsx + langkah-*.tsx versi Next.js.
 *
 * Semua markup dirender Blade (resources/views/cek.blade.php dan
 * components/cek/*.blade.php). Bagian yang belum dipakai diberi atribut
 * `hidden`; skrip ini hanya menyimpan state, menampilkan/menyembunyikan
 * bagian, dan mengisi teks/angka — padanan state React di versi lama.
 *
 * Saat sebuah langkah ditampilkan, animasi reveal di dalamnya diputar ulang
 * (sama seperti komponen React yang dipasang ulang).
 */

/**
 * @typedef {import('../lib/predict').HasilPrediksi} HasilPrediksi
 * @typedef {'unggah' | 'analisis' | 'hasil'} Tahap
 * @typedef {{ file: File, url: string }} Foto
 */

// Backend hanya mengirim hasil akhir, jadi tahap di layar dimajukan dengan timer
// dan berhenti di tahap terakhir sampai respons datang.
const JEDA_TAHAP = 480;

/** @param {number} byte */
function ukuranFile(byte) {
    if (byte < 1024 * 1024) return `${Math.max(1, Math.round(byte / 1024))} KB`;
    return `${(byte / 1024 / 1024).toFixed(1).replace('.', ',')} MB`;
}

/**
 * Peta kelas per status dari atribut data-status-<nama> sebuah elemen.
 * @param {HTMLElement} el
 * @param {string[]} daftar
 */
function petaStatus(el, daftar) {
    return Object.fromEntries(daftar.map((s) => [s, el.getAttribute(`data-status-${s}`) ?? '']));
}

/**
 * @param {ParentNode} akar
 * @param {string} pemilih
 * @returns {HTMLElement}
 */
function cari(akar, pemilih) {
    return /** @type {HTMLElement} */ (akar.querySelector(pemilih));
}

/**
 * @param {ParentNode} akar
 * @param {string} pemilih
 * @returns {HTMLElement[]}
 */
function cariSemua(akar, pemilih) {
    return /** @type {HTMLElement[]} */ ([...akar.querySelectorAll(pemilih)]);
}

export function pasangCekKulit() {
    const akar = /** @type {HTMLElement | null} */ (document.querySelector('[data-cek]'));
    if (!akar) return;

    /** @type {{ judul: Record<Tahap, [string, string, string]>, kelas: Record<string, { nama: string, ringkas: string, warna: string }> }} */
    const data = JSON.parse(document.getElementById('data-cek')?.textContent ?? '{}');
    // `demo` ditentukan di server (App\Support\Backend): true = backend belum diatur, hasil acak
    const demo = akar.dataset.demo === 'true';
    const urlPredict = akar.dataset.urlPredict ?? '/api/predict';

    const konten = cari(akar, '[data-cek-konten]');
    /** @type {Record<Tahap, HTMLElement>} */
    const panel = {
        unggah: cari(akar, '[data-tahap="unggah"]'),
        analisis: cari(akar, '[data-tahap="analisis"]'),
        hasil: cari(akar, '[data-tahap="hasil"]'),
    };
    const infoUnggah = cariSemua(akar, '[data-info-unggah]');
    const jarakBawah = cari(akar, '[data-info-lain]');
    let judul = cari(akar, '[data-cek-judul]');
    let deskripsi = cari(akar, '[data-cek-deskripsi]');
    const stepper = cariSemua(akar, '[data-langkah]');
    const garisStepper = cariSemua(akar, '[data-langkah-garis]');

    // ---------- State ----------
    /** @type {Tahap} */
    let tahap = 'unggah';
    /** @type {Foto | null} */
    let foto = null;
    /** @type {HasilPrediksi | null} */
    let hasil = null;
    let selesai = false;
    /** @type {string | null} */
    let galat = null;

    /** @type {AbortController | null} */
    let kontrol = null;
    /** @type {ReturnType<typeof setTimeout> | undefined} */
    let timerHasil;

    // langkah unggah: dragenter/dragleave juga terpicu oleh elemen anak, jadi dihitung
    let diseret = false;
    let hitungSeret = 0;

    // langkah analisis
    let jalan = 0;
    /** @type {ReturnType<typeof setInterval> | undefined} */
    let intervalTahap;

    // ================================================================
    // Langkah 1: unggah
    // ================================================================
    const u = panel.unggah;
    const bingkai = cari(u, '[data-bingkai]');
    const garisPutus = cari(u, '[data-garis-putus]');
    const tombolHapus = cari(u, '[data-hapus-foto]');
    const labelKosong = cari(u, '[data-label-kosong]');
    const ikonUnggah = cari(u, '[data-ikon-unggah]');
    const teksSeret = cari(u, '[data-teks-seret]');
    const teksDiam = cari(u, '[data-teks-diam]');
    const petunjuk = cari(u, '[data-petunjuk]');
    const namaFile = cari(u, '[data-nama-file]');
    const ukuranFileEl = cari(u, '[data-ukuran-file]');
    const kotakGalat = cari(u, '[data-galat]');
    const teksGalat = cari(u, '[data-galat-teks]');
    /** @type {HTMLImageElement | null} */
    let pratinjau = null;

    function renderUnggah() {
        const adaFoto = foto !== null;

        pasangKelasStatus(bingkai, adaFoto ? 'foto' : diseret ? 'seret' : 'kosong', petaStatus(bingkai, ['foto', 'seret', 'kosong']));
        garisPutus.hidden = adaFoto;
        gantiKelasData(u, 'seret', 'diam', diseret);

        // foto pratinjau dibuat ulang setiap foto berganti, supaya animasinya diputar lagi
        if (foto && pratinjau?.dataset.url !== foto.url) {
            pratinjau?.remove();
            pratinjau = buatFoto(foto.url, 'Pratinjau foto yang dipilih', 'animate-[muncul_0.9s_var(--ease-halus)] object-cover');
            bingkai.insertBefore(pratinjau, tombolHapus);
        } else if (!foto && pratinjau) {
            pratinjau.remove();
            pratinjau = null;
        }
        tombolHapus.hidden = !adaFoto;
        labelKosong.hidden = adaFoto;
        teksSeret.hidden = !diseret;
        teksDiam.hidden = diseret;

        cariSemua(u, '[data-ada-foto]').forEach((el) => (el.hidden = !adaFoto));
        cariSemua(u, '[data-tanpa-foto]').forEach((el) => (el.hidden = adaFoto));
        petunjuk.textContent = adaFoto
            ? 'Pastikan area yang berjerawat terlihat jelas, lalu tekan tombol di bawah.'
            : 'Pilih foto dari galeri, ambil langsung dengan kamera, atau seret fotonya ke dalam bingkai.';
        namaFile.textContent = foto?.file.name ?? '';
        ukuranFileEl.textContent = foto ? ukuranFile(foto.file.size) : '';

        kotakGalat.hidden = !galat;
        teksGalat.textContent = galat ?? '';
    }

    /**
     * @param {string} url
     * @param {string} alt
     * @param {string} kelas
     */
    function buatFoto(url, alt, kelas) {
        const img = document.createElement('img');
        img.dataset.url = url;
        img.src = url;
        img.alt = alt;
        img.decoding = 'async';
        img.className = kelas;
        img.setAttribute('style', 'position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent');
        return img;
    }

    /** @param {File} file */
    function pilihFoto(file) {
        if (foto) URL.revokeObjectURL(foto.url);
        foto = { file, url: URL.createObjectURL(file) };
        galat = null;
        renderUnggah();
    }

    function hapusFoto() {
        if (foto) URL.revokeObjectURL(foto.url);
        foto = null;
        renderUnggah();
    }

    /** @param {File | undefined} file */
    function terima(file) {
        if (!file) return;
        const pesan = cekFile(file);
        if (pesan) {
            galat = pesan;
            renderUnggah();
            return;
        }
        pilihFoto(file);
    }

    cariSemua(u, 'input[type="file"]').forEach((input) => {
        input.addEventListener('change', () => {
            const el = /** @type {HTMLInputElement} */ (input);
            terima(el.files?.[0]);
            el.value = ''; // supaya file yang sama bisa dipilih lagi
        });
    });
    tombolHapus.addEventListener('click', hapusFoto);
    cari(u, '[data-periksa]').addEventListener('click', analisis);

    u.addEventListener('dragenter', (e) => {
        e.preventDefault();
        hitungSeret += 1;
        if (!diseret) {
            diseret = true;
            renderUnggah();
        }
    });
    u.addEventListener('dragover', (e) => e.preventDefault());
    u.addEventListener('dragleave', () => {
        hitungSeret -= 1;
        if (hitungSeret <= 0 && diseret) {
            diseret = false;
            renderUnggah();
        }
    });
    u.addEventListener('drop', (e) => {
        e.preventDefault();
        hitungSeret = 0;
        diseret = false;
        renderUnggah();
        terima(e.dataTransfer?.files?.[0]);
    });

    // ================================================================
    // Langkah 2: analisis
    // ================================================================
    const a = panel.analisis;
    const fotoAnalisis = /** @type {HTMLImageElement} */ (cari(a, '[data-foto]'));
    const garisPindai = cari(a, '[data-garis-pindai]');
    const titikStatus = cari(a, '[data-titik-status]');
    const teksStatus = cari(a, '[data-teks-status]');
    const teksTahap = cari(a, '[data-teks-tahap]');
    const teksPersen = cari(a, '[data-teks-persen]');
    const progres = cari(a, '[data-progres]');
    const batangProgres = cari(a, '[data-progres-isi]');
    const daftarTahap = cariSemua(a, '[data-tahap-item]');
    const tombolBatal = cari(a, '[data-batal]');
    const teksMembuka = cari(a, '[data-membuka]');

    function renderAnalisis() {
        const jumlah = daftarTahap.length;
        const aktif = selesai ? jumlah : jalan;
        const persen = Math.round((aktif / jumlah) * 100);

        if (foto) fotoAnalisis.src = foto.url;
        garisPindai.hidden = selesai;
        gantiKelas(titikStatus, selesai, titikStatus.dataset.selesai, titikStatus.dataset.berjalan);
        teksStatus.textContent = selesai ? 'Selesai diperiksa' : 'Sedang diperiksa…';
        cariSemua(a, '[data-belum-selesai]').forEach((el) => (el.hidden = selesai));
        cariSemua(a, '[data-sudah-selesai]').forEach((el) => (el.hidden = !selesai));

        teksTahap.textContent = `Tahap ${Math.min(aktif + 1, jumlah)} dari ${jumlah}`;
        teksPersen.textContent = `${persen}%`;
        progres.setAttribute('aria-valuenow', String(persen));
        batangProgres.style.width = `${persen}%`;

        daftarTahap.forEach((li, i) => {
            const status = i < aktif ? 'selesai' : i === aktif ? 'berjalan' : 'menunggu';
            const lingkaran = cari(li, '[data-lingkaran]');
            pasangKelasStatus(li, status, petaStatus(li, ['selesai', 'berjalan', 'menunggu']));
            pasangKelasStatus(lingkaran, status, petaStatus(lingkaran, ['selesai', 'berjalan', 'menunggu']));
            cari(li, '[data-ikon-selesai]').toggleAttribute('hidden', status !== 'selesai');
            cari(li, '[data-ikon-berjalan]').hidden = status !== 'berjalan';
            cari(li, '[data-ikon-menunggu]').hidden = status !== 'menunggu';
            cari(li, '[data-label-berjalan]').hidden = status !== 'berjalan';
            const labelLain = cari(li, '[data-label-lain]');
            labelLain.hidden = status === 'berjalan';
            labelLain.textContent = status === 'selesai' ? 'Selesai' : 'Menunggu';
        });

        tombolBatal.hidden = selesai;
        teksMembuka.hidden = !selesai;
    }

    tombolBatal.addEventListener('click', batal);

    // ================================================================
    // Langkah 3: hasil
    // ================================================================
    const h = panel.hasil;
    const fotoHasil = /** @type {HTMLImageElement} */ (cari(h, '[data-foto]'));
    const namaFileHasil = cari(h, '[data-nama-file]');
    const kartuKelas = cari(h, '[data-kartu-kelas]');
    const namaKelas = cari(h, '[data-nama-kelas]');
    const ringkasKelas = cari(h, '[data-ringkas-kelas]');
    const wadahPeringkat = cari(h, '[data-peringkat]');
    const judulHasil = cariSemua(h, '[data-judul-hasil]');

    function renderHasil() {
        if (!foto || !hasil) return;
        fotoHasil.src = foto.url;
        namaFileHasil.textContent = foto.file.name;

        const berhasil = hasil.status === 'berhasil';
        cariSemua(h, '[data-hasil-berhasil]').forEach((el) => (el.hidden = !berhasil));
        cariSemua(h, '[data-hasil-kosong]').forEach((el) => (el.hidden = berhasil));
        // id "judul-hasil" hanya dipasang di judul yang sedang tampil
        judulHasil.forEach((el) => {
            const blok = /** @type {HTMLElement | null} */ (el.closest('[data-hasil-berhasil], [data-hasil-kosong]'));
            if (blok?.hidden) el.removeAttribute('id');
            else el.id = 'judul-hasil';
        });

        if (hasil.status !== 'berhasil') return;

        const kelas = data.kelas[hasil.label];
        pasangKelasStatus(kartuKelas, hasil.label, Object.fromEntries(Object.entries(data.kelas).map(([id, k]) => [id, k.warna])));
        namaKelas.textContent = kelas.nama;
        ringkasKelas.textContent = kelas.ringkas;

        // urutkan kelas dari probabilitas terbesar (label sudah dipastikan = yang tertinggi di bacaRespons)
        const p = hasil.probabilitas;
        const peringkat = [...URUTAN_KELAS].sort((x, y) => p[y] - p[x]);
        // persen bulat yang totalnya selalu 100
        const persen = persenBulat(p);
        peringkat.forEach((id, i) => {
            const baris = cari(wadahPeringkat, `[data-baris-kelas="${id}"]`);
            const nilai = `${persen[id] ?? 0}%`;
            wadahPeringkat.appendChild(baris);
            cari(baris, '[data-persen]').textContent = nilai;
            cari(baris, '[data-batang]').style.width = nilai;
            gantiKelasData(baris, 'utama', 'biasa', i === 0);
        });

        const kelompok = hasil.label === 'non_acne' ? 'non_acne' : 'jerawat';
        cariSemua(h, '[data-saran]').forEach((el) => (el.hidden = el.dataset.saran !== kelompok));
    }

    cari(h, '[data-ulang]').addEventListener('click', ulang);

    // ================================================================
    // Perpindahan langkah
    // ================================================================
    /** @param {Tahap} aktif */
    function renderStepper(aktif) {
        const indeks = ['unggah', 'analisis', 'hasil'].indexOf(aktif);
        stepper.forEach((el, i) => {
            const status = i < indeks ? 'selesai' : i === indeks ? 'aktif' : 'nanti';
            pasangKelasStatus(el, status, petaStatus(el, ['aktif', 'selesai', 'nanti']));
            if (status === 'aktif') el.setAttribute('aria-current', 'step');
            else el.removeAttribute('aria-current');
            gantiKelas(cari(el, '[data-langkah-label]'), status === 'aktif', '', 'hidden sm:inline');
        });
        garisStepper.forEach((el, i) => gantiKelas(el, i < indeks, 'bg-ink', 'bg-ink/15'));
    }

    /**
     * Tampilkan satu bagian dan putar ulang animasi reveal di dalamnya.
     * @param {HTMLElement} el
     * @param {boolean} tampil
     */
    function tampilkan(el, tampil) {
        if (tampil && !el.hidden) return;
        if (!tampil) {
            el.hidden = true;
            setelUlangReveal(el);
            return;
        }
        setelUlangReveal(el);
        el.hidden = false;
        pasangReveal(el);
    }

    /** @param {Tahap} baru */
    function gantiTahap(baru) {
        if (baru === tahap) return;
        tahap = baru;

        // langkah analisis: jalankan timer tahap selama tampil
        clearInterval(intervalTahap);
        if (baru === 'analisis') {
            jalan = 0;
            intervalTahap = setInterval(() => {
                jalan = Math.min(jalan + 1, daftarTahap.length - 1);
                renderAnalisis();
            }, JEDA_TAHAP);
        } else {
            diseret = false;
            hitungSeret = 0;
        }

        // isi langkah baru selagi masih tersembunyi
        if (baru === 'unggah') {
            pratinjau?.remove();
            pratinjau = null;
            renderUnggah();
        }
        if (baru === 'analisis') renderAnalisis();
        if (baru === 'hasil') renderHasil();

        for (const nama of /** @type {Tahap[]} */ (['unggah', 'analisis', 'hasil'])) {
            if (nama !== baru) tampilkan(panel[nama], false);
        }
        tampilkan(panel[baru], true);

        // Bacaan pendukung hanya di langkah pertama
        infoUnggah.forEach((el) => tampilkan(el, baru === 'unggah'));
        jarakBawah.hidden = baru === 'unggah';

        // judul & deskripsi diputar ulang setiap ganti langkah
        const [serif, kapital, teks] = data.judul[baru];
        judul = putarUlang(judul);
        cari(judul, '[data-judul-serif]').textContent = serif;
        cari(judul, '[data-judul-kapital]').textContent = kapital;
        deskripsi = putarUlang(deskripsi);
        cari(deskripsi, 'p').textContent = teks;
        renderStepper(baru);
    }

    /** @param {Tahap} t */
    function pindah(t) {
        // gulir ke awal konten (di bawah judul), bukan ke paling atas
        const y = konten.getBoundingClientRect().top + window.scrollY - 90;
        gantiTahap(t);
        if (window.scrollY > y || t !== 'unggah') window.scrollTo({ top: y, behavior: 'smooth' });
    }

    async function analisis() {
        if (!foto) return;

        const ctrl = new AbortController();
        kontrol = ctrl;
        selesai = false;
        galat = null;
        pindah('analisis');

        try {
            const res = await kirimFoto(foto.file, { demo, signal: ctrl.signal, url: urlPredict });
            hasil = res;
            selesai = true;
            renderAnalisis();
            // beri jeda sebentar supaya semua tahap terlihat selesai
            timerHasil = setTimeout(() => pindah('hasil'), 700);
        } catch (err) {
            if (ctrl.signal.aborted) return;
            console.error(err);
            // GalatPrediksi membawa pesan dari server yang aman ditampilkan;
            // fetch melempar TypeError bila jaringan gagal
            galat =
                err instanceof GalatPrediksi
                    ? err.message
                    : err instanceof TypeError
                      ? 'Gagal menghubungi server. Periksa koneksi lalu coba lagi.'
                      : 'Terjadi kesalahan yang tidak terduga. Coba lagi beberapa saat lagi.';
            pindah('unggah');
        }
    }

    function batal() {
        kontrol?.abort();
        clearTimeout(timerHasil);
        pindah('unggah');
    }

    function ulang() {
        hapusFoto();
        hasil = null;
        galat = null;
        pindah('unggah');
    }

    renderUnggah();
}
