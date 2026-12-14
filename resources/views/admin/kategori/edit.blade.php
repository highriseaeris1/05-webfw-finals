@extends('layouts.panel')

@section('title', __('ui.admin.kategori.edit_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <a href="{{ route('admin.kategori.index') }}" class="lf-link inline-flex items-center gap-1 text-xs">
                    <span aria-hidden="true">&larr;</span> {{ __('ui.admin.kategori.back_list') }}
                </a>
                <h1 class="mt-3 text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.kategori.edit_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.admin.kategori.edit_intro', ['nama' => $kategori->nama_kategori]) }}</p>
            </div>
        </header>

        <section class="lf-card max-w-2xl p-6">
            <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.kategori.form_title') }}</h2>
            <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.admin.kategori.name_note') }}</p>

            <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="mt-5 flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div class="lf-field !mb-0">
                    <label for="nama_kategori">{{ __('ui.admin.kategori.name') }}</label>
                    <input
                        id="nama_kategori"
                        name="nama_kategori"
                        type="text"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        required
                        autofocus
                        maxlength="50"
                        @error('nama_kategori') aria-invalid="true" aria-describedby="nama_kategori-error" @enderror
                        class="lf-input @error('nama_kategori') lf-input-error @enderror"
                    >
                    @error('nama_kategori')
                        <p id="nama_kategori-error" class="lf-error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-2 flex flex-wrap items-center gap-3 border-t border-[var(--border-hairline)] pt-5">
                    <button type="submit" class="lf-btn">
                        {{ __('ui.admin.kategori.submit_update') }}
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="lf-btn lf-btn-secondary">
                        {{ __('ui.common.cancel') }}
                    </a>
                </div>
            </form>
        </section>
    </div>
@endsection
