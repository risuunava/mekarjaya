<?php

// Mendefinisikan namespace controller aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor model Product untuk menampilkan katalog produk UMKM dan menerima rating
use App\Models\Product;
// Mengimpor model Rating untuk menyimpan ulasan pembeli
use App\Models\Rating;
// Mengimpor model Umkm untuk menyimpan pendaftaran pelaku UMKM wanita
use App\Models\Umkm;
// Mengimpor layanan SupabaseStorageService untuk mengunggah foto KTP ke bucket privat
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah form dikirim
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk membaca dan memvalidasi input warga
use Illuminate\Http\Request;
// Mengimpor facade RateLimiter untuk mencegah spam pendaftaran UMKM dan rating
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor tipe View untuk merender katalog dan formulir pendaftaran UMKM
use Illuminate\View\View;
// Mengimpor pengecualian Throwable guna menangani kegagalan unggah KTP secara aman
use Throwable;

// Controller publik untuk katalog produk, pendaftaran UMKM Wanita, dan pengiriman rating
class UmkmController extends Controller
{
    // Menampilkan katalog publik produk dari UMKM yang sudah disetujui admin
    public function index(Request $request): View
    {
        // Membaca kata kunci pencarian produk atau nama usaha dari query string
        $search = trim((string) $request->query('q', ''));

        // Mengambil produk dari UMKM yang berstatus disetujui beserta rata-rata rating dan jumlah ulasan
        $products = Product::with(['umkm', 'ratings' => fn ($query) => $query->latest()->take(5)])
            // Memastikan hanya produk milik UMKM yang sudah disetujui admin yang tampil
            ->whereHas('umkm', fn ($query) => $query->where('status', 'disetujui'))
            // Menghitung rata-rata nilai rating per produk
            ->withAvg('ratings', 'nilai')
            // Menghitung jumlah total rating per produk
            ->withCount('ratings')
            // Menyaring berdasarkan nama produk, deskripsi, atau nama usaha jika ada pencarian
            ->when($search !== '', function ($query) use ($search) {
                // Mengelompokkan kondisi OR pencarian
                $query->where(function ($sub) use ($search) {
                    // Mencocokkan nama produk
                    $sub->where('nama', 'like', "%{$search}%")
                        // Mencocokkan deskripsi produk
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        // Mencocokkan nama usaha atau pemilik UMKM terkait
                        ->orWhereHas('umkm', function ($umkmQuery) use ($search) {
                            // Mencocokkan nama usaha
                            $umkmQuery->where('nama_usaha', 'like', "%{$search}%")
                                // Mencocokkan nama pemilik
                                ->orWhere('pemilik', 'like', "%{$search}%");
                        });
                });
            })
            // Mengurutkan dari produk terbaru
            ->latest()
            // Membagi halaman 9 produk per halaman agar rapi di grid 3 kolom
            ->paginate(9)
            // Menjaga parameter pencarian saat berpindah halaman
            ->withQueryString();

        // Merender halaman katalog publik UMKM Wanita
        return view('umkm.index', compact('products', 'search'));
    }

    // Menampilkan formulir pendaftaran UMKM Wanita tanpa login warga
    public function create(): View
    {
        // Merender halaman formulir pendaftaran UMKM
        return view('umkm.create');
    }

