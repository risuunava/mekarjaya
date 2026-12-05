// Mengimpor helper konfigurasi Vite agar pemeriksaan tipe opsi tetap terjaga
import { defineConfig } from 'vite';
// Mengimpor plugin resmi Laravel untuk mengintegrasikan manifest dan hot reload Blade
import laravel from 'laravel-vite-plugin';
// Mengimpor helper font Bunny dari plugin Laravel agar font diunduh lokal saat build
import { bunny } from 'laravel-vite-plugin/fonts';
// Mengimpor plugin Vite milik Tailwind CSS v4
import tailwindcss from '@tailwindcss/vite';

// Mengekspor konfigurasi utama Vite untuk membangun aset CSS dan JavaScript aplikasi
export default defineConfig({
    // Mendaftarkan daftar plugin yang dipakai selama proses dev dan build produksi
    plugins: [
        // Mengonfigurasi entry point CSS dan JS Laravel serta auto-refresh template Blade
        laravel({
            // Menentukan file sumber CSS dan JS utama yang dikompilasi ke public/build
            input: ['resources/css/app.css', 'resources/js/app.js'],
            // Memuat ulang browser otomatis ketika file Blade atau rute berubah saat development
            refresh: true,
            // Mengunduh font Instrument Sans agar tampilan konsisten tanpa bergantung CDN saat live
            fonts: [
                // Memuat bobot huruf reguler, medium, dan semi-bold untuk hierarki teks
                bunny('Instrument Sans', {
                    // Bobot font yang dibutuhkan untuk isi teks, subjudul, dan judul
                    weights: [400, 500, 600],
                }),
            ],
        }),
        // Mengaktifkan kompilasi utilitas Tailwind CSS v4 langsung di pipeline Vite
        tailwindcss(),
    ],
    // Mengatur opsi server pengembangan lokal Vite
    server: {
        // Mengatur watcher file agar tidak memicu reload berulang dari folder cache Blade
        watch: {
            // Mengabaikan perubahan file view terkompilasi agar server dev tetap ringan
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
