<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom tabel fasilitas umum desa
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk membuat atau menghapus tabel
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel tempat fasilitas (lapangan dan aula)
return new class extends Migration
{
    // Membuat tabel venues untuk menyimpan daftar fasilitas yang bisa di-booking warga
    public function up(): void
    {
        // Mendefinisikan kolom tabel venues sesuai rancangan PRD
        Schema::create('venues', function (Blueprint $table) {
            // Kunci utama auto-increment untuk referensi foreign key di tabel bookings
            $table->id();
            // Slug unik fasilitas (misalnya lapangan atau aula) agar seeder tidak membuat data ganda
            $table->string('slug')->unique();
            // Nama fasilitas yang tampil di formulir warga dan panel admin
            $table->string('nama');
            // Keterangan kapasitas dan kegunaan tempat agar warga tahu sebelum memesan
            $table->text('deskripsi')->nullable();
            // Mencatat waktu pembuatan dan pembaruan data tempat
            $table->timestamps();
        });
    }

    // Menghapus tabel venues jika migrasi dibatalkan
    public function down(): void
    {
        // Menghapus tabel venues secara aman apabila ada
        Schema::dropIfExists('venues');
    }
};
