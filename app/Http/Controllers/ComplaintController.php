<?php

// Mendefinisikan namespace controller aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor model Complaint untuk menyimpan laporan pengaduan warga ke database
use App\Models\Complaint;
// Mengimpor layanan SupabaseStorageService untuk mengunggah foto KTP ke bucket privat
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah pengaduan dikirim
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca dan memvalidasi input form pengaduan
use Illuminate\Http\Request;
// Mengimpor facade RateLimiter untuk membatasi jumlah kiriman pengaduan guna mencegah spam
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor tipe View untuk menampilkan formulir pengaduan warga
use Illuminate\View\View;
// Mengimpor pengecualian Throwable guna menangani kegagalan unggahan KTP secara aman
use Throwable;

// Controller publik untuk menerima pengaduan masyarakat tanpa memerlukan login warga
class ComplaintController extends Controller
{
    // Menampilkan formulir pengaduan masyarakat serta hasil pencarian status laporan berdasarkan nomor referensi
    public function create(Request $request): View
    {
        // Membaca parameter kode referensi dari query string dan menghapus tanda # jika diketik warga
        $checkedCode = ltrim(trim((string) $request->query('kode', '')), '#');
        // Menyiapkan variabel hasil pencarian laporan bernilai null secara bawaan
        $checkedComplaint = null;

        // Mencari laporan di database jika warga memasukkan angka nomor referensi yang valid
        if ($checkedCode !== '' && ctype_digit($checkedCode)) {
            // Mengambil data laporan berdasarkan ID referensi
            $checkedComplaint = Complaint::find((int) $checkedCode);
        }

        // Merender halaman form pengaduan warga beserta hasil cek status jika ada
        return view('complaints.create', compact('checkedComplaint', 'checkedCode'));
    }

    // Memvalidasi, membatasi spam, mengunggah KTP ke bucket privat, dan menyimpan pengaduan
    public function store(Request $request, SupabaseStorageService $storage): RedirectResponse
    {
        // Membentuk kunci pembatas laju pengiriman per alamat IP pengunjung
        $throttleKey = 'complaint-submit:' . $request->ip();

        // Menolak sementara jika satu IP mengirim lebih dari lima pengaduan dalam sepuluh menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            // Menghitung sisa detik jeda sebelum warga dapat mengirim aduan lagi
            $seconds = RateLimiter::availableIn($throttleKey);

            // Mengembalikan ke form pengaduan dengan pesan batas spam yang jelas
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['nama' => "Terlalu banyak pengaduan dikirim dari perangkat ini. Silakan coba lagi dalam {$seconds} detik."]);
        }

        // Memvalidasi seluruh kolom formulir pengaduan dan foto KTP sesuai ketentuan keamanan PRD
        $validated = $request->validate(
            [
                // Nama lengkap pelapor wajib diisi
                'nama' => ['required', 'string', 'min:3', 'max:100'],
                // Alamat domisili pelapor wajib diisi
                'alamat' => ['required', 'string', 'min:5', 'max:255'],
                // Nomor WhatsApp aktif wajib berupa angka/tanda telepon yang wajar
                'wa' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
                // Foto KTP wajib berformat JPG atau PNG dan maksimal 2 MB (2048 KB)
                'ktp' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                // Uraian isi aduan wajib diisi cukup jelas
                'isi' => ['required', 'string', 'min:10', 'max:3000'],
                // Checkbox persetujuan penggunaan data wajib dicentang oleh pelapor
                'persetujuan' => ['accepted'],
            ],
            [
                // Pesan kesalahan nama pelapor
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
                // Pesan kesalahan foto KTP belum dipilih
                'ktp.required' => 'Foto KTP wajib diunggah untuk verifikasi pengaduan.',
                // Pesan kesalahan berkas bukan gambar
                'ktp.image' => 'Berkas KTP harus berupa gambar.',
                // Pesan kesalahan format selain JPG/PNG
                'ktp.mimes' => 'Foto KTP hanya boleh berformat JPG atau PNG.',
                // Pesan kesalahan ukuran berkas melebihi 2 MB
                'ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
                // Pesan kesalahan isi aduan kosong
                'isi.required' => 'Isi pengaduan wajib diisi.',
                // Pesan jika isi aduan terlalu singkat
                'isi.min' => 'Isi pengaduan minimal 10 karakter agar mudah ditindaklanjuti.',
                // Pesan jika checkbox persetujuan data belum dicentang
                'persetujuan.accepted' => 'Anda wajib menyetujui pernyataan penggunaan data sebelum mengirim pengaduan.',
            ]
        );

        // Mengunggah foto KTP ke bucket privat sebelum menyimpan baris pengaduan ke database
        try {
            // Menyimpan foto KTP di ruang privat dan hanya menerima path referensinya
            $ktpPath = $storage->uploadPrivateKtp($request->file('ktp'), 'complaints');
        } catch (Throwable $exception) {
            // Mengembalikan ke form apabila penyimpanan KTP gagal tanpa membocorkan detail sensitif
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['ktp' => 'Gagal menyimpan foto KTP ke penyimpanan privat. Silakan coba lagi.']);
        }

        // Menyimpan catatan pengaduan warga ke tabel complaints dengan status awal baru
        $complaint = Complaint::create([
            // Nama warga pelapor
            'nama' => $validated['nama'],
            // Alamat domisili pelapor
            'alamat' => $validated['alamat'],
            // Nomor WhatsApp pelapor
            'wa' => $validated['wa'],
            // Path tertutup foto KTP di bucket privat
            'ktp_path' => $ktpPath,
            // Isi lengkap aduan warga
            'isi' => $validated['isi'],
            // Status awal setiap aduan masuk adalah baru
            'status' => 'baru',
        ]);

        // Mencatat pengiriman yang berhasil ke pembatas laju selama 10 menit (600 detik)
        RateLimiter::hit($throttleKey, 600);

        // Mengarahkan kembali ke halaman pengaduan dengan pesan konfirmasi nomor aduan
        return redirect()
            ->route('complaints.create')
            ->with('status', "Pengaduan Anda berhasil dikirim dengan nomor referensi #{$complaint->id} dan akan segera ditinjau perangkat Desa Mekarjaya.");
    }
}
