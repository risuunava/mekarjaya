<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom tabel pendaftaran UMKM Wanita
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk membuat atau menghapus tabel
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel pelaku UMKM Wanita Desa Mekarjaya
return new class extends Migration
{
    // Membuat tabel umkms sesuai struktur kolom pada PRD
    public function up(): void
    {
        // Mendefinisikan struktur kolom tabel umkms untuk pendaftaran tanpa login
        Schema::create('umkms', function (Blueprint $table) {
            // Kunci utama auto-increment untuk setiap pendaftaran UMKM
            $table->id();
            // Nama pemilik usaha perempuan warga Desa Mekarjaya
            $table->string('pemilik');
            // Alamat tempat usaha warga
            $table->string('alamat');
            // Nomor WhatsApp penjual yang dipakai untuk tombol pesan katalog (wa.me)
            $table->string('wa');
            // Path foto KTP pendaftar di bucket private Supabase Storage
            $table->string('ktp_path');
            // Nama brand atau usaha UMKM yang akan tampil di katalog publik
            $table->string('nama_usaha');
            // Status verifikasi admin (menunggu, disetujui, ditolak); hanya yang disetujui tampil ke publik
            $table->string('status')->default('menunggu')->index();
            // Waktu penghapusan foto KTP setelah verifikasi selesai
            $table->timestamp('ktp_deleted_at')->nullable();
            // Mencatat waktu pendaftaran dan pembaruan status UMKM
            $table->timestamps();
        });
    }

    // Menghapus tabel umkms jika migrasi dibatalkan
    public function down(): void
    {
        // Menghapus tabel umkms secara aman apabila ada
        Schema::dropIfExists('umkms');
    }
};
