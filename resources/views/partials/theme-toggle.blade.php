<button
    type="button"
    data-theme-toggle
    class="lf-icon-btn"
    aria-label="{{ __('ui.theme.system') }}"
    title="{{ __('ui.theme.system') }}"
>
    {{-- Tiga ikon keadaan tema; skrip tema menyembunyikan dua yang tidak aktif. --}}
    <svg data-theme-icon="system" class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <rect x="1.75" y="2.25" width="12.5" height="8.5" rx="1.5" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 13.75h5M8 10.75v3" />
    </svg>
    <svg data-theme-icon="light" class="hidden h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <circle cx="8" cy="8" r="2.5" />
        <path stroke-linecap="round" d="M8 1.5v1.5M8 13v1.5M1.5 8H3M13 8h1.5M3.4 3.4l1 1M11.6 11.6l1 1M12.6 3.4l-1 1M4.4 11.6l-1 1" />
    </svg>
    <svg data-theme-icon="dark" class="hidden h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 9.5A5.5 5.5 0 1 1 6.5 2.5a4.5 4.5 0 0 0 7 7Z" />
    </svg>
    <span data-theme-label class="sr-only">{{ __('ui.theme.system') }}</span>
</button>
