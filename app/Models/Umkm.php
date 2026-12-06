<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;
// Mengimpor tipe relasi HasMany untuk menghubungkan UMKM dengan produk-produknya
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model untuk data pelaku UMKM Wanita Desa Mekarjaya
class Umkm extends Model
{
    // Menentukan kolom yang boleh diisi massal saat pendaftaran warga dan verifikasi admin
    protected $fillable = [
        // Nama pemilik usaha perempuan warga desa
        'pemilik',
        // Alamat tempat usaha
        'alamat',
        // Nomor WhatsApp penjual untuk tombol pemesanan wa.me
        'wa',
        // Path foto KTP pendaftar di bucket private Supabase Storage
        'ktp_path',
        // Nama usaha UMKM yang tampil di katalog publik setelah disetujui
        'nama_usaha',
        // Status persetujuan admin (menunggu, disetujui, ditolak)
        'status',
        // Waktu penghapusan foto KTP setelah verifikasi selesai
        'ktp_deleted_at',
    ];

    // Mengonversi kolom timestamp penghapusan KTP menjadi objek tanggal Carbon
    protected function casts(): array
    {
        // Mengembalikan aturan konversi kolom tanggal pada model Umkm
        return [
            // Mengubah timestamp penghapusan KTP menjadi objek DateTime
            'ktp_deleted_at' => 'datetime',
        ];
    }

    // Mendefinisikan relasi satu UMKM dapat memiliki banyak produk di katalog
    public function products(): HasMany
    {
        // Mengembalikan relasi hasMany menuju model Product berdasarkan umkm_id
        return $this->hasMany(Product::class);
    }
}
