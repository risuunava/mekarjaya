<?php

// Mendefinisikan namespace layanan pendukung aplikasi Laravel
namespace App\Services;

// Mengimpor tipe UploadedFile untuk membaca berkas gambar hasil unggahan form
use Illuminate\Http\UploadedFile;
// Mengimpor facade Http untuk berkomunikasi dengan Supabase Storage REST API
use Illuminate\Support\Facades\Http;
// Mengimpor facade Storage sebagai penyimpanan cadangan lokal saat kunci Supabase belum diisi
use Illuminate\Support\Facades\Storage;
// Mengimpor facade URL untuk membuat temporary signed route bagi cadangan KTP lokal
use Illuminate\Support\Facades\URL;
// Mengimpor helper Str untuk membentuk nama berkas acak berbasis UUID yang aman
use Illuminate\Support\Str;
// Mengimpor pengecualian RuntimeException saat unggahan atau pembuatan signed URL gagal
use RuntimeException;

// Layanan terpusat untuk mengelola gambar publik dan foto KTP terkompresi di bucket privat Supabase Storage
class SupabaseStorageService
{
    // Lebar dan tinggi maksimal foto KTP setelah diubah ukurannya agar teks tetap terbaca jelas
    private const KTP_MAX_DIMENSION = 1280;

    // Kualitas kompresi JPEG foto KTP (skala 0-100) untuk menghemat ruang penyimpanan
    private const KTP_JPEG_QUALITY = 75;

    // Memeriksa apakah URL proyek dan service_role key Supabase sudah tersedia di environment
    public function isConfigured(): bool
    {
        // Mengembalikan benar hanya jika kedua kredensial inti Supabase terisi
        return filled(config('services.supabase.url')) && filled(config('services.supabase.service_role_key'));
    }

    // Mengunggah gambar publik (halaman konten atau produk) dan mengembalikan URL atau path tampilnya
    public function uploadPublicImage(UploadedFile $file, string $folder): string
    {
        // Menentukan ekstensi berkas secara aman dalam huruf kecil
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        // Membentuk path objek unik berbasis folder, UUID, dan ekstensi
        $objectPath = $this->buildObjectPath($folder, $extension);
        // Membaca isi biner gambar dan tipe MIME aslinya
        $bytes = $file->get();
        // Menentukan tipe MIME gambar atau cadangan image/jpeg
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        // Memakai Supabase Storage apabila URL dan service_role key sudah terkonfigurasi
        if ($this->isConfigured()) {
            // Mengambil nama bucket publik untuk aset non-sensitif
            $bucket = (string) config('services.supabase.bucket_public', 'public-assets');
            // Mengunggah biner berkas ke bucket publik Supabase
            $this->uploadToSupabaseBucket($bytes, $mimeType, $bucket, $objectPath);
            // Mengambil URL dasar proyek Supabase tanpa garis miring akhir
            $baseUrl = rtrim((string) config('services.supabase.url'), '/');

            // Mengembalikan URL publik objek agar langsung bisa ditampilkan di tag <img>
            return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
        }

        // Menyimpan berkas ke disk public lokal sebagai cadangan bila Supabase Storage belum diisi
        Storage::disk('public')->put($objectPath, $bytes);

        // Mengembalikan path rute media publik tanpa bergantung symlink storage
        return 'media/' . $objectPath;
    }

    // Mengompres foto KTP secara ringan lalu mengunggahnya ke bucket privat
    public function uploadPrivateKtp(UploadedFile $file, string $folder): string
    {
        // Mengompres dan menyesuaikan ukuran foto KTP agar hemat ruang tanpa merusak keterbacaan NIK
        $prepared = $this->compressPrivateKtp($file);
        // Membentuk path objek unik di bawah subdirektori ktp agar rapi dan tidak bisa ditebak
        $objectPath = 'ktp/' . $this->buildObjectPath($folder, $prepared['extension']);

        // Memakai bucket private Supabase Storage apabila kredensial Supabase sudah terkonfigurasi
        if ($this->isConfigured()) {
            // Mengambil nama bucket privat khusus KTP warga
            $bucket = (string) config('services.supabase.bucket_ktp', 'ktp-private');
            // Mengunggah biner KTP terkompresi ke bucket privat Supabase
            $this->uploadToSupabaseBucket($prepared['bytes'], $prepared['mime'], $bucket, $objectPath);

            // Menyimpan penanda awalan supabase: agar selalu dibuka lewat signed URL berdurasi singkat
            return 'supabase:' . $objectPath;
        }

        // Menyimpan biner KTP terkompresi ke disk local privat (storage/app/private) jika Supabase belum diisi
        Storage::disk('local')->put($objectPath, $prepared['bytes']);

        // Menyimpan penanda awalan local: untuk disajikan lewat signed route khusus admin
        return 'local:' . $objectPath;
    }

