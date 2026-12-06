<?php

// Mendefinisikan namespace model agar autoload PSR-4 Laravel mengenali kelas ini
namespace App\Models;

// Mengimpor factory model bawaan Laravel untuk pengujian dan seeder
use Database\Factories\UserFactory;
// Mengimpor atribut Fillable untuk membatasi kolom yang boleh diisi massal
use Illuminate\Database\Eloquent\Attributes\Fillable;
// Mengimpor atribut Hidden untuk menyembunyikan data rahasia saat serialisasi
use Illuminate\Database\Eloquent\Attributes\Hidden;
// Mengimpor trait HasFactory agar model mendukung pembuatan data dummy saat tes
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor kelas Authenticatable agar model User dipakai oleh sistem login Laravel
use Illuminate\Foundation\Auth\User as Authenticatable;
// Mengimpor trait Notifiable untuk dukungan notifikasi bawaan Laravel
use Illuminate\Notifications\Notifiable;

// Mengizinkan pengisian massal hanya untuk nama, email, dan password admin
#[Fillable(['name', 'email', 'password'])]
// Menyembunyikan password hash dan token ingat-saya dari output array atau JSON
#[Hidden(['password', 'remember_token'])]
// Model User khusus untuk akun admin desa yang dapat masuk ke panel pengelola
class User extends Authenticatable
{
    // Mengaktifkan factory pengujian dan fitur notifikasi bawaan Laravel
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Mendefinisikan konversi tipe data otomatis saat membaca atau menulis kolom
    protected function casts(): array
    {
        // Mengembalikan daftar tipe kolom tanggal verifikasi dan hash password otomatis
        return [
            // Mengubah timestamp verifikasi email menjadi objek Carbon
            'email_verified_at' => 'datetime',
            // Memastikan password otomatis di-hash aman dengan bcrypt saat disimpan
            'password' => 'hashed',
        ];
    }
}
