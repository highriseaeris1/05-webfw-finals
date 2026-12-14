@extends('layouts.app')

@section('title', __('ui.auth.login_title'))

@section('content')
    <main class="flex flex-1 items-center justify-center px-4 py-10">
        <div class="w-full max-w-[420px]">
            <div class="mb-6 flex items-center justify-center gap-3">
                <img
                    src="{{ asset('icon.png') }}"
                    alt="Logo Lost and Found Fasilkom"
                    width="38"
                    height="38"
                    class="h-[38px] w-[38px] rounded-lg object-contain"
                >
                <div>
                    <p class="text-base font-semibold leading-tight text-[var(--text-primary)]">Lost and Found Fasilkom</p>
                    <p class="text-xs text-[var(--text-muted)]">{{ __('ui.errors.shared.subtitle_panel') }}</p>
                </div>
            </div>

            <div class="lf-auth-card">
                <h1 class="text-lg font-semibold text-[var(--text-primary)]">{{ __('ui.auth.login_heading') }}</h1>
                <p class="mt-1 text-sm text-[var(--text-muted)]">{{ __('ui.auth.login_intro') }}</p>

                @if (session('status'))
                    <div class="lf-alert lf-alert-success mt-4" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @error('auth')
                    <div class="lf-alert lf-alert-error mt-4" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <form method="POST" action="{{ route('login.store') }}" class="mt-5 border-t border-[var(--border-hairline)] pt-5">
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
                        @error('password')
                            <p id="password-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="lf-btn mt-2 min-h-11 w-full">
                        {{ __('ui.auth.submit') }}
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-[var(--text-muted)]">
                <a href="{{ url('/') }}" class="lf-link text-xs">&larr; {{ __('ui.barang.back_home') }}</a>
            </p>
        </div>
    </main>
@endsection
