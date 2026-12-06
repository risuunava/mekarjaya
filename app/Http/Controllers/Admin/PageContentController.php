<?php

// Mendefinisikan namespace controller khusus modul admin
namespace App\Http\Controllers\Admin;

// Mengimpor kelas dasar Controller Laravel
use App\Http\Controllers\Controller;
// Mengimpor model Page untuk membaca dan memperbarui konten desa, PKK, dan Posyandu
use App\Models\Page;
// Mengimpor layanan penyimpanan gambar Supabase Storage beserta cadangan lokalnya
use App\Services\SupabaseStorageService;
// Mengimpor tipe RedirectResponse untuk pengalihan setelah pembaruan konten
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk memvalidasi input form admin
use Illuminate\Http\Request;
// Mengimpor tipe View untuk merender halaman daftar dan form edit konten admin
use Illuminate\View\View;
// Mengimpor pengecualian Throwable guna menangani kegagalan unggah gambar secara rapi
use Throwable;

// Controller admin untuk mengelola konten dan gambar halaman informasi Desa, PKK, dan Posyandu
class PageContentController extends Controller
{
    // Menampilkan daftar tiga halaman informasi (desa, pkk, posyandu) yang dapat disunting admin
    public function index(): View
    {
        // Menentukan urutan baku halaman agar konsisten di panel admin
        $order = ['desa' => 1, 'pkk' => 2, 'posyandu' => 3];
        // Mengambil seluruh halaman dari database dan mengurutkannya sesuai urutan PRD
        $pages = Page::all()->sortBy(fn (Page $page) => $order[$page->slug] ?? 99)->values();

        // Merender halaman daftar pengelolaan konten admin
        return view('admin.pages.index', compact('pages'));
    }

    // Menampilkan formulir edit judul, isi, dan gambar untuk satu halaman tertentu
    public function edit(Page $page, SupabaseStorageService $storage): View
    {
        // Memeriksa apakah Supabase Storage aktif agar admin tahu lokasi penyimpanan gambar
        $usesSupabaseStorage = $storage->isConfigured();

        // Merender form edit konten halaman admin
        return view('admin.pages.edit', compact('page', 'usesSupabaseStorage'));
    }

    // Memvalidasi dan menyimpan perubahan konten serta gambar halaman ke database dan storage
    public function update(Request $request, Page $page, SupabaseStorageService $storage): RedirectResponse
    {
        // Memvalidasi judul, isi, dan unggahan gambar JPG/PNG maksimal 2 MB sesuai aturan PRD
        $validated = $request->validate(
            [
                // Judul halaman wajib diisi dengan panjang wajar
                'judul' => ['required', 'string', 'max:150'],
                // Isi konten halaman wajib diisi
                'isi' => ['required', 'string', 'max:10000'],
                // Gambar bersifat opsional; jika diunggah wajib JPG/PNG dan maksimal 2048 KB (2 MB)
                'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
                // Opsi hapus gambar aktif bersifat boolean opsional
                'hapus_gambar' => ['nullable', 'boolean'],
            ],
            [
                // Pesan jika judul dikosongkan
                'judul.required' => 'Judul halaman wajib diisi.',
                // Pesan jika judul melebihi batas karakter
                'judul.max' => 'Judul halaman maksimal 150 karakter.',
                // Pesan jika isi halaman dikosongkan
                'isi.required' => 'Isi konten halaman wajib diisi.',
                // Pesan jika berkas yang diunggah bukan gambar valid
                'gambar.image' => 'Berkas yang diunggah harus berupa gambar.',
                // Pesan jika format gambar bukan JPG atau PNG sesuai PRD
                'gambar.mimes' => 'Format gambar hanya boleh JPG atau PNG.',
                // Pesan jika ukuran gambar melebihi batas 2 MB sesuai PRD
                'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );

        // Menyimpan path gambar saat ini sebagai nilai awal sebelum perubahan
        $imagePath = $page->gambar;

        // Menangani penggantian atau penghapusan gambar halaman secara aman
        try {
            // Mengunggah gambar baru bila admin memilih berkas pada form
            if ($request->hasFile('gambar')) {
                // Mengunggah gambar baru ke folder pages pada bucket publik atau cadangan lokal
                $newPath = $storage->uploadPublicImage($request->file('gambar'), 'pages');
                // Menghapus gambar lama hasil unggahan sebelumnya agar tidak menyisakan sampah
                $storage->deletePublicImage($page->gambar);
                // Menyimpan path gambar baru untuk diperbarui di tabel pages
                $imagePath = $newPath;
            } elseif ($request->boolean('hapus_gambar')) {
                // Menghapus gambar unggahan lama apabila admin mencentang opsi hapus gambar
                $storage->deletePublicImage($page->gambar);
                // Mengosongkan kolom gambar halaman di database
                $imagePath = null;
            }
        } catch (Throwable $exception) {
            // Mengembalikan admin ke form edit dengan pesan error yang ramah tanpa kehilangan ketikan
            return back()
                ->withInput()
                ->withErrors(['gambar' => 'Gagal memproses unggahan gambar: ' . $exception->getMessage()]);
        }

        // Memperbarui judul, isi, dan path gambar halaman di tabel pages Supabase
        $page->update([
            // Judul halaman terbaru
            'judul' => $validated['judul'],
            // Isi konten halaman terbaru
            'isi' => $validated['isi'],
            // Path atau URL gambar terbaru
            'gambar' => $imagePath,
        ]);

        // Mengarahkan kembali ke daftar konten admin dengan notifikasi sukses
        return redirect()
            ->route('admin.pages.index')
            ->with('status', "Konten \"{$page->judul}\" berhasil diperbarui.");
    }
}
