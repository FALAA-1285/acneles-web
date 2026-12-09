import { defineConfig } from 'vitest/config';

// Tes unit untuk modul JavaScript di browser (npm test).
// Dipisah dari vite.config.js supaya plugin Laravel tidak ikut berjalan saat tes.
export default defineConfig({
    test: {
        environment: 'node',
        include: ['resources/js/**/*.test.js'],
    },
});
