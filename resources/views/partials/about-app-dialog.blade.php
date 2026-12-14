<dialog id="about-app-dialog" class="guide-dialog about-dialog" aria-labelledby="about-app-title">
    <div class="guide-dialog__header">
        <div class="min-w-0">
            <p class="guide-eyebrow">{{ __('ui.about.eyebrow') }}</p>
            <h2 id="about-app-title" class="text-base font-semibold text-[var(--text-primary)]">
                {{ __('ui.about.title') }}
            </h2>
            <p class="mt-1 text-sm leading-relaxed text-[var(--text-secondary)]">
                {{ __('ui.about.intro') }}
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

    <div class="guide-dialog__body about-dialog__body">
        <div class="about-dialog__brand">
            <img
                src="{{ asset('icon.png') }}"
                alt="Logo Lost and Found Fasilkom"
                width="56"
                height="56"
                class="about-dialog__logo"
            >
            <div class="min-w-0">
                <p class="about-dialog__app-name">{{ __('ui.app.full_name') }}</p>
            </div>
        </div>

        <dl class="lf-definition-grid about-dialog__meta">
            <dt>{{ __('ui.about.version_label') }}</dt>
            <dd>{{ __('ui.about.version') }}</dd>
            <dt>{{ __('ui.about.stack_label') }}</dt>
            <dd>{{ __('ui.about.stack') }}</dd>
            <dt>{{ __('ui.about.manager_label') }}</dt>
            <dd>{{ __('ui.footer.manager_office') }}</dd>
        </dl>

        <p class="about-dialog__body-text">{{ __('ui.about.body') }}</p>
        <p class="about-dialog__body-text">{{ __('ui.about.privacy') }}</p>

        <div class="guide-dialog__privacy about-dialog__privacy">
            <h3 class="flex items-center gap-1.5 text-sm font-semibold text-[var(--text-primary)]">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 1.5 13 3v4c0 3.5-2 5.8-5 7.5C5 12.8 3 10.5 3 7V3l5-1.5ZM5.8 8l1.6 1.6L10.8 6" />
                </svg>
                <span>{{ __('ui.guide.privacy_title') }}</span>
            </h3>
            <p class="mt-1">{{ __('ui.guide.privacy_body') }}</p>
        </div>
    </div>

    <div class="guide-dialog__footer about-dialog__footer">
        <a href="{{ route('tim-pengembang') }}" class="lf-btn lf-btn-secondary">
            {{ __('ui.footer.team') }}
        </a>
        <button type="button" class="lf-btn" data-dialog-close>
            {{ __('ui.guide.close') }}
        </button>
    </div>
</dialog>
