@extends('layouts.app')

@section('title', __('ui.auth.password_title'))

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
                <h1 class="text-lg font-semibold text-[var(--text-primary)]">{{ __('ui.auth.password_heading') }}</h1>
                <p class="mt-1 text-sm text-[var(--text-muted)]">{{ __('ui.auth.password_intro') }}</p>

                @if (session('status'))
                    <div class="lf-alert lf-alert-success mt-4" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="mt-5 border-t border-[var(--border-hairline)] pt-5">
                    @csrf
                    @method('PUT')

                    <div class="lf-field">
                        <label for="current_password">{{ __('ui.auth.current_password') }}</label>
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
                        @error('current_password')
                            <p id="current-password-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="password">{{ __('ui.auth.new_password') }}</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="{{ __('ui.auth.new_password_placeholder') }}"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="lf-input @error('password') lf-input-error @enderror"
                        >
                        <p class="text-xs text-[var(--text-muted)]">{{ __('ui.auth.password_min_hint') }}</p>
                        @error('password')
                            <p id="password-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="password_confirmation">{{ __('ui.auth.password_confirmation') }}</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="{{ __('ui.auth.password_confirmation_placeholder') }}"
                            class="lf-input"
                        >
                    </div>

                    <button type="submit" class="lf-btn mt-2 min-h-11 w-full">
                        {{ __('ui.auth.password_submit') }}
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-[var(--text-muted)]">
                <a href="{{ route('dashboard') }}" class="lf-link text-xs">&larr; {{ __('ui.auth.back_panel') }}</a>
            </p>
        </div>
    </main>
@endsection
