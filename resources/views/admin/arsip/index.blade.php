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

        <div class="arsip-grid">
            <section class="arsip-card" aria-labelledby="arsip-ekspor-heading">
                <header class="arsip-card__head">
                    <span class="arsip-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h2 id="arsip-ekspor-heading" class="text-[17px] font-semibold leading-snug text-[var(--text-primary)]">{{ __('ui.admin.arsip.export_title') }}</h2>
                        <p class="mt-1 text-[13px] leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.export_body') }}</p>
                    </div>
                </header>

                <div class="arsip-manifest-strip">
                    <span class="arsip-manifest-strip__label">{{ __('ui.admin.arsip.export_contents_label') }}</span>
                    <div class="arsip-manifest-strip__items">
                        <code>manifest.json</code>
                        <code>kategori.json</code>
                        <code>barang.json</code>
                        <code>foto/</code>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.arsip.ekspor') }}" class="arsip-card__form" aria-labelledby="arsip-ekspor-heading">
                    @csrf

                    <div class="arsip-card__fields">
                        <label class="arsip-option" for="sertakan_permintaan_ekspor">
                            <input class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--accent)]" type="checkbox" id="sertakan_permintaan_ekspor" name="sertakan_permintaan" value="1">
                            <span>{{ __('ui.admin.arsip.include_requests') }}</span>
                        </label>

                        <div class="lf-field !mb-0">
                            <label for="kata_sandi_ekspor">{{ __('ui.admin.arsip.password_label') }}</label>
                            <div class="lf-auth-password">
                                <input
                                    class="lf-input"
                                    id="kata_sandi_ekspor"
                                    name="kata_sandi"
                                    type="password"
                                    autocomplete="new-password"
                                    aria-describedby="kata_sandi_ekspor_help"
                                >
                                <button
                                    type="button"
                                    class="lf-auth-eye"
                                    data-password-toggle="kata_sandi_ekspor"
                                    aria-pressed="false"
                                    aria-label="{{ __('ui.admin.arsip.show_password') }}"
                                    title="{{ __('ui.admin.arsip.show_password') }}"
                                >
                                    <svg width="17" height="17" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linejoin="round" d="M1.5 8S3.6 3.5 8 3.5 14.5 8 14.5 8 12.4 12.5 8 12.5 1.5 8 1.5 8Z" />
                                        <circle cx="8" cy="8" r="2.1" />
                                    </svg>
                                </button>
                            </div>
                            <p id="kata_sandi_ekspor_help" class="arsip-field-help">{{ __('ui.admin.arsip.password_help') }}</p>
                        </div>
                    </div>

                    <div class="arsip-card__footer">
                        <button type="submit" class="lf-btn w-full sm:w-auto">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" />
                            </svg>
                            {{ __('ui.admin.arsip.export_button') }}
                        </button>
                    </div>
                </form>
            </section>

            <section class="arsip-card" aria-labelledby="arsip-impor-heading">
                <header class="arsip-card__head">
                    <span class="arsip-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 15V3m0 0 4 4m-4-4L8 7M4 19h16" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h2 id="arsip-impor-heading" class="text-[17px] font-semibold leading-snug text-[var(--text-primary)]">{{ __('ui.admin.arsip.import_title') }}</h2>
                        <p class="mt-1 text-[13px] leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.import_body') }}</p>
                    </div>
                </header>

                <form method="POST" action="{{ route('admin.arsip.impor') }}" enctype="multipart/form-data" class="arsip-card__form" data-arsip-impor aria-labelledby="arsip-impor-heading">
                    @csrf

                    <div class="arsip-card__fields">
                        <div class="arsip-filezone">
                            <label for="arsip" class="arsip-filezone__label">
                                {{ __('ui.admin.arsip.file_label') }}
                                <span class="text-[var(--status-danger-text)]" aria-hidden="true">*</span>
                            </label>
                            <input
                                class="lf-input @error('arsip') lf-input-error @enderror"
                                id="arsip"
                                name="arsip"
                                type="file"
                                accept=".zip,application/zip"
                                required
                                aria-describedby="arsip-help @error('arsip') arsip-error @enderror"
                                @error('arsip') aria-invalid="true" @enderror
                            >
                            <p id="arsip-help" class="arsip-field-help">{{ __('ui.admin.arsip.file_help') }}</p>
                            <p
                                class="arsip-filezone__status"
                                data-arsip-file-status
                                data-encrypted-hint="{{ __('ui.admin.arsip.file_encrypted_hint') }}"
                                data-plain-hint="{{ __('ui.admin.arsip.file_plain_hint') }}"
                                hidden
                            ></p>
                            @error('arsip')
                                <p id="arsip-error" class="lf-error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset class="arsip-fieldset">
                            <legend class="arsip-fieldset__legend">{{ __('ui.admin.arsip.mode_label') }}</legend>
                            <div class="arsip-radios">
                                <label class="arsip-radio-card" for="mode_abaikan">
                                    <input
                                        id="mode_abaikan"
                                        type="radio"
                                        name="mode"
                                        value="abaikan"
                                        class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--accent)]"
                                        @checked(old('mode', 'abaikan') === 'abaikan')
                                        required
                                    >
                                    <span class="min-w-0">
                                        <span class="block text-[13px] font-medium text-[var(--text-primary)]">{{ __('ui.admin.arsip.mode_skip') }}</span>
                                        <span class="mt-0.5 block text-xs leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.mode_skip_help') }}</span>
                                    </span>
                                </label>

                                <label class="arsip-radio-card" for="mode_timpa">
                                    <input
                                        id="mode_timpa"
                                        type="radio"
                                        name="mode"
                                        value="timpa"
                                        class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--accent)]"
                                        @checked(old('mode') === 'timpa')
                                        required
                                    >
                                    <span class="min-w-0">
                                        <span class="block text-[13px] font-medium text-[var(--text-primary)]">{{ __('ui.admin.arsip.mode_overwrite') }}</span>
                                        <span class="mt-0.5 block text-xs leading-relaxed text-[var(--text-muted)]">{{ __('ui.admin.arsip.mode_overwrite_help') }}</span>
                                    </span>
                                </label>
                            </div>
                            @error('mode')
                                <p class="lf-error-text">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <label class="arsip-option" for="sertakan_permintaan_impor">
                            <input class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--accent)]" type="checkbox" id="sertakan_permintaan_impor" name="sertakan_permintaan" value="1" @checked(old('sertakan_permintaan'))>
                            <span>{{ __('ui.admin.arsip.include_requests') }}</span>
                        </label>

                        <input type="hidden" name="kata_sandi" id="kata_sandi_impor" value="">
                    </div>

                    <div class="arsip-card__footer">
                        <button type="submit" class="lf-btn lf-btn-secondary w-full sm:w-auto">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 15V3m0 0 4 4m-4-4L8 7M4 19h16" />
                            </svg>
                            {{ __('ui.admin.arsip.import_button') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <dialog id="arsip-password-dialog" class="guide-dialog about-dialog" aria-labelledby="arsip-password-title" data-arsip-password-dialog>
        <div class="guide-dialog__header">
            <div class="min-w-0">
                <h2 id="arsip-password-title" class="text-base font-semibold text-[var(--text-primary)]">
                    {{ __('ui.admin.arsip.import_password_title') }}
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-[var(--text-secondary)]">
                    {{ __('ui.admin.arsip.import_password_body') }}
                </p>
            </div>
            <button
                type="button"
                data-dialog-close
                class="lf-icon-btn -mr-1 -mt-1 shrink-0"
                aria-label="{{ __('ui.guide.close') }}"
            >
                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" d="m3 3 10 10M13 3 3 13" />
                </svg>
            </button>
        </div>

        <form method="dialog" class="guide-dialog__body about-dialog__body" data-arsip-password-form>
            <div class="lf-field !mb-0">
                <label for="arsip_password_input">{{ __('ui.admin.arsip.import_password_label') }}</label>
                <div class="lf-auth-password">
                    <input
                        class="lf-input"
                        id="arsip_password_input"
                        name="kata_sandi_popup"
                        type="password"
                        autocomplete="current-password"
                        required
                        autofocus
                    >
                    <button
                        type="button"
                        class="lf-auth-eye"
                        data-password-toggle="arsip_password_input"
                        aria-pressed="false"
                        aria-label="{{ __('ui.admin.arsip.show_password') }}"
                        title="{{ __('ui.admin.arsip.show_password') }}"
                    >
                        <svg width="17" height="17" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linejoin="round" d="M1.5 8S3.6 3.5 8 3.5 14.5 8 14.5 8 12.4 12.5 8 12.5 1.5 8 1.5 8Z" />
                            <circle cx="8" cy="8" r="2.1" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="guide-dialog__footer about-dialog__footer guide-dialog__footer--flush">
                <button type="button" class="lf-btn lf-btn-secondary" data-dialog-close>
                    {{ __('ui.guide.close') }}
                </button>
                <button type="submit" class="lf-btn">
                    {{ __('ui.admin.arsip.import_password_submit') }}
                </button>
            </div>
        </form>
    </dialog>
@endsection
