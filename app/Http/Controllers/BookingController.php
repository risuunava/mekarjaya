<?php

// Mendefinisikan namespace controller aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor model Booking untuk menyimpan pengajuan sewa dan memeriksa jadwal bentrok
use App\Models\Booking;
// Mengimpor model Venue untuk menampilkan pilihan Lapangan dan Aula
use App\Models\Venue;
// Mengimpor layanan SupabaseStorageService untuk mengunggah foto KTP ke bucket privat
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah pengajuan dikirim
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca dan memvalidasi input form booking
use Illuminate\Http\Request;
// Mengimpor facade RateLimiter untuk membatasi jumlah kiriman guna mencegah spam
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor tipe View untuk menampilkan formulir booking warga
use Illuminate\View\View;
// Mengimpor pengecualian Throwable guna menangani kegagalan unggahan KTP secara aman
use Throwable;

// Controller publik untuk menerima pengajuan booking lapangan dan aula tanpa login warga
class BookingController extends Controller
{
    // Menampilkan formulir booking beserta daftar jadwal dan status booking agar warga terhindar dari bentrok
    public function create(): View
    {
        // Mengambil daftar tempat resmi desa (Lapangan dan Aula) dari tabel venues
        $venues = Venue::orderBy('id')->get();

        // Mengambil daftar booking mendatang beserta statusnya sebagai panduan warga memilih waktu
        $publicBookings = Booking::with('venue')
            // Hanya menampilkan jadwal yang belum berakhir
            ->where('selesai', '>=', now())
            // Mengurutkan dari jadwal terdekat
            ->orderBy('mulai')
            // Membatasi 15 jadwal terdekat agar halaman tetap ringkas
            ->take(15)
            // Mengeksekusi kueri ke database
            ->get();

        // Merender halaman formulir booking warga
        return view('bookings.create', compact('venues', 'publicBookings'));
    }

