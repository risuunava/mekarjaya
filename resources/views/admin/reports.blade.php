{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar buka-tutup dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk halaman laporan pengaduan --}}
@section('title', 'Laporan Pengaduan | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Laporan Pengaduan Warga')

{{-- Menentukan subjudul singkat halaman laporan pengaduan --}}
@section('page-subtitle', 'Kelola aduan masyarakat, saring status, dan perbarui progres penanganan')

{{-- Membuka blok konten utama halaman laporan pengaduan --}}
@section('content')
    {{-- Grid tiga kartu ringkasan status laporan pengaduan warga --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan status laporan">
        {{-- Kartu jumlah laporan berstatus Baru --}}
        <div class="border border-slate-200 border-t-2 border-t-red-600 bg-white p-5">
            {{-- Label status baru --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Baru</p>
            {{-- Angka jumlah laporan baru yang ikut terbarui otomatis --}}
            <p data-summary-value="laporan-baru" class="mt-2 text-3xl font-semibold text-slate-950">{{ $reportSummary['baru'] }}</p>
            {{-- Keterangan singkat status baru --}}
            <p class="mt-1 text-xs text-slate-600">Belum ditangani petugas</p>
        </div>
        {{-- Kartu jumlah laporan berstatus Diproses --}}
        <div class="border border-slate-200 border-t-2 border-t-sky-600 bg-white p-5">
            {{-- Label status diproses --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Diproses</p>
            {{-- Angka jumlah laporan diproses yang ikut terbarui otomatis --}}
            <p data-summary-value="laporan-diproses" class="mt-2 text-3xl font-semibold text-slate-950">{{ $reportSummary['diproses'] }}</p>
            {{-- Keterangan singkat status diproses --}}
            <p class="mt-1 text-xs text-slate-600">Dalam penanganan perangkat desa</p>
        </div>
        {{-- Kartu jumlah laporan berstatus Selesai --}}
        <div class="border border-slate-200 border-t-2 border-t-emerald-600 bg-white p-5">
            {{-- Label status selesai --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Selesai</p>
            {{-- Angka jumlah laporan selesai yang ikut terbarui otomatis --}}
            <p data-summary-value="laporan-selesai" class="mt-2 text-3xl font-semibold text-slate-950">{{ $reportSummary['selesai'] }}</p>
            {{-- Keterangan singkat status selesai --}}
            <p class="mt-1 text-xs text-slate-600">Sudah ditindaklanjuti tuntas</p>
        </div>
    </section>

    {{-- Banner umpan balik singkat yang muncul saat admin mengubah status laporan --}}
    <div id="status-feedback-banner" class="mt-6 hidden items-center justify-between gap-3 border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status" aria-live="polite">
        {{-- Pesan konfirmasi perubahan status di sebelah kiri banner --}}
        <div class="flex items-center gap-2.5">
            {{-- Ikon Feather centang penanda status berhasil diubah --}}
            <x-icon name="check" class="h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Wadah teks dinamis keterangan laporan dan status barunya --}}
            <span id="status-feedback-text">Status laporan berhasil diperbarui.</span>
        </div>
        {{-- Tombol silang untuk menutup banner notifikasi --}}
        <button id="status-feedback-close" type="button" aria-label="Tutup notifikasi status" class="p-1 text-emerald-700 hover:bg-emerald-100">
            {{-- Ikon Feather silang --}}
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>

    {{-- Tabel khusus laporan pengaduan masyarakat dengan search, filter status, paginasi, dan CTA ubah status --}}
    <section data-admin-table="reports" data-page-size="5" class="mt-6 border border-slate-200 bg-white">
        {{-- Kepala kartu tabel laporan beserta kontrol search dan filter --}}
        <div class="border-b border-slate-200 px-5 py-4">
            {{-- Baris judul tabel dan lencana jumlah laporan ditemukan --}}
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                {{-- Kolom kiri judul tabel laporan --}}
                <div>
                    {{-- Judul daftar laporan warga --}}
                    <h2 class="text-base font-semibold text-slate-950">Daftar Laporan Pengaduan Masyarakat</h2>
                    {{-- Penjelasan alur ubah status sesuai PRD --}}
                    <p class="text-xs text-slate-500">Cari pelapor atau isi laporan, saring status, dan ubah progres penanganan di kolom aksi</p>
                </div>
                {{-- Lencana kotak total data ditemukan --}}
                <span data-table-total class="w-fit border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ count($reports) }} data ditemukan
                </span>
            </div>
            {{-- Bar kontrol search dan filter status laporan tanpa border-radius --}}
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                {{-- Kolom input pencarian teks laporan --}}
                <div class="relative sm:col-span-2">
                    {{-- Ikon Feather kaca pembesar --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather search --}}
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    {{-- Input pencarian nama pelapor, alamat, nomor WA, atau isi laporan --}}
                    <input type="search" data-table-search placeholder="Cari nama pelapor, alamat, no. WA, atau isi laporan..." aria-label="Cari laporan pengaduan warga" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>
                {{-- Dropdown filter berdasarkan status laporan --}}
                <div class="relative">
                    {{-- Ikon Feather filter di sisi kiri dropdown --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather filter --}}
                        <x-icon name="filter" class="h-4 w-4" />
                    </span>
                    {{-- Pilihan status laporan untuk menyaring tabel --}}
                    <select data-table-filter="status" aria-label="Filter berdasarkan status laporan" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-800 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi menampilkan seluruh status laporan --}}
                        <option value="">Semua Status</option>
                        {{-- Opsi filter status Baru --}}
                        <option value="Baru">Baru</option>
                        {{-- Opsi filter status Diproses --}}
                        <option value="Diproses">Diproses</option>
                        {{-- Opsi filter status Selesai --}}
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>
        </div>
        {{-- Pembungkus tabel agar dapat digulir horizontal di ponsel --}}
        <div class="overflow-x-auto">
            {{-- Tabel daftar laporan pengaduan masyarakat --}}
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                {{-- Kepala kolom tabel laporan --}}
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    {{-- Baris judul kolom laporan --}}
                    <tr>
                        {{-- Kolom nama warga pelapor dan alamat --}}
                        <th scope="col" class="px-5 py-3.5">Pelapor &amp; Alamat</th>
                        {{-- Kolom nomor WhatsApp pelapor --}}
                        <th scope="col" class="px-5 py-3.5">No. WhatsApp</th>
                        {{-- Kolom isi laporan aduan warga --}}
                        <th scope="col" class="px-5 py-3.5">Isi Laporan</th>
                        {{-- Kolom tanggal laporan masuk --}}
                        <th scope="col" class="px-5 py-3.5">Tanggal</th>
                        {{-- Kolom badge status laporan --}}
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        {{-- Kolom CTA ubah status laporan --}}
                        <th scope="col" class="px-5 py-3.5 text-right">Ubah Status</th>
                    </tr>
                </thead>
                {{-- Isi baris laporan dari data dummy controller --}}
                <tbody data-table-body class="divide-y divide-slate-100 bg-white">
                    {{-- Melakukan perulangan untuk setiap laporan warga --}}
                    @foreach ($reports as $report)
                        {{-- Baris laporan dengan atribut data untuk search, filter status, dan label notifikasi --}}
                        <tr data-table-row data-status="{{ $report['status'] }}" data-search="{{ strtolower($report['name'] . ' ' . $report['address'] . ' ' . $report['wa'] . ' ' . $report['detail'] . ' ' . $report['date']) }}" data-label="{{ $report['name'] }}" class="hover:bg-slate-50/70">
                            {{-- Sel nama pelapor dan alamat tempat tinggal --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Nama warga pengirim laporan --}}
                                <p class="font-medium text-slate-950">{{ $report['name'] }}</p>
                                {{-- Alamat RT/RW dan dusun warga --}}
                                <p class="text-xs text-slate-500">{{ $report['address'] }}</p>
                            </td>
                            {{-- Sel nomor WhatsApp pelapor --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $report['wa'] }}</td>
                            {{-- Sel isi ringkasan aduan warga --}}
                            <td class="min-w-[260px] px-5 py-3.5 text-slate-700">{{ $report['detail'] }}</td>
                            {{-- Sel tanggal laporan dikirim --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $report['date'] }}</td>
                            {{-- Sel lencana kotak status laporan saat ini --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Badge status yang diperbarui JavaScript saat admin mengubah status --}}
                                <span data-status-badge class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset">
                                    {{ $report['status'] }}
                                </span>
                            </td>
                            {{-- Sel pilihan CTA ubah status laporan (Baru, Diproses, Selesai) --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                {{-- Dropdown pengubah status laporan khusus halaman laporan --}}
                                <select data-status-select aria-label="Ubah status laporan {{ $report['name'] }}" class="border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 focus:border-desa-crimson focus:outline-none">
                                    {{-- Opsi status Baru --}}
                                    <option value="Baru" @selected($report['status'] === 'Baru')>Baru</option>
                                    {{-- Opsi status Diproses --}}
                                    <option value="Diproses" @selected($report['status'] === 'Diproses')>Diproses</option>
                                    {{-- Opsi status Selesai --}}
                                    <option value="Selesai" @selected($report['status'] === 'Selesai')>Selesai</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- Pesan kosong jika pencarian atau filter tidak menemukan laporan --}}
            <div data-table-empty class="hidden border-t border-slate-200 px-5 py-8 text-center text-sm text-slate-500">
                Tidak ada laporan pengaduan yang cocok dengan pencarian atau filter yang dipilih.
            </div>
        </div>
        {{-- Baris kontrol paginasi di bagian bawah tabel laporan --}}
        <div class="flex flex-col items-start justify-between gap-3 border-t border-slate-200 bg-slate-50 px-5 py-3.5 sm:flex-row sm:items-center">
            {{-- Teks rentang baris laporan yang sedang tampil --}}
            <p data-pagination-info class="text-xs text-slate-600">Menampilkan laporan</p>
            {{-- Kelompok tombol navigasi halaman paginasi --}}
            <div class="flex flex-wrap items-center gap-1">
                {{-- Tombol menuju halaman laporan sebelumnya --}}
                <button type="button" data-page-prev class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                    {{-- Ikon Feather panah kiri --}}
                    <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                    {{-- Label tombol sebelumnya --}}
                    <span>Sebelumnya</span>
                </button>
                {{-- Wadah nomor halaman yang diisi otomatis oleh JavaScript --}}
                <div data-page-numbers class="flex items-center gap-1"></div>
                {{-- Tombol menuju halaman laporan berikutnya --}}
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
