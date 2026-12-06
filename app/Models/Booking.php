<?php

// Mendefinisikan namespace model aplikasi Laravel
namespace App\Models;

// Mengimpor kelas dasar Eloquent Model
use Illuminate\Database\Eloquent\Model;
// Mengimpor tipe relasi BelongsTo untuk menghubungkan booking dengan fasilitasnya
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model untuk pengajuan booking lapangan dan aula oleh warga
class Booking extends Model
{
    // Menentukan kolom yang boleh diisi massal saat pengajuan booking dan persetujuan admin
    protected $fillable = [
        // ID tempat fasilitas desa yang dipilih
        'venue_id',
        // Nama lengkap pemohon booking
        'nama',
        // Alamat pemohon di Desa Mekarjaya
        'alamat',
        // Nomor WhatsApp aktif pemohon
        'wa',
        // Path foto KTP pemohon di bucket private Supabase Storage
        'ktp_path',
        // Waktu mulai pemakaian fasilitas
        'mulai',
        // Waktu selesai pemakaian fasilitas
        'selesai',
        // Uraian keperluan acara peminjaman
        'keperluan',
        // Status persetujuan admin (menunggu, disetujui, ditolak)
        'status',
        // Waktu penghapusan foto KTP setelah pengajuan selesai diproses
        'ktp_deleted_at',
    ];

    // Mengonversi kolom waktu mulai, selesai, dan penghapusan KTP menjadi objek Carbon
    protected function casts(): array
    {
        // Mengembalikan daftar tipe kolom waktu agar perbandingan jadwal bentrok akurat
        return [
            // Mengonversi waktu mulai booking menjadi objek DateTime
            'mulai' => 'datetime',
            // Mengonversi waktu selesai booking menjadi objek DateTime
            'selesai' => 'datetime',
            // Mengonversi timestamp penghapusan KTP menjadi objek DateTime
            'ktp_deleted_at' => 'datetime',
        ];
    }

    // Mendefinisikan relasi bahwa setiap booking merujuk pada satu fasilitas Venue
    public function venue(): BelongsTo
    {
        // Mengembalikan relasi belongsTo menuju model Venue
        return $this->belongsTo(Venue::class);
    }
}
