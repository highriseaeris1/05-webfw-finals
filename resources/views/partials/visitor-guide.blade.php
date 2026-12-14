<dialog id="visitor-guide-dialog" class="guide-dialog" aria-labelledby="visitor-guide-title">
    <div class="guide-dialog__header flex items-start justify-between gap-4">
        <div class="min-w-0">
            <h2 id="visitor-guide-title" class="text-base font-semibold text-[var(--text-primary)]">
                {{ __('ui.guide.title') }}
            </h2>
            <p class="mt-1 text-sm leading-relaxed text-[var(--text-secondary)]">
                {{ __('ui.guide.intro') }}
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

    <div class="guide-dialog__body">
        <ol class="m-0 list-none p-0">
            <li class="guide-dialog__step">
                <span class="guide-dialog__step-num" aria-hidden="true">01</span>
                <div>
                    <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('ui.guide.step1_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step1_body') }}</p>
                </div>
            </li>

            <li class="guide-dialog__step">
                <span class="guide-dialog__step-num" aria-hidden="true">02</span>
                <div>
                    <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('ui.guide.step2_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step2_body') }}</p>
                </div>
            </li>

            <li class="guide-dialog__step">
                <span class="guide-dialog__step-num" aria-hidden="true">03</span>
                <div>
                    <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('ui.guide.step3_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step3_body') }}</p>
                </div>
            </li>

            <li class="guide-dialog__step">
                <span class="guide-dialog__step-num" aria-hidden="true">04</span>
                <div>
                    <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('ui.guide.step4_title') }}</h3>
                    <p class="mt-0.5 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.guide.step4_body') }}</p>
                </div>
            </li>
        </ol>

        <div class="guide-dialog__privacy">
            <h3 class="flex items-center gap-1.5 text-sm font-semibold text-[var(--text-primary)]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 1.5 13 3v4c0 3.5-2 5.8-5 7.5C5 12.8 3 10.5 3 7V3l5-1.5ZM5.8 8l1.6 1.6L10.8 6" />
                </svg>
                <span>{{ __('ui.guide.privacy_title') }}</span>
            </h3>
            <p class="mt-1">{{ __('ui.guide.privacy_body') }}</p>
        </div>
    </div>

    <div class="guide-dialog__footer">
        <a href="{{ route('beranda') }}" class="lf-btn">
            {{ __('ui.guide.browse') }}
        </a>
        <a href="{{ route('pengajuan.cek-status') }}" class="lf-btn lf-btn-secondary">
            {{ __('ui.guide.track') }}
        </a>
        <button type="button" data-dialog-close class="lf-btn lf-btn-secondary">
            {{ __('ui.guide.close') }}
        </button>
    </div>
</dialog>