    // Membuat signed URL berdurasi singkat agar hanya admin yang dapat melihat foto KTP warga
    public function createPrivateKtpSignedUrl(?string $ktpPath, int $expiresInSeconds = 300): ?string
    {
        // Mengembalikan null jika data pengajuan tidak memiliki path KTP tersimpan
        if (! is_string($ktpPath) || $ktpPath === '') {
            // Tidak ada URL yang dapat dibuat
            return null;
        }

        // Menangani foto KTP yang tersimpan di bucket privat Supabase Storage
        if (str_starts_with($ktpPath, 'supabase:')) {
            // Memastikan kredensial Supabase tersedia sebelum meminta signed URL
            if (! $this->isConfigured()) {
                // Mengembalikan null bila kunci Supabase tidak aktif di lingkungan ini
                return null;
            }

            // Mengambil path objek asli di dalam bucket privat
            $objectPath = substr($ktpPath, strlen('supabase:'));
            // Mengambil URL dasar Supabase dan kunci service_role
            $baseUrl = rtrim((string) config('services.supabase.url'), '/');
            // Mengambil kunci rahasia service_role server
            $serviceKey = (string) config('services.supabase.service_role_key');
            // Mengambil nama bucket privat KTP
            $bucket = (string) config('services.supabase.bucket_ktp', 'ktp-private');

            // Meminta signed URL berdurasi singkat ke API Supabase Storage
            $response = Http::withHeaders([
                // Menyertakan token otorisasi service_role Supabase
                'Authorization' => 'Bearer ' . $serviceKey,
                // Menyertakan header apikey gateway Supabase
                'apikey' => $serviceKey,
            ])->post("{$baseUrl}/storage/v1/object/sign/{$bucket}/{$objectPath}", [
                // Masa berlaku URL dalam hitungan detik (default 300 detik / 5 menit)
                'expiresIn' => $expiresInSeconds,
            ]);

            // Menghentikan proses dengan pengecualian jika Supabase gagal menghasilkan signed URL
            if ($response->failed()) {
                // Melempar pengecualian agar controller menampilkan pesan gagal secara aman
                throw new RuntimeException('Gagal membuat tautan aman untuk foto KTP.');
            }

            // Mengambil nilai signedURL dari respons JSON Supabase
            $signedPath = (string) ($response->json('signedURL') ?? '');
            // Memastikan nilai signedURL tidak kosong sebelum dirangkai menjadi URL utuh
            if ($signedPath === '') {
                // Melempar pengecualian bila respons Supabase tidak menyertakan tautan
                throw new RuntimeException('Tautan aman foto KTP tidak tersedia.');
            }

            // Mengembalikan langsung jika respons sudah berbentuk URL lengkap
            if (str_starts_with($signedPath, 'http://') || str_starts_with($signedPath, 'https://')) {
                // Mengembalikan URL bertanda tangan lengkap
                return $signedPath;
            }

            // Menambahkan prefix /storage/v1 jika Supabase mengembalikan path relatif /object/sign/...
            $normalizedPath = str_starts_with($signedPath, '/storage/v1')
                ? $signedPath
                : '/storage/v1/' . ltrim($signedPath, '/');

            // Mengembalikan URL bertanda tangan lengkap berdurasi singkat
            return $baseUrl . $normalizedPath;
        }

        // Menangani foto KTP cadangan di disk privat lokal memakai temporarySignedRoute Laravel
        $objectPath = str_starts_with($ktpPath, 'local:')
            ? substr($ktpPath, strlen('local:'))
            : $ktpPath;

        // Mengembalikan null jika berkas lokal tidak ditemukan di disk privat
        if (! Storage::disk('local')->exists($objectPath)) {
            // Berkas sudah dihapus atau tidak tersedia
            return null;
        }

        // Menghasilkan URL terenkripsi berbatas waktu yang hanya bisa dibuka oleh admin terautentikasi
        return URL::temporarySignedRoute(
            // Nama rute penyajian KTP privat khusus admin
            'admin.ktp.local',
            // Waktu kedaluwarsa tautan dalam hitungan detik
            now()->addSeconds($expiresInSeconds),
            // Parameter path objek yang ikut ditandatangani secara kriptografis
            ['path' => $objectPath]
        );
    }

