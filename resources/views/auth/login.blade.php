@extends('layouts.app')

@section('title', __('ui.auth.login_title'))

@section('content')
    {{-- Header sama seperti homepage, tapi tanpa tombol Panduan/Cek Status dan tanpa tombol Masuk Staf agar tindak redundan. --}}
    <header class="lf-header">
        <div class="lf-header-inner">
            <a href="{{ route('beranda') }}" class="lf-header__brand">
                <img
                    src="{{ asset('icon.png') }}"
                    alt="Logo Lost and Found Fasilkom"
                    width="44"
                    height="44"
                    class="lf-header__app-icon"
                >
                <span class="lf-header__brand-text">
                    <strong class="lf-header__brand-name">Lost and Found Fasilkom</strong>
                    <span class="lf-header__brand-sub">{{ __('ui.header.tagline') }}</span>
                </span>
            </a>

            <div class="lf-header__switchers" aria-label="{{ __('ui.header.nav') }}">
                @include('partials.locale-toggle')

                @include('partials.theme-toggle')
            </div>

            <span class="lf-header-sep" aria-hidden="true"></span>

            <nav class="lf-header__nav" aria-label="{{ __('ui.header.nav') }}">
                <a href="{{ route('beranda') }}" class="lf-nav-link lf-nav-link--soft inline-flex items-center gap-1.5 no-underline">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6.5 3.5 2 8l4.5 4.5M2.5 8H14" />
                    </svg>
                    <span>{{ __('ui.auth.back_home') }}</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="lf-auth-page">
        <div class="lf-auth-shell lf-auth-card">
            {{-- Zona atas mengikuti struktur referensi SSO, tetapi memakai lambang sistem sendiri dan palet biru internal. --}}
            <div class="lf-auth-hero">
                <img
                    src="{{ asset('icon.png') }}"
                    alt="Logo Lost and Found Fasilkom"
                    width="72"
                    height="72"
                    class="lf-auth-logo"
                >
                <p class="lf-auth-hero-text">{{ __('ui.auth.login_intro') }}</p>
            </div>

            @php
                $panelAktif = ($errors->any() || session('session_replaced') || session('status'))
                    ? 'login'
                    : match (request()->query('bantuan')) {
                        'daftar' => 'register',
                        'lupa' => 'forgot',
                        default => 'login',
                    };
            @endphp

            <div class="lf-auth-body" data-auth-container>
                <div data-auth-panel="login" @if ($panelAktif !== 'login') hidden @endif>
                <div class="lf-auth-heading">
                    <svg class="lf-auth-heading-icon" width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="3" y="7" width="10" height="7" rx="1.6" />
                        <path stroke-linecap="round" d="M5.5 7V5a2.5 2.5 0 0 1 5 0v2" />
                    </svg>
                    <h1 class="lf-auth-heading-text">{{ __('ui.auth.login_heading') }}</h1>
                </div>

                @if (session('status'))
                    <div class="lf-alert lf-alert-success mt-4" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('session_replaced'))
                    <div class="lf-alert lf-alert-error mt-4" role="alert">
                        {{ session('session_replaced') }}
                    </div>

                    <dialog id="session-replaced-dialog" class="guide-dialog about-dialog" aria-labelledby="session-replaced-title" data-auto-open="true">
                        <div class="guide-dialog__header">
                            <h2 id="session-replaced-title" class="text-base font-semibold text-[var(--text-primary)]">
                                {{ __('ui.auth.session_replaced_title') }}
                            </h2>

                            <button
                                type="button"
                                data-dialog-close
                                class="lf-icon-btn -mr-1 -mt-1 shrink-0"
                                aria-label="{{ __('ui.auth.session_replaced_close') }}"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" d="m3 3 10 10M13 3 3 13" />
                                </svg>
                            </button>
                        </div>

                        <div class="guide-dialog__body about-dialog__body">
                            <p class="text-sm leading-relaxed text-[var(--text-secondary)]">
                                {{ session('session_replaced') }}
                            </p>
                        </div>

                        <div class="guide-dialog__footer about-dialog__footer">
                            <button type="button" class="lf-btn" data-dialog-close autofocus>
                                {{ __('ui.auth.session_replaced_close') }}
                            </button>
                        </div>
                    </dialog>
                @endif

                @error('auth')
                    <div class="lf-alert lf-alert-error mt-4" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <form method="POST" action="{{ route('login.store') }}" class="mt-5">
                    @csrf

                    <div class="lf-field">
                        <label for="identifier">{{ __('ui.auth.identifier') }}</label>
                        <input
                            id="identifier"
                            name="identifier"
                            type="text"
                            value="{{ old('identifier') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="{{ __('ui.auth.identifier_placeholder') }}"
                            @error('identifier') aria-invalid="true" aria-describedby="identifier-error" @enderror
                            class="lf-input @error('identifier') lf-input-error @enderror"
                        >
                        @error('identifier')
                            <p id="identifier-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="password">{{ __('ui.auth.password') }}</label>
                        <div class="lf-auth-password">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="{{ __('ui.auth.password_placeholder') }}"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                class="lf-input @error('password') lf-input-error @enderror"
                            >
                            <button
                                type="button"
                                class="lf-auth-eye"
                                data-password-toggle="password"
                                aria-label="{{ __('ui.auth.password') }}"
                                title="{{ __('ui.auth.password') }}"
                            >
                                <svg width="17" height="17" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linejoin="round" d="M1.5 8S3.6 3.5 8 3.5 14.5 8 14.5 8 12.4 12.5 8 12.5 1.5 8 1.5 8Z" />
                                    <circle cx="8" cy="8" r="2.1" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-consent mt-4 items-center">
                        <input
                            class="h-4 w-4 accent-[var(--accent)]"
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            @checked(old('remember'))
                        >
                        <label class="font-normal" for="remember">
                            {{ __('ui.auth.remember_me') }}
                        </label>
                    </div>

                    <button type="submit" class="lf-btn mt-4 min-h-11 w-full">
                        {{ __('ui.auth.submit') }}
                    </button>
                </form>

                <div class="lf-auth-alt-links">
                    <a href="{{ route('login', ['bantuan' => 'daftar']) }}" class="lf-link text-xs" data-auth-switch="register">
                        {{ __('ui.auth.register_link') }}
                    </a>
                    <span class="lf-auth-alt-sep" aria-hidden="true">&middot;</span>
                    <a href="{{ route('login', ['bantuan' => 'lupa']) }}" class="lf-link text-xs" data-auth-switch="forgot">
                        {{ __('ui.auth.forgot_link') }}
                    </a>
                </div>
                </div>

                <div data-auth-panel="register" class="lf-auth-info-panel" @if ($panelAktif !== 'register') hidden @endif>
                    <h2 class="lf-auth-info-title" tabindex="-1" data-auth-focus>{{ __('ui.auth.register_panel_title') }}</h2>
                    <p class="lf-auth-info-body">{{ __('ui.auth.register_panel_body') }}</p>
                    <a href="{{ route('login') }}" class="lf-btn lf-btn-secondary mt-5 inline-flex min-h-11 w-full items-center justify-center gap-1.5" data-auth-switch="login">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6.5 3.5 2 8l4.5 4.5M2.5 8H14" />
                        </svg>
                        {{ __('ui.auth.back_to_login') }}
                    </a>
                </div>

                <div data-auth-panel="forgot" class="lf-auth-info-panel" @if ($panelAktif !== 'forgot') hidden @endif>
                    <h2 class="lf-auth-info-title" tabindex="-1" data-auth-focus>{{ __('ui.auth.forgot_panel_title') }}</h2>
                    <p class="lf-auth-info-body">{{ __('ui.auth.forgot_panel_body') }}</p>
                    <ol class="lf-auth-steps">
                        @foreach (__('ui.auth.forgot_panel_steps') as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                    <a href="{{ route('login') }}" class="lf-btn lf-btn-secondary mt-5 inline-flex min-h-11 w-full items-center justify-center gap-1.5" data-auth-switch="login">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6.5 3.5 2 8l4.5 4.5M2.5 8H14" />
                        </svg>
                        {{ __('ui.auth.back_to_login') }}
                    </a>
                </div>

            </div>

            <div class="lf-auth-foot">
                <p class="lf-auth-foot-text">&copy; {{ date('Y') }} {{ __('ui.footer.university') }}</p>
            </div>
        </div>
    </main>
@endsection
