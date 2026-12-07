<?php

// Mendefinisikan namespace controller khusus panel admin
namespace App\Http\Controllers\Admin;

// Mengimpor kelas dasar Controller Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Booking untuk membaca, menyaring, dan menyetujui atau menolak pengajuan
use App\Models\Booking;
// Mengimpor model Venue untuk daftar pilihan filter tempat fasilitas
use App\Models\Venue;
// Mengimpor layanan SupabaseStorageService untuk membuat signed URL foto KTP berdurasi singkat
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah aksi admin
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca parameter pencarian, filter, dan input keputusan
use Illuminate\Http\Request;
// Mengimpor tipe View untuk menampilkan halaman daftar booking admin
use Illuminate\View\View;
// Mengimpor pengecualian Throwable guna menangani kegagalan pembuatan signed URL
use Throwable;

// Controller admin untuk melihat daftar booking, memeriksa bentrok jadwal, membuka KTP, dan menyetujui/menolak
class BookingController extends Controller
{
    // Menampilkan daftar pengajuan booking dari database dengan pencarian, filter tempat & status, serta paginasi
    public function index(Request $request): View
    {
        // Mengambil kata kunci pencarian dari query string secara aman
        $search = trim((string) $request->query('q', ''));
        // Mengambil filter tempat (venue_id) dari query string
        $venueFilter = (string) $request->query('venue', '');
        // Mengambil filter status booking dari query string
        $statusFilter = (string) $request->query('status', '');

        // Memulai kueri booking beserta relasi tempatnya dari yang terbaru masuk
        $query = Booking::with('venue')->latest();

        // Menerapkan penyaringan kata kunci pada nama pemohon, alamat, WA, atau keperluan
        if ($search !== '') {
            // Mengubah kata kunci ke huruf kecil agar pencarian konsisten di PostgreSQL dan SQLite
            $likeTerm = '%' . mb_strtolower($search) . '%';
            // Mengelompokkan kondisi OR agar tidak mengganggu filter lain
            $query->where(function ($builder) use ($likeTerm) {
                // Mencari kecocokan pada nama pemohon
                $builder->whereRaw('LOWER(nama) LIKE ?', [$likeTerm])
                    // Atau kecocokan pada alamat pemohon
                    ->orWhereRaw('LOWER(alamat) LIKE ?', [$likeTerm])
                    // Atau kecocokan pada nomor WhatsApp
                    ->orWhereRaw('LOWER(wa) LIKE ?', [$likeTerm])
                    // Atau kecocokan pada keperluan acara
                    ->orWhereRaw('LOWER(keperluan) LIKE ?', [$likeTerm]);
            });
        }

        // Menerapkan filter tempat bila bernilai ID numerik yang valid
        if ($venueFilter !== '' && ctype_digit($venueFilter)) {
            // Menyaring berdasarkan venue_id yang dipilih
            $query->where('venue_id', (int) $venueFilter);
        } else {
            // Menjaga nilai filter tampilan tetap kosong jika tidak valid
            $venueFilter = '';
        }

        // Menerapkan filter status apabila bernilai salah satu dari tiga status baku PRD
        if (in_array($statusFilter, ['menunggu', 'disetujui', 'ditolak'], true)) {
            // Menyaring baris berdasarkan status booking
            $query->where('status', $statusFilter);
        } else {
            // Menjaga nilai filter status tetap kosong bila tidak dikenali
            $statusFilter = '';
        }

        // Mengambil data dengan paginasi 10 baris per halaman sambil mempertahankan parameter filter
        $bookings = $query->paginate(10)->withQueryString();
        // Mengambil seluruh daftar tempat untuk dropdown filter di kepala tabel
        $venues = Venue::orderBy('id')->get();

        // Menghitung ringkasan jumlah booking per status langsung dari database
        $bookingSummary = [
            // Jumlah booking berstatus menunggu persetujuan
            'menunggu' => Booking::where('status', 'menunggu')->count(),
            // Jumlah booking berstatus disetujui
            'disetujui' => Booking::where('status', 'disetujui')->count(),
            // Jumlah booking berstatus ditolak
            'ditolak' => Booking::where('status', 'ditolak')->count(),
        ];

        // Mengirim data booking, tempat, ringkasan, dan filter aktif ke view admin.bookings
        return view('admin.bookings', compact('bookings', 'venues', 'bookingSummary', 'search', 'venueFilter', 'statusFilter'));
    }

    // Menyetujui atau menolak pengajuan booking dengan pengecekan wajib anti-bentrok jadwal
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        // Memvalidasi bahwa keputusan admin hanya boleh disetujui atau ditolak
        $validated = $request->validate(
            [
                // Status tujuan wajib disetujui atau ditolak
                'status' => ['required', 'in:disetujui,ditolak'],
            ],
            [
                // Pesan kesalahan bila status tidak sah
                'status.in' => 'Keputusan booking hanya boleh disetujui atau ditolak.',
            ]
        );

