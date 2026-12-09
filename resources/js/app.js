import '@fontsource-variable/instrument-sans';
import '@fontsource/instrument-serif/400.css';
import '@fontsource/instrument-serif/400-italic.css';

import { pasangCekKulit } from './cek/cek-kulit';
import { pasangBagikan } from './komponen/bagikan';
import { pasangHero } from './komponen/hero';
import { pasangSiteHeader } from './komponen/site-header';
import { pasangSliderKelas } from './komponen/slider-kelas';
import { pasangParallax } from './motion/parallax';
import { pasangPreloader } from './motion/preloader';
import { pasangReveal } from './motion/reveal';
import { pasangSmoothScroll } from './motion/smooth-scroll';
import { pasangTransisiHalaman } from './motion/transisi-halaman';

/*
 * Titik masuk semua interaksi situs. Setiap fungsi `pasang…` hanya bekerja bila
 * elemen miliknya ada di halaman, jadi file ini aman dimuat di semua halaman.
 */
pasangTransisiHalaman();
pasangPreloader();
pasangSmoothScroll();
pasangSiteHeader();
pasangHero();
pasangSliderKelas();
pasangBagikan();
pasangCekKulit();
pasangReveal();
pasangParallax();
