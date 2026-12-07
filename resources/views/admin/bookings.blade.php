{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar tetap dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk halaman booking fasilitas --}}
@section('title', 'Booking Lapangan & Aula | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Booking Lapangan & Aula')

{{-- Menentukan subjudul singkat halaman booking fasilitas --}}
@section('page-subtitle', 'Tinjau pengajuan sewa fasilitas dari database, buka KTP via signed URL, dan setujui atau tolak')

{{-- Membuka blok konten utama halaman booking fasilitas --}}
@section('content')
    {{-- Grid tiga kartu ringkasan status pengajuan booking nyata dari database --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan status booking">
        {{-- Kartu jumlah pengajuan booking berstatus menunggu --}}
        <div class="border border-slate-200 border-t-2 border-t-amber-500 bg-white p-5">
            {{-- Label status menunggu konfirmasi --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Persetujuan</p>
            {{-- Angka jumlah booking menunggu dari tabel bookings --}}
            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $bookingSummary['menunggu'] }}</p>
            {{-- Keterangan singkat status menunggu --}}
            <p class="mt-1 text-xs text-slate-600">Perlu konfirmasi jadwal agar tidak bentrok</p>
        </div>
        {{-- Kartu jumlah jadwal booking berstatus disetujui --}}
        <div class="border border-slate-200 border-t-2 border-t-emerald-600 bg-white p-5">
            {{-- Label status disetujui --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jadwal Disetujui</p>
            {{-- Angka jumlah booking disetujui dari tabel bookings --}}
            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $bookingSummary['disetujui'] }}</p>
            {{-- Keterangan singkat status disetujui --}}
            <p class="mt-1 text-xs text-slate-600">Jadwal resmi terpakai warga</p>
        </div>
        {{-- Kartu jumlah pengajuan booking berstatus ditolak --}}
        <div class="border border-slate-200 border-t-2 border-t-red-600 bg-white p-5">
            {{-- Label status ditolak --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pengajuan Ditolak</p>
            {{-- Angka jumlah booking ditolak dari tabel bookings --}}
            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $bookingSummary['ditolak'] }}</p>
            {{-- Keterangan singkat status ditolak --}}
            <p class="mt-1 text-xs text-slate-600">Tidak disetujui atau jadwal bentrok</p>
        </div>
    </section>

    {{-- Menampilkan notifikasi sukses saat admin berhasil menyetujui atau menolak booking --}}
    @if (session('status'))
        {{-- Banner notifikasi hijau bersudut siku --}}
        <div class="mt-6 flex items-center gap-2.5 border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">
            {{-- Ikon Feather centang --}}
            <x-icon name="check" class="h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Pesan konfirmasi keputusan booking --}}
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Menampilkan pesan error apabila persetujuan ditolak karena jadwal bentrok atau gagal membuka KTP --}}
    @if ($errors->any())
        {{-- Banner peringatan merah bersudut siku --}}
        <div class="mt-6 border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
            {{-- Menampilkan pesan kesalahan pertama --}}
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Tabel khusus booking lapangan dan aula dari database lengkap dengan search, filter, paginasi, KTP, dan CTA --}}
    <section class="mt-6 border border-slate-200 bg-white">
        {{-- Kepala kartu tabel booking beserta form pencarian dan filter --}}
        <div class="border-b border-slate-200 px-5 py-4">
            {{-- Baris judul tabel booking dan lencana total jadwal ditemukan --}}
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                {{-- Kolom kiri judul tabel booking --}}
                <div>
                    {{-- Judul daftar pengajuan dan jadwal booking fasilitas --}}
                    <h2 class="text-base font-semibold text-slate-950">Daftar Pengajuan &amp; Jadwal Booking</h2>
                    {{-- Penjelasan fungsi pencarian, anti-bentrok, dan tombol keputusan --}}
                    <p class="text-xs text-slate-500">Sistem otomatis menolak persetujuan apabila tempat dan waktu bentrok dengan jadwal disetujui lain</p>
                </div>
                {{-- Lencana kotak total data ditemukan --}}
                <span class="w-fit border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ $bookings->total() }} data ditemukan
                </span>
            </div>
            {{-- Form GET untuk pencarian kata kunci serta filter tempat dan status di database --}}
            <form action="{{ route('admin.bookings') }}" method="GET" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                {{-- Kolom input pencarian pemohon, alamat, WA, atau keperluan --}}
                <div class="relative sm:col-span-2">
                    {{-- Ikon Feather kaca pembesar --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather search --}}
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    {{-- Input search yang mempertahankan kata kunci saat berpindah halaman --}}
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pemohon, no. WA, atau keperluan..." aria-label="Cari pengajuan booking lapangan dan aula" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>
                {{-- Dropdown filter tempat fasilitas desa --}}
                <div class="relative">
                    {{-- Ikon Feather filter tempat --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather filter --}}
                        <x-icon name="filter" class="h-4 w-4" />
                    </span>
                    {{-- Pilihan tempat fasilitas umum desa dari tabel venues --}}
                    <select name="venue" aria-label="Filter berdasarkan tempat fasilitas" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-800 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi menampilkan seluruh tempat --}}
                        <option value="">Semua Tempat</option>
                        {{-- Melakukan perulangan untuk setiap tempat dari tabel venues --}}
                        @foreach ($venues as $venue)
                            {{-- Opsi tempat sesuai ID venue --}}
                            <option value="{{ $venue->id }}" @selected($venueFilter === (string) $venue->id)>{{ $venue->nama }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Dropdown filter status booking --}}
                <div>
                    {{-- Pilihan status persetujuan booking --}}
                    <select name="status" aria-label="Filter berdasarkan status booking" class="block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi menampilkan seluruh status booking --}}
                        <option value="">Semua Status</option>
                        {{-- Opsi status menunggu --}}
                        <option value="menunggu" @selected($statusFilter === 'menunggu')>Menunggu</option>
                        {{-- Opsi status disetujui --}}
                        <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                        {{-- Opsi status ditolak --}}
                        <option value="ditolak" @selected($statusFilter === 'ditolak')>Ditolak</option>
                    </select>
                </div>
                {{-- Kelompok tombol terapkan filter dan reset --}}
                <div class="flex items-center gap-2">
                    {{-- Tombol submit pencarian dan filter --}}
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-1.5 bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                        {{-- Ikon Feather search --}}
                        <x-icon name="search" class="h-4 w-4" />
                        {{-- Label tombol terapkan --}}
                        <span>Terapkan</span>
                    </button>
                    {{-- Menampilkan tombol reset jika ada filter atau pencarian aktif --}}
                    @if ($search !== '' || $venueFilter !== '' || $statusFilter !== '')
                        {{-- Tautan kembali ke daftar tanpa filter --}}
                        <a href="{{ route('admin.bookings') }}" class="inline-flex items-center justify-center border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Pembungkus tabel agar dapat digulir horizontal di ponsel --}}
        <div class="overflow-x-auto">
            {{-- Peta warna badge Tailwind untuk ketiga status baku booking --}}
            @php($statusStyles = ['menunggu' => 'bg-amber-50 text-amber-800 ring-amber-600/20', 'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'ditolak' => 'bg-red-50 text-red-700 ring-red-600/20'])
            {{-- Tabel daftar pengajuan booking fasilitas desa dari database --}}
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                {{-- Kepala kolom tabel booking --}}
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    {{-- Baris judul kolom booking --}}
                    <tr>
                        {{-- Kolom tempat fasilitas yang dipinjam --}}
                        <th scope="col" class="px-5 py-3.5">Tempat</th>
                        {{-- Kolom tanggal dan jam mulai sampai selesai --}}
                        <th scope="col" class="px-5 py-3.5">Jadwal</th>
                        {{-- Kolom nama pemohon dan nomor WhatsApp --}}
                        <th scope="col" class="px-5 py-3.5">Pemohon &amp; WA</th>
                        {{-- Kolom keperluan acara pemakaian fasilitas --}}
                        <th scope="col" class="px-5 py-3.5">Keperluan</th>
                        {{-- Kolom tautan aman signed URL foto KTP --}}
                        <th scope="col" class="px-5 py-3.5">KTP</th>
                        {{-- Kolom badge status booking --}}
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        {{-- Kolom tombol keputusan Setujui atau Tolak --}}
                        <th scope="col" class="px-5 py-3.5 text-right">Ubah Status</th>
                    </tr>
                </thead>
                {{-- Isi baris booking dari hasil paginasi tabel bookings --}}
                <tbody class="divide-y divide-slate-100 bg-white">
                    {{-- Melakukan perulangan untuk setiap pengajuan booking atau menampilkan pesan kosong --}}
                    @forelse ($bookings as $booking)
                        {{-- Baris satu pengajuan booking fasilitas --}}
                        <tr class="hover:bg-slate-50/70">
                            {{-- Sel nama fasilitas umum --}}
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-950">{{ $booking->venue?->nama ?? 'Fasilitas Desa' }}</td>
                            {{-- Sel jadwal waktu mulai hingga selesai --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-700">
                                {{-- Tanggal dan jam mulai --}}
                                <p class="font-medium text-slate-900">{{ $booking->mulai?->translatedFormat('d M Y, H:i') }}</p>
                                {{-- Tanggal dan jam selesai --}}
                                <p class="text-slate-500">s.d. {{ $booking->selesai?->translatedFormat('d M Y, H:i') }}</p>
                            </td>
                            {{-- Sel nama pemohon dan nomor WhatsApp --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Nama warga atau lembaga pemohon --}}
                                <p class="font-medium text-slate-900">{{ $booking->nama }}</p>
                                {{-- Nomor WhatsApp pemohon --}}
                                <p class="text-xs text-slate-500">{{ $booking->wa }}</p>
                            </td>
                            {{-- Sel keperluan acara pemakaian fasilitas --}}
                            <td class="min-w-[220px] px-5 py-3.5 text-slate-700">{{ $booking->keperluan }}</td>
                            {{-- Sel tombol buka KTP melalui signed URL berdurasi singkat --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Memeriksa apakah berkas KTP masih tersedia --}}
                                @if ($booking->ktp_path && ! $booking->ktp_deleted_at)
                                    {{-- Tautan menuju endpoint signed URL khusus admin di tab baru --}}
                                    <a href="{{ route('admin.bookings.ktp', $booking) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-800 transition hover:border-slate-900 hover:bg-slate-900 hover:text-white">
                                        {{-- Ikon Feather gembok keamanan KTP --}}
                                        <x-icon name="lock" class="h-3 w-3" />
                                        {{-- Teks tombol buka KTP --}}
                                        <span>Lihat KTP</span>
                                    </a>
                                @else
                                    {{-- Keterangan jika foto KTP telah dihapus sesuai retensi --}}
                                    <span class="text-xs text-slate-400">Dihapus</span>
                                @endif
                            </td>
                            {{-- Sel badge kotak status booking --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Badge status dengan warna sesuai status terbaru --}}
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusStyles[$booking->status] ?? 'bg-slate-100 text-slate-700 ring-slate-300' }}">
                                    {{-- Mencetak label status booking --}}
                                    {{ $booking->status }}
                                </span>
                            </td>
                            {{-- Sel tombol PATCH Setujui dan Tolak --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                {{-- Kelompok dua form PATCH terpisah untuk tombol Setujui dan Tolak --}}
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- Form PATCH menyetujui pengajuan booking --}}
                                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                        {{-- Token CSRF wajib Laravel --}}
                                        @csrf
                                        {{-- Metode HTTP PATCH --}}
                                        @method('PATCH')
                                        {{-- Nilai status tujuan disetujui --}}
                                        <input type="hidden" name="status" value="disetujui">
                                        {{-- Tombol CTA Setujui --}}
                                        <button type="submit" class="inline-flex items-center gap-1 border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-600 hover:text-white">
                                            {{-- Ikon Feather centang --}}
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                            {{-- Label tombol setujui --}}
                                            <span>Setujui</span>
                                        </button>
                                    </form>
                                    {{-- Form PATCH menolak pengajuan booking --}}
                                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                        {{-- Token CSRF wajib Laravel --}}
                                        @csrf
                                        {{-- Metode HTTP PATCH --}}
                                        @method('PATCH')
                                        {{-- Nilai status tujuan ditolak --}}
                                        <input type="hidden" name="status" value="ditolak">
                                        {{-- Tombol CTA Tolak --}}
                                        <button type="submit" class="inline-flex items-center gap-1 border border-red-300 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-800 transition hover:bg-red-600 hover:text-white">
                                            {{-- Ikon Feather silang --}}
                                            <x-icon name="x" class="h-3.5 w-3.5" />
                                            {{-- Label tombol tolak --}}
                                            <span>Tolak</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- Baris penanda kosong saat belum ada pengajuan booking atau filter tidak cocok --}}
                        <tr>
                            {{-- Menggabungkan ketujuh kolom untuk pesan kosong yang rapi --}}
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                Belum ada pengajuan booking yang masuk atau sesuai filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Baris paginasi bersudut siku di bagian bawah tabel booking --}}
        <div class="flex flex-col items-start justify-between gap-3 border-t border-slate-200 bg-slate-50 px-5 py-3.5 sm:flex-row sm:items-center">
            {{-- Teks rentang jadwal yang sedang tampil --}}
            <p class="text-xs text-slate-600">
                {{-- Menampilkan angka rentang jika data tersedia, atau nol jika kosong --}}
                @if ($bookings->total() > 0)
                    Menampilkan {{ $bookings->firstItem() }} s.d. {{ $bookings->lastItem() }} dari {{ $bookings->total() }} data
                @else
                    Menampilkan 0 data
                @endif
            </p>
            {{-- Menampilkan tombol paginasi hanya jika jumlah halaman lebih dari satu --}}
            @if ($bookings->hasPages())
                {{-- Deretan tombol halaman tanpa border-radius --}}
                <div class="flex flex-wrap items-center gap-1">
                    {{-- Tombol menuju halaman sebelumnya atau nonaktif di halaman pertama --}}
                    @if ($bookings->onFirstPage())
                        {{-- Penanda nonaktif halaman sebelumnya --}}
                        <span class="inline-flex items-center gap-1 border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-400">
                            {{-- Ikon panah kiri --}}
                            <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                            <span>Sebelumnya</span>
                        </span>
                    @else
                        {{-- Tautan halaman sebelumnya --}}
                        <a href="{{ $bookings->previousPageUrl() }}" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                            {{-- Ikon panah kiri --}}
                            <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                            <span>Sebelumnya</span>
                        </a>
                    @endif

                    {{-- Melakukan perulangan nomor halaman yang tersedia --}}
                    @for ($page = 1; $page <= $bookings->lastPage(); $page++)
                        {{-- Menyorot nomor halaman aktif dengan warna merah tua --}}
                        <a href="{{ $bookings->url($page) }}" class="border px-2.5 py-1.5 text-xs font-semibold {{ $page === $bookings->currentPage() ? 'border-desa-crimson bg-desa-crimson text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' }}">
                            {{-- Mencetak angka halaman --}}
                            {{ $page }}
                        </a>
                    @endfor

                    {{-- Tombol menuju halaman berikutnya atau nonaktif di halaman terakhir --}}
                    @if ($bookings->hasMorePages())
                        {{-- Tautan halaman berikutnya --}}
                        <a href="{{ $bookings->nextPageUrl() }}" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                            <span>Berikutnya</span>
                            {{-- Ikon panah kanan --}}
                            <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                        </a>
                    @else
                        {{-- Penanda nonaktif halaman berikutnya --}}
                        <span class="inline-flex items-center gap-1 border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-400">
                            <span>Berikutnya</span>
                            {{-- Ikon panah kanan --}}
                            <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- Bagian kelola daftar tempat atau fasilitas yang dapat dibooking warga --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- Formulir tambah tempat booking baru --}}
        <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6 lg:col-span-5">
            {{-- Judul formulir tambah tempat --}}
            <h2 class="text-base font-semibold text-slate-950">Tambah Tempat Booking</h2>
            {{-- Keterangan singkat untuk admin --}}
            <p class="mt-1 text-xs text-slate-500">Tambahkan tempat atau fasilitas desa baru selain Lapangan dan Aula agar langsung muncul di pilihan booking warga.</p>

            {{-- Formulir pengiriman tempat baru --}}
            <form method="POST" action="{{ route('admin.bookings.venues.store') }}" class="mt-4 space-y-4">
                {{-- Token keamanan CSRF --}}
                @csrf

                {{-- Input nama tempat baru --}}
                <div>
                    {{-- Label input nama tempat --}}
                    <label for="venue_nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Tempat / Fasilitas</label>
                    {{-- Kolom teks nama tempat --}}
                    <input id="venue_nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Gedung Serbaguna atau GOR Desa" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Input deskripsi atau kapasitas tempat --}}
                <div>
                    {{-- Label input deskripsi tempat --}}
                    <label for="venue_deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Keterangan / Kapasitas (Opsional)</label>
                    {{-- Kolom teks deskripsi tempat --}}
                    <input id="venue_deskripsi" name="deskripsi" type="text" value="{{ old('deskripsi') }}" maxlength="255" placeholder="Contoh: Kapasitas 150 orang, tersedia kursi dan sound system" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>

                {{-- Tombol simpan tempat baru --}}
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                    {{-- Ikon Feather tambah --}}
                    <x-icon name="plus" class="h-4 w-4" />
                    {{-- Teks tombol tambah tempat --}}
                    <span>Tambah Tempat</span>
                </button>
            </form>
        </div>

        {{-- Daftar tempat yang sudah tersedia untuk booking --}}
        <div class="border border-slate-200 bg-white p-6 lg:col-span-7">
            {{-- Judul daftar tempat booking --}}
            <h2 class="text-base font-semibold text-slate-950">Daftar Tempat Tersedia ({{ $venues->count() }})</h2>
            {{-- Daftar vertikal tempat booking --}}
            <div class="mt-4 divide-y divide-slate-100">
                {{-- Perulangan setiap tempat --}}
                @foreach ($venues as $venue)
                    {{-- Baris satu tempat booking --}}
                    <div class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center sm:justify-between">
                        {{-- Informasi nama dan deskripsi tempat --}}
                        <div>
                            {{-- Nama tempat --}}
                            <p class="text-sm font-semibold text-slate-950">{{ $venue->nama }}</p>
                            {{-- Deskripsi tempat jika ada --}}
                            @if ($venue->deskripsi)
                                <p class="mt-0.5 text-xs text-slate-500">{{ $venue->deskripsi }}</p>
                            @endif
                        </div>

                        {{-- Tombol hapus tempat --}}
                        <form method="POST" action="{{ route('admin.bookings.venues.destroy', $venue) }}" onsubmit="return confirm('Hapus tempat ini?');" class="shrink-0">
                            {{-- Token keamanan CSRF --}}
                            @csrf
                            {{-- Spoofing metode DELETE --}}
                            @method('DELETE')
                            {{-- Tombol hapus kotak tajam --}}
                            <button type="submit" class="inline-flex items-center gap-1.5 border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 transition hover:bg-rose-100">
                                {{-- Teks tombol hapus --}}
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
