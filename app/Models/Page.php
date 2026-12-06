<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;

// Model untuk menyimpan halaman informasi statis desa, PKK, dan Posyandu yang diedit admin
class Page extends Model
{
    // Menentukan kolom yang aman diisi secara massal melalui form admin atau seeder
    protected $fillable = [
        // Penanda unik halaman (desa, pkk, posyandu)
        'slug',
        // Judul utama halaman informasi
        'judul',
        // Isi konten halaman informasi
        'isi',
        // Path atau URL gambar pendukung halaman
        'gambar',
    ];

    // Mengubah kolom slug sebagai kunci pencarian otomatis pada rute model binding
    public function getRouteKeyName(): string
    {
        // Memakai kolom slug agar URL edit admin terbaca jelas seperti /admin/konten/pkk/edit
        return 'slug';
    }

    // Mengembalikan URL gambar yang siap ditampilkan di atribut src pada elemen <img>
    public function imageUrl(): ?string
    {
        // Mengembalikan null jika halaman belum memiliki gambar pendukung
        if (! is_string($this->gambar) || $this->gambar === '') {
            // Tidak ada gambar yang ditampilkan
            return null;
        }

        // Mengembalikan langsung jika sudah berbentuk URL penuh (misalnya dari Supabase Storage)
        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            // Memakai URL publik eksternal secara langsung
            return $this->gambar;
        }

        // Mengubah path lokal (aset images/ atau fallback media/) menjadi URL aplikasi lengkap
        return asset($this->gambar);
    }
}
