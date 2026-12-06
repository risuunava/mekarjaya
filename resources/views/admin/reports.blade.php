{{-- Mewarisi kerangka layout panel admin yang sudah memuat sidebar tetap dan header responsif --}}
@extends('layouts.admin')

{{-- Menentukan judul tab browser untuk halaman laporan pengaduan --}}
@section('title', 'Laporan Pengaduan | Desa Mekarjaya')

{{-- Menentukan judul halaman yang tampil pada header atas panel admin --}}
@section('page-title', 'Laporan Pengaduan Warga')

{{-- Menentukan subjudul singkat halaman laporan pengaduan --}}
@section('page-subtitle', 'Tinjau aduan masuk dari database, buka foto KTP via signed URL, dan perbarui status')

{{-- Membuka blok konten utama halaman laporan pengaduan --}}
@section('content')
    {{-- Grid tiga kartu ringkasan jumlah laporan nyata berdasarkan statusnya --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Ringkasan status laporan">
        {{-- Kartu jumlah laporan berstatus Baru --}}
        <div class="border border-slate-200 border-t-2 border-t-red-600 bg-white p-5">
            {{-- Label status baru --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Baru</p>
            {{-- Angka jumlah laporan baru dari tabel complaints --}}
            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $reportSummary['baru'] }}</p>
            {{-- Keterangan singkat status baru --}}
            <p class="mt-1 text-xs text-slate-600">Belum ditangani petugas</p>
        </div>
        {{-- Kartu jumlah laporan berstatus Diproses --}}
        <div class="border border-slate-200 border-t-2 border-t-sky-600 bg-white p-5">
            {{-- Label status diproses --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Diproses</p>
            {{-- Angka jumlah laporan diproses dari tabel complaints --}}
            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $reportSummary['diproses'] }}</p>
            {{-- Keterangan singkat status diproses --}}
            <p class="mt-1 text-xs text-slate-600">Dalam penanganan perangkat desa</p>
        </div>
        {{-- Kartu jumlah laporan berstatus Selesai --}}
        <div class="border border-slate-200 border-t-2 border-t-emerald-600 bg-white p-5">
            {{-- Label status selesai --}}
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Selesai</p>
            {{-- Angka jumlah laporan selesai dari tabel complaints --}}
            <p class="mt-2 text-3xl font-semibold text-slate-950">{{ $reportSummary['selesai'] }}</p>
            {{-- Keterangan singkat status selesai --}}
            <p class="mt-1 text-xs text-slate-600">Sudah ditindaklanjuti tuntas</p>
        </div>
    </section>

    {{-- Menampilkan notifikasi sukses saat admin berhasil mengubah status pengaduan --}}
    @if (session('status'))
        {{-- Banner notifikasi hijau bersudut siku --}}
        <div class="mt-6 flex items-center gap-2.5 border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">
            {{-- Ikon Feather centang --}}
            <x-icon name="check" class="h-4 w-4 shrink-0 text-emerald-700" />
            {{-- Pesan konfirmasi pembaruan status --}}
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Menampilkan pesan error apabila pembuatan signed URL KTP atau validasi gagal --}}
    @if ($errors->any())
        {{-- Banner peringatan merah bersudut siku --}}
        <div class="mt-6 border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
            {{-- Menampilkan pesan error pertama --}}
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Tabel pengaduan masyarakat dari database dengan search, filter, paginasi server, lihat KTP, dan ubah status --}}
    <section class="mt-6 border border-slate-200 bg-white">
        {{-- Kepala kartu tabel laporan beserta form pencarian dan filter status --}}
        <div class="border-b border-slate-200 px-5 py-4">
            {{-- Baris judul tabel dan lencana total hasil kueri --}}
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                {{-- Kolom kiri judul tabel laporan --}}
                <div>
                    {{-- Judul daftar laporan warga --}}
                    <h2 class="text-base font-semibold text-slate-950">Daftar Laporan Pengaduan Masyarakat</h2>
                    {{-- Penjelasan keamanan KTP dan perubahan status --}}
                    <p class="text-xs text-slate-500">Foto KTP disimpan tertutup dan dibuka memakai tautan aman berdurasi 5 menit</p>
                </div>
                {{-- Lencana kotak total pengaduan yang cocok dengan filter --}}
                <span class="w-fit border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ $reports->total() }} data ditemukan
                </span>
            </div>
            {{-- Form GET untuk pencarian kata kunci dan penyaringan status langsung ke database --}}
            <form action="{{ route('admin.reports') }}" method="GET" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-4">
                {{-- Kolom input pencarian kata kunci pelapor, alamat, WA, atau isi aduan --}}
                <div class="relative sm:col-span-2">
                    {{-- Ikon Feather kaca pembesar --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather search --}}
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    {{-- Input search yang mempertahankan kata kunci saat halaman berpindah --}}
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pelapor, alamat, no. WA, atau isi laporan..." aria-label="Cari laporan pengaduan warga" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder-slate-400 focus:border-desa-crimson focus:outline-none">
                </div>
                {{-- Dropdown filter status laporan --}}
                <div class="relative">
                    {{-- Ikon Feather filter di sisi kiri dropdown --}}
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        {{-- Memanggil ikon Feather filter --}}
                        <x-icon name="filter" class="h-4 w-4" />
                    </span>
                    {{-- Pilihan status laporan untuk menyaring kueri database --}}
                    <select name="status" aria-label="Filter berdasarkan status laporan" class="block w-full border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm text-slate-800 focus:border-desa-crimson focus:outline-none">
                        {{-- Opsi menampilkan seluruh status --}}
                        <option value="">Semua Status</option>
                        {{-- Opsi status baru --}}
                        <option value="baru" @selected($statusFilter === 'baru')>Baru</option>
                        {{-- Opsi status diproses --}}
                        <option value="diproses" @selected($statusFilter === 'diproses')>Diproses</option>
                        {{-- Opsi status selesai --}}
                        <option value="selesai" @selected($statusFilter === 'selesai')>Selesai</option>
                    </select>
                </div>
                {{-- Kelompok tombol terapkan filter dan reset filter --}}
                <div class="flex items-center gap-2">
                    {{-- Tombol submit pencarian dan filter --}}
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-1.5 bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                        {{-- Ikon Feather search --}}
                        <x-icon name="search" class="h-4 w-4" />
                        {{-- Label tombol cari --}}
                        <span>Terapkan</span>
                    </button>
                    {{-- Menampilkan tombol reset jika ada filter atau pencarian aktif --}}
                    @if ($search !== '' || $statusFilter !== '')
                        {{-- Tautan kembali ke daftar tanpa filter --}}
                        <a href="{{ route('admin.reports') }}" class="inline-flex items-center justify-center border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Pembungkus tabel agar dapat digulir horizontal di ponsel --}}
        <div class="overflow-x-auto">
            {{-- Peta warna badge Tailwind untuk ketiga status baku pengaduan --}}
            @php($statusStyles = ['baru' => 'bg-red-50 text-red-700 ring-red-600/20', 'diproses' => 'bg-sky-50 text-sky-700 ring-sky-600/20', 'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'])
            {{-- Tabel daftar laporan pengaduan masyarakat dari database --}}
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
                        {{-- Kolom tautan aman signed URL foto KTP --}}
                        <th scope="col" class="px-5 py-3.5">KTP</th>
                        {{-- Kolom tanggal laporan masuk --}}
                        <th scope="col" class="px-5 py-3.5">Tanggal</th>
                        {{-- Kolom badge status laporan --}}
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        {{-- Kolom form ubah status laporan --}}
                        <th scope="col" class="px-5 py-3.5 text-right">Ubah Status</th>
                    </tr>
                </thead>
                {{-- Isi baris laporan dari hasil paginasi tabel complaints --}}
                <tbody class="divide-y divide-slate-100 bg-white">
                    {{-- Melakukan perulangan untuk setiap pengaduan atau menampilkan baris kosong jika belum ada --}}
                    @forelse ($reports as $report)
                        {{-- Baris satu pengaduan warga --}}
                        <tr class="hover:bg-slate-50/70">
                            {{-- Sel nama pelapor dan alamat tempat tinggal --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Nama warga pengirim laporan --}}
                                <p class="font-medium text-slate-950">{{ $report->nama }}</p>
                                {{-- Alamat RT/RW dan dusun warga --}}
                                <p class="text-xs text-slate-500">{{ $report->alamat }}</p>
                            </td>
                            {{-- Sel nomor WhatsApp pelapor --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $report->wa }}</td>
                            {{-- Sel isi lengkap aduan warga --}}
                            <td class="min-w-[260px] px-5 py-3.5 text-slate-700">{{ $report->isi }}</td>
                            {{-- Sel tombol buka KTP melalui signed URL berdurasi singkat --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Memeriksa apakah berkas KTP masih tersedia untuk pengaduan ini --}}
                                @if ($report->ktp_path && ! $report->ktp_deleted_at)
                                    {{-- Tautan menuju endpoint signed URL khusus admin di tab baru --}}
                                    <a href="{{ route('admin.reports.ktp', $report) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-800 transition hover:border-slate-900 hover:bg-slate-900 hover:text-white">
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
                            {{-- Sel tanggal pengiriman laporan --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $report->created_at?->translatedFormat('d M Y') }}</td>
                            {{-- Sel lencana kotak status laporan saat ini --}}
                            <td class="whitespace-nowrap px-5 py-3.5">
                                {{-- Badge status dengan warna sesuai status terbaru --}}
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold capitalize ring-1 ring-inset {{ $statusStyles[$report->status] ?? 'bg-slate-100 text-slate-700 ring-slate-300' }}">
                                    {{-- Mencetak label status laporan --}}
                                    {{ $report->status }}
                                </span>
                            </td>
                            {{-- Sel form PATCH ubah status laporan ke database --}}
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                {{-- Form pembaruan status pengaduan terlindungi CSRF --}}
                                <form action="{{ route('admin.reports.status', $report) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    {{-- Token CSRF wajib Laravel --}}
                                    @csrf
                                    {{-- Metode HTTP PATCH untuk pembaruan kolom status --}}
                                    @method('PATCH')
                                    {{-- Pilihan status baru, diproses, atau selesai --}}
                                    <select name="status" aria-label="Ubah status laporan {{ $report->nama }}" class="border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-800 focus:border-desa-crimson focus:outline-none">
                                        {{-- Opsi status baru --}}
                                        <option value="baru" @selected($report->status === 'baru')>Baru</option>
                                        {{-- Opsi status diproses --}}
                                        <option value="diproses" @selected($report->status === 'diproses')>Diproses</option>
                                        {{-- Opsi status selesai --}}
                                        <option value="selesai" @selected($report->status === 'selesai')>Selesai</option>
                                    </select>
                                    {{-- Tombol simpan perubahan status --}}
                                    <button type="submit" class="border border-desa-crimson bg-desa-crimson px-2.5 py-1.5 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        {{-- Baris penanda kosong saat belum ada pengaduan warga atau filter tidak cocok --}}
                        <tr>
                            {{-- Menggabungkan ketujuh kolom untuk pesan kosong yang rapi --}}
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                Belum ada pengaduan masyarakat yang masuk atau sesuai filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Baris paginasi bersudut siku di bagian bawah tabel laporan --}}
        <div class="flex flex-col items-start justify-between gap-3 border-t border-slate-200 bg-slate-50 px-5 py-3.5 sm:flex-row sm:items-center">
            {{-- Teks rentang baris laporan yang sedang tampil --}}
            <p class="text-xs text-slate-600">
                {{-- Menampilkan angka rentang jika data tersedia, atau nol jika kosong --}}
                @if ($reports->total() > 0)
                    Menampilkan {{ $reports->firstItem() }} s.d. {{ $reports->lastItem() }} dari {{ $reports->total() }} data
                @else
                    Menampilkan 0 data
                @endif
            </p>
            {{-- Menampilkan tombol paginasi hanya jika jumlah halaman lebih dari satu --}}
            @if ($reports->hasPages())
                {{-- Deretan tombol halaman tanpa border-radius --}}
                <div class="flex flex-wrap items-center gap-1">
                    {{-- Tombol menuju halaman sebelumnya atau nonaktif di halaman pertama --}}
                    @if ($reports->onFirstPage())
                        {{-- Penanda nonaktif halaman sebelumnya --}}
                        <span class="inline-flex items-center gap-1 border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-400">
                            {{-- Ikon panah kiri --}}
                            <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                            <span>Sebelumnya</span>
                        </span>
                    @else
                        {{-- Tautan halaman sebelumnya --}}
                        <a href="{{ $reports->previousPageUrl() }}" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                            {{-- Ikon panah kiri --}}
                            <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                            <span>Sebelumnya</span>
                        </a>
                    @endif

                    {{-- Melakukan perulangan nomor halaman yang tersedia --}}
                    @for ($page = 1; $page <= $reports->lastPage(); $page++)
                        {{-- Menyorot nomor halaman aktif dengan warna merah tua --}}
                        <a href="{{ $reports->url($page) }}" class="border px-2.5 py-1.5 text-xs font-semibold {{ $page === $reports->currentPage() ? 'border-desa-crimson bg-desa-crimson text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100' }}">
                            {{-- Mencetak angka halaman --}}
                            {{ $page }}
                        </a>
                    @endfor

                    {{-- Tombol menuju halaman berikutnya atau nonaktif di halaman terakhir --}}
                    @if ($reports->hasMorePages())
                        {{-- Tautan halaman berikutnya --}}
                        <a href="{{ $reports->nextPageUrl() }}" class="inline-flex items-center gap-1 border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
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
@endsection
