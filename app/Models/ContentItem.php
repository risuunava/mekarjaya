<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;

// Model untuk menyimpan item berita atau kegiatan per wilayah (Blok, RT/RW, Dusun) pada halaman informasi
class ContentItem extends Model
{
    // Menentukan kolom yang aman diisi secara massal
    protected $fillable = [
        // Slug halaman induk (desa, pkk, atau posyandu)
        'page_slug',
        // Judul berita atau kegiatan
        'judul',
        // Keterangan wilayah (Blok / RT-RW / Dusun)
        'wilayah',
        // Tanggal kegiatan dilaksanakan
        'tanggal_kegiatan',
        // Isi berita atau keterangan kegiatan
        'isi',
        // Path atau URL gambar pendukung
        'gambar',
    ];

    // Mengubah kolom tanggal_kegiatan menjadi objek Carbon agar mudah diformat
    protected function casts(): array
    {
        // Mengembalikan daftar tipe casting kolom
        return [
            // Mengubah tanggal_kegiatan menjadi objek tanggal
            'tanggal_kegiatan' => 'date',
        ];
    }

    // Mengembalikan URL gambar yang siap ditampilkan di atribut src pada elemen <img>
    public function imageUrl(): ?string
    {
        // Mengembalikan null jika item belum memiliki gambar pendukung
        if (! is_string($this->gambar) || $this->gambar === '') {
            // Tidak ada gambar yang ditampilkan
            return null;
        }

        // Mengembalikan langsung jika sudah berbentuk URL penuh
        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            // Memakai URL publik eksternal secara langsung
            return $this->gambar;
        }

        // Mengubah path lokal menjadi URL aplikasi lengkap
        return asset($this->gambar);
    }
}