    // Memvalidasi, mengecek bentrok jadwal, mengunggah KTP privat, dan menyimpan pengajuan booking
    public function store(Request $request, SupabaseStorageService $storage): RedirectResponse
    {
        // Membentuk kunci pembatas laju pengiriman per alamat IP pengunjung
        $throttleKey = 'booking-submit:' . $request->ip();

        // Menolak sementara jika satu IP mengirim lebih dari lima pengajuan dalam sepuluh menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            // Menghitung sisa detik jeda sebelum warga dapat mengirim pengajuan lagi
            $seconds = RateLimiter::availableIn($throttleKey);

            // Mengembalikan ke form booking dengan pesan batas spam yang jelas
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['nama' => "Terlalu banyak pengajuan dikirim dari perangkat ini. Silakan coba lagi dalam {$seconds} detik."]);
        }

        // Memvalidasi seluruh kolom formulir booking dan foto KTP sesuai ketentuan keamanan PRD
        $validated = $request->validate(
            [
                // Tempat fasilitas wajib dipilih dan harus ada di tabel venues
                'venue_id' => ['required', 'integer', 'exists:venues,id'],
                // Nama lengkap pemohon wajib diisi
                'nama' => ['required', 'string', 'min:3', 'max:100'],
                // Alamat pemohon wajib diisi
                'alamat' => ['required', 'string', 'min:5', 'max:255'],
                // Nomor WhatsApp aktif wajib berupa angka/tanda telepon yang wajar
                'wa' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
                // Waktu mulai wajib berupa tanggal sah dan berada di masa depan
                'mulai' => ['required', 'date', 'after:now'],
                // Waktu selesai wajib berupa tanggal sah dan lebih akhir dari waktu mulai
                'selesai' => ['required', 'date', 'after:mulai'],
                // Keperluan acara peminjaman wajib diisi jelas
                'keperluan' => ['required', 'string', 'min:5', 'max:1000'],
                // Foto KTP wajib berformat JPG atau PNG dan maksimal 2 MB (2048 KB)
                'ktp' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                // Checkbox persetujuan penggunaan data wajib dicentang oleh pemohon
                'persetujuan' => ['accepted'],
            ],
            [
                // Pesan kesalahan tempat belum dipilih
                'venue_id.required' => 'Tempat fasilitas wajib dipilih.',
                // Pesan kesalahan tempat tidak ditemukan
                'venue_id.exists' => 'Tempat fasilitas yang dipilih tidak valid.',
                // Pesan kesalahan nama pemohon
                'nama.required' => 'Nama lengkap wajib diisi.',
                // Pesan jika nama terlalu pendek
                'nama.min' => 'Nama lengkap minimal 3 karakter.',
                // Pesan kesalahan alamat
                'alamat.required' => 'Alamat lengkap wajib diisi.',
                // Pesan jika alamat terlalu singkat
                'alamat.min' => 'Alamat minimal 5 karakter.',
                // Pesan kesalahan nomor WhatsApp kosong
                'wa.required' => 'Nomor WhatsApp wajib diisi.',
                // Pesan kesalahan format nomor WhatsApp
                'wa.regex' => 'Format nomor WhatsApp tidak valid (gunakan 9 s.d. 20 digit angka).',
                // Pesan kesalahan waktu mulai kosong
                'mulai.required' => 'Waktu mulai wajib diisi.',
                // Pesan jika waktu mulai sudah lewat
                'mulai.after' => 'Waktu mulai harus lebih akhir dari waktu saat ini.',
                // Pesan kesalahan waktu selesai kosong
                'selesai.required' => 'Waktu selesai wajib diisi.',
                // Pesan jika waktu selesai mendahului waktu mulai
                'selesai.after' => 'Waktu selesai harus lebih akhir dari waktu mulai.',
                // Pesan kesalahan keperluan acara kosong
                'keperluan.required' => 'Keperluan acara wajib diisi.',
                // Pesan jika keperluan terlalu singkat
                'keperluan.min' => 'Keperluan acara minimal 5 karakter.',
                // Pesan kesalahan foto KTP belum dipilih
                'ktp.required' => 'Foto KTP wajib diunggah untuk verifikasi booking.',
                // Pesan kesalahan berkas bukan gambar
                'ktp.image' => 'Berkas KTP harus berupa gambar.',
                // Pesan kesalahan format selain JPG/PNG
                'ktp.mimes' => 'Foto KTP hanya boleh berformat JPG atau PNG.',
                // Pesan kesalahan ukuran berkas melebihi 2 MB
                'ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
                // Pesan jika checkbox persetujuan data belum dicentang
                'persetujuan.accepted' => 'Anda wajib menyetujui pernyataan penggunaan data sebelum mengirim booking.',
            ]
        );

        // Memeriksa apakah rentang waktu yang diajukan bentrok dengan booking lain yang sudah disetujui
        $hasConflict = Booking::overlapping((int) $validated['venue_id'], $validated['mulai'], $validated['selesai'])
            // Hanya memeriksa jadwal yang sudah berstatus disetujui
            ->where('status', 'disetujui')
            // Mengecek keberadaan baris bentrok di database
            ->exists();

        // Menolak pengajuan lebih awal jika jadwal sudah terisi oleh booking yang disetujui
        if ($hasConflict) {
            // Mengembalikan ke form dengan pesan jadwal bentrok sebelum mengunggah KTP
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['mulai' => 'Jadwal yang dipilih bentrok dengan booking yang sudah disetujui pada tempat tersebut. Silakan pilih waktu lain.']);
        }

        // Mengunggah foto KTP terkompresi ke bucket privat sebelum menyimpan data booking
        try {
            // Menyimpan foto KTP di ruang privat dan hanya menerima path referensinya
            $ktpPath = $storage->uploadPrivateKtp($request->file('ktp'), 'bookings');
        } catch (Throwable $exception) {
            // Mengembalikan ke form apabila penyimpanan KTP gagal
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['ktp' => 'Gagal menyimpan foto KTP ke penyimpanan privat. Silakan coba lagi.']);
        }

        // Menyimpan pengajuan booking warga ke tabel bookings dengan status awal menunggu
        $booking = Booking::create([
            // ID fasilitas yang dipesan
            'venue_id' => $validated['venue_id'],
            // Nama pemohon booking
            'nama' => $validated['nama'],
            // Alamat domisili pemohon
            'alamat' => $validated['alamat'],
            // Nomor WhatsApp aktif pemohon
            'wa' => $validated['wa'],
            // Path tertutup foto KTP di bucket privat
            'ktp_path' => $ktpPath,
            // Waktu mulai pemakaian fasilitas
            'mulai' => $validated['mulai'],
            // Waktu selesai pemakaian fasilitas
            'selesai' => $validated['selesai'],
            // Uraian keperluan acara
            'keperluan' => $validated['keperluan'],
            // Status awal setiap pengajuan baru adalah menunggu persetujuan admin
            'status' => 'menunggu',
        ]);

        // Mencatat pengiriman yang berhasil ke pembatas laju selama 10 menit (600 detik)
        RateLimiter::hit($throttleKey, 600);

        // Mengarahkan kembali ke halaman booking dengan pesan konfirmasi nomor pengajuan
        return redirect()
            ->route('bookings.create')
            ->with('status', "Pengajuan booking Anda berhasil dikirim dengan nomor referensi #{$booking->id} dan sedang menunggu persetujuan admin desa.");
    }
}
