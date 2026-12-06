<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;
// Mengimpor tipe relasi HasMany untuk menghubungkan tempat dengan daftar booking
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model master fasilitas umum desa (Lapangan dan Aula) yang tersedia untuk booking warga
class Venue extends Model
{
    // Menentukan kolom yang boleh diisi melalui seeder atau panel admin
    protected $fillable = [
        // Slug unik tempat (lapangan atau aula)
        'slug',
        // Nama fasilitas yang ditampilkan kepada warga
        'nama',
        // Deskripsi kapasitas dan keterangan fasilitas
        'deskripsi',
    ];

    // Mendefinisikan relasi satu tempat memiliki banyak pengajuan booking
    public function bookings(): HasMany
    {
        // Mengembalikan relasi hasMany menuju model Booking berdasarkan venue_id
        return $this->hasMany(Booking::class);
    }
}
