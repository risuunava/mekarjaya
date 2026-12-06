<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom dan indeks tabel PostgreSQL/SQLite
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk membuat atau menghapus tabel di database
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel halaman konten desa, PKK, dan Posyandu
return new class extends Migration
{
    // Membuat tabel pages guna menyimpan konten informasi yang bisa diubah admin
    public function up(): void
    {
        // Mendefinisikan struktur kolom tabel pages sesuai tabel data PRD
        Schema::create('pages', function (Blueprint $table) {
            // Kunci utama auto-increment untuk identifikasi baris halaman
            $table->id();
            // Penanda unik halaman seperti desa, pkk, atau posyandu untuk routing dan pencarian cepat
            $table->string('slug')->unique();
            // Judul halaman yang tampil di bagian atas halaman publik dan form admin
            $table->string('judul');
            // Konten utama halaman informasi desa, PKK, atau jadwal Posyandu
            $table->text('isi');
            // Path gambar unggahan admin di Supabase Storage (opsional jika belum diunggah)
            $table->string('gambar')->nullable();
            // Mencatat waktu pembuatan dan pembaruan konten oleh admin
            $table->timestamps();
        });
    }

    // Menghapus tabel pages jika migrasi dibatalkan (rollback)
    public function down(): void
    {
        // Menghapus tabel pages secara aman apabila tabel ada
        Schema::dropIfExists('pages');
    }
};
