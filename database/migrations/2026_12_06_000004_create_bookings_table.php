<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom dan indeks tabel pemesanan tempat
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk membuat atau menghapus tabel
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel booking lapangan dan aula
return new class extends Migration
{
    // Membuat tabel bookings yang terhubung dengan tabel venues
    public function up(): void
    {
        // Mendefinisikan struktur tabel bookings sesuai PRD
        Schema::create('bookings', function (Blueprint $table) {
            // Kunci utama auto-increment untuk setiap pengajuan booking
            $table->id();
            // Relasi ke fasilitas yang dipesan; ikut terhapus jika master tempat dihapus
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            // Nama lengkap warga atau perwakilan panitia pemohon
            $table->string('nama');
            // Alamat pemohon di wilayah desa
            $table->string('alamat');
            // Nomor WhatsApp aktif pemohon untuk konfirmasi persetujuan
            $table->string('wa');
            // Path foto KTP pemohon di bucket private Supabase Storage
            $table->string('ktp_path');
            // Waktu mulai pemakaian fasilitas untuk pengecekan bentrok jadwal
            $table->dateTime('mulai');
            // Waktu selesai pemakaian fasilitas untuk memastikan rentang tidak tumpang tindih
            $table->dateTime('selesai');
            // Penjelasan keperluan acara peminjaman lapangan atau aula
            $table->text('keperluan');
            // Status pengajuan booking (menunggu, disetujui, ditolak)
            $table->string('status')->default('menunggu')->index();
            // Waktu penghapusan foto KTP setelah pengajuan selesai diproses
            $table->timestamp('ktp_deleted_at')->nullable();
            // Mencatat waktu pengajuan masuk dan perubahan keputusan admin
            $table->timestamps();
            // Indeks gabungan untuk mempercepat query pemeriksaan bentrok jadwal per tempat
            $table->index(['venue_id', 'status', 'mulai', 'selesai']);
        });
    }

    // Menghapus tabel bookings jika migrasi dibatalkan
    public function down(): void
    {
        // Menghapus tabel bookings secara aman apabila ada
        Schema::dropIfExists('bookings');
    }
};
