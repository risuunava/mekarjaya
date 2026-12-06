<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;

// Model untuk data pengaduan masyarakat yang dikirim warga tanpa login
class Complaint extends Model
{
    // Menentukan kolom yang boleh diisi massal dari form pengaduan dan pembaruan status
    protected $fillable = [
        // Nama lengkap warga pelapor
        'nama',
        // Alamat tempat tinggal pelapor
        'alamat',
        // Nomor WhatsApp pelapor untuk tindak lanjut
        'wa',
        // Path file foto KTP di bucket private Supabase Storage
        'ktp_path',
        // Isi aduan atau laporan masyarakat
        'isi',
        // Status penanganan pengaduan (baru, diproses, selesai)
        'status',
        // Waktu penghapusan foto KTP setelah aduan selesai ditangani
        'ktp_deleted_at',
    ];

    // Mengonversi kolom timestamp penghapusan KTP menjadi objek tanggal Carbon
    protected function casts(): array
    {
        // Mengembalikan aturan konversi tipe kolom model Complaint
        return [
            // Memastikan tanggal penghapusan KTP mudah diformat atau dihitung selisih harinya
            'ktp_deleted_at' => 'datetime',
        ];
    }
}
