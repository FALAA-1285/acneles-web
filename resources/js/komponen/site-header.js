import { gantiKelas, gantiKelasData } from '../lib/dom';

/**
 * Perilaku header situs (markup: resources/views/components/site-header.blade.php).
 *
 * State:
 * - scrolled     : halaman sudah digulir > 40px (hanya varian "hero")
 * - tersembunyi  : header disembunyikan saat menggulir ke bawah (hanya varian "hero")
 * - menuBuka     : panel menu HP terbuka
 *
 * Kelas yang bergantung pada state ditulis di Blade sebagai pasangan atribut:
 * data-terang/data-gelap (teks putih di atas hero ↔ teks gelap) dan
 * data-buka/data-tutup (menu HP terbuka ↔ tertutup).
 */
export function pasangSiteHeader() {
    const header = /** @type {HTMLElement | null} */ (document.querySelector('[data-site-header]'));
    if (!header) return;

    const tombol = /** @type {HTMLButtonElement} */ (header.querySelector('[data-tombol-menu]'));
    const panel = /** @type {HTMLElement} */ (document.getElementById('menu-mobile'));
    const isHero = header.dataset.varian === 'hero';

    let scrolled = false;
    let tersembunyi = false;
    let menuBuka = false;

    function render() {
        // Putih (teks terang) hanya saat di atas hero dan belum di-scroll
        const terang = isHero && !scrolled && !menuBuka;

        gantiKelas(header, tersembunyi && !menuBuka, header.dataset.sembunyi, header.dataset.tampil);
        if (isHero) gantiKelas(header, terang, header.dataset.terang, header.dataset.gelap);
        gantiKelasData(header, 'terang', 'gelap', terang);
        gantiKelasData(header, 'buka', 'tutup', menuBuka);

        tombol.setAttribute('aria-label', menuBuka ? 'Tutup menu' : 'Buka menu');
        tombol.setAttribute('aria-expanded', String(menuBuka));

        panel.setAttribute('aria-hidden', String(!menuBuka));
        gantiKelas(panel, menuBuka, panel.dataset.buka, panel.dataset.tutup);
        gantiKelasData(panel, 'buka', 'tutup', menuBuka);
        panel.querySelectorAll('[data-menu-item]').forEach((li, i) => {
            /** @type {HTMLElement} */ (li).style.transitionDelay = menuBuka ? `${200 + i * 70}ms` : '0ms';
        });
        panel.querySelectorAll('a').forEach((a) => {
            a.tabIndex = menuBuka ? 0 : -1;
        });
    }

    // ---------- Menu HP ----------
    /** @param {KeyboardEvent} e */
    function onKey(e) {
        if (e.key === 'Escape') {
            setMenu(false);
            return;
        }

        // trap focus di dalam panel menu
        if (e.key === 'Tab') {
            const fokusElemen = panel.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])');
            if (fokusElemen.length === 0) return;

            const first = /** @type {HTMLElement} */ (fokusElemen[0]);
            const last = /** @type {HTMLElement} */ (fokusElemen[fokusElemen.length - 1]);

            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    }

    /** @param {boolean} buka */
    function setMenu(buka) {
        if (buka === menuBuka) return;
        menuBuka = buka;

        // Kunci scroll, tutup dengan Escape & trap focus saat menu HP terbuka
        if (menuBuka) {
            document.body.style.overflow = 'hidden';
            window.addEventListener('keydown', onKey);
        } else {
            document.body.style.overflow = '';
            window.removeEventListener('keydown', onKey);
        }
        render();
    }

    tombol.addEventListener('click', () => setMenu(!menuBuka));
    header.querySelector('[data-logo]')?.addEventListener('click', () => setMenu(false));
    panel.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));

    // ---------- Varian hero: transparan di atas hero, sembunyi saat scroll ke bawah ----------
    if (isHero) {
        let lastY = window.scrollY;
        let rafId = 0;
        const handleScroll = () => {
            if (rafId) return;
            rafId = requestAnimationFrame(() => {
                rafId = 0;
                const y = window.scrollY;
                let berubah = false;
                const isScrolled = y > 40;
                if (isScrolled !== scrolled) {
                    scrolled = isScrolled;
                    berubah = true;
                }
                // sembunyi saat scroll ke bawah, muncul lagi saat scroll ke atas
                if (Math.abs(y - lastY) > 6) {
                    const isHide = y > lastY && y > 160;
                    if (isHide !== tersembunyi) {
                        tersembunyi = isHide;
                        berubah = true;
                    }
                    lastY = y;
                }
                if (berubah) render();
            });
        };
        handleScroll();
        window.addEventListener('scroll', handleScroll, { passive: true });
    }
}
