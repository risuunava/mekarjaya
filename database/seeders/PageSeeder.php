<?php

// Mendefinisikan namespace seeder database Laravel
namespace Database\Seeders;

// Mengimpor model Page untuk mengisi konten awal Desa, PKK, dan Posyandu
use App\Models\Page;
// Mengimpor kelas dasar Seeder Laravel
use Illuminate\Database\Seeder;

// Seeder untuk mengisi konten awal tiga halaman informasi publik sesuai PRD
class PageSeeder extends Seeder
{
    // Menjalankan pengisian konten awal untuk slug desa, pkk, dan posyandu
    public function run(): void
    {
        // Daftar konten bawaan tiga halaman informasi desa sesuai rancangan PRD
        $pages = [
            // Halaman profil dan informasi umum Desa Mekarjaya
            [
                // Slug unik halaman profil desa
                'slug' => 'desa',
                // Judul awal halaman profil desa
                'judul' => 'Profil & Informasi Desa Mekarjaya',
                // Isi awal profil desa yang dapat disunting admin sewaktu-waktu
                'isi' => "Desa Mekarjaya berkomitmen menghadirkan pelayanan publik yang cepat, terbuka, dan mudah dijangkau seluruh warga melalui layanan digital desa tanpa perlu akun warga.\n\nMelalui portal ini, masyarakat dapat memantau informasi pemerintahan desa, jadwal kegiatan warga, menyalurkan pengaduan secara langsung, mengajukan pemakaian lapangan atau aula balai desa, serta mendukung pemasaran produk UMKM Wanita Desa Mekarjaya.\n\nPelayanan tatap muka di Kantor Pemerintah Desa Mekarjaya buka setiap hari Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB di Jalan Raya Desa Mekarjaya No. 01, Kecamatan Gantar, Kabupaten Indramayu.",
                // Gambar bawaan memakai foto kantor desa di folder public/images
                'gambar' => 'images/hero.jpeg',
            ],
            // Halaman informasi Pemberdayaan dan Kesejahteraan Keluarga (PKK)
            [
                // Slug unik halaman PKK
                'slug' => 'pkk',
                // Judul awal halaman PKK
                'judul' => 'PKK Desa Mekarjaya',
                // Isi awal program dan jadwal kegiatan PKK desa
                'isi' => "Tim Penggerak PKK Desa Mekarjaya aktif mendampingi keluarga dalam bidang kesehatan rumah tangga, ketahanan pangan pekarangan, pendidikan anak usia dini, serta penguatan keterampilan ekonomi perempuan.\n\nProgram unggulan PKK tahun ini meliputi gerakan kebun gizi keluarga, pembinaan kelompok usaha olahan pangan lokal bersama pelaku UMKM Wanita, serta pendampingan administrasi dasawisma di tiap RT dan RW.\n\nPertemuan rutin pengurus dan kader PKK dilaksanakan setiap minggu kedua setiap bulan pukul 09.00 WIB di Aula Balai Desa Mekarjaya.",
                // Gambar bawaan memakai foto kegiatan warga kecamatan di public/images/berita-dummy
                'gambar' => 'images/berita-dummy/' . rawurlencode('17 Agustus 2026, kecamatan gantar.jpeg'),
            ],
            // Halaman informasi dan jadwal Posyandu desa
            [
                // Slug unik halaman Posyandu
                'slug' => 'posyandu',
                // Judul awal halaman Posyandu
                'judul' => 'Posyandu & Jadwal Pelayanan Kesehatan Desa',
                // Isi awal layanan dan jadwal Posyandu Melati & Mawar
                'isi' => "Posyandu Melati dan Posyandu Mawar Desa Mekarjaya melayani pemeriksaan tumbuh kembang balita, pemantauan kesehatan ibu hamil, imunisasi dasar, pemberian makanan tambahan bergizi, serta pemeriksaan tekanan darah bagi warga lanjut usia.\n\nJadwal pelayanan rutin Posyandu dilaksanakan setiap tanggal 10 (Posyandu Melati, Balai Dusun Krajan) dan tanggal 20 (Posyandu Mawar, Aula Balai Desa) mulai pukul 08.00 s.d. 11.30 WIB.\n\nWarga diimbau membawa buku KIA atau kartu catatan kesehatan saat menghadiri jadwal pemeriksaan Posyandu.",
                // Gambar bawaan memakai foto kegiatan pendidikan/desa di public/images/berita-dummy
                'gambar' => 'images/berita-dummy/' . rawurlencode('penerimaan insentif guru paud.jpeg'),
            ],
        ];

        // Menyimpan tiap halaman hanya bila slug-nya belum ada agar suntingan admin tidak tertimpa saat seeder diulang
        foreach ($pages as $page) {
            // Mencari berdasarkan slug atau membuat baris baru apabila belum tersedia
            Page::firstOrCreate(
                // Kunci unik halaman informasi
                ['slug' => $page['slug']],
                // Konten awal yang diisi jika halaman baru dibuat
                [
                    // Judul awal halaman
                    'judul' => $page['judul'],
                    // Isi awal halaman
                    'isi' => $page['isi'],
                    // Gambar awal halaman
                    'gambar' => $page['gambar'],
                ]
            );
        }
    }
}
