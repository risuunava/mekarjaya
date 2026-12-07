<?php

// Mengimpor kelas dasar Migration untuk membuat tabel baru di database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk mendefinisikan kolom tabel content_items
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk menjalankan pembuatan tabel
use Illuminate\Support\Facades\Schema;

// Migrasi untuk membuat tabel content_items guna menyimpan berita/kegiatan per wilayah (Blok/RT-RW/Dusun)
return new class extends Migration
{
    // Menjalankan pembuatan tabel content_items
    public function up(): void
    {
        // Membuat tabel content_items di database
        Schema::create('content_items', function (Blueprint $table) {
            // Kolom ID utama auto-increment
            $table->id();
            // Penanda halaman induk (desa, pkk, posyandu) agar satu sistem mendukung semua halaman konten
            $table->string('page_slug', 30)->index();
            // Judul berita atau kegiatan
            $table->string('judul', 150);
            // Keterangan wilayah seperti Blok, RT/RW, atau Dusun
            $table->string('wilayah', 120);
            // Tanggal pelaksanaan kegiatan (opsional)
            $table->date('tanggal_kegiatan')->nullable();
            // Isi lengkap berita atau keterangan kegiatan
            $table->text('isi');
            // Path atau URL gambar pendukung (opsional)
            $table->string('gambar')->nullable();
            // Kolom waktu pembuatan dan pembaruan otomatis
            $table->timestamps();
        });
    }

    // Menghapus tabel content_items saat rollback migrasi
    public function down(): void
    {
        // Menghapus tabel jika ada
        Schema::dropIfExists('content_items');
    }
};
