{{--
    Footer institusional: pita biru gelap dengan garis emas tipis di atasnya.
    Susunannya mengikuti irama empat kolom milik situs universitas, tetapi
    isinya murni milik sistem ini: identitas, navigasi, pengelola, kontak.
    Hanya lambang UNSIKA yang dipakai, tanpa lambang lain.
--}}
<footer aria-label="{{ __('ui.footer.aria_label') }}" class="footer-identitas mt-auto">
    <div class="footer-identitas__inner">
        <div class="footer-identitas__brand">
            <img
                src="{{ asset('images/unsika-emblem.png') }}"
                alt="{{ __('ui.footer.university') }}"
                width="48"
                height="45"
                loading="lazy"
                class="footer-identitas__emblem"
            >
            <div class="footer-identitas__brand-text">
                <p class="footer-identitas__brand-name">Fasilkom UNSIKA</p>
                <p class="footer-identitas__brand-tagline">{{ __('ui.footer.faculty_university') }}</p>
                <p class="footer-identitas__brand-address">{{ __('ui.footer.address') }}</p>
            </div>
        </div>

        <nav class="footer-identitas__col" aria-labelledby="footer-nav-heading">
            <h2 id="footer-nav-heading" class="footer-identitas__heading">{{ __('ui.footer.nav_heading') }}</h2>
            <ul class="footer-identitas__list">
                <li>
                    <a href="{{ route('beranda') }}" class="footer-identitas__link">{{ __('ui.footer.home') }}</a>
                </li>
                <li>
                    <a href="{{ route('pengajuan.cek-status') }}" class="footer-identitas__link">{{ __('ui.header.track_status') }}</a>
                </li>
                <li>
                    <a href="{{ route('tim-pengembang') }}" class="footer-identitas__link">{{ __('ui.footer.team') }}</a>
                </li>
                <li>
                    <a href="{{ route('faq') }}" class="footer-identitas__link">{{ __('ui.footer.faq') }}</a>
                </li>
                <li>
                    <a href="{{ route('login') }}" class="footer-identitas__link">{{ __('ui.header.staff_sign_in') }}</a>
                </li>
            </ul>
        </nav>

        <div class="footer-identitas__col">
            <h2 class="footer-identitas__heading">{{ __('ui.footer.manager_heading') }}</h2>
            <p class="footer-identitas__manager">{{ __('ui.footer.manager_office') }}</p>
        </div>

        <div class="footer-identitas__col">
            <h2 class="footer-identitas__heading">{{ __('ui.footer.contact_heading') }}</h2>
            <ul class="footer-identitas__list">
                <li>
                    <a href="mailto:fasilkom@unsika.ac.id" class="footer-identitas__link footer-identitas__link--social">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="1.5" y="3.5" width="13" height="9" rx="1.6" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 4.5 5.75 4 5.75-4" />
                        </svg>
                        <span>fasilkom@unsika.ac.id</span>
                    </a>
                </li>
                <li>
                    <a
                        href="https://www.instagram.com/fasilkomunsika/?igshid=dzh5zZzR6YXRxUW9Wk"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="footer-identitas__link footer-identitas__link--social"
                    >
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="2" y="2" width="12" height="12" rx="3.2" />
                            <circle cx="8" cy="8" r="2.75" />
                            <circle cx="11.5" cy="4.5" r="0.6" fill="currentColor" stroke="none" />
                        </svg>
                        <span>@fasilkomunsika</span>
                    </a>
                </li>
                <li>
                    <a
                        href="tel:+6287896314494"
                        class="footer-identitas__link footer-identitas__link--social"
                    >
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 2h3l1.5 4.5L5 8.5a12 12 0 0 0 5.5 5.5l2-2.5L17 13v3c0 .6-.4 1-1 1A15 15 0 0 1 2 3c0-.6.4-1 1-1Z" transform="scale(0.85)" />
                        </svg>
                        <span>+62 878-9631-4494</span>
                    </a>
                </li>
                <li>
                    <a
                        href="https://cs.unsika.ac.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="footer-identitas__link footer-identitas__link--social"
                    >
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <circle cx="8" cy="8" r="6" />
                            <ellipse cx="8" cy="8" rx="2.75" ry="6" />
                            <path d="M2.25 8h11.5" />
                        </svg>
                        <span>cs.unsika.ac.id</span>
                    </a>
                </li>
                <li>
                    <a
                        href="https://unsika.ac.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="footer-identitas__link footer-identitas__link--social"
                    >
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <circle cx="8" cy="8" r="6" />
                            <ellipse cx="8" cy="8" rx="2.75" ry="6" />
                            <path d="M2.25 8h11.5" />
                        </svg>
                        <span>unsika.ac.id</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="footer-identitas__bottom">
        <p class="footer-identitas__bottom-text">
            &copy; {{ date('Y') }} {{ __('ui.footer.university') }}. {{ __('ui.footer.rights') }}
        </p>
    </div>
</footer>
