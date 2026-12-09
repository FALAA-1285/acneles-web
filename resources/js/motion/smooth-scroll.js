import Lenis from 'lenis';
import { daftarkanLenis } from './gulir';
import { muatGambarLebihAwal } from './muat-dini';

/**
 * Smooth scroll ala inersia (Lenis). Aktif di halaman yang <body>-nya punya
 * atribut data-smooth-scroll. Dimatikan bila pengguna memilih reduced motion.
 */
export function pasangSmoothScroll() {
    if (!document.body.hasAttribute('data-smooth-scroll')) return;

    // Unduh gambar lebih awal — berlaku juga untuk pengguna reduced motion
    muatGambarLebihAwal();

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const lenis = new Lenis({
        duration: 0.95,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        wheelMultiplier: 0.9,
    });

    // Parallax & hero dihitung di frame yang sama dengan posisi scroll Lenis
    const sumber = daftarkanLenis();
    lenis.on('scroll', (l) => sumber.kirim(l.scroll));

    const loop = (time) => {
        lenis.raf(time);
        requestAnimationFrame(loop);
    };
    requestAnimationFrame(loop);

    // Link anchor (#id) ikut di-scroll halus
    document.addEventListener('click', (e) => {
        if (!(e.target instanceof Element)) return;
        const href = e.target.closest('a')?.getAttribute('href');
        if (!href?.startsWith('#') || href.length < 2) return;
        // getElementById aman untuk id apa pun (querySelector melempar galat
        // bila id bukan selector CSS yang valid, mis. diawali angka)
        const tujuan = document.getElementById(decodeURIComponent(href.slice(1)));
        if (!tujuan) return;
        e.preventDefault();
        lenis.scrollTo(tujuan, { offset: -80 });
    });
}
