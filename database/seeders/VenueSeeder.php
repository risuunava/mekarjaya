<?php

// Mendefinisikan namespace seeder database Laravel
namespace Database\Seeders;

// Mengimpor model Venue untuk mengisi master fasilitas umum desa
use App\Models\Venue;
// Mengimpor kelas dasar Seeder Laravel
use Illuminate\Database\Seeder;

// Seeder untuk mengisi data awal dua tempat fasilitas desa sesuai PRD (lapangan dan aula)
class VenueSeeder extends Seeder
{
    // Menjalankan pengisian master data tempat agar langsung siap dipakai fitur booking
    public function run(): void
    {
        // Daftar tempat resmi desa yang tersedia untuk dipinjam warga
        $venues = [
            // Data fasilitas pertama berupa Lapangan Desa
            [
                // Penanda unik tempat lapangan
                'slug' => 'lapangan',
                // Nama tempat yang tampil pada form booking dan panel admin
                'nama' => 'Lapangan Desa Mekarjaya',
                // Penjelasan singkat kegunaan dan kapasitas lapangan desa
                'deskripsi' => 'Lapangan olahraga serbaguna milik Desa Mekarjaya untuk turnamen olahraga, latihan pemuda, dan kegiatan warga.',
            ],
            // Data fasilitas kedua berupa Aula Balai Desa
            [
                // Penanda unik tempat aula
                'slug' => 'aula',
                // Nama tempat aula yang tampil pada form booking dan panel admin
                'nama' => 'Aula Balai Desa Mekarjaya',
                // Penjelasan singkat kegunaan ruangan aula balai desa
                'deskripsi' => 'Aula pertemuan resmi di Kantor Desa Mekarjaya untuk musyawarah warga, rapat Karang Taruna, Posyandu, dan pelatihan.',
            ],
        ];

        // Menyimpan atau memperbarui setiap tempat berdasarkan slug agar idempoten saat dijalankan ulang
        foreach ($venues as $venue) {
            // Memperbarui data tempat bila slug sudah ada atau membuat baris baru bila belum ada
            Venue::updateOrCreate(
                // Kolom acuan keunikan fasilitas
                ['slug' => $venue['slug']],
                // Data nama dan deskripsi fasilitas yang disimpan ke tabel venues
                [
                    // Nama fasilitas desa
                    'nama' => $venue['nama'],
                    // Deskripsi fasilitas desa
                    'deskripsi' => $venue['deskripsi'],
                ]
            );
        }
    }
}
