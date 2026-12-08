{{-- Mewarisi layout panel admin dengan sidebar dan header navigasi --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk manajemen UMKM Wanita --}}
@section('title', 'Kelola UMKM Wanita | Admin Desa Mekarjaya')

{{-- Menentukan judul halaman di bagian atas panel admin --}}
@section('page_title', 'Manajemen UMKM Wanita')

{{-- Membuka blok konten utama manajemen UMKM admin --}}
@section('content')
    {{-- Menampilkan notifikasi sukses setelah persetujuan atau penolakan UMKM --}}
    @if (session('status'))
        {{-- Kotak notifikasi hijau kotak tajam --}}
        <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-900">
            {{-- Ikon Feather centang --}}
            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Teks pesan sukses --}}
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Menampilkan pesan error jika ada masalah akses KTP --}}
    @if ($errors->any())
        {{-- Kotak peringatan merah kotak tajam --}}
        <div class="mb-6 border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
            {{-- Pesan kesalahan pertama --}}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Baris empat kartu ringkasan jumlah UMKM dan produk --}}
    <section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Kartu total pendaftar UMKM --}}
        <div class="border border-slate-200 border-t-2 border-t-slate-900 bg-white p-5">
            {{-- Label kartu --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pendaftar</p>
            {{-- Angka total pendaftar --}}
            <p class="mt-2 text-2xl font-bold text-slate-950">{{ $counts['total'] }}</p>
        </div>
        {{-- Kartu jumlah UMKM menunggu verifikasi --}}
        <div class="border border-slate-200 border-t-2 border-t-amber-500 bg-white p-5">
            {{-- Label kartu --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</p>
            {{-- Angka menunggu verifikasi --}}
            <p class="mt-2 text-2xl font-bold text-amber-700">{{ $counts['menunggu'] }}</p>
        </div>
        {{-- Kartu jumlah UMKM yang disetujui --}}
        <div class="border border-slate-200 border-t-2 border-t-emerald-600 bg-white p-5">
            {{-- Label kartu --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">UMKM Disetujui</p>
            {{-- Angka UMKM disetujui --}}
            <p class="mt-2 text-2xl font-bold text-emerald-700">{{ $counts['disetujui'] }}</p>
        </div>
        {{-- Kartu total produk terdaftar --}}
        <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-5">
            {{-- Label kartu --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Produk</p>
            {{-- Angka total produk --}}
            <p class="mt-2 text-2xl font-bold text-desa-crimson">{{ $counts['produk'] }}</p>
        </div>
    </section>

    {{-- Bagian utama tabel daftar pengajuan UMKM Wanita --}}
    <section class="border border-slate-200 bg-white">
        {{-- Baris pencarian dan filter status UMKM --}}
        <div class="border-b border-slate-200 p-5">
            {{-- Formulir GET pencarian dan filter status --}}
            <form method="GET" action="{{ route('admin.umkm.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                {{-- Kolom input pencarian dan pilihan status --}}
                <div class="flex flex-1 flex-col gap-3 sm:flex-row">
                    {{-- Input teks pencarian nama usaha, pemilik, atau WA --}}
                    <input name="q" type="text" value="{{ $search }}" placeholder="Cari nama usaha, pemilik, atau nomor WA..." class="w-full border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none sm:max-w-sm">
                    {{-- Dropdown filter status UMKM --}}
                    <select name="status" class="border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi semua status --}}
                        <option value="semua" @selected($statusFilter === 'semua')>Semua Status</option>
                        {{-- Opsi menunggu --}}
                        <option value="menunggu" @selected($statusFilter === 'menunggu')>Menunggu</option>
                        {{-- Opsi disetujui --}}
                        <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui</option>
                        {{-- Opsi ditolak --}}
                        <option value="ditolak" @selected($statusFilter === 'ditolak')>Ditolak</option>
                    </select>
                </div>
                {{-- Tombol terapkan filter --}}
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-desa-crimson">
                    {{-- Ikon Feather pencarian --}}
                    <x-icon name="search" class="h-3.5 w-3.5" />
                    {{-- Teks tombol filter --}}
                    <span>Terapkan</span>
                </button>
            </form>
        </div>

        {{-- Pembungkus tabel agar responsif pada layar kecil --}}
        <div class="overflow-x-auto">
            {{-- Peta warna badge status UMKM --}}
            @php($statusStyles = ['menunggu' => 'bg-amber-50 text-amber-800 border-amber-300', 'disetujui' => 'bg-emerald-50 text-emerald-800 border-emerald-300', 'ditolak' => 'bg-rose-50 text-rose-800 border-rose-300'])
            {{-- Tabel daftar pendaftaran UMKM Wanita --}}
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                {{-- Kepala kolom tabel UMKM --}}
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    {{-- Baris judul kolom --}}
                    <tr>
                        {{-- Kolom nama usaha dan pemilik --}}
                        <th scope="col" class="px-5 py-3.5">Usaha &amp; Pemilik</th>
                        {{-- Kolom kontak WhatsApp dan alamat --}}
                        <th scope="col" class="px-5 py-3.5">WhatsApp &amp; Alamat</th>
                        {{-- Kolom jumlah produk --}}
                        <th scope="col" class="px-5 py-3.5">Produk</th>
                        {{-- Kolom tautan KTP --}}
                        <th scope="col" class="px-5 py-3.5">KTP</th>
                        {{-- Kolom status verifikasi --}}
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        {{-- Kolom aksi admin --}}
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi Admin</th>
                    </tr>
                </thead>
                {{-- Isi baris tabel UMKM --}}
                <tbody class="divide-y divide-slate-100 bg-white">
                    {{-- Perulangan setiap pendaftaran UMKM --}}
                    @forelse ($umkms as $umkm)
                        {{-- Baris satu UMKM --}}
                        <tr class="hover:bg-slate-50/70">
                            {{-- Kolom nama usaha dan pemilik --}}
                            <td class="px-5 py-4">
                                {{-- Nama usaha UMKM --}}
                                <p class="font-semibold text-slate-950">{{ $umkm->nama_usaha }}</p>
                                {{-- Nama pemilik usaha --}}
                                <p class="mt-0.5 text-xs text-slate-500">Pemilik: {{ $umkm->pemilik }}</p>
                            </td>
                            {{-- Kolom WhatsApp dan alamat usaha --}}
                            <td class="px-5 py-4">
                                {{-- Nomor WhatsApp penjual --}}
                                <p class="font-medium text-slate-800">{{ $umkm->wa }}</p>
                                {{-- Alamat usaha --}}
                                <p class="mt-0.5 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($umkm->alamat, 55) }}</p>
                            </td>
                            {{-- Kolom jumlah produk --}}
                            <td class="px-5 py-4">
                                {{-- Jumlah produk milik UMKM --}}
                                <span class="font-semibold text-slate-900">{{ $umkm->products_count }}</span>
                            </td>
                            {{-- Kolom tautan signed URL foto KTP --}}
                            <td class="px-5 py-4">
                                {{-- Tautan membuka KTP lewat signed URL 5 menit --}}
                                <a href="{{ route('admin.umkm.ktp', $umkm) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:border-slate-900 hover:text-slate-950">
                                    {{-- Ikon Feather tautan luar --}}
                                    <x-icon name="external-link" class="h-3 w-3" />
                                    {{-- Teks tombol lihat KTP --}}
                                    <span>Lihat KTP</span>
                                </a>
                            </td>
                            {{-- Kolom badge status UMKM --}}
                            <td class="px-5 py-4">
                                {{-- Badge status menunggu, disetujui, atau ditolak --}}
                                <span class="border px-2.5 py-1 text-xs font-semibold uppercase {{ $statusStyles[$umkm->status] ?? 'bg-slate-100 text-slate-700 border-slate-300' }}">
                                    {{ $umkm->status }}
                                </span>
                            </td>
                            {{-- Kolom tombol Setujui, Tolak, dan Kelola Produk --}}
                            <td class="px-5 py-4 text-right">
                                {{-- Kelompok tombol aksi sejajar --}}
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    {{-- Tombol Setujui jika belum disetujui --}}
                                    @if ($umkm->status !== 'disetujui')
                                        {{-- Formulir PATCH untuk menyetujui UMKM --}}
                                        <form method="POST" action="{{ route('admin.umkm.status', $umkm) }}">
                                            {{-- Token keamanan CSRF --}}
                                            @csrf
                                            {{-- Spoofing metode PATCH --}}
                                            @method('PATCH')
                                            {{-- Input tersembunyi status disetujui --}}
                                            <input type="hidden" name="status" value="disetujui">
                                            {{-- Tombol Setujui --}}
                                            <button type="submit" class="border border-emerald-300 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Tombol Tolak jika belum ditolak --}}
                                    @if ($umkm->status !== 'ditolak')
                                        {{-- Formulir PATCH untuk menolak UMKM --}}
                                        <form method="POST" action="{{ route('admin.umkm.status', $umkm) }}">
                                            {{-- Token keamanan CSRF --}}
                                            @csrf
                                            {{-- Spoofing metode PATCH --}}
                                            @method('PATCH')
                                            {{-- Input tersembunyi status ditolak --}}
                                            <input type="hidden" name="status" value="ditolak">
                                            {{-- Tombol Tolak --}}
                                            <button type="submit" class="border border-rose-300 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Tombol menuju halaman kelola produk UMKM ini --}}
                                    <a href="{{ route('admin.umkm.products', $umkm) }}" class="inline-flex items-center gap-1.5 bg-desa-crimson px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">
                                        {{-- Ikon Feather tas belanja --}}
                                        <x-icon name="shopping-bag" class="h-3.5 w-3.5" />
                                        {{-- Teks tombol kelola produk --}}
                                        <span>Kelola Produk</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- Baris kosong jika belum ada pendaftaran UMKM --}}
                        <tr>
                            {{-- Sel teks kosong --}}
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">
                                Belum ada pendaftaran UMKM yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Navigasi paginasi jika data UMKM lebih dari satu halaman --}}
        @if ($umkms->hasPages())
            {{-- Pembungkus tautan halaman --}}
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $umkms->links() }}
            </div>
        @endif
    </section>
@endsection
