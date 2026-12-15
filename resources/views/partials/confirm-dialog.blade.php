<dialog id="lf-confirm-dialog" class="guide-dialog about-dialog" aria-labelledby="lf-confirm-title" data-confirm-dialog>
    <div class="guide-dialog__header">
        <h2 id="lf-confirm-title" class="text-base font-semibold text-[var(--text-primary)]">
            {{ __('ui.confirm.title') }}
        </h2>

        <button
            type="button"
            data-dialog-close
            class="lf-icon-btn -mr-1 -mt-1 shrink-0"
            aria-label="{{ __('ui.confirm.cancel') }}"
        >
            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" d="m3 3 10 10M13 3 3 13" />
            </svg>
        </button>
    </div>

    <div class="guide-dialog__body about-dialog__body">
        <p class="text-sm leading-relaxed text-[var(--text-secondary)]" data-confirm-message></p>
    </div>

    <div class="guide-dialog__footer about-dialog__footer">
        <button type="button" class="lf-btn lf-btn-secondary" data-dialog-close autofocus>
            {{ __('ui.confirm.cancel') }}
        </button>
        <button type="button" class="lf-btn" data-confirm-accept>
            {{ __('ui.confirm.accept') }}
        </button>
    </div>
</dialog>
