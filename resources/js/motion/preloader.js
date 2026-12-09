/**
 * Layar pembuka saat situs pertama kali dibuka.
 *
 * Disimpan di sessionStorage agar tidak tampil lagi saat pindah halaman atau
 * halaman di-refresh. Pemeriksaan pertamanya dilakukan oleh skrip kecil di <head>
 * (resources/views/partials/skrip-kepala.blade.php) sebelum halaman digambar,
 * supaya tirai tidak sempat berkedip.
 */

// total durasi harus sama dengan animasi .preloader di app.css
const DURASI_MS = 2300;

function sudahSelesai() {
    if (window.__preloaderSelesai) return true;
    try {
        return sessionStorage.getItem('preloader_selesai') === 'true';
    } catch {
        return false;
    }
}

export function pasangPreloader() {
    const el = document.querySelector('.preloader');

    if (!el || sudahSelesai()) {
        el?.remove();
        window.__preloaderSelesai = true;
        window.dispatchEvent(new Event('preloader:selesai'));
        return;
    }

    const selesai = () => {
        window.__preloaderSelesai = true;
        try {
            sessionStorage.setItem('preloader_selesai', 'true');
        } catch {}
        window.dispatchEvent(new Event('preloader:selesai'));
        el.remove();
    };

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        selesai();
        return;
    }

    // konten mulai beranimasi sedikit sebelum tirai benar-benar hilang
    setTimeout(selesai, DURASI_MS - 500);
}

/**
 * Dipakai komponen lain untuk menunggu preloader selesai.
 * @param {() => void} cb
 * @returns {() => void}
 */
export function tungguPreloader(cb) {
    if (sudahSelesai()) {
        cb();
        return () => {};
    }

    let dipanggil = false;
    const sekali = () => {
        if (dipanggil) return;
        dipanggil = true;
        clearTimeout(t);
        window.removeEventListener('preloader:selesai', sekali);
        cb();
    };
    window.addEventListener('preloader:selesai', sekali, { once: true });
    // cadangan bila preloader tidak pernah dirender
    const t = setTimeout(sekali, DURASI_MS + 400);
    return () => {
        window.removeEventListener('preloader:selesai', sekali);
        clearTimeout(t);
    };
}
