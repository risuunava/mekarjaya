<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom tabel rating dan komentar produk
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk membuat atau menghapus tabel
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel rating produk UMKM
return new class extends Migration
{
    // Membuat tabel ratings untuk menyimpan penilaian warga skala 1 sampai 5
    public function up(): void
    {
        // Mendefinisikan struktur kolom tabel ratings sesuai PRD
        Schema::create('ratings', function (Blueprint $table) {
            // Kunci utama auto-increment untuk setiap ulasan warga
            $table->id();
            // Relasi ke produk yang diberi nilai; ulasan ikut terhapus jika produk dihapus
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            // Nilai bintang dari angka 1 sampai 5 menggunakan integer kecil positif
            $table->unsignedTinyInteger('nilai');
            // Komentar singkat pembeli atau warga mengenai produk (opsional)
            $table->text('komentar')->nullable();
            // Mencatat waktu pengiriman rating untuk pemantauan spam oleh admin
            $table->timestamps();
        });
    }

    // Menghapus tabel ratings jika migrasi dibatalkan
    public function down(): void
    {
        // Menghapus tabel ratings secara aman apabila ada
        Schema::dropIfExists('ratings');
    }
};