    // Memvalidasi, mengunggah KTP privat, dan menyimpan pendaftaran UMKM baru
    public function store(Request $request, SupabaseStorageService $storage): RedirectResponse
    {
        // Membentuk kunci pembatas laju pendaftaran per alamat IP pengunjung
        $throttleKey = 'umkm-register:' . $request->ip();

        // Menolak sementara jika satu IP mengirim lebih dari lima pendaftaran dalam sepuluh menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            // Menghitung sisa detik jeda sebelum warga dapat mengirim pendaftaran lagi
            $seconds = RateLimiter::availableIn($throttleKey);

            // Mengembalikan ke form dengan pesan batas spam yang jelas
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['pemilik' => "Terlalu banyak pendaftaran dikirim dari perangkat ini. Silakan coba lagi dalam {$seconds} detik."]);
        }

        // Memvalidasi seluruh kolom formulir pendaftaran UMKM dan foto KTP sesuai PRD
        $validated = $request->validate(
            [
                // Nama pemilik usaha wajib diisi
                'pemilik' => ['required', 'string', 'min:3', 'max:100'],
                // NIK KTP wajib 16 digit angka dan belum pernah didaftarkan sebelumnya
                'nik' => ['required', 'digits:16', 'unique:umkms,nik'],
                // Nama usaha UMKM wajib diisi
                'nama_usaha' => ['required', 'string', 'min:3', 'max:120'],
                // Alamat lengkap usaha wajib diisi
                'alamat' => ['required', 'string', 'min:5', 'max:255'],
                // Nomor WhatsApp aktif penjual wajib berupa angka/tanda telepon yang wajar
                'wa' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
                // Foto KTP wajib berformat JPG atau PNG dan maksimal 2 MB (2048 KB)
                'ktp' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                // Checkbox persetujuan penggunaan data wajib dicentang pendaftar
                'persetujuan' => ['accepted'],
            ],
            [
                // Pesan kesalahan nama pemilik
                'pemilik.required' => 'Nama pemilik usaha wajib diisi.',
                // Pesan kesalahan NIK kosong
                'nik.required' => 'NIK KTP wajib diisi.',
                // Pesan kesalahan format NIK tidak 16 digit
                'nik.digits' => 'NIK KTP harus terdiri dari tepat 16 digit angka.',
                // Pesan kesalahan jika NIK sudah pernah dipakai mendaftar
                'nik.unique' => 'NIK KTP ini sudah terdaftar. Gunakan NIK Anda pada menu Kelola UMKM Saya.',
                // Pesan kesalahan nama usaha
                'nama_usaha.required' => 'Nama usaha UMKM wajib diisi.',
                // Pesan kesalahan alamat usaha
                'alamat.required' => 'Alamat usaha wajib diisi.',
                // Pesan kesalahan format nomor WhatsApp
                'wa.regex' => 'Nomor WhatsApp harus berisi 9 sampai 20 karakter angka yang valid.',
                // Pesan kesalahan jika KTP belum dipilih
                'ktp.required' => 'Foto KTP penanggung jawab wajib diunggah.',
                // Pesan kesalahan format gambar KTP
                'ktp.mimes' => 'Foto KTP hanya boleh berformat JPG atau PNG.',
                // Pesan kesalahan ukuran KTP melebihi 2 MB
                'ktp.max' => 'Ukuran foto KTP maksimal 2 MB.',
                // Pesan kesalahan jika checkbox persetujuan belum dicentang
                'persetujuan.accepted' => 'Anda wajib menyetujui pernyataan penggunaan data untuk verifikasi UMKM.',
            ]
        );

        // Mengunggah foto KTP ke bucket privat dengan penanganan error aman
        try {
            // Mengompresi dan menyimpan KTP ke folder umkm pada bucket privat
            $ktpPath = $storage->uploadPrivateKtp($request->file('ktp'), 'umkm');
        } catch (Throwable $exception) {
            // Mengembalikan pendaftar ke form tanpa kehilangan ketikan apabila unggah KTP gagal
            return back()
                ->withInput($request->except('ktp'))
                ->withErrors(['ktp' => 'Gagal mengunggah foto KTP secara aman: ' . $exception->getMessage()]);
        }

        // Menyimpan pendaftaran UMKM ke database dengan status awal menunggu
        $umkm = Umkm::create([
            // Nama pemilik usaha
            'pemilik' => $validated['pemilik'],
            // NIK KTP 16 digit sebagai kode akses edit mandiri
            'nik' => $validated['nik'],
            // Nama usaha UMKM
            'nama_usaha' => $validated['nama_usaha'],
            // Alamat lengkap usaha
            'alamat' => $validated['alamat'],
            // Nomor WhatsApp penjual
            'wa' => $validated['wa'],
            // Path tertutup foto KTP di bucket privat
            'ktp_path' => $ktpPath,
            // Status awal setiap pendaftaran UMKM adalah menunggu verifikasi admin
            'status' => 'menunggu',
        ]);

        // Mencatat pengiriman yang berhasil ke pembatas laju selama 10 menit (600 detik)
        RateLimiter::hit($throttleKey, 600);

        // Mengarahkan kembali ke form pendaftaran dengan pesan sukses dan nomor referensi
        return redirect()
            ->route('umkm.create')
            ->with('status', "Pendaftaran UMKM \"{$umkm->nama_usaha}\" (#{$umkm->id}) berhasil dikirim dan menunggu persetujuan admin desa.");
    }

    // Menyimpan rating bintang 1-5 dan komentar pembeli untuk satu produk UMKM yang disetujui
    public function storeRating(Request $request, Product $product): RedirectResponse
    {
        // Memastikan produk berasal dari UMKM yang sudah disetujui agar produk non-aktif tidak dapat dirating
        if ($product->umkm?->status !== 'disetujui') {
            // Menghentikan dengan 404 jika UMKM pemilik belum disetujui
            abort(404);
        }

        // Membentuk kunci pembatas laju pemberian rating per IP dan produk
        $throttleKey = 'umkm-rating:' . $request->ip() . ':' . $product->id;

        // Menolak sementara jika satu IP mengirim lebih dari lima ulasan pada produk yang sama dalam 10 menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            // Menghitung sisa detik jeda sebelum dapat memberi rating lagi
            $seconds = RateLimiter::availableIn($throttleKey);

            // Mengembalikan ke katalog dengan pesan batas spam
            return back()->withErrors([
                'nilai' => "Terlalu banyak ulasan dikirim untuk produk ini. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Memvalidasi nilai rating 1-5 dan komentar opsional pembeli
        $validated = $request->validate(
            [
                // Nilai rating wajib angka bulat antara 1 sampai 5
                'nilai' => ['required', 'integer', 'min:1', 'max:5'],
                // Komentar ulasan bersifat opsional maksimal 500 karakter
                'komentar' => ['nullable', 'string', 'max:500'],
            ],
            [
                // Pesan jika nilai rating tidak dipilih
                'nilai.required' => 'Pilih nilai rating antara 1 sampai 5.',
                // Pesan jika nilai rating di luar rentang 1-5
                'nilai.min' => 'Nilai rating minimal 1 bintang.',
                // Pesan jika nilai rating melebihi 5
                'nilai.max' => 'Nilai rating maksimal 5 bintang.',
            ]
        );

        // Menyimpan rating dan komentar pembeli ke tabel ratings
        Rating::create([
            // ID produk yang dinilai
            'product_id' => $product->id,
            // Nilai rating 1 sampai 5
            'nilai' => (int) $validated['nilai'],
            // Komentar pembeli jika diisi
            'komentar' => $validated['komentar'] ?? null,
        ]);

        // Mencatat pengiriman rating ke pembatas laju selama 10 menit
        RateLimiter::hit($throttleKey, 600);

        // Mengarahkan kembali ke halaman katalog dengan notifikasi sukses
        return back()->with('status', "Terima kasih! Rating untuk produk \"{$product->nama}\" berhasil disimpan.");
    }

    // Memverifikasi NIK 16 digit untuk membuka akses kelola produk mandiri bagi pemilik UMKM
    public function accessWithNik(Request $request): RedirectResponse
    {
        // Membentuk kunci pembatas laju percobaan masuk dengan NIK per IP
        $throttleKey = 'umkm-nik-access:' . $request->ip();

        // Memblokir sementara jika terlalu banyak percobaan NIK salah dalam 10 menit
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            // Menghitung sisa detik jeda sebelum dapat mencoba lagi
            $seconds = RateLimiter::availableIn($throttleKey);

            // Mengembalikan ke katalog dengan pesan batas percobaan
            return back()->withErrors(['nik' => "Terlalu banyak percobaan akses NIK. Silakan coba lagi dalam {$seconds} detik."]);
        }

        // Memvalidasi NIK wajib tepat 16 digit angka
        $validated = $request->validate(
            [
                // NIK wajib diisi dan terdiri dari 16 digit angka
                'nik' => ['required', 'digits:16'],
            ],
            [
                // Pesan jika NIK dikosongkan
                'nik.required' => 'Masukkan 16 digit NIK KTP Anda.',
                // Pesan jika panjang NIK bukan 16 digit
                'nik.digits' => 'NIK KTP harus tepat 16 digit angka.',
            ]
        );

        // Mencari data UMKM berdasarkan NIK yang dimasukkan
        $umkm = Umkm::where('nik', $validated['nik'])->first();

        // Jika NIK tidak ditemukan, catat percobaan dan tampilkan pesan error
        if (! $umkm) {
            // Mencatat percobaan gagal ke pembatas laju selama 10 menit
            RateLimiter::hit($throttleKey, 600);

            // Mengembalikan ke katalog dengan pesan NIK tidak ditemukan
            return back()
                ->withInput()
                ->withErrors(['nik' => 'NIK KTP tidak ditemukan pada data pendaftaran UMKM.']);
        }

        // Menghapus hitungan percobaan gagal dan menyimpan ID UMKM di session
        RateLimiter::clear($throttleKey);
        session(['umkm_owner_id' => $umkm->id]);

        // Mengarahkan pemilik UMKM ke halaman kelola profil dan produk mandiri
        return redirect()->route('umkm.manage');
    }

    // Menampilkan halaman kelola profil dan produk mandiri untuk pemilik UMKM yang masuk lewat NIK
    public function manage(): View|RedirectResponse
    {
        // Mengambil data UMKM aktif dari session
        $umkm = $this->resolveOwnerUmkm();
        // Jika belum memasukkan NIK yang valid, arahkan kembali ke katalog UMKM
        if (! $umkm) {
            // Mengarahkan ke katalog dengan pesan instruksi masuk NIK
            return redirect()
                ->route('umkm.index')
                ->withErrors(['nik' => 'Masukkan NIK KTP Anda terlebih dahulu untuk mengelola produk UMKM.']);
        }

        // Memuat daftar produk milik UMKM ini dari yang terbaru
        $products = $umkm->products()->latest()->get();

        // Merender halaman kelola UMKM mandiri
        return view('umkm.manage', compact('umkm', 'products'));
    }

    // Memperbarui profil usaha (nama usaha, pemilik, WhatsApp, alamat) oleh pemilik UMKM
    public function updateProfile(Request $request): RedirectResponse
    {
        // Mengambil data UMKM aktif dari session
        $umkm = $this->resolveOwnerUmkm();
        // Memastikan sesi pemilik UMKM masih aktif
        if (! $umkm) {
            // Mengarahkan kembali ke katalog jika sesi habis
            return redirect()->route('umkm.index')->withErrors(['nik' => 'Sesi akses NIK telah berakhir.']);
        }

        // Memvalidasi perubahan data profil usaha
        $validated = $request->validate([
            // Nama pemilik usaha wajib diisi
            'pemilik' => ['required', 'string', 'min:3', 'max:100'],
            // Nama usaha wajib diisi
            'nama_usaha' => ['required', 'string', 'min:3', 'max:120'],
            // Nomor WhatsApp aktif wajib valid
            'wa' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
            // Alamat lengkap usaha wajib diisi
            'alamat' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        // Menyimpan pembaruan profil usaha ke database
        $umkm->update($validated);

        // Mengarahkan kembali ke halaman kelola dengan notifikasi sukses
        return redirect()->route('umkm.manage')->with('status', 'Profil usaha UMKM berhasil diperbarui.');
    }

    // Menambahkan produk baru langsung oleh pemilik UMKM
    public function storeOwnerProduct(Request $request, SupabaseStorageService $storage): RedirectResponse
    {
        // Mengambil data UMKM aktif dari session
        $umkm = $this->resolveOwnerUmkm();
        // Memastikan sesi pemilik UMKM masih aktif
        if (! $umkm) {
            // Mengarahkan kembali ke katalog jika sesi habis
            return redirect()->route('umkm.index')->withErrors(['nik' => 'Sesi akses NIK telah berakhir.']);
        }

        // Memvalidasi data produk baru
        $validated = $request->validate([
            // Nama produk wajib diisi
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            // Harga satuan rupiah
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            // Deskripsi produk wajib diisi
            'deskripsi' => ['required', 'string', 'max:1000'],
            // Foto produk opsional JPG/PNG maksimal 2 MB
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Menyiapkan path foto awal bernilai null
        $fotoPath = null;
        // Mengunggah foto produk jika dipilih oleh pemilik UMKM
        if ($request->hasFile('foto')) {
            // Mengunggah foto ke folder products pada bucket publik
            try {
                // Menyimpan path foto baru
                $fotoPath = $storage->uploadPublicImage($request->file('foto'), 'products');
            } catch (Throwable $exception) {
                // Mengembalikan dengan pesan error unggahan
                return back()->withInput()->withErrors(['foto' => 'Gagal mengunggah foto produk: ' . $exception->getMessage()]);
            }
        }

        // Membuat produk baru milik UMKM ini
        $product = $umkm->products()->create([
            // Nama produk
            'nama' => $validated['nama'],
            // Harga satuan
            'harga' => (int) $validated['harga'],
            // Deskripsi produk
            'deskripsi' => $validated['deskripsi'],
            // Path foto produk
            'foto_path' => $fotoPath,
        ]);

        // Mengarahkan kembali ke halaman kelola dengan notifikasi sukses
        return redirect()->route('umkm.manage')->with('status', "Produk \"{$product->nama}\" berhasil ditambahkan.");
    }

    // Memperbarui nama, harga, deskripsi, atau foto produk oleh pemilik UMKM sendiri
    public function updateOwnerProduct(Request $request, Product $product, SupabaseStorageService $storage): RedirectResponse
    {
        // Mengambil data UMKM aktif dari session
        $umkm = $this->resolveOwnerUmkm();
        // Memastikan sesi pemilik aktif dan produk benar-benar milik UMKM tersebut
        if (! $umkm || $product->umkm_id !== $umkm->id) {
            // Menghentikan akses jika bukan pemilik produk
            abort(403);
        }

        // Memvalidasi perubahan data produk
        $validated = $request->validate([
            // Nama produk wajib diisi
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            // Harga satuan rupiah
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            // Deskripsi produk wajib diisi
            'deskripsi' => ['required', 'string', 'max:1000'],
            // Foto produk baru bersifat opsional
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Mempertahankan path foto lama kecuali pemilik mengunggah foto baru
        $fotoPath = $product->foto_path;
        // Mengganti foto produk jika pemilik mengunggah berkas baru
        if ($request->hasFile('foto')) {
            // Mengunggah foto baru dan menghapus foto lama
            try {
                // Menyimpan path foto baru
                $newPath = $storage->uploadPublicImage($request->file('foto'), 'products');
                // Menghapus foto lama dari storage
                $storage->deletePublicImage($product->foto_path);
                // Memakai path foto baru
                $fotoPath = $newPath;
            } catch (Throwable $exception) {
                // Mengembalikan dengan pesan error unggahan
                return back()->withInput()->withErrors(['foto' => 'Gagal memperbarui foto produk: ' . $exception->getMessage()]);
            }
        }

        // Menyimpan perubahan produk ke database
        $product->update([
            // Nama produk terbaru
            'nama' => $validated['nama'],
            // Harga satuan terbaru
            'harga' => (int) $validated['harga'],
            // Deskripsi produk terbaru
            'deskripsi' => $validated['deskripsi'],
            // Path foto terbaru
            'foto_path' => $fotoPath,
        ]);

        // Mengarahkan kembali ke halaman kelola dengan notifikasi sukses
        return redirect()->route('umkm.manage')->with('status', "Produk \"{$product->nama}\" berhasil diperbarui.");
    }

    // Menghapus produk oleh pemilik UMKM sendiri
    public function destroyOwnerProduct(Product $product, SupabaseStorageService $storage): RedirectResponse
    {
        // Mengambil data UMKM aktif dari session
        $umkm = $this->resolveOwnerUmkm();
        // Memastikan sesi pemilik aktif dan produk benar-benar milik UMKM tersebut
        if (! $umkm || $product->umkm_id !== $umkm->id) {
            // Menghentikan akses jika bukan pemilik produk
            abort(403);
        }

        // Menghapus foto produk dari storage jika ada
        $storage->deletePublicImage($product->foto_path);
        // Menyimpan nama produk untuk pesan notifikasi
        $nama = $product->nama;
        // Menghapus baris produk dari database
        $product->delete();

        // Mengarahkan kembali ke halaman kelola dengan notifikasi sukses
        return redirect()->route('umkm.manage')->with('status', "Produk \"{$nama}\" berhasil dihapus.");
    }

    // Mengakhiri sesi akses NIK pemilik UMKM
    public function logoutOwner(): RedirectResponse
    {
        // Menghapus ID pemilik UMKM dari session
        session()->forget('umkm_owner_id');

        // Mengarahkan kembali ke halaman katalog UMKM publik
        return redirect()->route('umkm.index')->with('status', 'Anda telah keluar dari mode kelola UMKM.');
    }

    // Mengambil objek Umkm berdasarkan ID yang tersimpan pada session akses NIK
    private function resolveOwnerUmkm(): ?Umkm
    {
        // Membaca ID UMKM dari session
        $ownerId = session('umkm_owner_id');
        // Mengembalikan model Umkm jika ID tersedia, atau null jika belum masuk
        return $ownerId ? Umkm::find($ownerId) : null;
    }
}