        // Memeriksa bentrok jadwal apabila admin hendak menyetujui pengajuan booking ini
        if ($validated['status'] === 'disetujui') {
            // Mencari booking lain yang sudah disetujui pada tempat dan rentang waktu yang beririsan
            $hasConflict = Booking::overlapping($booking->venue_id, $booking->mulai, $booking->selesai, $booking->id)
                // Hanya jadwal yang sudah disetujui yang dianggap memblokir tempat
                ->where('status', 'disetujui')
                // Mengecek keberadaan jadwal bentrok
                ->exists();

            // Menolak persetujuan bila ditemukan jadwal lain yang bentrok
            if ($hasConflict) {
                // Mengembalikan ke halaman daftar booking dengan pesan penolakan anti-bentrok
                return back()->withErrors([
                    'status' => "Booking #{$booking->id} ({$booking->nama}) tidak dapat disetujui karena bentrok dengan jadwal lain yang sudah disetujui pada tempat dan waktu yang sama.",
                ]);
            }
        }

        // Menyimpan keputusan status terbaru ke tabel bookings
        $booking->update([
            // Status persetujuan yang dipilih admin
            'status' => $validated['status'],
        ]);

        // Mengarahkan kembali ke halaman daftar booking dengan notifikasi sukses
        return back()->with('status', "Pengajuan booking #{$booking->id} ({$booking->nama}) ditandai \"{$validated['status']}\".");
    }

    // Menghasilkan signed URL berdurasi singkat (5 menit) untuk membuka foto KTP pemohon booking
    public function showKtp(Booking $booking, SupabaseStorageService $storage): RedirectResponse
    {
        // Mencoba membuat tautan aman sementara untuk foto KTP pemohon
        try {
            // Meminta signed URL berdurasi 300 detik (5 menit) dari layanan storage
            $signedUrl = $storage->createPrivateKtpSignedUrl($booking->ktp_path, 300);
        } catch (Throwable $exception) {
            // Mengembalikan ke halaman daftar dengan pesan kesalahan aman
            return back()->withErrors(['ktp' => 'Gagal membuka foto KTP: ' . $exception->getMessage()]);
        }

        // Memberi tahu admin bila berkas KTP sudah dihapus atau tidak ditemukan
        if (! $signedUrl) {
            // Mengembalikan admin ke daftar dengan keterangan berkas tidak tersedia
            return back()->withErrors(['ktp' => 'Foto KTP untuk booking ini sudah tidak tersedia.']);
        }

        // Mengalihkan admin ke signed URL sementara berdurasi 5 menit
        return redirect()->away($signedUrl);
    }

    // Menambahkan tempat atau fasilitas baru yang dapat dibooking warga
    public function storeVenue(Request $request): RedirectResponse
    {
        // Memvalidasi nama tempat dan deskripsi opsional
        $validated = $request->validate(
            [
                // Nama tempat wajib diisi maksimal 100 karakter
                'nama' => ['required', 'string', 'max:100'],
                // Deskripsi tempat bersifat opsional
                'deskripsi' => ['nullable', 'string', 'max:255'],
            ],
            [
                // Pesan jika nama tempat dikosongkan
                'nama.required' => 'Nama tempat atau fasilitas wajib diisi.',
            ]
        );

        // Membentuk slug unik dari nama tempat
        $baseSlug = \Illuminate\Support\Str::slug($validated['nama']);
        // Memastikan slug tidak kosong
        $slug = $baseSlug !== '' ? $baseSlug : 'tempat-' . time();
        // Menambahkan akhiran angka jika slug sudah terpakai
        if (Venue::where('slug', $slug)->exists()) {
            // Menggabungkan slug dengan timestamp singkat agar unik
            $slug = $slug . '-' . time();
        }

        // Menyimpan tempat baru ke tabel venues
        $venue = Venue::create([
            // Slug unik tempat
            'slug' => $slug,
            // Nama tempat baru
            'nama' => $validated['nama'],
            // Deskripsi atau kapasitas tempat
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        // Mengarahkan kembali ke halaman admin booking dengan notifikasi sukses
        return redirect()
            ->route('admin.bookings')
            ->with('status', "Tempat \"{$venue->nama}\" berhasil ditambahkan dan siap dibooking warga.");
    }

    // Menghapus tempat booking jika belum memiliki riwayat pengajuan
    public function destroyVenue(Venue $venue): RedirectResponse
    {
        // Menolak penghapusan jika tempat masih memiliki data booking terkait
        if ($venue->bookings()->exists()) {
            // Mengembalikan admin dengan pesan peringatan agar data booking tidak yatim
            return back()->withErrors([
                'venue' => "Tempat \"{$venue->nama}\" tidak dapat dihapus karena sudah memiliki data booking.",
            ]);
        }

        // Menyimpan nama tempat untuk pesan notifikasi
        $nama = $venue->nama;
        // Menghapus baris tempat dari database
        $venue->delete();

        // Mengarahkan kembali ke halaman admin booking dengan notifikasi sukses
        return redirect()
            ->route('admin.bookings')
            ->with('status', "Tempat \"{$nama}\" berhasil dihapus.");
    }
}
