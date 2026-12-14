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
                <p class="footer-identitas__brand-tagline">{{ __('ui.footer.university') }}</p>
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
                    <a href="mailto:info@unsika.ac.id" class="footer-identitas__link footer-identitas__link--social">
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="1.5" y="3.5" width="13" height="9" rx="1.6" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 4.5 5.75 4 5.75-4" />
                        </svg>
                        <span>info@unsika.ac.id</span>
                    </a>
                </li>
                <li>
                    <a
                        href="https://www.instagram.com/official.unsika/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="footer-identitas__link footer-identitas__link--social"
                    >
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="2" y="2" width="12" height="12" rx="3.2" />
                            <circle cx="8" cy="8" r="2.75" />
                            <circle cx="11.5" cy="4.5" r="0.6" fill="currentColor" stroke="none" />
                        </svg>
                        <span>@official.unsika</span>
                    </a>
                </li>
                <li>
                    <a
                        href="https://www.youtube.com/@unsikaofficial6229"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="footer-identitas__link footer-identitas__link--social"
                    >
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="1.5" y="3.25" width="13" height="9.5" rx="2.5" />
                            <path stroke-linejoin="round" d="M6.75 6.25 10.25 8l-3.5 1.75v-3.5Z" />
                        </svg>
                        <span>UNSIKA Official</span>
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
