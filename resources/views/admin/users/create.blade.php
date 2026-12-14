@extends('layouts.panel')

@section('title', __('ui.admin.users.create_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <a href="{{ route('admin.users.index') }}" class="lf-link inline-flex items-center gap-1 text-xs">
                    <span aria-hidden="true">&larr;</span> {{ __('ui.admin.users.back_list') }}
                </a>
                <h1 class="mt-3 text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.users.create_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.admin.users.create_intro') }}</p>
            </div>
        </header>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <section class="lf-card p-6">
                <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.users.form_new_title') }}</h2>
                <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.common.required_note') }}</p>

                <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf

                    <div class="lf-field !mb-0">
                        <label for="name">{{ __('ui.admin.users.name') }}</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="{{ __('ui.admin.users.name_placeholder') }}"
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                            class="lf-input @error('name') lf-input-error @enderror"
                        >
                        @error('name')
                            <p id="name-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="username">{{ __('ui.admin.users.username') }}</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            required
                            autocomplete="username"
                            placeholder="{{ __('ui.admin.users.username_placeholder') }}"
                            @error('username') aria-invalid="true" aria-describedby="username-help username-error" @else aria-describedby="username-help" @enderror
                            class="lf-input @error('username') lf-input-error @enderror"
                        >
                        <p id="username-help" class="text-xs text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Username must be unique.' : 'Username harus unik.' }}</p>
                        @error('username')
                            <p id="username-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="email">{{ __('ui.admin.users.email') }}</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="{{ __('ui.admin.users.email_placeholder') }}"
                            @error('email') aria-invalid="true" aria-describedby="email-help email-error" @else aria-describedby="email-help" @enderror
                            class="lf-input @error('email') lf-input-error @enderror"
                        >
                        <p id="email-help" class="text-xs text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Email must be unique.' : 'Email harus unik.' }}</p>
                        @error('email')
                            <p id="email-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="role">{{ __('ui.admin.users.role') }}</label>
                        <select
                            id="role"
                            name="role"
                            required
                            @error('role') aria-invalid="true" aria-describedby="role-help role-error" @else aria-describedby="role-help" @enderror
                            class="lf-input @error('role') lf-input-error @enderror"
                        >
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected(old('role', $defaultRole) === $role->value)>
                                    {{ $role->label() }}
                                </option>
                            @endforeach
                        </select>
                        <p id="role-help" class="text-xs text-[var(--text-muted)]">{{ __('ui.admin.users.role_note') }}</p>
                        @error('role')
                            <p id="role-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="password">{{ __('ui.admin.users.password') }}</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="{{ __('ui.admin.users.password_placeholder') }}"
                            @error('password') aria-invalid="true" aria-describedby="password-help password-error" @else aria-describedby="password-help" @enderror
                            class="lf-input @error('password') lf-input-error @enderror"
                        >
                        <p id="password-help" class="text-xs text-[var(--text-muted)]">{{ __('ui.admin.users.password_placeholder') }}.</p>
                        @error('password')
                            <p id="password-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="password_confirmation">{{ __('ui.admin.users.password_confirmation') }}</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="{{ __('ui.admin.users.password_confirmation_placeholder') }}"
                            class="lf-input"
                        >
                        <p class="text-xs text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Must match the password.' : 'Harus sama dengan kata sandi.' }}</p>
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-3 border-t border-[var(--border-hairline)] pt-5 sm:col-span-2">
                        <button type="submit" class="lf-btn">
                            {{ __('ui.admin.users.submit_create') }}
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="lf-btn lf-btn-secondary">
                            {{ __('ui.common.cancel') }}
                        </a>
                    </div>
                </form>
            </section>

            <aside class="lf-card h-fit p-5">
                <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.users.role_difference_title') }}</h2>

                <div class="mt-4 flex flex-col gap-4 text-[13px]">
                    <div>
                        <p class="font-semibold text-[var(--text-primary)]">{{ \App\Enums\UserRole::Admin->label() }}</p>
                        <p class="mt-1 text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Manages items, categories, collection requests, item age, and users.' : 'Mengelola barang, kategori, permintaan pengambilan, umur barang, dan pengguna.' }}</p>
                    </div>

                    <div>
                        <p class="font-semibold text-[var(--text-primary)]">{{ \App\Enums\UserRole::Pengawas->label() }}</p>
                        <p class="mt-1 text-[var(--text-muted)]">{{ app()->getLocale() === 'en' ? 'Monitors the dashboard and collection history, approves item disposal, and creates recap reports.' : 'Memantau dashboard dan riwayat pengambilan, menyetujui pemusnahan barang, dan membuat laporan rekap.' }}</p>
                    </div>
                </div>

                <p class="mt-4 border-t border-[var(--border-hairline)] pt-4 text-xs text-[var(--text-muted)]">
                    {{ __('ui.admin.users.status_note') }}
                </p>
            </aside>
        </div>
    </div>
@endsection
