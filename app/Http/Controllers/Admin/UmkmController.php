<?php

// Mendefinisikan namespace controller khusus modul admin
namespace App\Http\Controllers\Admin;

// Mengimpor kelas dasar Controller Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Product untuk menambah dan menghapus produk UMKM
use App\Models\Product;
// Mengimpor model Umkm untuk memverifikasi pengajuan UMKM Wanita
use App\Models\Umkm;
// Mengimpor layanan SupabaseStorageService untuk signed URL KTP privat dan upload foto produk publik
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah aksi admin
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca dan memvalidasi input admin
use Illuminate\Http\Request;
// Mengimpor tipe View untuk merender halaman kelola UMKM dan produk
use Illuminate\View\View;
// Mengimpor pengecualian Throwable guna menangani kegagalan unggah foto produk secara aman
use Throwable;

// Controller admin untuk memverifikasi pendaftaran UMKM Wanita dan mengelola katalog produknya
class UmkmController extends Controller
{
    // Menampilkan daftar pendaftaran UMKM beserta filter status, pencarian, dan ringkasan
    public function index(Request $request): View
    {
        // Membaca kata kunci pencarian nama usaha, pemilik, atau nomor WA
        $search = trim((string) $request->query('q', ''));
        // Membaca filter status UMKM (semua, menunggu, disetujui, ditolak)
        $statusFilter = trim((string) $request->query('status', 'semua'));

        // Mengambil daftar UMKM dari database beserta jumlah produk masing-masing
        $umkms = Umkm::withCount('products')
            // Menyaring berdasarkan kata kunci jika diisi
            ->when($search !== '', function ($query) use ($search) {
                // Mengelompokkan kondisi OR pencarian
                $query->where(function ($sub) use ($search) {
                    // Mencocokkan nama usaha UMKM
                    $sub->where('nama_usaha', 'like', "%{$search}%")
                        // Mencocokkan nama pemilik
                        ->orWhere('pemilik', 'like', "%{$search}%")
                        // Mencocokkan nomor WhatsApp
                        ->orWhere('wa', 'like', "%{$search}%");
                });
            })
            // Menyaring berdasarkan status jika bukan semua
            ->when(in_array($statusFilter, ['menunggu', 'disetujui', 'ditolak'], true), function ($query) use ($statusFilter) {
                // Menerapkan filter status yang dipilih
                $query->where('status', $statusFilter);
            })
            // Mengurutkan pendaftaran terbaru di posisi atas
            ->latest()
            // Membagi halaman 10 UMKM per halaman
            ->paginate(10)
            // Menjaga parameter pencarian dan filter saat berpindah halaman
            ->withQueryString();

        // Menghitung ringkasan jumlah UMKM per status untuk kartu statistik admin
        $counts = [
            // Total seluruh pendaftar UMKM
            'total' => Umkm::count(),
            // Jumlah UMKM yang menunggu persetujuan
            'menunggu' => Umkm::where('status', 'menunggu')->count(),
            // Jumlah UMKM yang sudah disetujui
            'disetujui' => Umkm::where('status', 'disetujui')->count(),
            // Jumlah produk aktif di seluruh UMKM
            'produk' => Product::count(),
        ];

        // Merender halaman manajemen UMKM di panel admin
        return view('admin.umkm.index', compact('umkms', 'counts', 'search', 'statusFilter'));
    }

    // Mengubah status persetujuan UMKM (disetujui atau ditolak) oleh admin
    public function updateStatus(Request $request, Umkm $umkm): RedirectResponse
    {
        // Memastikan status baru hanya salah satu dari disetujui atau ditolak
        $validated = $request->validate([
            // Status keputusan admin wajib disetujui atau ditolak
            'status' => ['required', 'in:disetujui,ditolak'],
        ]);

        // Memperbarui status UMKM di database
        $umkm->update([
            // Menyimpan status baru UMKM
            'status' => $validated['status'],
        ]);

        // Menyiapkan kata keterangan status untuk notifikasi admin
        $label = $validated['status'] === 'disetujui' ? 'disetujui' : 'ditolak';

        // Mengarahkan kembali ke daftar UMKM dengan pesan sukses
        return back()->with('status', "UMKM \"{$umkm->nama_usaha}\" berhasil {$label}.");
    }

    // Membuka foto KTP pendaftar UMKM melalui signed URL berdurasi 5 menit
    public function showKtp(Umkm $umkm, SupabaseStorageService $storage): RedirectResponse
    {
        // Memastikan foto KTP masih tersedia dan belum dihapus
        if (! is_string($umkm->ktp_path) || $umkm->ktp_path === '') {
            // Mengembalikan admin dengan pesan jika KTP tidak ditemukan
            return back()->withErrors(['ktp' => 'Foto KTP untuk UMKM ini sudah tidak tersedia.']);
        }

        // Membuat signed URL sementara berdurasi 5 menit (300 detik) dari storage privat
        try {
            // Meminta signed URL berdurasi 300 detik dari layanan SupabaseStorageService
            $signedUrl = $storage->createPrivateKtpSignedUrl($umkm->ktp_path, 300);
        } catch (Throwable $exception) {
            // Mengembalikan admin ke daftar UMKM dengan pesan error yang jelas apabila pembuatan tautan gagal
            return back()->withErrors(['ktp' => 'Gagal membuat tautan sementara foto KTP: ' . $exception->getMessage()]);
        }

        // Mengembalikan pesan error jika pembuatan signed URL gagal
        if (! $signedUrl) {
            // Mengembalikan admin ke daftar dengan keterangan berkas tidak tersedia
            return back()->withErrors(['ktp' => 'Foto KTP untuk UMKM ini sudah tidak tersedia.']);
        }

        // Mengalihkan admin ke signed URL sementara berdurasi 5 menit
        return redirect()->away($signedUrl);
    }

