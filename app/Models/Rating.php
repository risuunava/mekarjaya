<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;
// Mengimpor tipe relasi BelongsTo untuk menghubungkan rating dengan produk yang dinilai
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model untuk menyimpan penilaian bintang 1 sampai 5 dan komentar warga pada produk UMKM
class Rating extends Model
{
    // Menentukan kolom yang boleh diisi massal dari form rating publik
    protected $fillable = [
        // ID produk UMKM yang diberi nilai
        'product_id',
        // Skor rating angka 1 sampai 5
        'nilai',
        // Komentar ulasan warga (opsional)
        'komentar',
    ];

    // Mendefinisikan relasi bahwa setiap rating tertuju pada satu produk UMKM
    public function product(): BelongsTo
    {
        // Mengembalikan relasi belongsTo menuju model Product
        return $this->belongsTo(Product::class);
    }
}
