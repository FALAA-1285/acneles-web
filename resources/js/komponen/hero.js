import { gantiKelasData } from '../lib/dom';
import { pantauGulir } from '../motion/gulir';
import { tungguPreloader } from '../motion/preloader';

/**
 * Hero beranda (markup: resources/views/components/beranda/hero.blade.php).
 *
 * - Server merender poster saja; di sini diganti satu video (versi HP atau
 *   desktop) sehingga browser tidak mengunduh keduanya.
 * - Video dijeda saat hero tidak terlihat (hemat GPU & CPU).
 * - Parallax video & judul ditulis langsung ke style elemen, mengikuti posisi
 *   scroll Lenis di frame yang sama (lihat gulir.js).
 * - Judul & CTA mulai beranimasi setelah layar pembuka (preloader) selesai.
 */
export function pasangHero() {
    const section = /** @type {HTMLElement | null} */ (document.querySelector('[data-hero]'));
    if (!section) return;

    const videoWrap = /** @type {HTMLElement} */ (section.querySelector('[data-hero-video]'));
    const teks = /** @type {HTMLElement} */ (section.querySelector('[data-hero-teks]'));
    const sumber = section.dataset;

    const mqMobile = window.matchMedia('(max-width: 767px)');
    const mqMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    /** @type {boolean | null} null = belum diketahui (sebelum skrip jalan): poster saja */
    let isMobile = null;
    let reduceMotion = false;
    let heroVisible = true;
    /** @type {HTMLVideoElement | null} */
    let video = null;

    function buatVideo() {
        const v = document.createElement('video');
        v.loop = true;
        v.muted = true;
        v.defaultMuted = true;
        v.setAttribute('muted', '');
        v.playsInline = true;
        v.setAttribute('playsinline', '');
        v.autoplay = !reduceMotion;
        v.preload = reduceMotion ? 'none' : 'auto';
        v.poster = (isMobile ? sumber.posterMobile : sumber.poster) ?? '';
        v.setAttribute('aria-hidden', 'true');
        v.className = 'h-full w-full object-cover';

        const src = document.createElement('source');
        src.src = (isMobile ? sumber.videoMobile : sumber.video) ?? '';
        src.type = 'video/mp4';
        v.appendChild(src);
        return v;
    }

    function putar() {
        if (!video) return;
        if (heroVisible && !reduceMotion) {
            video.play().catch(() => {});
        } else {
            video.pause();
        }
    }

    function terapkan(scrollY) {
        const y = reduceMotion ? 0 : scrollY;
        const hp = isMobile === true;
        videoWrap.style.transform = `translate3d(0, ${y * (hp ? 0.15 : 0.28)}px, 0)`;
        teks.style.opacity = String(Math.max(0, 1 - y / (hp ? 480 : 650)));
        teks.style.transform = `translate3d(0, -${y * (hp ? 0.16 : 0.22)}px, 0)`;
    }

    function sync() {
        const mobileBaru = mqMobile.matches;
        const motionBaru = mqMotion.matches;
        const gantiVideo = mobileBaru !== isMobile;
        isMobile = mobileBaru;
        reduceMotion = motionBaru;

        // Hanya satu video yang dirender (dibuat ulang bila ukuran layar berganti HP ↔ desktop)
        if (gantiVideo) {
            video = buatVideo();
            videoWrap.replaceChildren(video);
        } else if (video) {
            video.autoplay = !reduceMotion;
            video.preload = reduceMotion ? 'none' : 'auto';
        }
        putar();
        terapkan(window.scrollY);
    }

    sync();
    mqMobile.addEventListener('change', sync);
    mqMotion.addEventListener('change', sync);

    // judul & CTA mulai beranimasi setelah layar pembuka selesai
    tungguPreloader(() => {
        // pastikan keadaan awal sudah tergambar supaya transisinya berjalan
        void section.offsetHeight;
        gantiKelasData(section, 'muat', 'belum', true);
    });

    new IntersectionObserver(
        ([entry]) => {
            heroVisible = entry.isIntersecting;
            putar();
        },
        { threshold: 0 },
    ).observe(section);

    // Ikut posisi scroll Lenis di frame yang sama, hanya selama hero terlihat
    pantauGulir((y) => {
        if (heroVisible) terapkan(y);
    });
}
