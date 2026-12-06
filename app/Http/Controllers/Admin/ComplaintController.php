<?php

// Mendefinisikan namespace controller khusus panel admin
namespace App\Http\Controllers\Admin;

// Mengimpor kelas dasar Controller Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Complaint untuk membaca, mencari, dan memperbarui status aduan warga
use App\Models\Complaint;
// Mengimpor layanan SupabaseStorageService untuk membuat signed URL foto KTP berdurasi singkat
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah aksi admin
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca parameter pencarian, filter, dan input status
use Illuminate\Http\Request;
// Mengimpor facade Storage untuk menyajikan KTP lokal yang sudah bertanda tangan
use Illuminate\Support\Facades\Storage;
// Mengimpor tipe View untuk menampilkan halaman daftar pengaduan admin
use Illuminate\View\View;
// Mengimpor StreamedResponse untuk mengirimkan gambar KTP privat secara aman
use Symfony\Component\HttpFoundation\StreamedResponse;
// Mengimpor pengecualian Throwable guna menangani kegagalan pembuatan signed URL
use Throwable;

// Controller admin untuk melihat daftar pengaduan warga, membuka KTP via signed URL, dan mengubah status
class ComplaintController extends Controller
{
    // Menampilkan daftar pengaduan warga dari database dengan pencarian, filter status, dan paginasi
    public function index(Request $request): View
    {
        // Mengambil kata kunci pencarian dari query string secara aman
        $search = trim((string) $request->query('q', ''));
        // Mengambil pilihan filter status dari query string
        $statusFilter = (string) $request->query('status', '');

        // Memulai kueri pengaduan dari yang paling baru masuk
        $query = Complaint::query()->latest();

        // Menerapkan penyaringan kata kunci pada nama, alamat, nomor WA, atau isi aduan bila diisi
        if ($search !== '') {
            // Mengubah kata kunci ke huruf kecil agar pencarian konsisten di PostgreSQL dan SQLite
            $likeTerm = '%' . mb_strtolower($search) . '%';
            // Mengelompokkan kondisi OR agar tidak mengganggu filter status lain
            $query->where(function ($builder) use ($likeTerm) {
                // Mencari kecocokan pada kolom nama pelapor
                $builder->whereRaw('LOWER(nama) LIKE ?', [$likeTerm])
                    // Atau kecocokan pada kolom alamat pelapor
                    ->orWhereRaw('LOWER(alamat) LIKE ?', [$likeTerm])
                    // Atau kecocokan pada kolom nomor WhatsApp
                    ->orWhereRaw('LOWER(wa) LIKE ?', [$likeTerm])
                    // Atau kecocokan pada kolom isi pengaduan
                    ->orWhereRaw('LOWER(isi) LIKE ?', [$likeTerm]);
            });
        }

        // Menerapkan filter status apabila bernilai salah satu dari tiga status sah PRD
        if (in_array($statusFilter, ['baru', 'diproses', 'selesai'], true)) {
            // Menyaring baris berdasarkan status yang dipilih admin
            $query->where('status', $statusFilter);
        } else {
            // Menjaga nilai filter tampilan tetap kosong bila parameter query tidak dikenali
            $statusFilter = '';
        }

        // Mengambil data dengan paginasi 10 baris per halaman sambil mempertahankan parameter filter
        $reports = $query->paginate(10)->withQueryString();

        // Menghitung ringkasan jumlah aduan per status langsung dari database
        $reportSummary = [
            // Jumlah aduan berstatus baru
            'baru' => Complaint::where('status', 'baru')->count(),
            // Jumlah aduan berstatus diproses
            'diproses' => Complaint::where('status', 'diproses')->count(),
            // Jumlah aduan berstatus selesai
            'selesai' => Complaint::where('status', 'selesai')->count(),
        ];

        // Mengirim daftar aduan, ringkasan, dan nilai filter aktif ke view admin.reports
        return view('admin.reports', compact('reports', 'reportSummary', 'search', 'statusFilter'));
    }

    // Memperbarui status penanganan satu pengaduan warga (baru, diproses, selesai)
    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        // Memvalidasi bahwa status baru hanya boleh salah satu nilai baku PRD
        $validated = $request->validate(
            [
                // Status wajib diisi dengan pilihan baru, diproses, atau selesai
                'status' => ['required', 'in:baru,diproses,selesai'],
            ],
            [
                // Pesan kesalahan apabila nilai status tidak sah
                'status.in' => 'Status pengaduan hanya boleh baru, diproses, atau selesai.',
            ]
        );

        // Menyimpan status terbaru ke baris pengaduan di database
        $complaint->update([
            // Status penanganan pengaduan yang dipilih admin
            'status' => $validated['status'],
        ]);

        // Mengarahkan kembali ke halaman daftar pengaduan dengan notifikasi sukses
        return back()->with('status', "Status pengaduan #{$complaint->id} ({$complaint->nama}) diubah menjadi \"{$validated['status']}\".");
    }

    // Menghasilkan signed URL berdurasi singkat (5 menit) untuk membuka foto KTP pengaduan oleh admin
    public function showKtp(Complaint $complaint, SupabaseStorageService $storage): RedirectResponse
    {
        // Mencoba membuat tautan aman sementara untuk foto KTP pelapor
        try {
            // Meminta signed URL berdurasi 300 detik (5 menit) dari layanan storage
            $signedUrl = $storage->createPrivateKtpSignedUrl($complaint->ktp_path, 300);
        } catch (Throwable $exception) {
            // Mengembalikan ke halaman daftar dengan pesan kesalahan aman
            return back()->withErrors(['ktp' => 'Gagal membuka foto KTP: ' . $exception->getMessage()]);
        }

        // Memberi tahu admin bila berkas KTP sudah dihapus atau tidak ditemukan
        if (! $signedUrl) {
            // Mengembalikan admin ke daftar dengan keterangan berkas tidak tersedia
            return back()->withErrors(['ktp' => 'Foto KTP untuk pengaduan ini sudah tidak tersedia.']);
        }

        // Mengalihkan admin ke signed URL sementara berdurasi 5 menit
        return redirect()->away($signedUrl);
    }

    // Menyajikan berkas KTP lokal yang sudah lolos middleware auth dan signed route
    public function serveLocalKtp(Request $request, string $path): StreamedResponse
    {
        // Membersihkan garis miring awal pada parameter path
        $cleanPath = ltrim($path, '/');

        // Menolak path ilegal di luar folder ktp/ atau yang mencoba melompat direktori
        if (str_contains($cleanPath, '..') || ! str_starts_with($cleanPath, 'ktp/')) {
            // Menghentikan dengan 404 demi keamanan berkas privat
            abort(404);
        }

        // Memastikan berkas KTP benar-benar ada di disk privat local
        if (! Storage::disk('local')->exists($cleanPath)) {
            // Mengembalikan 404 apabila berkas sudah dihapus
            abort(404);
        }

        // Mengirim gambar KTP ke admin dengan header anti-cache agar tidak tersimpan di cache perantara
        return Storage::disk('local')->response($cleanPath, null, [
            // Melarang penyimpanan cache publik maupun browser pada gambar dokumen KTP
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
