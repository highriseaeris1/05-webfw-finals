@extends('layouts.app')

@section('title', __('ui.auth.password_title'))

@section('content')
    @php
        $sedangReset = (bool) auth()->user()?->passwordResetAktif();
    @endphp

    {{-- Header disamakan dengan halaman login agar seluruh layar autentikasi seragam. --}}
    <header class="lf-header">
        <div class="lf-header-inner">
            <a href="{{ $sedangReset ? route('password.edit') : route('dashboard') }}" class="lf-header__brand">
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
                @if ($sedangReset)
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="lf-nav-link lf-nav-link--soft">
                            {{ __('ui.nav.logout') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('dashboard') }}" class="lf-nav-link lf-nav-link--soft inline-flex items-center gap-1.5 no-underline">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6.5 3.5 2 8l4.5 4.5M2.5 8H14" />
                        </svg>
                        <span>{{ __('ui.auth.back_panel') }}</span>
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="lf-auth-page">
        <div class="lf-auth-shell lf-auth-card">
            <div class="lf-auth-hero">
                <img
                    src="{{ asset('icon.png') }}"
                    alt="Logo Lost and Found Fasilkom"
                    width="72"
                    height="72"
                    class="lf-auth-logo"
                >
                <p class="lf-auth-hero-text">
                    {{ $sedangReset ? __('ui.auth.reset_required_body') : __('ui.auth.password_intro') }}
                </p>
            </div>

            <div class="lf-auth-body">
                <div class="lf-auth-heading">
                    <svg class="lf-auth-heading-icon" width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="3" y="7" width="10" height="7" rx="1.6" />
                        <path stroke-linecap="round" d="M5.5 7V5a2.5 2.5 0 0 1 5 0v2" />
                    </svg>
                    <h1 class="lf-auth-heading-text">
                        {{ $sedangReset ? __('ui.auth.reset_required_title') : __('ui.auth.password_heading') }}
                    </h1>
                </div>

                @if (session('status'))
                    <div class="lf-alert lf-alert-success mt-4" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="mt-5">
                    @csrf
                    @method('PUT')

                    @if (! $sedangReset)
                        <div class="lf-field">
                            <label for="current_password">{{ __('ui.auth.current_password') }}</label>
                            <div class="lf-auth-password">
                                <input
                                    id="current_password"
                                    name="current_password"
                                    type="password"
                                    required
                                    autofocus
                                    autocomplete="current-password"
                                    placeholder="{{ __('ui.auth.current_password_placeholder') }}"
                                    @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror
                                    class="lf-input @error('current_password') lf-input-error @enderror"
                                >
                                <button
                                    type="button"
                                    class="lf-auth-eye"
                                    data-password-toggle="current_password"
                                    aria-pressed="false"
                                    aria-label="{{ __('ui.auth.current_password') }}"
                                    title="{{ __('ui.auth.current_password') }}"
                                >
                                    <svg width="17" height="17" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linejoin="round" d="M1.5 8S3.6 3.5 8 3.5 14.5 8 14.5 8 12.4 12.5 8 12.5 1.5 8 1.5 8Z" />
                                        <circle cx="8" cy="8" r="2.1" />
                                    </svg>
                                </button>
                            </div>
                            @error('current_password')
                                <p id="current-password-error" class="lf-error-text">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="lf-field">
                        <label for="password">{{ __('ui.auth.new_password') }}</label>
                        <div class="lf-auth-password">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                @if ($sedangReset) autofocus @endif
                                autocomplete="new-password"
                                placeholder="{{ __('ui.auth.new_password_placeholder') }}"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                class="lf-input @error('password') lf-input-error @enderror"
                            >
                            <button
                                type="button"
                                class="lf-auth-eye"
                                data-password-toggle="password"
                                aria-pressed="false"
                                aria-label="{{ __('ui.auth.new_password') }}"
                                title="{{ __('ui.auth.new_password') }}"
                            >
                                <svg width="17" height="17" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linejoin="round" d="M1.5 8S3.6 3.5 8 3.5 14.5 8 14.5 8 12.4 12.5 8 12.5 1.5 8 1.5 8Z" />
                                    <circle cx="8" cy="8" r="2.1" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.auth.password_min_hint') }}</p>
                        @error('password')
                            <p id="password-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="password_confirmation">{{ __('ui.auth.password_confirmation') }}</label>
                        <div class="lf-auth-password">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="{{ __('ui.auth.password_confirmation_placeholder') }}"
                                class="lf-input"
                            >
                            <button
                                type="button"
                                class="lf-auth-eye"
                                data-password-toggle="password_confirmation"
                                aria-pressed="false"
                                aria-label="{{ __('ui.auth.password_confirmation') }}"
                                title="{{ __('ui.auth.password_confirmation') }}"
                            >
                                <svg width="17" height="17" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linejoin="round" d="M1.5 8S3.6 3.5 8 3.5 14.5 8 14.5 8 12.4 12.5 8 12.5 1.5 8 1.5 8Z" />
                                    <circle cx="8" cy="8" r="2.1" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="lf-btn mt-4 min-h-11 w-full">
                        {{ __('ui.auth.password_submit') }}
                    </button>
                </form>
            </div>

            <div class="lf-auth-foot">
                <p class="lf-auth-foot-text">&copy; {{ date('Y') }} {{ __('ui.footer.university') }}</p>
            </div>
        </div>
    </main>
@endsection
