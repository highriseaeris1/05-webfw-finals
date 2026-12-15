<dialog id="lf-image-lightbox" class="guide-dialog lf-lightbox-dialog" aria-labelledby="lf-lightbox-title" data-image-lightbox>
    <div class="guide-dialog__header">
        <h2 id="lf-lightbox-title" class="min-w-0 truncate text-base font-semibold text-[var(--text-primary)]" data-lightbox-title></h2>
        <button
            type="button"
            data-dialog-close
            class="lf-icon-btn -mr-1 shrink-0"
            aria-label="{{ __('ui.guide.close') }}"
        >
            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" d="m3 3 10 10M13 3 3 13" />
            </svg>
        </button>
    </div>

    <div class="lf-lightbox-body">
        <img src="" alt="" class="lf-lightbox-img" data-lightbox-image>
    </div>
</dialog>
