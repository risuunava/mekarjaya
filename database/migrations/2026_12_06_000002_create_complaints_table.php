<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom dan indeks tabel pengaduan warga
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk menjalankan operasi pembuatan tabel
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel pengaduan masyarakat
return new class extends Migration
{
    // Membuat tabel complaints sesuai struktur kolom pada PRD
    public function up(): void
    {
        // Mendefinisikan struktur tabel complaints untuk laporan warga tanpa login
        Schema::create('complaints', function (Blueprint $table) {
            // Kunci utama auto-increment untuk setiap pengaduan yang masuk
            $table->id();
            // Nama lengkap warga pelapor
            $table->string('nama');
            // Alamat domisili pelapor di Desa Mekarjaya
            $table->string('alamat');
            // Nomor WhatsApp aktif pelapor untuk keperluan tindak lanjut perangkat desa
            $table->string('wa');
            // Path berkas foto KTP pelapor di bucket private Supabase Storage
            $table->string('ktp_path');
            // Uraian lengkap isi keluhan atau laporan masyarakat
            $table->text('isi');
            // Status penanganan pengaduan (baru, diproses, selesai) yang diindeks agar filter cepat
            $table->string('status')->default('baru')->index();
            // Waktu penghapusan berkas KTP setelah selesai diproses untuk menjaga privasi warga
            $table->timestamp('ktp_deleted_at')->nullable();
            // Mencatat waktu pengajuan dan perubahan status pengaduan
            $table->timestamps();
        });
    }

    // Menghapus tabel complaints jika migrasi dibatalkan
    public function down(): void
    {
        // Menghapus tabel complaints secara aman apabila tersedia
        Schema::dropIfExists('complaints');
    }
};
