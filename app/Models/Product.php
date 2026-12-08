<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;
// Mengimpor tipe relasi BelongsTo untuk menghubungkan produk dengan UMKM pemiliknya
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// Mengimpor tipe relasi HasMany untuk menghubungkan produk dengan daftar rating warga
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model untuk item produk UMKM Wanita yang tampil di katalog publik
class Product extends Model
{
    // Menentukan kolom yang boleh diisi massal saat pengelolaan produk
    protected $fillable = [
        // ID UMKM pemilik produk
        'umkm_id',
        // Nama produk yang tampil di katalog dan pesan WhatsApp
        'nama',
        // Harga satuan produk dalam rupiah bulat
        'harga',
        // Deskripsi produk untuk pembeli
        'deskripsi',
        // Path foto produk di Supabase Storage
        'foto_path',
    ];

    // Mendefinisikan relasi bahwa setiap produk dimiliki oleh satu UMKM
    public function umkm(): BelongsTo
    {
        // Mengembalikan relasi belongsTo menuju model Umkm
        return $this->belongsTo(Umkm::class);
    }

    // Mendefinisikan relasi bahwa satu produk dapat menerima banyak rating warga
    public function ratings(): HasMany
    {
        // Mengembalikan relasi hasMany menuju model Rating berdasarkan product_id
        return $this->hasMany(Rating::class);
    }

    // Mengembalikan URL foto produk yang siap ditampilkan pada elemen <img>
    public function imageUrl(): ?string
    {
        // Mengembalikan null jika produk belum memiliki foto
        if (! is_string($this->foto_path) || $this->foto_path === '') {
            // Tidak ada gambar yang ditampilkan
            return null;
        }

        // Mengembalikan langsung jika sudah berbentuk URL penuh
        if (str_starts_with($this->foto_path, 'http://') || str_starts_with($this->foto_path, 'https://')) {
            // Memakai URL publik eksternal secara langsung
            return $this->foto_path;
        }

        // Mengubah path lokal menjadi URL aplikasi lengkap
        return asset($this->foto_path);
    }
}