    // Menghapus gambar lama hasil unggahan publik agar tidak menumpuk saat admin mengganti gambar
    public function deletePublicImage(?string $storedPath): void
    {
        // Melewati proses jika halaman belum memiliki gambar atau masih memakai aset statis bawaan
        if (! is_string($storedPath) || $storedPath === '' || str_starts_with($storedPath, 'images/')) {
            // Tidak melakukan penghapusan terhadap aset statis di public/images
            return;
        }

        // Menghapus berkas cadangan lokal jika path diawali prefix media/
        if (str_starts_with($storedPath, 'media/')) {
            // Mengambil path relatif di dalam disk public
            $relativePath = substr($storedPath, strlen('media/'));
            // Menghapus berkas dari disk public bila tersedia
            Storage::disk('public')->delete($relativePath);

            // Mengakhiri fungsi setelah berkas lokal dibersihkan
            return;
        }

        // Menghapus objek di Supabase Storage bila path merupakan URL publik Supabase dan kunci tersedia
        if ($this->isConfigured()) {
            // Mengambil URL dasar Supabase dan nama bucket publik
            $baseUrl = rtrim((string) config('services.supabase.url'), '/');
            // Mengambil nama bucket publik yang menampung berkas
            $bucket = (string) config('services.supabase.bucket_public', 'public-assets');
            // Menyusun awalan URL publik objek Supabase untuk mengekstrak path objeknya
            $publicPrefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

            // Memeriksa apakah path gambar tersimpan memang berasal dari bucket publik proyek ini
            if (str_starts_with($storedPath, $publicPrefix)) {
                // Mengambil path relatif objek di dalam bucket
                $objectPath = substr($storedPath, strlen($publicPrefix));
                // Menghapus objek publik dari Supabase Storage
                $this->deleteFromSupabaseBucket($bucket, $objectPath);
            }
        }
    }

    // Menghapus foto KTP privat dari Supabase Storage atau disk lokal saat masa retensi berakhir
    public function deletePrivateKtp(?string $ktpPath): void
    {
        // Melewati proses jika tidak ada path KTP tersimpan
        if (! is_string($ktpPath) || $ktpPath === '') {
            // Tidak ada berkas KTP yang perlu dihapus
            return;
        }

        // Menghapus objek KTP dari bucket privat Supabase apabila berawalan supabase:
        if (str_starts_with($ktpPath, 'supabase:') && $this->isConfigured()) {
            // Mengambil path objek KTP di dalam bucket privat
            $objectPath = substr($ktpPath, strlen('supabase:'));
            // Mengambil nama bucket privat KTP
            $bucket = (string) config('services.supabase.bucket_ktp', 'ktp-private');
            // Menghapus objek KTP dari bucket privat Supabase
            $this->deleteFromSupabaseBucket($bucket, $objectPath);

            // Mengakhiri fungsi setelah penghapusan Supabase selesai
            return;
        }

        // Menentukan path relatif di disk local privat
        $objectPath = str_starts_with($ktpPath, 'local:')
            ? substr($ktpPath, strlen('local:'))
            : $ktpPath;

        // Menghapus berkas KTP dari penyimpanan privat lokal
        Storage::disk('local')->delete($objectPath);
    }

    // Mengompres gambar KTP memakai ekstensi GD PHP agar ukuran file jauh lebih kecil namun tetap tajam
    private function compressPrivateKtp(UploadedFile $file): array
    {
        // Membaca isi biner mentah gambar unggahan warga
        $rawBytes = $file->get();
        // Menentukan ekstensi dan tipe MIME asli sebagai cadangan jika kompresi dilewati
        $originalExtension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        // Menentukan tipe MIME asli gambar
        $originalMime = $file->getMimeType() ?: 'image/jpeg';

        // Mengembalikan berkas asli secara aman apabila fungsi ekstensi GD tidak tersedia
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagejpeg')) {
            // Tetap menyimpan gambar asli tanpa menggagalkan pengajuan warga
            return ['bytes' => $rawBytes, 'mime' => $originalMime, 'extension' => $originalExtension];
        }

        // Mengubah biner gambar menjadi objek gambar GD
        $sourceImage = @imagecreatefromstring($rawBytes);
        // Mengembalikan berkas asli jika GD gagal membaca gambar
        if ($sourceImage === false) {
            // Tetap memakai biner asli agar proses tidak gagal
            return ['bytes' => $rawBytes, 'mime' => $originalMime, 'extension' => $originalExtension];
        }

        // Membaca lebar dan tinggi asli gambar KTP dalam piksel
        $sourceWidth = imagesx($sourceImage);
        // Membaca tinggi asli gambar KTP dalam piksel
        $sourceHeight = imagesy($sourceImage);
        // Menentukan sisi terpanjang untuk menghitung skala pengecilan proporsional
        $longestSide = max($sourceWidth, $sourceHeight);
        // Menghitung rasio pengecilan hanya bila dimensi melebihi batas maksimal 1280 piksel
        $scale = $longestSide > self::KTP_MAX_DIMENSION ? (self::KTP_MAX_DIMENSION / $longestSide) : 1.0;
        // Menghitung lebar target minimal 1 piksel
        $targetWidth = max(1, (int) round($sourceWidth * $scale));
        // Menghitung tinggi target minimal 1 piksel
        $targetHeight = max(1, (int) round($sourceHeight * $scale));

