{{--
    Skrip kecil yang harus berjalan SEBELUM halaman pertama kali digambar,
    karena itu ditulis langsung di <head> (bukan lewat Vite yang dimuat belakangan).

    1. Preloader: lewati layar pembuka bila sudah pernah tampil di sesi ini.
    2. View transition: beri nama foto jurnal pasangan dari halaman sebelumnya
       (lihat resources/js/motion/transisi-halaman.js).
--}}
<script>
    (function () {
        try {
            if (sessionStorage.getItem('preloader_selesai') === 'true') {
                document.documentElement.classList.add('tanpa-preloader');
                window.__preloaderSelesai = true;
            }
        } catch (e) {}

        window.addEventListener('pagereveal', function (e) {
            var slug = null;
            try {
                slug = sessionStorage.getItem('vt_foto');
                sessionStorage.removeItem('vt_foto');
            } catch (err) {}
            if (!e.viewTransition || !slug) return;

            var semua = document.querySelectorAll('[data-vt-foto]');
            for (var i = 0; i < semua.length; i++) {
                var el = semua[i];
                var r = el.getBoundingClientRect();
                var diLayar = r.bottom > 0 && r.right > 0 && r.top < window.innerHeight && r.left < window.innerWidth;
                if (el.getAttribute('data-vt-foto') !== slug || !diLayar) continue;

                el.style.setProperty('view-transition-name', 'jurnal-' + slug);
                el.style.setProperty('view-transition-class', 'morph');
                e.viewTransition.finished.finally(function () {
                    el.style.removeProperty('view-transition-name');
                    el.style.removeProperty('view-transition-class');
                });
                break;
            }
        });
    })();
</script>
