# Web Desa Mekarjaya

Prototipe aplikasi web resmi Desa Mekarjaya berbasis **Laravel**, **Blade + Tailwind CSS**, **Supabase** (PostgreSQL & Storage), dan dideploy ke **Wasmer**.

## Fitur Utama (Sesuai PRD)

- **Warga (tanpa login):** melihat profil desa, PKK, dan Posyandu; mengirim pengaduan; mengajukan booking lapangan/aula; mendaftarkan UMKM; melihat katalog UMKM, memberi rating 1–5, dan memesan via `wa.me`.
- **Admin (login email & password):** mengelola konten informasi desa/PKK/Posyandu, memperbarui status pengaduan, menyetujui/menolak booking (dengan pengecekan anti-bentrok) dan pendaftaran UMKM, mengelola produk, serta menghapus rating spam.

## Persyaratan Lokal

- PHP 8.3+ (disarankan PHP 8.4) dengan ekstensi `pdo_pgsql`, `pgsql`, `openssl`, `mbstring`, `curl`, `fileinfo`, `zip`, `gd`, `intl`, dan `sodium` aktif
- Composer 2.x
- Node.js & npm
- Git

## Cara Menjalankan di Lokal

1. Masuk ke folder proyek `web-desa`:
   ```bash
   cd web-desa
   ```
2. Pasang dependensi PHP dan frontend:
   ```bash
   composer install
   npm install
   ```
3. Salin `.env.example` menjadi `.env`, lalu buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Isi kredensial **Session Pooler PostgreSQL** dari dashboard Supabase (`DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`) di file `.env`.
5. Jalankan migrasi database ke Supabase dan build aset Vite:
   ```bash
   php artisan migrate
   npm run build
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Penjelasan File Konfigurasi (Format Non-Komentar)

Sesuai aturan proyek, file yang formatnya tidak mendukung komentar (seperti JSON dan konfigurasi standar) dijelaskan di sini:

- `composer.json`: Mendefinisikan metadata proyek Laravel, syarat versi PHP (`^8.3`), target platform PHP (`8.3.29` agar `composer.lock` kompatibel dengan runtime PHP 8.3 di Wasmer), daftar dependensi utama (`laravel/framework`, `laravel/tinker`), dependensi pengujian (`phpunit/phpunit`, `laravel/pint`), serta skrip otomatisasi Composer (`setup`, `dev`, `test`).
- `composer.lock`: Mengunci versi pasti dari seluruh paket PHP beserta sub-dependensinya agar instalasi di semua mesin menghasilkan versi library yang konsisten.
- `package.json`: Mendefinisikan modul ES (`"type": "module"`), skrip build aset frontend (`dev` dan `build`), serta dependensi pengembangan Tailwind CSS v4, `@tailwindcss/vite`, `laravel-vite-plugin`, dan Vite.
- `package-lock.json`: Mengunci versi pasti seluruh paket Node.js agar proses `npm install` dan `npm run build` selalu konsisten.
- `.gitignore`: Daftar file dan folder sensitif/hasil build yang dilarang masuk ke GitHub (termasuk `.env`, `/vendor`, `/node_modules`, `/public/build`, dan `/storage/*.key`).
- `.editorconfig`: Menyeragamkan gaya penulisan kode (indentasi 4 spasi, akhir baris LF, UTF-8) di berbagai editor kode.
- `.gitattributes`: Mengatur perlakuan akhir baris dan ekspor file oleh Git.
- `phpunit.xml`: Konfigurasi PHPUnit untuk menjalankan unit test dan feature test Laravel (termasuk pengaturan environment pengujian).

## Deploy ke GitHub & Wasmer

1. Pastikan `.env` **tidak** ter-commit (sudah masuk `.gitignore`).
2. Push kode ke repository GitHub Anda.
3. Siapkan Wasmer CLI (`iwr https://win.wasmer.io -useb | iex`) lalu login (`wasmer login`).
4. Sesuaikan `owner` di `app.yaml` dengan username Wasmer Anda, atur variabel rahasia (`APP_KEY`, `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`) melalui dashboard/secrets Wasmer, jalankan `npm run build`, lalu deploy dengan `wasmer deploy`.
