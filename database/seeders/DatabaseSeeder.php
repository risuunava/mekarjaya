<?php

// Mendefinisikan namespace seeder database Laravel
namespace Database\Seeders;

// Mengimpor trait agar model event tidak berjalan berlebihan saat proses seeding massal
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// Mengimpor kelas dasar Seeder Laravel
use Illuminate\Database\Seeder;

// Seeder utama yang memanggil seluruh seeder awal proyek Web Desa Mekarjaya
class DatabaseSeeder extends Seeder
{
    // Menonaktifkan event model selama seeding untuk menjaga kecepatan proses
    use WithoutModelEvents;

    // Menjalankan seeder admin, data tempat, dan konten awal halaman secara berurutan
    public function run(): void
    {
        // Memanggil AdminSeeder, VenueSeeder, dan PageSeeder sebagai data awal wajib
        $this->call([
            // Membuat akun admin desa berdasarkan kredensial dari .env
            AdminSeeder::class,
            // Mengisi data master fasilitas lapangan dan aula
            VenueSeeder::class,
            // Mengisi konten awal halaman publik desa, PKK, dan Posyandu
            PageSeeder::class,
        ]);
    }
}
