<?php

// Mengimpor kelas dasar Migration untuk mendefinisikan perubahan skema database
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menyusun kolom tabel produk katalog UMKM
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk membuat atau menghapus tabel
use Illuminate\Support\Facades\Schema;

// Mengembalikan kelas migrasi anonim untuk membuat tabel produk UMKM
return new class extends Migration
{
    // Membuat tabel products yang berelasi dengan tabel umkms
    public function up(): void
    {
        // Mendefinisikan struktur kolom tabel products sesuai PRD
        Schema::create('products', function (Blueprint $table) {
            // Kunci utama auto-increment untuk setiap produk UMKM
            $table->id();
            // Relasi ke UMKM pemilik produk; produk ikut terhapus jika UMKM dihapus
            $table->foreignId('umkm_id')->constrained('umkms')->cascadeOnDelete();
            // Nama produk yang tampil di katalog dan disisipkan ke pesan WhatsApp
            $table->string('nama');
            // Harga satuan produk dalam rupiah bulat agar bebas galat pembulatan
            $table->unsignedBigInteger('harga')->default(0);
            // Deskripsi singkat bahan, ukuran, atau keunggulan produk
            $table->text('deskripsi')->nullable();
            // Path foto produk di bucket publik Supabase Storage
            $table->string('foto_path')->nullable();
            // Mencatat waktu penambahan dan pembaruan produk
            $table->timestamps();
        });
    }

    // Menghapus tabel products jika migrasi dibatalkan
    public function down(): void
    {
        // Menghapus tabel products secara aman apabila ada
        Schema::dropIfExists('products');
    }
};
