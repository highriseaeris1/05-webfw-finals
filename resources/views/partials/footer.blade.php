<footer aria-label="{{ __('ui.footer.aria_label') }}" class="footer-identitas mt-auto">
    <div class="footer-identitas__inner">
        <div class="footer-identitas__brand">
            <div class="footer-identitas__crestset" role="img" aria-label="Lambang Universitas Singaperbangsa Karawang dan Fakultas Ilmu Komputer">
                <img
                    src="{{ asset('images/unsika-badge-dark.png') }}"
                    class="lf-unsika-badge lf-unsika-badge--dark"
                    alt=""
                    width="32"
                    height="32"
                    loading="lazy"
                >
                <img
                    src="{{ asset('images/unsika-badge-light.png') }}"
                    class="lf-unsika-badge lf-unsika-badge--light"
                    alt=""
                    aria-hidden="true"
                    width="32"
                    height="32"
                    loading="lazy"
                >
                <img
                    src="{{ asset('images/fasilkom-badge-dark.png') }}"
                    class="lf-fasilkom-badge lf-fasilkom-badge--dark"
                    alt=""
                    width="32"
                    height="32"
                    loading="lazy"
                >
                <img
                    src="{{ asset('images/fasilkom-badge-light.png') }}"
                    class="lf-fasilkom-badge lf-fasilkom-badge--light"
                    alt=""
                    aria-hidden="true"
                    width="32"
                    height="32"
                    loading="lazy"
                >
            </div>
            <span class="footer-identitas__wordstack">
                <span class="footer-identitas__wordmark">Fasilkom UNSIKA</span>
                <span class="footer-identitas__wordsub">Universitas Singaperbangsa Karawang</span>
            </span>
        </div>

        <div class="footer-identitas__links">
            <div class="footer-identitas__group" aria-label="UNSIKA">
                <span class="footer-identitas__group-label">UNSIKA</span>
                <a
                    href="https://www.instagram.com/official.unsika/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-identitas__social"
                    aria-label="{{ __('ui.footer.unsika_instagram') }}"
                    title="{{ __('ui.footer.unsika_instagram') }}"
                >
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <rect x="2" y="2" width="12" height="12" rx="3.2" />
                        <circle cx="8" cy="8" r="2.75" />
                        <circle cx="11.5" cy="4.5" r="0.6" fill="currentColor" stroke="none" />
                    </svg>
                </a>
                <a
                    href="https://www.youtube.com/@unsikaofficial6229"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-identitas__social"
                    aria-label="{{ __('ui.footer.unsika_youtube') }}"
                    title="{{ __('ui.footer.unsika_youtube') }}"
                >
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <rect x="1.5" y="3.25" width="13" height="9.5" rx="2.5" />
                        <path stroke-linejoin="round" d="M6.75 6.25 10.25 8l-3.5 1.75v-3.5Z" />
                    </svg>
                </a>
            </div>

            <span class="footer-identitas__sep" aria-hidden="true"></span>

            <div class="footer-identitas__group" aria-label="Fasilkom">
                <span class="footer-identitas__group-label">Fasilkom</span>
                <a
                    href="https://www.instagram.com/fasilkomunsika/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-identitas__social"
                    aria-label="{{ __('ui.footer.fasilkom_instagram') }}"
                    title="{{ __('ui.footer.fasilkom_instagram') }}"
                >
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <rect x="2" y="2" width="12" height="12" rx="3.2" />
                        <circle cx="8" cy="8" r="2.75" />
                        <circle cx="11.5" cy="4.5" r="0.6" fill="currentColor" stroke="none" />
                    </svg>
                </a>
                <a
                    href="https://www.youtube.com/@fasilkomunsikaofficial8915"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-identitas__social"
                    aria-label="{{ __('ui.footer.fasilkom_youtube') }}"
                    title="{{ __('ui.footer.fasilkom_youtube') }}"
                >
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <rect x="1.5" y="3.25" width="13" height="9.5" rx="2.5" />
                        <path stroke-linejoin="round" d="M6.75 6.25 10.25 8l-3.5 1.75v-3.5Z" />
                    </svg>
                </a>
            </div>
        </div>

        <button
            type="button"
            popovertarget="team-members-popover"
            aria-haspopup="dialog"
            class="footer-identitas__team inline-flex h-8 items-center gap-1.5 rounded-lg px-2.5 text-sm font-medium text-[var(--accent-ink)] transition hover:bg-[var(--accent-soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--border-strong)]"
        >
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm0 0c2 0 3.5 1 3.5 2.5V12H2.5v-1C2.5 9.5 4 8.5 6 8.5Zm4.6-.4a2.5 2.5 0 0 0 0-4.6M11 8.6c1.2.3 2 1.1 2 2.4v1" />
            </svg>
            <span>{{ __('ui.footer.team') }}</span>
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4 6 4 4 4-4" />
            </svg>
        </button>
    </div>

    <div
        id="team-members-popover"
        popover="auto"
        class="team-popover"
        role="dialog"
        aria-labelledby="team-popover-title"
    >
        <div class="flex items-center justify-between gap-4">
            <div class="min-w-0">
                <h2 id="team-popover-title" class="text-sm font-semibold text-[var(--text-primary)]">
                    {{ __('ui.footer.popover_title') }}
                </h2>
                <p class="team-popover__cohort">{{ __('ui.footer.cohort') }}</p>
            </div>

            <button
                type="button"
                data-popover-close
                class="lf-icon-btn -mr-1 shrink-0"
                aria-label="{{ __('ui.footer.close') }}"
            >
                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" d="m3 3 10 10M13 3 3 13" />
                </svg>
            </button>
        </div>

        {{-- Entri pertama tampil unggulan tanpa label jabatan apa pun. --}}
        <div class="team-popover__featured">
            <a
                href="https://github.com/highriseaeris1"
                target="_blank"
                rel="noopener noreferrer"
                data-avatar-pop
                class="lf-team-watcher-link flex items-center gap-3 rounded-lg border border-[var(--border-hairline)] bg-[var(--surface-subtle)] px-3 py-2.5 no-underline transition hover:border-[var(--border-strong)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--border-strong)]"
            >
                <img
                    src="https://avatars.githubusercontent.com/u/289398232?s=96&amp;v=4"
                    alt="Team Watcher"
                    width="32"
                    height="32"
                    loading="lazy"
                    class="lf-team-watcher-avatar h-8 w-8 shrink-0 rounded-md border border-[var(--border-hairline)] object-cover"
                >
                <span class="min-w-0 flex-1">
                    <span class="team-popover__name block truncate text-sm">Team Watcher</span>
                    <span class="team-popover__meta block">{{ __('ui.footer.github_profile') }}</span>
                </span>
                <svg class="h-4 w-4 shrink-0 text-[var(--text-muted)]" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 3H3v10h10v-3.5M9.5 2.5H13v3.5M13 2.5 7.5 8" />
                </svg>
            </a>
        </div>

        <div class="team-popover__divider" role="separator"></div>

        <ul class="m-0 flex list-none flex-col p-0">
            <li class="team-popover__row">
                <span class="team-popover__name text-sm">Atika Sari Ramadhani</span>
                <span class="team-popover__npm">2410631170013</span>
            </li>
            <li class="team-popover__row">
                <span class="team-popover__name text-sm">Ratu Bilqis Febriyani</span>
                <span class="team-popover__npm">2410631170044</span>
            </li>
            <li class="team-popover__row">
                <span class="team-popover__name text-sm">Ibnu Rahman Mulmuflihun</span>
                <span class="team-popover__npm">2410631170075</span>
            </li>
            <li class="team-popover__row">
                <span class="team-popover__name text-sm">Deandra Putra Yuriansyah</span>
                <span class="team-popover__npm">2410631170133</span>
            </li>
        </ul>
    </div>
</footer>
