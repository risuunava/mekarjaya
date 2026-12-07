{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser untuk halaman booking lapangan dan aula --}}
@section('title', 'Booking Lapangan & Aula | Desa Mekarjaya')

{{-- Membuka blok konten utama form booking fasilitas desa --}}
@section('content')
    {{-- Bagian kepala halaman booking berwarna gelap dengan garis aksen merah tua --}}
    <section class="border-b border-slate-200 bg-slate-950 text-white">
        {{-- Kontainer pembatas lebar header halaman booking --}}
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            {{-- Breadcrumb navigasi kembali ke beranda --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400" aria-label="Breadcrumb">
                {{-- Tautan ke halaman beranda --}}
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                {{-- Pemisah hierarki rute --}}
                <span>/</span>
                {{-- Nama halaman aktif --}}
                <span class="font-medium text-slate-200">Booking Tempat &amp; Fasilitas</span>
            </nav>
            {{-- Blok judul halaman booking dengan garis tepi merah tua --}}
            <div class="mt-5 max-w-2xl border-l-4 border-desa-crimson pl-5">
                {{-- Label keterangan layanan warga tanpa login --}}
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-300">
                    Layanan Warga Tanpa Login
                </p>
                {{-- Judul utama halaman form booking --}}
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-4xl">
                    Booking Lapangan &amp; Aula Desa
                </h1>
                {{-- Penjelasan singkat fungsi form dan aturan jadwal anti-bentrok --}}
                <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                    Ajukan peminjaman Lapangan Desa atau Aula Balai Desa secara online. Sistem otomatis menolak jadwal yang bentrok dengan pemesanan yang sudah disetujui.
                </p>
            </div>
        </div>
    </section>

    {{-- Bagian formulir booking dan daftar jadwal yang sudah disetujui --}}
    <section class="bg-desa-sand py-12 sm:py-16">
        {{-- Kontainer pembatas lebar form dan panel jadwal --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Grid dua kolom responsif: formulir utama di kiri dan jadwal terpakai di kanan --}}
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Kolom utama formulir pengajuan booking fasilitas --}}
                <div class="lg:col-span-8">
                    {{-- Menampilkan banner hijau apabila pengajuan booking berhasil dikirim --}}
                    @if (session('status'))
                        {{-- Kotak notifikasi sukses bersudut siku dengan ikon centang Feather --}}
                        <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm font-medium text-emerald-900" role="status">
                            {{-- Ikon Feather centang --}}
                            <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
                            {{-- Pesan konfirmasi pengiriman booking --}}
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- Menampilkan kotak peringatan apabila validasi, bentrok jadwal, atau batas spam terpicu --}}
                    @if ($errors->any())
                        {{-- Kotak error merah bersudut siku di atas form --}}
                        <div class="mb-6 border border-red-300 bg-red-50 p-4 text-sm text-red-900" role="alert">
                            {{-- Judul singkat kotak peringatan --}}
                            <p class="font-semibold">Mohon periksa kembali isian Anda:</p>
                            {{-- Daftar pesan error validasi agar pemohon tahu bagian yang perlu diperbaiki --}}
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                                {{-- Melakukan perulangan untuk setiap pesan kesalahan --}}
                                @foreach ($errors->all() as $error)
                                    {{-- Mencetak satu pesan kesalahan --}}
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulir pengajuan booking dengan metode POST, CSRF, dan unggahan KTP --}}
                    <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" class="border border-slate-200 border-t-4 border-t-desa-crimson bg-white p-6 sm:p-8">
                        {{-- Menyertakan token CSRF wajib Laravel --}}
                        @csrf
                        {{-- Judul bagian isi formulir --}}
                        <h2 class="text-lg font-semibold text-slate-950">Data Pemohon &amp; Jadwal Pemakaian</h2>
                        {{-- Keterangan ringkas pengisian kolom wajib --}}
                        <p class="mt-1 text-xs text-slate-500">Pastikan waktu selesai lebih akhir dari waktu mulai dan tidak bertabrakan dengan jadwal yang sudah disetujui.</p>

                        {{-- Kelompok input form tersusun rapi secara vertikal --}}
                        <div class="mt-6 space-y-5">
                            {{-- Kolom pilihan tempat fasilitas desa --}}
                            <div>
                                {{-- Label dropdown tempat fasilitas --}}
                                <label for="venue_id" class="block text-sm font-medium text-slate-800">Pilih Tempat</label>
                                {{-- Dropdown fasilitas dari tabel venues --}}
                                <select id="venue_id" name="venue_id" required class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                    {{-- Opsi bawaan sebelum pemohon memilih tempat --}}
                                    <option value="">Pilih Lapangan atau Aula</option>
                                    {{-- Melakukan perulangan untuk setiap tempat dari tabel venues --}}
                                    @foreach ($venues as $venue)
                                        {{-- Opsi tempat dengan nilai lama terjaga bila validasi gagal --}}
                                        <option value="{{ $venue->id }}" @selected((string) old('venue_id') === (string) $venue->id)>{{ $venue->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Grid dua kolom untuk waktu mulai dan waktu selesai pemakaian --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                {{-- Kolom input tanggal dan jam mulai --}}
                                <div>
                                    {{-- Label waktu mulai --}}
                                    <label for="mulai" class="block text-sm font-medium text-slate-800">Waktu Mulai</label>
                                    {{-- Input datetime-local untuk memilih tanggal dan jam mulai --}}
                                    <input id="mulai" name="mulai" type="datetime-local" value="{{ old('mulai') }}" required class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                </div>
                                {{-- Kolom input tanggal dan jam selesai --}}
                                <div>
                                    {{-- Label waktu selesai --}}
                                    <label for="selesai" class="block text-sm font-medium text-slate-800">Waktu Selesai</label>
                                    {{-- Input datetime-local untuk memilih tanggal dan jam selesai --}}
                                    <input id="selesai" name="selesai" type="datetime-local" value="{{ old('selesai') }}" required class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                </div>
                            </div>

                            {{-- Grid dua kolom untuk nama pemohon dan nomor WhatsApp --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                {{-- Kolom input nama lengkap pemohon --}}
                                <div>
                                    {{-- Label nama pemohon --}}
                                    <label for="nama" class="block text-sm font-medium text-slate-800">Nama Pemohon / Penanggung Jawab</label>
                                    {{-- Input teks nama pemohon --}}
                                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Siti Aminah" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                </div>
                                {{-- Kolom input nomor WhatsApp aktif --}}
                                <div>
                                    {{-- Label nomor WhatsApp --}}
                                    <label for="wa" class="block text-sm font-medium text-slate-800">Nomor WhatsApp</label>
                                    {{-- Input nomor telepon/WhatsApp untuk konfirmasi persetujuan --}}
                                    <input id="wa" name="wa" type="text" value="{{ old('wa') }}" required maxlength="20" placeholder="Contoh: 081312345678" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                                </div>
                            </div>

                            {{-- Kolom input alamat domisili pemohon --}}
                            <div>
                                {{-- Label kolom alamat --}}
                                <label for="alamat" class="block text-sm font-medium text-slate-800">Alamat Lengkap (RT / RW / Dusun)</label>
                                {{-- Input teks alamat pemohon --}}
                                <input id="alamat" name="alamat" type="text" value="{{ old('alamat') }}" required maxlength="255" placeholder="Contoh: RT 02 / RW 01, Dusun Krajan, Desa Mekarjaya" class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">
                            </div>

                            {{-- Kolom textarea keperluan acara peminjaman tempat --}}
                            <div>
                                {{-- Label kolom keperluan acara --}}
                                <label for="keperluan" class="block text-sm font-medium text-slate-800">Keperluan Acara</label>
                                {{-- Textarea uraian singkat kegiatan yang akan dilaksanakan --}}
                                <textarea id="keperluan" name="keperluan" rows="4" required maxlength="1000" placeholder="Contoh: Rapat koordinasi Karang Taruna atau latihan voli pemuda RW 02..." class="mt-1.5 block w-full border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none focus:ring-2 focus:ring-desa-crimson/20">{{ old('keperluan') }}</textarea>
                            </div>

                            {{-- Kolom unggah foto KTP ke bucket privat --}}
                            <div>
                                {{-- Label kolom unggah foto KTP --}}
                                <label for="ktp" class="block text-sm font-medium text-slate-800">Foto KTP Penanggung Jawab</label>
                                {{-- Input unggah file khusus gambar JPG atau PNG --}}
                                <input id="ktp" name="ktp" type="file" required accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
                                {{-- Keterangan batas ukuran dan keamanan demo dengan KTP dummy --}}
                                <p class="mt-1.5 text-xs text-slate-500">Hanya format JPG atau PNG, maksimal 2 MB. Untuk demo atau uji coba gunakan gambar KTP dummy.</p>
                            </div>

                            {{-- Kotak pernyataan persetujuan penggunaan data pribadi wajib PRD --}}
                            <div class="border border-slate-200 bg-slate-50 p-4">
                                {{-- Label pembungkus checkbox persetujuan data --}}
                                <label for="persetujuan" class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                                    {{-- Checkbox persetujuan penggunaan data bersudut siku --}}
                                    <input id="persetujuan" name="persetujuan" type="checkbox" value="1" @checked(old('persetujuan')) required class="mt-0.5 h-4 w-4 shrink-0 border-slate-300 text-desa-crimson focus:ring-desa-crimson">
                                    {{-- Kalimat persetujuan penggunaan data sesuai ketentuan keamanan PRD --}}
                                    <span>
                                        Saya menyetujui penggunaan data diri dan foto KTP ini oleh Pemerintah Desa Mekarjaya untuk keperluan verifikasi dan penjadwalan pemakaian fasilitas desa.
                                    </span>
                                </label>
                            </div>

                            {{-- Baris tombol kirim pengajuan booking --}}
                            <div class="pt-2">
                                {{-- Tombol kirim kotak tajam berwarna merah tua --}}
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark sm:w-auto">
                                    {{-- Ikon Feather kalender --}}
                                    <x-icon name="calendar" class="h-4 w-4" />
                                    {{-- Teks tombol kirim pengajuan booking --}}
                                    <span>Ajukan Booking</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Kolom samping berisi daftar jadwal yang sudah disetujui dan info keamanan KTP --}}
                <aside class="space-y-6 lg:col-span-4">
                    {{-- Kotak daftar jadwal dan status booking mendatang agar warga mengetahui ketersediaan tempat --}}
                    <div class="border border-slate-200 border-t-2 border-t-slate-900 bg-white p-6">
                        {{-- Baris ikon kalender Feather dan judul daftar booking --}}
                        <div class="flex items-center gap-2.5">
                            {{-- Ikon Feather kalender --}}
                            <x-icon name="calendar" class="h-4 w-4 text-desa-crimson" />
                            {{-- Judul kotak daftar booking dan status --}}
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Jadwal &amp; Status Booking</h2>
                        </div>
                        {{-- Penjelasan singkat agar warga memeriksa jadwal yang sudah terisi atau sedang menunggu --}}
                        <p class="mt-2 text-xs text-slate-500">Periksa jadwal berikut agar Anda tahu tempat dan waktu yang sudah dipesan atau sedang menunggu persetujuan.</p>

                        {{-- Daftar booking mendatang dari database atau pesan kosong jika belum ada --}}
                        @if ($publicBookings->isNotEmpty())
                            {{-- Daftar vertikal jadwal dan status booking --}}
                            <ul class="mt-4 divide-y divide-slate-100 border-t border-slate-100 text-xs">
                                {{-- Melakukan perulangan untuk setiap booking mendatang --}}
                                @foreach ($publicBookings as $schedule)
                                    {{-- Menentukan warna badge berdasarkan status pengajuan booking --}}
                                    @php
                                        // Memilih kelas warna badge sesuai status menunggu, disetujui, atau ditolak
                                        $badgeClass = match ($schedule->status) {
                                            'disetujui' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                                            default => 'bg-amber-50 text-amber-800 border-amber-200',
                                        };
                                    @endphp
                                    {{-- Baris jadwal dan status untuk satu pemesanan --}}
                                    <li class="py-3">
                                        {{-- Baris atas berisi nama tempat dan badge status booking --}}
                                        <div class="flex items-center justify-between gap-2">
                                            {{-- Nama tempat fasilitas yang dipesan --}}
                                            <p class="font-semibold text-slate-900">{{ $schedule->venue?->nama ?? 'Fasilitas Desa' }}</p>
                                            {{-- Badge status pengajuan booking --}}
                                            <span class="border px-2 py-0.5 text-[11px] font-semibold uppercase {{ $badgeClass }}">
                                                {{ $schedule->status }}
                                            </span>
                                        </div>
                                        {{-- Rentang tanggal dan jam mulai sampai selesai --}}
                                        <p class="mt-1 text-slate-600">{{ $schedule->mulai?->translatedFormat('d M Y H:i') }} s.d. {{ $schedule->selesai?->translatedFormat('d M Y H:i') }}</p>
                                        {{-- Ringkasan keperluan acara tanpa menampilkan data pribadi pemohon --}}
                                        <p class="mt-0.5 text-slate-500">{{ \Illuminate\Support\Str::limit($schedule->keperluan, 60) }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            {{-- Pesan bila belum ada jadwal booking mendatang --}}
                            <p class="mt-4 border-t border-slate-100 pt-4 text-xs text-slate-500">
                                Belum ada pengajuan booking untuk beberapa hari ke depan.
                            </p>
                        @endif
                    </div>

                    {{-- Kotak penjelasan keamanan foto KTP pemohon --}}
                    <div class="border border-slate-200 bg-white p-6">
                        {{-- Baris ikon gembok Feather dan judul keamanan KTP --}}
                        <div class="flex items-center gap-2.5">
                            {{-- Ikon Feather gembok keamanan --}}
                            <x-icon name="lock" class="h-4 w-4 text-desa-crimson" />
                            {{-- Judul kotak keamanan privasi KTP --}}
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-950">Keamanan Foto KTP</h2>
                        </div>
                        {{-- Penjelasan singkat perlindungan KTP di bucket privat --}}
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Foto KTP disimpan di ruang privat, dikompres otomatis, dan hanya dapat dilihat oleh admin desa melalui tautan berdurasi singkat.
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
