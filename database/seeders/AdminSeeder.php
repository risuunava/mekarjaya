<?php

// Mendefinisikan namespace seeder database Laravel
namespace Database\Seeders;

// Mengimpor model User untuk menyimpan atau memperbarui akun admin desa
use App\Models\User;
// Mengimpor kelas dasar Seeder Laravel
use Illuminate\Database\Seeder;

// Seeder untuk membuat akun admin awal berdasarkan nilai aman dari file .env
class AdminSeeder extends Seeder
{
    // Menjalankan proses pembuatan atau pembaruan akun admin desa
    public function run(): void
    {
        // Mengambil nama admin awal dari konfigurasi services yang terhubung ke .env
        $name = (string) config('services.admin_seed.name', 'Admin Desa Mekarjaya');
        // Mengambil alamat email admin awal dari konfigurasi services
        $email = (string) config('services.admin_seed.email', 'admin@mekarjaya.desa.id');
        // Mengambil password admin dari .env agar tidak ada password tertulis di kode
        $password = config('services.admin_seed.password');

        // Melewati pembuatan admin bila ADMIN_SEED_PASSWORD belum diisi di environment
        if (! is_string($password) || $password === '') {
            // Memberi peringatan di terminal agar pengembang mengisi ADMIN_SEED_PASSWORD di .env
            $this->command?->warn('AdminSeeder dilewati: isi ADMIN_SEED_PASSWORD di .env terlebih dahulu.');
            // Menghentikan proses seeder tanpa menulis password bawaan yang lemah
            return;
        }

        // Membuat atau memperbarui akun admin berdasarkan email agar seeder aman dijalankan ulang
        User::updateOrCreate(
            // Mencari admin berdasarkan alamat email unik
            ['email' => $email],
            // Mengisi nama dan password (otomatis di-hash melalui cast pada model User)
            [
                // Nama tampilan petugas admin desa
                'name' => $name,
                // Password mentah yang otomatis di-hash Laravel sebelum disimpan
                'password' => $password,
            ]
        );
    }
}
