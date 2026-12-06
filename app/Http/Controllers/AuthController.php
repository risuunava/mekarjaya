<?php

// Mendefinisikan namespace controller agar autoload PSR-4 Laravel mengenali kelas ini
namespace App\Http\Controllers;

// Mengimpor facade Auth untuk memproses autentikasi sesi admin bawaan Laravel
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca dan memvalidasi input form login
use Illuminate\Http\Request;
// Mengimpor facade RateLimiter untuk membatasi percobaan login berulang
use Illuminate\Support\Facades\Auth;
// Mengimpor facade RateLimiter guna mencegah serangan tebak password
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor helper Str untuk menormalisasi email menjadi kunci pembatas laju
use Illuminate\Support\Str;
// Mengimpor tipe View untuk menampilkan halaman form login admin
use Illuminate\View\View;

// Controller untuk menangani proses masuk (login) dan keluar (logout) admin desa
class AuthController extends Controller
{
    // Menampilkan halaman login khusus admin desa
    public function showLogin(): View
    {
        // Merender tampilan form login admin tanpa radius sudut
        return view('auth.login');
    }

    // Memvalidasi kredensial dan memproses login admin menggunakan hashing bawaan Laravel
    public function login(Request $request): RedirectResponse
    {
        // Memvalidasi format email dan keberadaan password dengan pesan Bahasa Indonesia
        $credentials = $request->validate(
            [
                // Email wajib diisi dan harus berbentuk alamat email yang valid
                'email' => ['required', 'string', 'email'],
                // Password wajib diisi sebelum dicocokkan dengan hash di database
                'password' => ['required', 'string'],
            ],
            [
                // Pesan jika kolom email dikosongkan
                'email.required' => 'Email admin wajib diisi.',
                // Pesan jika format email tidak sah
                'email.email' => 'Format email tidak valid.',
                // Pesan jika kolom password dikosongkan
                'password.required' => 'Password wajib diisi.',
            ]
        );

        // Membentuk kunci unik pembatas laju berdasarkan email dan alamat IP pengunjung
        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        // Menolak sementara jika terjadi lima kali kegagalan login berturut-turut dalam satu menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            // Menghitung sisa detik tunggu hingga percobaan berikutnya diizinkan
            $seconds = RateLimiter::availableIn($throttleKey);

            // Mengembalikan ke form login sambil menampilkan peringatan jeda waktu
            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."])
                ->onlyInput('email');
        }

        // Mencoba autentikasi ke tabel users dengan pencocokan hash bcrypt bawaan Laravel
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Mencatat satu kegagalan login pada kunci pembatas laju selama 60 detik
            RateLimiter::hit($throttleKey, 60);

            // Mengembalikan ke form login dengan pesan error umum tanpa membocorkan kolom mana yang salah
            return back()
                ->withErrors(['email' => 'Email atau password admin tidak sesuai.'])
                ->onlyInput('email');
        }

        // Menghapus catatan kegagalan login setelah admin berhasil masuk
        RateLimiter::clear($throttleKey);
        // Memperbarui ID sesi untuk mencegah serangan pembajakan sesi (session fixation)
        $request->session()->regenerate();

        // Mengarahkan admin ke tujuan awal yang diminta atau ke dashboard utama admin
        return redirect()->intended(route('admin.dashboard'));
    }

    // Mengeluarkan admin dari sesi aktif dan membersihkan token CSRF secara aman
    public function logout(Request $request): RedirectResponse
    {
        // Menghapus status autentikasi pengguna saat ini
        Auth::logout();
        // Menghapus seluruh data sesi lama di server/database
        $request->session()->invalidate();
        // Membuat ulang token CSRF baru untuk sesi tamu berikutnya
        $request->session()->regenerateToken();

        // Mengarahkan kembali ke halaman login dengan pesan konfirmasi berhasil keluar
        return redirect()
            ->route('login')
            ->with('status', 'Anda berhasil keluar dari panel admin.');
    }
}