    // Menampilkan halaman kelola produk untuk satu UMKM tertentu
    public function products(Umkm $umkm): View
    {
        // Mengambil seluruh produk milik UMKM ini beserta rata-rata rating dan jumlah ulasan
        $products = $umkm->products()
            // Menghitung rata-rata nilai rating per produk
            ->withAvg('ratings', 'nilai')
            // Menghitung total ulasan per produk
            ->withCount('ratings')
            // Mengurutkan dari produk terbaru
            ->latest()
            // Mengeksekusi kueri ke database
            ->get();

        // Merender halaman kelola produk UMKM di panel admin
        return view('admin.umkm.products', compact('umkm', 'products'));
    }

    // Menambahkan produk baru ke katalog UMKM tertentu
    public function storeProduct(Request $request, Umkm $umkm, SupabaseStorageService $storage): RedirectResponse
    {
        // Memvalidasi input produk dan unggahan foto produk opsional
        $validated = $request->validate(
            [
                // Nama produk wajib diisi maksimal 120 karakter
                'nama' => ['required', 'string', 'min:2', 'max:120'],
                // Harga produk wajib angka bulat non-negatif
                'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
                // Deskripsi produk wajib diisi maksimal 1000 karakter
                'deskripsi' => ['required', 'string', 'max:1000'],
                // Foto produk bersifat opsional; jika diunggah wajib JPG/PNG maksimal 2 MB
                'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ],
            [
                // Pesan kesalahan nama produk
                'nama.required' => 'Nama produk wajib diisi.',
                // Pesan kesalahan harga produk
                'harga.required' => 'Harga produk wajib diisi.',
                // Pesan kesalahan deskripsi produk
                'deskripsi.required' => 'Deskripsi produk wajib diisi.',
                // Pesan kesalahan format foto produk
                'foto.mimes' => 'Foto produk hanya boleh berformat JPG atau PNG.',
                // Pesan kesalahan ukuran foto produk melebihi 2 MB
                'foto.max' => 'Ukuran foto produk maksimal 2 MB.',
            ]
        );

        // Menyiapkan path foto produk awal bernilai null jika tidak ada unggahan
        $fotoPath = null;

        // Mengunggah foto produk ke bucket publik bila admin memilih berkas
        if ($request->hasFile('foto')) {
            // Mengunggah gambar ke folder products pada storage publik
            try {
                // Menyimpan path hasil unggahan foto produk
                $fotoPath = $storage->uploadPublicImage($request->file('foto'), 'products');
            } catch (Throwable $exception) {
                // Mengembalikan admin ke form produk tanpa kehilangan ketikan apabila unggah gagal
                return back()
                    ->withInput()
                    ->withErrors(['foto' => 'Gagal mengunggah foto produk: ' . $exception->getMessage()]);
            }
        }

        // Menyimpan produk baru milik UMKM ke tabel products
        $product = $umkm->products()->create([
            // Nama produk
            'nama' => $validated['nama'],
            // Harga satuan rupiah
            'harga' => (int) $validated['harga'],
            // Deskripsi produk
            'deskripsi' => $validated['deskripsi'],
            // Path foto produk di bucket publik
            'foto_path' => $fotoPath,
        ]);

        // Mengarahkan kembali ke halaman kelola produk dengan notifikasi sukses
        return redirect()
            ->route('admin.umkm.products', $umkm)
            ->with('status', "Produk \"{$product->nama}\" berhasil ditambahkan ke {$umkm->nama_usaha}.");
    }

    // Menghapus produk beserta foto publiknya dari katalog UMKM
    public function destroyProduct(Umkm $umkm, Product $product, SupabaseStorageService $storage): RedirectResponse
    {
        // Memastikan produk benar-benar milik UMKM pada rute yang dipanggil
        if ($product->umkm_id !== $umkm->id) {
            // Menghentikan dengan 404 jika ID produk tidak cocok dengan UMKM
            abort(404);
        }

        // Menghapus file foto produk dari storage jika ada
        $storage->deletePublicImage($product->foto_path);
        // Menyimpan nama produk untuk pesan notifikasi
        $nama = $product->nama;
        // Menghapus data produk dari database
        $product->delete();

        // Mengarahkan kembali ke halaman kelola produk dengan pesan sukses
        return redirect()
            ->route('admin.umkm.products', $umkm)
            ->with('status', "Produk \"{$nama}\" berhasil dihapus.");
    }
}
