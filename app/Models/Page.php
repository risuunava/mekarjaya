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
        // Path gambar pendukung halaman
        'gambar',
    ];
}
