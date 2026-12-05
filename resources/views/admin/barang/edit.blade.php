@extends('layouts.panel')

@section('title', 'Edit Barang | Lost and Found Fasilkom')

@section('content')
    @php
        // Cek berkas di disk, bukan hanya kolom, agar foto yang hilang bisa diunggah ulang.
        $fotoTersedia = $barang->foto !== null && Storage::disk('public')->exists($barang->foto);
    @endphp

    <div class="flex flex-col gap-6">
        <div>
            <a
                href="{{ route('admin.barang.index') }}"
                class="inline-flex items-center gap-1 text-xs font-medium text-[#1F3A5F] underline underline-offset-2"
            >
                <span aria-hidden="true">&larr;</span> Kembali ke daftar barang
            </a>
            <h1 class="mt-3 text-[22px] font-semibold leading-tight text-[#1B2430]">Edit barang temuan</h1>
            <p class="mt-1 text-[13px] text-[#6B7685]">Perbarui informasi master barang {{ $barang->nama_barang }}.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <section class="rounded-2xl border border-[#DDE3EC] bg-white p-5 sm:p-6">
                <h2 class="text-base font-semibold text-[#1B2430]">Data barang</h2>
                <p class="mt-1 text-xs text-[#6B7685]">Perubahan status tetap mengikuti alur permintaan dan tidak diubah dari formulir ini.</p>

                <form method="POST" action="{{ route('admin.barang.update', $barang) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="kategori_id" class="block text-xs font-medium text-[#6B7685]">Kategori <span class="text-[#B3261E]" aria-hidden="true">*</span></label>
                        <select
                            id="kategori_id"
                            name="kategori_id"
                            required
                            @error('kategori_id') aria-invalid="true" aria-describedby="kategori_id-error" @enderror
                            class="mt-1 block h-[42px] w-full rounded-[10px] border bg-white px-3 text-sm text-[#1B2430] outline-none transition focus:ring-2 focus:ring-[#DDE3EC] @error('kategori_id') border-[#B3261E] focus:border-[#B3261E] @else border-[#DDE3EC] focus:border-[#1F3A5F] @enderror"
                        >
                            @foreach ($daftarKategori as $kat)
                                <option value="{{ $kat->id }}" @selected((string) old('kategori_id', $barang->kategori_id) === (string) $kat->id)>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p id="kategori_id-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_barang" class="block text-xs font-medium text-[#6B7685]">Nama barang <span class="text-[#B3261E]" aria-hidden="true">*</span></label>
                        <input
                            id="nama_barang"
                            name="nama_barang"
                            type="text"
                            value="{{ old('nama_barang', $barang->nama_barang) }}"
                            required
                            maxlength="100"
                            @error('nama_barang') aria-invalid="true" aria-describedby="nama_barang-error" @enderror
                            class="mt-1 block h-[42px] w-full rounded-[10px] border bg-white px-3 text-sm text-[#1B2430] outline-none transition placeholder:text-[#6B7685] focus:ring-2 focus:ring-[#DDE3EC] @error('nama_barang') border-[#B3261E] focus:border-[#B3261E] @else border-[#DDE3EC] focus:border-[#1F3A5F] @enderror"
                        >
                        @error('nama_barang')
                            <p id="nama_barang-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama_penemu" class="block text-xs font-medium text-[#6B7685]">Nama penemu <span class="text-[#6B7685]">(opsional)</span></label>
                        <input
                            id="nama_penemu"
                            name="nama_penemu"
                            type="text"
                            value="{{ old('nama_penemu', $barang->nama_penemu) }}"
                            maxlength="100"
                            @error('nama_penemu') aria-invalid="true" aria-describedby="nama_penemu-error" @enderror
                            class="mt-1 block h-[42px] w-full rounded-[10px] border bg-white px-3 text-sm text-[#1B2430] outline-none transition placeholder:text-[#6B7685] focus:ring-2 focus:ring-[#DDE3EC] @error('nama_penemu') border-[#B3261E] focus:border-[#B3261E] @else border-[#DDE3EC] focus:border-[#1F3A5F] @enderror"
                        >
                        @error('nama_penemu')
                            <p id="nama_penemu-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lokasi_penemuan" class="block text-xs font-medium text-[#6B7685]">Lokasi penemuan <span class="text-[#6B7685]">(opsional)</span></label>
                        <input
                            id="lokasi_penemuan"
                            name="lokasi_penemuan"
                            type="text"
                            value="{{ old('lokasi_penemuan', $barang->lokasi_penemuan) }}"
                            maxlength="150"
                            placeholder="contoh: Lobi Gedung A"
                            @error('lokasi_penemuan') aria-invalid="true" aria-describedby="lokasi_penemuan-error" @enderror
                            class="mt-1 block h-[42px] w-full rounded-[10px] border bg-white px-3 text-sm text-[#1B2430] outline-none transition placeholder:text-[#6B7685] focus:ring-2 focus:ring-[#DDE3EC] @error('lokasi_penemuan') border-[#B3261E] focus:border-[#B3261E] @else border-[#DDE3EC] focus:border-[#1F3A5F] @enderror"
                        >
                        @error('lokasi_penemuan')
                            <p id="lokasi_penemuan-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_ditemukan" class="block text-xs font-medium text-[#6B7685]">Tanggal ditemukan <span class="text-[#B3261E]" aria-hidden="true">*</span></label>
                        <input
                            id="tanggal_ditemukan"
                            name="tanggal_ditemukan"
                            type="date"
                            value="{{ old('tanggal_ditemukan', $barang->tanggal_ditemukan->toDateString()) }}"
                            required
                            @error('tanggal_ditemukan') aria-invalid="true" aria-describedby="tanggal_ditemukan-error" @enderror
                            class="mt-1 block h-[42px] w-full rounded-[10px] border bg-white px-3 text-sm text-[#1B2430] outline-none transition focus:ring-2 focus:ring-[#DDE3EC] @error('tanggal_ditemukan') border-[#B3261E] focus:border-[#B3261E] @else border-[#DDE3EC] focus:border-[#1F3A5F] @enderror"
                        >
                        @error('tanggal_ditemukan')
                            <p id="tanggal_ditemukan-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="foto" class="block text-xs font-medium text-[#6B7685]">
                            Foto barang
                            @if (! $fotoTersedia)
                                <span class="text-[#B3261E]" aria-hidden="true">*</span>
                            @else
                                <span class="text-[#6B7685]">(opsional)</span>
                            @endif
                        </label>

                        @if ($fotoTersedia)
                            <div class="mt-2 flex items-center gap-3">
                                <img
                                    src="{{ Storage::url($barang->foto) }}"
                                    alt="Foto {{ $barang->nama_barang }}"
                                    class="h-20 w-20 rounded-lg border border-[#DDE3EC] object-cover"
                                >
                                <p class="text-xs text-[#6B7685]">Foto saat ini. Unggah file baru untuk menggantinya.</p>
                            </div>
                        @else
                            <p class="mt-2 text-xs text-[#6B7685]">Belum ada foto.</p>
                        @endif

                        <input
                            id="foto"
                            name="foto"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @if (! $fotoTersedia) required @endif
                            @error('foto') aria-invalid="true" aria-describedby="foto-help foto-error" @else aria-describedby="foto-help" @enderror
                            class="mt-2 block w-full cursor-pointer rounded-[10px] border border-[#DDE3EC] bg-white text-sm text-[#1B2430] file:mr-3 file:rounded-l-[9px] file:border-0 file:bg-[#F4F6FA] file:px-3 file:py-2.5 file:text-xs file:font-medium file:text-[#1F3A5F] hover:file:bg-[#E8EEF6] @error('foto') border-[#B3261E] focus:border-[#B3261E] @else focus:border-[#1F3A5F] @enderror"
                        >
                        <p id="foto-help" class="mt-1 text-xs text-[#6B7685]">Format JPG, PNG, atau WEBP. Maksimal 2 MB, minimal 300 x 300 piksel.</p>
                        @error('foto')
                            <p id="foto-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="deskripsi" class="block text-xs font-medium text-[#6B7685]">Deskripsi dan ciri barang <span class="text-[#B3261E]" aria-hidden="true">*</span></label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            required
                            maxlength="2000"
                            @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror
                            class="mt-1 block w-full rounded-[10px] border bg-white p-3 text-sm text-[#1B2430] outline-none transition placeholder:text-[#6B7685] focus:ring-2 focus:ring-[#DDE3EC] @error('deskripsi') border-[#B3261E] focus:border-[#B3261E] @else border-[#DDE3EC] focus:border-[#1F3A5F] @enderror"
                        >{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p id="deskripsi-error" class="mt-1 text-xs text-[#B3261E]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-1 flex flex-wrap items-center gap-3 sm:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex h-[41px] items-center justify-center rounded-[10px] bg-[#1F3A5F] px-4 text-sm font-medium text-white transition hover:bg-[#2C4A73] focus:outline-none focus:ring-2 focus:ring-[#1F3A5F]"
                        >
                            Simpan perubahan
                        </button>
                        <a
                            href="{{ route('admin.barang.index') }}"
                            class="inline-flex h-[41px] items-center justify-center rounded-[10px] border border-[#DDE3EC] bg-white px-4 text-sm font-medium text-[#1F3A5F] transition hover:border-[#1F3A5F] hover:bg-[#F4F6FA]"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </section>

            <aside class="h-fit rounded-2xl border border-[#DDE3EC] bg-white p-5">
                <h2 class="text-base font-semibold text-[#1B2430]">Status saat ini</h2>
                <div class="mt-3">
                    <x-badge :variant="$barang->status->badgeVariant()">{{ $barang->status->label() }}</x-badge>
                </div>
                <p class="mt-3 text-[13px] text-[#6B7685]">
                    Status berubah otomatis saat ada pengajuan klaim, penyerahan barang di Tata Usaha, atau persetujuan pemusnahan oleh Pengawas (W6).
                </p>
            </aside>
        </div>
    </div>
@endsection
