@extends('layouts.panel')

@section('title', __('ui.admin.arsip.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.arsip.index_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.admin.arsip.index_intro') }}</p>
            </div>
        </header>

        @if (session('status'))
            <div class="lf-alert lf-alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="lf-alert lf-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <section class="lf-card p-5" aria-labelledby="arsip-ekspor-heading">
            <h2 id="arsip-ekspor-heading" class="mb-2 text-[17px] font-semibold text-[var(--text-primary)]">{{ __('ui.admin.arsip.export_title') }}</h2>
            <p class="m-0 text-[13px] leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.export_body') }}</p>

            <form method="GET" action="{{ route('admin.arsip.ekspor') }}" class="mt-4">
                <div class="lf-consent max-w-xl">
                    <input class="mt-0.5 h-4 w-4 accent-[var(--accent)]" type="checkbox" id="sertakan_permintaan_ekspor" name="sertakan_permintaan" value="1">
                    <label class="font-normal" for="sertakan_permintaan_ekspor">
                        {{ __('ui.admin.arsip.include_requests') }}
                    </label>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.include_requests_help') }}</p>

                <button type="submit" class="lf-btn mt-4">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" />
                    </svg>
                    {{ __('ui.admin.arsip.export_button') }}
                </button>
            </form>
        </section>

        <section class="lf-card p-5" aria-labelledby="arsip-impor-heading">
            <h2 id="arsip-impor-heading" class="mb-2 text-[17px] font-semibold text-[var(--text-primary)]">{{ __('ui.admin.arsip.import_title') }}</h2>
            <p class="m-0 text-[13px] leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.import_body') }}</p>

            <form method="POST" action="{{ route('admin.arsip.impor') }}" enctype="multipart/form-data" class="mt-4">
                @csrf

                <div class="lf-field max-w-xl">
                    <label for="arsip">{{ __('ui.admin.arsip.file_label') }}</label>
                    <input
                        class="lf-input @error('arsip') lf-input-error @enderror"
                        id="arsip"
                        name="arsip"
                        type="file"
                        accept=".zip,application/zip"
                        required
                        @error('arsip') aria-invalid="true" aria-describedby="arsip-error" @enderror
                    >
                    <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.admin.arsip.file_help') }}</p>
                    @error('arsip')
                        <p id="arsip-error" class="lf-error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lf-field max-w-xl">
                    <label for="mode">{{ __('ui.admin.arsip.mode_label') }}</label>
                    <select class="lf-input @error('mode') lf-input-error @enderror" id="mode" name="mode" required>
                        <option value="abaikan" @selected(old('mode', 'abaikan') === 'abaikan')>{{ __('ui.admin.arsip.mode_skip') }}</option>
                        <option value="timpa" @selected(old('mode') === 'timpa')>{{ __('ui.admin.arsip.mode_overwrite') }}</option>
                    </select>
                    <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.admin.arsip.mode_help') }}</p>
                    @error('mode')
                        <p class="lf-error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lf-consent max-w-xl">
                    <input class="mt-0.5 h-4 w-4 accent-[var(--accent)]" type="checkbox" id="sertakan_permintaan_impor" name="sertakan_permintaan" value="1" @checked(old('sertakan_permintaan'))>
                    <label class="font-normal" for="sertakan_permintaan_impor">
                        {{ __('ui.admin.arsip.include_requests') }}
                    </label>
                </div>

                <button type="submit" class="lf-btn lf-btn-secondary mt-4">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 15V3m0 0 4 4m-4-4L8 7M4 19h16" />
                    </svg>
                    {{ __('ui.admin.arsip.import_button') }}
                </button>
            </form>
        </section>
    </div>
@endsection