        // Membuat kanvas gambar baru berwarna penuh dengan latar putih untuk gambar PNG transparan
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        // Menyiapkan warna putih bersih sebagai latar dasar
        $white = imagecolorallocate($canvas, 255, 255, 255);
        // Mengisi seluruh kanvas dengan warna putih sebelum menyalin gambar
        imagefill($canvas, 0, 0, $white);
        // Menyalin serta mengubah ukuran gambar asli ke kanvas dengan kualitas halus
        imagecopyresampled($canvas, $sourceImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $sourceWidth, $sourceHeight);

        // Menangkap hasil penyandian JPEG terkompresi ke buffer memori
        ob_start();
        // Menyimpan kanvas ke format JPEG dengan kualitas 75 untuk efisiensi kuota Supabase
        imagejpeg($canvas, null, self::KTP_JPEG_QUALITY);
        // Mengambil hasil biner JPEG dari buffer output
        $compressedBytes = ob_get_clean();

        // Membebaskan referensi objek gambar GD dari memori setelah penyandian selesai
        unset($sourceImage, $canvas);

        // Memakai hasil JPEG terkompresi apabila ukuran dimensi diperkecil atau ukuran berkas lebih hemat (sekaligus menghapus metadata EXIF)
        if (is_string($compressedBytes) && $compressedBytes !== '' && ($scale < 1.0 || strlen($compressedBytes) <= strlen($rawBytes))) {
            // Mengembalikan biner JPEG terkompresi beserta tipe MIME dan ekstensi jpg
            return ['bytes' => $compressedBytes, 'mime' => 'image/jpeg', 'extension' => 'jpg'];
        }

        // Mengembalikan berkas asli apabila ukurannya sudah lebih kecil dari hasil JPEG
        return ['bytes' => $rawBytes, 'mime' => $originalMime, 'extension' => $originalExtension];
    }

    // Membentuk path objek acak berbasis UUID agar nama berkas asli warga tidak pernah terekspos
    private function buildObjectPath(string $folder, string $extension): string
    {
        // Membersihkan garis miring berlebih pada nama folder
        $cleanFolder = trim($folder, '/');

        // Mengembalikan kombinasi folder dan nama acak UUID beserta ekstensi
        return $cleanFolder . '/' . Str::uuid() . '.' . $extension;
    }

    // Helper bersama untuk mengunggah berkas biner ke bucket Supabase Storage tertentu
    private function uploadToSupabaseBucket(string $bytes, string $mimeType, string $bucket, string $objectPath): void
    {
        // Mengambil URL dasar proyek Supabase
        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        // Mengambil kunci service_role server
        $serviceKey = (string) config('services.supabase.service_role_key');

        // Mengirim isi berkas gambar langsung ke endpoint objek Supabase Storage
        $response = Http::withHeaders([
            // Menyertakan token otorisasi service_role Supabase
            'Authorization' => 'Bearer ' . $serviceKey,
            // Menyertakan header apikey yang diwajibkan oleh gateway Supabase
            'apikey' => $serviceKey,
            // Mengizinkan penimpaan jika path objek sama
            'x-upsert' => 'true',
        ])
            // Menentukan tipe konten biner gambar sesuai berkas unggahan
            ->withBody($bytes, $mimeType)
            // Mengirim permintaan POST ke endpoint unggah objek bucket tujuan
            ->post("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

        // Menghentikan proses dengan pesan jelas apabila Supabase menolak unggahan
        if ($response->failed()) {
            // Melempar pengecualian agar controller bisa memberi umpan balik error
            throw new RuntimeException('Gagal mengunggah berkas ke Supabase Storage.');
        }
    }

    // Helper bersama untuk menghapus objek dari bucket Supabase Storage tertentu
    private function deleteFromSupabaseBucket(string $bucket, string $objectPath): void
    {
        // Mengambil URL dasar proyek Supabase
        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        // Mengambil kunci service_role server
        $serviceKey = (string) config('services.supabase.service_role_key');

        // Mengirim permintaan DELETE ke API Supabase Storage
        Http::withHeaders([
            // Token otorisasi penghapusan objek
            'Authorization' => 'Bearer ' . $serviceKey,
            // Header apikey gateway Supabase
            'apikey' => $serviceKey,
        ])->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
    }
}
