<?php

// Mengimpor kelas dasar Migration Laravel
use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk menambah kolom nik ke tabel umkms
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk memodifikasi tabel database
use Illuminate\Support\Facades\Schema;

// Migrasi untuk menambahkan kolom NIK KTP sebagai kode akses pemilik UMKM mengelola produknya
return new class extends Migration
{
    // Menambahkan kolom nik unik 16 digit ke tabel umkms
    public function up(): void
    {
        // Mengubah struktur tabel umkms
        Schema::table('umkms', function (Blueprint $table) {
            // Kolom NIK 16 digit unik sebagai kode akses pemilik UMKM
            $table->string('nik', 16)->nullable()->unique()->after('pemilik');
        });
    }

    // Menghapus kolom nik saat rollback migrasi
    public function down(): void
    {
        // Mengembalikan struktur tabel umkms
        Schema::table('umkms', function (Blueprint $table) {
            // Menghapus indeks unik dan kolom nik
            $table->dropUnique(['nik']);
            $table->dropColumn('nik');
        });
    }
};
