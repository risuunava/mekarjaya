{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar buka-tutup dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk halaman booking fasilitas --}}
@section('title', 'Booking Lapangan & Aula | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Booking Lapangan & Aula')

{{-- Menentukan subjudul singkat halaman booking fasilitas --}}
@section('page-subtitle', 'Tinjau pengajuan sewa fasilitas, cek jadwal, dan setujui atau tolak permintaan')

{{-- Membuka blok konten utama halaman booking fasilitas --}}
@section('content')
    {{-- Grid tiga kartu ringkasan status pengajuan booking fasilitas --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan status booking">
        {{-- Kartu jumlah pengajuan booking berstatus Menunggu --}}
        <div class="border border-slate-200 border-t-2 border-t-amber-500 bg-white p-5">
            {{-- Label status menunggu konfirmasi --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Persetujuan</p>
            {{-- Angka jumlah booking menunggu yang ikut terbarui otomatis --}}
            <p data-summary-value="booking-menunggu" class="mt-2 text-3xl font-semibold text-slate-950">{{ $bookingSummary['menunggu'] }}</p>
            {{-- Keterangan singkat status menunggu --}}
            <p class="mt-1 text-xs text-slate-600">Perlu konfirmasi jadwal agar tidak bentrok</p>
        </div>
        {{-- Kartu jumlah jadwal booking berstatus Disetujui --}}
        <div class="border border-slate-200 border-t-2 border-t-emerald-600 bg-white p-5">
            {{-- Label status disetujui --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jadwal Disetujui</p>
            {{-- Angka jumlah booking disetujui yang ikut terbarui otomatis --}}
            <p data-summary-value="booking-disetujui" class="mt-2 text-3xl font-semibold text-slate-950">{{ $bookingSummary['disetujui'] }}</p>
            {{-- Keterangan singkat status disetujui --}}
            <p class="mt-1 text-xs text-slate-600">Jadwal resmi terpakai warga</p>
        </div>
        {{-- Kartu jumlah pengajuan booking berstatus Ditolak --}}
        <div class="border border-slate-200 border-t-2 border-t-red-600 bg-white p-5">
            {{-- Label status ditolak --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pengajuan Ditolak</p>
            {{-- Angka jumlah booking ditolak yang ikut terbarui otomatis --}}
            <p data-summary-value="booking-ditolak" class="mt-2 text-3xl font-semibold text-slate-950">{{ $bookingSummary['ditolak'] }}</p>
            {{-- Keterangan singkat status ditolak --}}
            <p class="mt-1 text-xs text-slate-600">Tidak disetujui atau jadwal bentrok</p>
        </div>
    </section>

    {{-- Banner umpan balik singkat yang muncul saat admin menekan tombol Setujui atau Tolak --}}
    <div id="status-feedback-banner" class="mt-6 hidden items-center justify-between gap-3 border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status" aria-live="polite">
        {{-- Pesan konfirmasi perubahan status di sebelah kiri banner --}}
        <div class="flex items-center gap-2.5">
            {{-- Ikon Feather centang penanda status berhasil diubah --}}
            <x-icon name="check" class="h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Wadah teks dinamis keterangan booking dan status barunya --}}
            <span id="status-feedback-text">Status booking berhasil diperbarui.</span>
        </div>
        {{-- Tombol silang untuk menutup banner notifikasi --}}
        <button id="status-feedback-close" type="button" aria-label="Tutup notifikasi status" class="p-1 text-emerald-700 hover:bg-emerald-100">
            {{-- Ikon Feather silang --}}
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>

    {{-- Tabel khusus booking lapangan dan aula lengkap dengan search, filter tempat & status, paginasi, dan CTA --}}
    <section data-admin-table="bookings" data-page-size="5" class="mt-6 border border-slate-200 bg-white">
        {{-- Kepala kartu tabel booking beserta kontrol search dan filter --}}
        <div class="border-b border-slate-200 px-5 py-4">
            {{-- Baris judul tabel booking dan lencana jumlah jadwal ditemukan --}}
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                {{-- Kolom kiri judul tabel booking --}}
                <div>
                    {{-- Judul daftar pengajuan dan jadwal booking fasilitas --}}
                    <h2 class="text-base font-semibold text-slate-950">Daftar Pengajuan &amp; Jadwal Booking</h2>
                    {{-- Penjelasan fungsi pencarian, penyaringan tempat, dan tombol keputusan --}}
                    <p class="text-xs text-slate-500">Saring berdasarkan tempat atau status lalu klik Setujui atau Tolak pada kolom aksi</p>
                </div>
                {{-- Lencana kotak total jadwal ditemukan --}}
                <span data-table-total class="w-fit border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ count($bookings) }} data ditemukan
                </span>
            </div>
            {{-- Bar kontrol search dan dua dropdown filter tanpa border-radius --}}
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Kolom input pencarian teks pemohon, jadwal, atau keperluan --}}
                <div class="relative sm:col-span-2">
                    {{-- Ikon Feather kaca pembesar --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather search --}}
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    {{-- Input search untuk menyaring baris jadwal booking secara langsung --}}
                    <input type="search" data-table-search placeholder="Cari nama pemohon, jadwal, no. WA, atau keperluan..." aria-label="Cari pengajuan booking lapangan dan aula" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>
                {{-- Dropdown filter tempat fasilitas desa --}}
                <div class="relative">
                    {{-- Ikon Feather filter tempat --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather filter --}}
                        <x-icon name="filter" class="h-4 w-4" />
                    </span>
                    {{-- Pilihan tempat fasilitas umum desa --}}
                    <select data-table-filter="venue" aria-label="Filter berdasarkan tempat fasilitas" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-800 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi menampilkan seluruh tempat --}}
                        <option value="">Semua Tempat</option>
                        {{-- Opsi filter Lapangan Desa --}}
                        <option value="Lapangan Desa">Lapangan Desa</option>
                        {{-- Opsi filter Aula Balai Desa --}}
                        <option value="Aula Balai Desa">Aula Balai Desa</option>
                    </select>
                </div>
                {{-- Dropdown filter status booking --}}
                <div>
                    {{-- Pilihan status persetujuan booking --}}
                    <select data-table-filter="status" aria-label="Filter berdasarkan status booking" class="block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi menampilkan seluruh status booking --}}
                        <option value="">Semua Status</option>
                        {{-- Opsi filter status Menunggu --}}
                        <option value="Menunggu">Menunggu</option>
                        {{-- Opsi filter status Disetujui --}}
                        <option value="Disetujui">Disetujui</option>
                        {{-- Opsi filter status Ditolak --}}
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
        </div>
        {{-- Pembungkus tabel agar dapat digulir horizontal di ponsel --}}
        <div class="overflow-x-auto">
            {{-- Tabel daftar pengajuan booking fasilitas desa --}}
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                {{-- Kepala kolom tabel booking --}}
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    {{-- Baris judul kolom booking --}}
                    <tr>
                        {{-- Kolom tempat fasilitas yang dipinjam --}}
                        <th scope="col" class="px-5 py-3.5">Tempat</th>
                        {{-- Kolom tanggal dan jam pemakaian --}}
                        <th scope="col" class="px-5 py-3.5">Jadwal</th>
                        {{-- Kolom nama pemohon dan nomor WhatsApp --}}
                        <th scope="col" class="px-5 py-3.5">Pemohon &amp; WA</th>
                        {{-- Kolom keperluan acara pemakaian fasilitas --}}
                        <th scope="col" class="px-5 py-3.5">Keperluan</th>
                        {{-- Kolom badge status booking --}}
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        {{-- Kolom CTA Setujui atau Tolak --}}
                        <th scope="col" class="px-5 py-3.5 text-right">Ubah Status</th>
                    </tr>
                </thead>
                {{-- Isi baris booking dari data dummy controller --}}
                <tbody data-table-body class="divide-y divide-slate-100 bg-white">
                    {{-- Melakukan perulangan untuk setiap pengajuan booking --}}
                    @foreach ($bookings as $booking)
                        {{-- Baris booking dengan atribut data untuk search, filter tempat & status, dan label notifikasi --}}
                        <tr data-table-row data-venue="{{ $booking['venue'] }}" data-status="{{ $booking['status'] }}" data-search="{{ strtolower($booking['venue'] . ' ' . $booking['schedule'] . ' ' . $booking['applicant'] . ' ' . $booking['wa'] . ' ' . $booking['purpose']) }}" data-label="{{ $booking['venue'] }} ({{ $booking['applicant'] }})" class="hover:bg-slate-50/70">
                            {{-- Sel nama fasilitas umum --}}
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-950">{{ $booking['venue'] }}</td>
                            {{-- Sel jadwal waktu pemakaian --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">{{ $booking['schedule'] }}</td>
                            {{-- Sel nama pemohon dan nomor WhatsApp --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Nama warga atau lembaga pemohon --}}
                                <p class="font-medium text-slate-900">{{ $booking['applicant'] }}</p>
                                {{-- Nomor WhatsApp pemohon --}}
                                <p class="text-xs text-slate-500">{{ $booking['wa'] }}</p>
                            </td>
                            {{-- Sel keperluan acara pemakaian fasilitas --}}
                            <td class="min-w-[220px] px-5 py-3.5 text-slate-700">{{ $booking['purpose'] }}</td>
                            {{-- Sel badge kotak status booking --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Badge status yang diperbarui JavaScript saat admin menekan Setujui/Tolak --}}
                                <span data-status-badge class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset">
                                    {{ $booking['status'] }}
                                </span>
                            </td>
                            {{-- Sel tombol CTA Setujui dan Tolak --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                {{-- Kelompok tombol CTA persetujuan booking --}}
                                <div class="inline-flex items-center gap-1.5">
                                    {{-- Tombol CTA Setujui jadwal booking --}}
                                    <button type="button" data-status-action="Disetujui" class="inline-flex items-center gap-1 border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-600 hover:text-white">
                                        {{-- Ikon Feather centang --}}
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        {{-- Label tombol setujui --}}
                                        <span>Setujui</span>
                                    </button>
                                    {{-- Tombol CTA Tolak jadwal booking --}}
                                    <button type="button" data-status-action="Ditolak" class="inline-flex items-center gap-1 border border-red-300 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-800 transition hover:bg-red-600 hover:text-white">
                                        {{-- Ikon Feather silang --}}
                                        <x-icon name="x" class="h-3.5 w-3.5" />
                                        {{-- Label tombol tolak --}}
                                        <span>Tolak</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- Pesan kosong saat filter atau pencarian tidak menemukan jadwal --}}
            <div data-table-empty class="hidden border-t border-slate-200 px-5 py-8 text-center text-sm text-slate-500">
                Tidak ada jadwal booking yang cocok dengan pencarian atau filter yang dipilih.
            </div>
        </div>
        {{-- Baris kontrol paginasi di bagian bawah tabel booking --}}
        <div class="flex flex-col items-start justify-between gap-3 border-t border-slate-200 bg-slate-50 px-5 py-3.5 sm:flex-row sm:items-center">
            {{-- Teks rentang jadwal yang sedang tampil --}}
            <p data-pagination-info class="text-xs text-slate-600">Menampilkan jadwal</p>
            {{-- Kelompok tombol navigasi halaman paginasi --}}
            <div class="flex flex-wrap items-center gap-1">
                {{-- Tombol menuju halaman jadwal sebelumnya --}}
                <button type="button" data-page-prev class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                    {{-- Ikon Feather panah kiri --}}
                    <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                    {{-- Label tombol sebelumnya --}}
                    <span>Sebelumnya</span>
                </button>
                {{-- Wadah nomor halaman yang diisi otomatis oleh JavaScript --}}
                <div data-page-numbers class="flex items-center gap-1"></div>
                {{-- Tombol menuju halaman jadwal berikutnya --}}
                <button type="button" data-page-next class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                    {{-- Label tombol berikutnya --}}
                    <span>Berikutnya</span>
                    {{-- Ikon Feather panah kanan --}}
                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                </button>
            </div>
        </div>
    </section>
@endsection
