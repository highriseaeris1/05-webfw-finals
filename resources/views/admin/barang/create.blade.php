@extends('layouts.panel')

@section('title', __('ui.admin.barang.create_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <a href="{{ route('admin.barang.index') }}" class="lf-link inline-flex items-center gap-1 text-xs">
                    <span aria-hidden="true">&larr;</span> {{ __('ui.admin.barang.back_list') }}
                </a>
                <h1 class="mt-3 text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.barang.create_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.admin.barang.create_intro') }}</p>
            </div>
        </header>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <section class="lf-card p-6">
                <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.barang.form_title') }}</h2>
                <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.admin.barang.required_note') }}</p>

                @if ($daftarKategori->isEmpty())
                    <div class="lf-alert lf-alert-warning mt-4 !text-xs">
                        {{ __('ui.admin.barang.no_category_title') }}
                        <a href="{{ route('admin.kategori.create') }}" class="lf-link">
                            {{ __('ui.admin.barang.no_category_body') }}
                        </a>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.barang.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf

                    <div class="lf-field !mb-0">
                        <label for="kategori_id">{{ __('ui.admin.barang.category') }} <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span></label>
                        <select
                            id="kategori_id"
                            name="kategori_id"
                            required
                            @error('kategori_id') aria-invalid="true" aria-describedby="kategori_id-error" @enderror
                            class="lf-input @error('kategori_id') lf-input-error @enderror"
                        >
                            <option value="">{{ __('ui.admin.barang.category_placeholder') }}</option>
                            @foreach ($daftarKategori as $kat)
                                <option value="{{ $kat->id }}" @selected((string) old('kategori_id') === (string) $kat->id)>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p id="kategori_id-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="nama_barang">{{ __('ui.admin.barang.name') }} <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span></label>
                        <input
                            id="nama_barang"
                            name="nama_barang"
                            type="text"
                            value="{{ old('nama_barang') }}"
                            required
                            maxlength="100"
                            placeholder="{{ __('ui.admin.barang.name_placeholder') }}"
                            @error('nama_barang') aria-invalid="true" aria-describedby="nama_barang-error" @enderror
                            class="lf-input @error('nama_barang') lf-input-error @enderror"
                        >
                        @error('nama_barang')
                            <p id="nama_barang-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="nama_penemu">{{ __('ui.admin.barang.finder') }} <span class="text-[var(--text-muted)]">{{ __('ui.admin.barang.optional') }}</span></label>
                        <input
                            id="nama_penemu"
                            name="nama_penemu"
                            type="text"
                            value="{{ old('nama_penemu') }}"
                            maxlength="100"
                            placeholder="{{ __('ui.admin.barang.finder_placeholder') }}"
                            @error('nama_penemu') aria-invalid="true" aria-describedby="nama_penemu-error" @enderror
                            class="lf-input @error('nama_penemu') lf-input-error @enderror"
                        >
                        @error('nama_penemu')
                            <p id="nama_penemu-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="lokasi_penemuan">{{ __('ui.admin.barang.location') }} <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span></label>
                        <input
                            id="lokasi_penemuan"
                            name="lokasi_penemuan"
                            type="text"
                            value="{{ old('lokasi_penemuan') }}"
                            required
                            maxlength="150"
                            placeholder="{{ __('ui.admin.barang.location_placeholder') }}"
                            @error('lokasi_penemuan') aria-invalid="true" aria-describedby="lokasi_penemuan-error" @enderror
                            class="lf-input @error('lokasi_penemuan') lf-input-error @enderror"
                        >
                        @error('lokasi_penemuan')
                            <p id="lokasi_penemuan-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="tanggal_ditemukan">{{ __('ui.admin.barang.found_date') }} <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span></label>
                        <input
                            id="tanggal_ditemukan"
                            name="tanggal_ditemukan"
                            type="date"
                            value="{{ old('tanggal_ditemukan', now()->toDateString()) }}"
                            required
                            @error('tanggal_ditemukan') aria-invalid="true" aria-describedby="tanggal_ditemukan-error" @enderror
                            class="lf-input tabular-nums @error('tanggal_ditemukan') lf-input-error @enderror"
                        >
                        @error('tanggal_ditemukan')
                            <p id="tanggal_ditemukan-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0 sm:col-span-2">
                        <label for="foto">{{ __('ui.admin.barang.photo') }} <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span></label>
                        <input
                            id="foto"
                            name="foto"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            required
                            @error('foto') aria-invalid="true" aria-describedby="foto-help foto-error" @else aria-describedby="foto-help" @enderror
                            class="lf-input tabular-nums @error('foto') lf-input-error @enderror"
                        >
                        <p id="foto-help" class="text-xs text-[var(--text-muted)]">{{ __('ui.admin.barang.photo_help') }}</p>
                        @error('foto')
                            <p id="foto-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0 sm:col-span-2">
                        <label for="deskripsi">{{ __('ui.admin.barang.description') }} <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span></label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            required
                            maxlength="2000"
                            placeholder="{{ __('ui.admin.barang.description_placeholder') }}"
                            @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror
                            class="lf-textarea @error('deskripsi') lf-input-error @enderror"
                        >{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p id="deskripsi-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-3 border-t border-[var(--border-hairline)] pt-5 sm:col-span-2">
                        <button type="submit" class="lf-btn">
                            {{ __('ui.admin.barang.submit_create') }}
                        </button>
                        <a href="{{ route('admin.barang.index') }}" class="lf-btn lf-btn-secondary">
                            {{ __('ui.common.cancel') }}
                        </a>
                    </div>
                </form>
            </section>

            <aside class="lf-card h-fit p-5">
                <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.barang.summary_title') }}</h2>

                <ul class="mt-4 flex flex-col gap-3 text-[13px] text-[var(--text-muted)]">
                    <li>{{ __('ui.admin.barang.finder_note') }}</li>
                    <li>{{ __('ui.admin.barang.status_note') }}</li>
                    <li>{{ __('ui.admin.barang.found_date_note') }}</li>
                </ul>
            </aside>
        </div>
    </div>
@endsection
