{{-- Mewarisi kerangka layout publik utama yang sudah memiliki navbar dan footer --}}
@extends('layouts.app')

{{-- Menentukan judul tab browser untuk halaman kelola UMKM mandiri --}}
@section('title', 'Kelola ' . $umkm->nama_usaha . ' | Desa Mekarjaya')

{{-- Membuka blok konten utama kelola UMKM pemilik --}}
@section('content')
    {{-- Bagian kepala halaman kelola UMKM mandiri --}}
    <section class="border-b border-slate-200 bg-slate-950 text-white">
        {{-- Kontainer pembatas lebar header halaman --}}
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            {{-- Baris judul usaha dan tombol keluar akses NIK --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                {{-- Informasi nama usaha dan pemilik --}}
                <div class="border-l-4 border-desa-crimson pl-4">
                    {{-- Label keterangan mode kelola pemilik --}}
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-300">Kelola UMKM Mandiri</p>
                    {{-- Nama usaha UMKM --}}
                    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ $umkm->nama_usaha }}</h1>
                    {{-- Keterangan pemilik dan status verifikasi admin --}}
                    <p class="mt-1 text-xs text-slate-300">Pemilik: {{ $umkm->pemilik }} | Status Verifikasi: <strong class="uppercase text-white">{{ $umkm->status }}</strong></p>
                </div>
                {{-- Tombol keluar dari akses NIK dan kembali ke katalog --}}
                <div class="flex items-center gap-3">
                    {{-- Tautan kembali ke katalog UMKM --}}
                    <a href="{{ route('umkm.index') }}" class="border border-slate-700 bg-slate-900 px-4 py-2 text-xs font-semibold text-slate-200 hover:border-slate-500 hover:text-white">Lihat Katalog</a>
                    {{-- Formulir keluar dari sesi akses NIK --}}
                    <form method="POST" action="{{ route('umkm.manage.logout') }}">
                        {{-- Token keamanan CSRF --}}
                        @csrf
                        {{-- Tombol keluar akses --}}
                        <button type="submit" class="bg-desa-crimson px-4 py-2 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">Keluar Akses</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Bagian formulir edit profil usaha, tambah produk, dan edit/hapus produk --}}
    <section class="bg-desa-sand py-10 sm:py-14">
        {{-- Kontainer pembatas lebar konten kelola UMKM --}}
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Menampilkan notifikasi sukses setelah pembaruan profil atau produk --}}
            @if (session('status'))
                {{-- Kotak notifikasi hijau kotak tajam --}}
                <div class="mb-6 flex items-start gap-3 border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-900">
                    {{-- Ikon Feather centang --}}
                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" />
                    {{-- Teks pesan sukses --}}
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Menampilkan ringkasan kesalahan validasi jika ada --}}
            @if ($errors->any())
                {{-- Kotak peringatan merah kotak tajam --}}
                <div class="mb-6 border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
                    {{-- Pesan kesalahan pertama --}}
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Peringatan jika UMKM masih menunggu verifikasi atau ditolak --}}
            @if ($umkm->status !== 'disetujui')
                {{-- Kotak informasi status penayangan produk --}}
                <div class="mb-6 border border-amber-300 bg-amber-50 p-4 text-xs leading-relaxed text-amber-900 sm:text-sm">
                    Usaha Anda saat ini berstatus <strong class="uppercase">{{ $umkm->status }}</strong>. Anda tetap dapat menambah atau mengubah produk sekarang, dan produk akan otomatis tampil di katalog publik setelah disetujui oleh admin desa.
                </div>
            @endif

            {{-- Tata letak dua kolom antara form profil/tambah produk dan daftar edit produk --}}
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Kolom kiri berisi form edit profil usaha dan form tambah produk baru --}}
                <div class="space-y-6 lg:col-span-5">
                    {{-- Kotak formulir tambah produk baru --}}
                    <div class="border border-slate-200 border-t-2 border-t-desa-crimson bg-white p-6">
                        {{-- Judul form tambah produk --}}
                        <h2 class="text-base font-semibold text-slate-950">Tambah Produk Baru</h2>
                        {{-- Formulir pengiriman produk baru --}}
                        <form method="POST" action="{{ route('umkm.manage.products.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                            {{-- Token keamanan CSRF --}}
                            @csrf
                            {{-- Input nama produk --}}
                            <div>
                                {{-- Label nama produk --}}
                                <label for="add_nama" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Produk</label>
                                {{-- Input teks nama produk --}}
                                <input id="add_nama" name="nama" type="text" value="{{ old('nama') }}" required maxlength="120" placeholder="Contoh: Keripik Pisang Cokelat" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Input harga produk --}}
                            <div>
                                {{-- Label harga produk --}}
                                <label for="add_harga" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Harga (Rupiah)</label>
                                {{-- Input angka harga produk --}}
                                <input id="add_harga" name="harga" type="number" min="0" step="500" value="{{ old('harga') }}" required placeholder="Contoh: 15000" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Input deskripsi produk --}}
                            <div>
                                {{-- Label deskripsi produk --}}
                                <label for="add_deskripsi" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi Produk</label>
                                {{-- Textarea deskripsi produk --}}
                                <textarea id="add_deskripsi" name="deskripsi" rows="3" required maxlength="1000" placeholder="Jelaskan kemasan, berat, atau varian rasa..." class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">{{ old('deskripsi') }}</textarea>
                            </div>
                            {{-- Input foto produk opsional --}}
                            <div>
                                {{-- Label foto produk --}}
                                <label for="add_foto" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Foto Produk (Opsional, JPG/PNG maks 2 MB)</label>
                                {{-- Input file foto produk --}}
                                <input id="add_foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                            </div>
                            {{-- Tombol tambah produk --}}
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-desa-crimson px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson-dark">
                                <x-icon name="plus" class="h-4 w-4" />
                                <span>Tambah Produk</span>
                            </button>
                        </form>
                    </div>

                    {{-- Kotak formulir ubah profil usaha UMKM --}}
                    <div class="border border-slate-200 bg-white p-6">
                        {{-- Judul form edit profil usaha --}}
                        <h2 class="text-base font-semibold text-slate-950">Edit Profil Usaha</h2>
                        {{-- Formulir pembaruan profil usaha --}}
                        <form method="POST" action="{{ route('umkm.manage.profile') }}" class="mt-4 space-y-4">
                            {{-- Token keamanan CSRF --}}
                            @csrf
                            {{-- Spoofing metode PUT --}}
                            @method('PUT')
                            {{-- Input nama usaha --}}
                            <div>
                                {{-- Label nama usaha --}}
                                <label for="edit_nama_usaha" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Usaha</label>
                                {{-- Input teks nama usaha --}}
                                <input id="edit_nama_usaha" name="nama_usaha" type="text" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required maxlength="120" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Input nama pemilik --}}
                            <div>
                                {{-- Label nama pemilik --}}
                                <label for="edit_pemilik" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nama Pemilik</label>
                                {{-- Input teks nama pemilik --}}
                                <input id="edit_pemilik" name="pemilik" type="text" value="{{ old('pemilik', $umkm->pemilik) }}" required maxlength="100" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Input nomor WhatsApp --}}
                            <div>
                                {{-- Label nomor WhatsApp --}}
                                <label for="edit_wa" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Nomor WhatsApp</label>
                                {{-- Input teks nomor WhatsApp --}}
                                <input id="edit_wa" name="wa" type="text" value="{{ old('wa', $umkm->wa) }}" required maxlength="20" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Input alamat usaha --}}
                            <div>
                                {{-- Label alamat usaha --}}
                                <label for="edit_alamat" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Alamat Usaha</label>
                                {{-- Input teks alamat usaha --}}
                                <input id="edit_alamat" name="alamat" type="text" value="{{ old('alamat', $umkm->alamat) }}" required maxlength="255" class="mt-1.5 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                            </div>
                            {{-- Tombol simpan perubahan profil --}}
                            <button type="submit" class="w-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-desa-crimson">
                                Simpan Profil Usaha
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Kolom kanan berisi daftar produk yang dapat diedit harga, nama, deskripsi, atau dihapus --}}
                <div class="border border-slate-200 bg-white p-6 lg:col-span-7">
                    {{-- Judul daftar produk UMKM --}}
                    <h2 class="border-b border-slate-100 pb-4 text-base font-semibold text-slate-950">Daftar &amp; Edit Produk Anda ({{ $products->count() }})</h2>

                    {{-- Menampilkan daftar form edit per produk atau pesan kosong --}}
                    @if ($products->isNotEmpty())
                        {{-- Daftar kartu edit produk --}}
                        <div class="mt-4 space-y-6">
                            {{-- Perulangan setiap produk milik UMKM ini --}}
                            @foreach ($products as $product)
                                {{-- Kartu edit satu produk --}}
                                <div class="border border-slate-200 bg-slate-50 p-5">
                                    {{-- Formulir pembaruan nama, harga, deskripsi, dan foto produk --}}
                                    <form method="POST" action="{{ route('umkm.manage.products.update', $product) }}" enctype="multipart/form-data" class="space-y-3">
                                        {{-- Token keamanan CSRF --}}
                                        @csrf
                                        {{-- Spoofing metode PUT --}}
                                        @method('PUT')
                                        {{-- Baris dua kolom nama dan harga produk --}}
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            {{-- Kolom edit nama produk --}}
                                            <div>
                                                {{-- Label edit nama --}}
                                                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Nama Produk</label>
                                                {{-- Input edit nama --}}
                                                <input name="nama" type="text" value="{{ $product->nama }}" required maxlength="120" class="mt-1 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                                            </div>
                                            {{-- Kolom edit harga produk --}}
                                            <div>
                                                {{-- Label edit harga --}}
                                                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Harga (Rupiah)</label>
                                                {{-- Input edit harga --}}
                                                <input name="harga" type="number" min="0" step="500" value="{{ $product->harga }}" required class="mt-1 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">
                                            </div>
                                        </div>
                                        {{-- Kolom edit deskripsi produk --}}
                                        <div>
                                            {{-- Label edit deskripsi --}}
                                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Deskripsi</label>
                                            {{-- Textarea edit deskripsi --}}
                                            <textarea name="deskripsi" rows="2" required maxlength="1000" class="mt-1 block w-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-desa-crimson focus:outline-none">{{ $product->deskripsi }}</textarea>
                                        </div>
                                        {{-- Kolom ganti foto produk opsional --}}
                                        <div>
                                            {{-- Label ganti foto --}}
                                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Ganti Foto (Opsional, JPG/PNG maks 2 MB)</label>
                                            {{-- Input file ganti foto --}}
                                            <input name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="mt-1 block w-full border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-700">
                                        </div>
                                        {{-- Tombol simpan perubahan produk --}}
                                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                                            {{-- Tombol simpan edit produk --}}
                                            <button type="submit" class="bg-desa-crimson px-4 py-2 text-xs font-semibold text-white transition hover:bg-desa-crimson-dark">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                    {{-- Formulir terpisah untuk menghapus produk --}}
                                    <form method="POST" action="{{ route('umkm.manage.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?');" class="mt-2">
                                        {{-- Token keamanan CSRF --}}
                                        @csrf
                                        {{-- Spoofing metode DELETE --}}
                                        @method('DELETE')
                                        {{-- Tombol hapus produk --}}
                                        <button type="submit" class="border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                                            Hapus Produk
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Pesan jika pemilik belum menambahkan produk --}}
                        <p class="mt-4 text-sm text-slate-500">Anda belum memiliki produk. Tambahkan produk pertama Anda melalui formulir di samping.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
