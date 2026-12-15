<dialog id="visitor-guide-dialog" class="guide-dialog guide-dialog--wide" aria-labelledby="visitor-guide-title">
    <div class="guide-dialog__header">
        <div class="min-w-0">
            <p class="guide-eyebrow"><span data-guide-counter>1/4</span></p>
            <h2 id="visitor-guide-title" class="text-base font-semibold text-[var(--text-primary)]" data-guide-heading>
                {{ __('ui.guide.title') }}
            </h2>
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

    <div class="guide-dialog__body guide-stepper-body">
        <ol class="guide-stepper-dots" aria-hidden="true">
            <li class="is-active" data-guide-dot="0"></li>
            <li data-guide-dot="1"></li>
            <li data-guide-dot="2"></li>
            <li data-guide-dot="3"></li>
        </ol>

        <div data-guide-panel="0" hidden>
            <div class="guide-guided-copy">
                <div>
                    <h3 class="sr-only">{{ __('ui.guide.step1_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step1_body') }}</p>
                </div>
            </div>
            {{-- Mockup memakai komponen .lf-* yang sama seperti beranda asli: search, chip, kartu barang. --}}
            <div class="guide-mock-real" inert aria-hidden="true" aria-label="{{ __('ui.guide.mock_step1_title') }}">
                <p class="guide-mock-caption">
                    <strong>{{ __('ui.guide.mock_step1_title') }}</strong>
                    <span>{{ __('ui.guide.mock_step1_subtitle') }}</span>
                </p>
                <div class="lf-search guide-mock-form" style="margin-top:0" aria-hidden="true">
                    <div class="lf-search-wrap">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="7" cy="7" r="4.5" /><path d="m10.5 10.5 3 3" /></svg>
                        <input
                            class="lf-search-input"
                            type="search"
                            name="q"
                            readonly
                            tabindex="-1" inert
                            value="{{ __('ui.guide.mock_search') }}"
                            aria-label="{{ __('ui.beranda.search_label') }}"
                        >
                    </div>
                    <span class="lf-btn" aria-hidden="true">{{ __('ui.beranda.search_button') }}</span>
                </div>
                <div class="lf-chips" aria-hidden="true">
                    <span class="lf-chip active">{{ __('ui.beranda.filter_all') }}</span>
                    <span class="lf-chip">{{ __('ui.guide.mock_chip_electronics') }}</span>
                    <span class="lf-chip">{{ __('ui.guide.mock_chip_accessories') }}</span>
                </div>
                <article class="lf-card guide-mock-real-card">
                    <div class="lf-card-photo-wrap">
                        <img
                            class="lf-card-photo"
                            src="{{ asset('images/guide-contoh-buku.jpg') }}"
                            alt="{{ __('ui.guide.mock_photo_alt') }}"
                            width="640"
                            height="427"
                            loading="lazy"
                        >
                    </div>
                    <div class="lf-card-body">
                        <div class="lf-card-head">
                            <h4 class="m-0 text-sm font-medium text-[var(--text-primary)]">{{ __('ui.guide.mock_item_name') }}</h4>
                            <span class="lf-badge lf-badge-success">{{ __('ui.barang.status_available') }}</span>
                        </div>
                        <p class="lf-card-meta">{{ __('ui.guide.mock_item_meta') }}</p>
                        <div class="lf-card-actions">
                            <span class="lf-btn lf-btn-secondary lf-btn-sm" aria-hidden="true">{{ __('ui.beranda.view_detail') }}</span>
                            <span class="lf-btn lf-btn-sm" aria-hidden="true">{{ __('ui.beranda.claim') }}</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div data-guide-panel="1" hidden>
            <div class="guide-guided-copy">
                <div>
                    <h3 class="sr-only">{{ __('ui.guide.step2_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step2_body') }}</p>
                </div>
            </div>
            {{-- Mockup memakai .lf-card + .lf-field + .lf-input + input file asli seperti form pengajuan. --}}
            <div class="guide-mock-real" inert aria-hidden="true" aria-label="{{ __('ui.guide.mock_step2_title') }}">
                <p class="guide-mock-caption">
                    <strong>{{ __('ui.guide.mock_step2_title') }}</strong>
                    <span>{{ __('ui.guide.mock_step2_subtitle') }}</span>
                </p>
                <section class="lf-card guide-mock-card-pad p-5">
                    <h4 class="mb-2 text-[17px] font-semibold text-[var(--text-primary)]">{{ __('ui.pengajuan.applicant_data') }}</h4>
                    <p class="m-0 text-[13px] text-[var(--text-muted)]">{{ __('ui.pengajuan.required_note') }}</p>
                    <div class="mt-4">
                        <div class="lf-field">
                            <label>{{ __('ui.pengajuan.name') }}</label>
                            <input class="lf-input" type="text" readonly tabindex="-1" inert value="{{ __('ui.guide.mock_field_name_value') }}" placeholder="{{ __('ui.pengajuan.name_placeholder') }}">
                        </div>
                        <div class="lf-field">
                            <label>{{ __('ui.pengajuan.email') }}</label>
                            <input class="lf-input" type="email" readonly tabindex="-1" inert value="{{ __('ui.guide.mock_field_email_value') }}" placeholder="nama@email.com">
                        </div>
                        <div class="lf-field">
                            <label>{{ __('ui.pengajuan.id_number') }}</label>
                            <input class="lf-input" type="text" readonly tabindex="-1" inert placeholder="{{ __('ui.pengajuan.id_number_placeholder') }}">
                        </div>
                        <div class="lf-field">
                            <label>{{ __('ui.pengajuan.id_photo') }}</label>
                            <input class="lf-input" type="file" tabindex="-1" inert aria-hidden="true">
                            <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.pengajuan.id_photo_help') }}</p>
                        </div>
                        <div class="lf-field">
                            <label>{{ __('ui.pengajuan.selfie_photo') }}</label>
                            <input class="lf-input" type="file" tabindex="-1" inert aria-hidden="true">
                            <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.pengajuan.selfie_photo_help') }}</p>
                        </div>
                        <div class="lf-consent">
                            <input class="mt-0.5 h-4 w-4 accent-[var(--accent)]" type="checkbox" tabindex="-1" inert aria-hidden="true">
                            <label class="font-normal">{{ __('ui.pengajuan.consent') }}</label>
                        </div>
                        <span class="lf-btn mt-4" aria-hidden="true">{{ __('ui.pengajuan.submit') }}</span>
                    </div>
                </section>
            </div>
        </div>

        <div data-guide-panel="2" hidden>
            <div class="guide-guided-copy">
                <div>
                    <h3 class="sr-only">{{ __('ui.guide.step3_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step3_body') }}</p>
                </div>
            </div>
            {{-- Mockup memakai .lf-card + .lf-code-box persis halaman berhasil asli. --}}
            <div class="guide-mock-real" inert aria-hidden="true" aria-label="{{ __('ui.guide.mock_step3_title') }}">
                <p class="guide-mock-caption">
                    <strong>{{ __('ui.guide.mock_step3_title') }}</strong>
                    <span>{{ __('ui.guide.mock_step3_subtitle') }}</span>
                </p>
                <div class="lf-card guide-mock-card-pad p-7">
                    <h4 class="mb-2 text-2xl font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.berhasil.heading') }}</h4>
                    <p class="m-0 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.berhasil.intro') }}</p>
                    <div class="lf-code-box">
                        <p class="lf-code-label">{{ __('ui.berhasil.receipt_label') }}</p>
                        <p class="lf-code font-mono">{{ __('ui.guide.mock_receipt_value') }}</p>
                    </div>
                    <div class="lf-alert">
                        <p class="m-0">{!! __('ui.berhasil.local_storage_warning') !!}</p>
                    </div>
                    <div class="mt-4">
                        <span class="lf-btn lf-btn-secondary lf-btn-sm" aria-hidden="true">{{ __('ui.berhasil.copy') }}</span>
                    </div>
                    <div class="lf-alert mt-5">
                        <p class="m-0">{{ __('ui.berhasil.pickup_note') }}</p>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="lf-btn" aria-hidden="true">{{ __('ui.berhasil.check_status') }}</span>
                        <span class="lf-btn lf-btn-secondary" aria-hidden="true">{{ __('ui.berhasil.back_home') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div data-guide-panel="3" hidden>
            <div class="guide-guided-copy">
                <div>
                    <h3 class="sr-only">{{ __('ui.guide.step4_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step4_body') }}</p>
                </div>
            </div>
            {{-- Mockup memakai .lf-card + .lf-search persis halaman cek-status asli. --}}
            <div class="guide-mock-real" inert aria-hidden="true" aria-label="{{ __('ui.guide.mock_step4_title') }}">
                <p class="guide-mock-caption">
                    <strong>{{ __('ui.guide.mock_step4_title') }}</strong>
                    <span>{{ __('ui.guide.mock_step4_subtitle') }}</span>
                </p>
                <section class="lf-card guide-mock-card-pad p-5">
                    <div class="lf-search lf-form-inline guide-mock-form" style="margin-top:0" aria-hidden="true">
                        <label class="grid flex-1 gap-1.5 text-xs font-medium text-[var(--text-muted)]">
                            {{ __('ui.cek_status.receipt_code') }}
                            <input
                                class="lf-input tabular-nums"
                                type="text"
                                readonly
                                tabindex="-1" inert
                                value="{{ __('ui.guide.mock_receipt_value') }}"
                                placeholder="{{ __('ui.cek_status.receipt_placeholder') }}"
                                autocomplete="off"
                            >
                        </label>
                        <span class="lf-btn" aria-hidden="true">{{ __('ui.cek_status.submit') }}</span>
                    </div>
                    <div class="mt-5 border-t border-[var(--border-hairline)] pt-5">
                        <div class="lf-status-header">
                            <div class="lf-status-header__row">
                                <h4 class="m-0 text-lg font-semibold text-[var(--text-primary)]">{{ __('ui.cek_status.result_title') }}</h4>
                                <span class="lf-badge lf-badge--prominent lf-badge-success">
                                    {{ __('ui.guide.mock_track_approved') }}
                                </span>
                            </div>
                            <p class="lf-status-header__summary">{{ __('ui.cek_status.status_summary.disetujui') }}</p>
                        </div>
                        <dl class="lf-definition-grid mt-5">
                            <dt>{{ __('ui.cek_status.receipt_code') }}</dt>
                            <dd class="font-mono">{{ __('ui.guide.mock_receipt_value') }}</dd>
                            <dt>{{ __('ui.cek_status.request_number') }}</dt>
                            <dd>REQ-0001</dd>
                            <dt>{{ __('ui.cek_status.applicant') }}</dt>
                            <dd>{{ __('ui.guide.mock_field_name_value') }}</dd>
                            <dt>{{ __('ui.cek_status.submitted_at') }}</dt>
                            <dd>20/11/9999</dd>
                        </dl>
                        <h4 class="mt-5 text-sm font-semibold text-[var(--text-primary)]">{{ __('ui.cek_status.item_section') }}</h4>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="lf-list-row lf-list-row--receipt">
                                <span class="flex min-w-0 items-center gap-3">
                                    <img
                                        src="{{ asset('images/guide-contoh-buku.jpg') }}"
                                        alt=""
                                        width="48"
                                        height="48"
                                        class="h-12 w-12 shrink-0 rounded-md border border-[var(--border-hairline)] bg-[var(--surface-card)] object-cover"
                                        loading="lazy"
                                    >
                                    <span class="lf-list-title truncate">{{ __('ui.guide.mock_item_name') }}</span>
                                </span>
                                <span class="lf-list-cat">{{ __('ui.guide.mock_chip_accessories') }}</span>
                            </li>
                        </ul>
                    </div>
                </section>
            </div>
        </div>

        <div class="guide-dialog__privacy">
            <h3 class="flex items-center gap-1.5 text-sm font-semibold text-[var(--text-primary)]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 1.5 13 3v4c0 3.5-2 5.8-5 7.5C5 12.8 3 10.5 3 7V3l5-1.5ZM5.8 8l1.6 1.6L10.8 6" />
                </svg>
                <span>{{ __('ui.guide.privacy_title') }}</span>
            </h3>
            <p class="mt-1">{{ __('ui.guide.privacy_body') }}</p>
            <p class="mt-2">
                <a href="{{ route('faq') }}" class="lf-link text-[13px]">{{ __('ui.guide.faq_link') }} &rarr;</a>
            </p>
        </div>
    </div>

    <div class="guide-dialog__footer guide-stepper-footer">
        <button type="button" class="lf-btn lf-btn-secondary" data-guide-prev disabled>
            {{ __('ui.guide.previous') }}
        </button>
        <a href="{{ route('pengajuan.cek-status') }}" class="lf-btn lf-btn-secondary" data-guide-track hidden>
            {{ __('ui.guide.track') }}
        </a>
        <button type="button" class="lf-btn" data-guide-next>
            {{ __('ui.guide.next') }}
        </button>
    </div>
</dialog>
