@extends('layouts.app')

@section('title', __('ui.errors.403.title'))

@section('content')
    <main class="flex flex-1 items-center justify-center px-4 py-10">
        <div class="w-full max-w-[460px]">
            <div class="mb-6 flex items-center gap-3">
                <img
                    src="{{ asset('icon.png') }}"
                    alt="Logo Lost and Found Fasilkom"
                    width="36"
                    height="36"
                    class="h-9 w-9 rounded-lg object-contain"
                >
                <div>
                    <p class="text-base font-semibold text-[var(--text-primary)]">Lost and Found Fasilkom</p>
                    <p class="text-xs text-[var(--text-muted)]">{{ __('ui.errors.shared.subtitle_panel') }}</p>
                </div>
            </div>

            <div class="lf-card p-6">
                <p class="text-xs font-medium tabular-nums text-[var(--status-danger-text)]">{{ __('ui.errors.shared.error_label', ['code' => 403]) }}</p>
                <h1 class="mt-2 text-lg font-semibold text-[var(--text-primary)]">{{ __('ui.errors.403.heading') }}</h1>
                <p class="mt-1 text-sm text-[var(--text-muted)]">
                    {{ __('ui.errors.403.body') }}
                </p>
                <a href="{{ route('dashboard') }}" class="lf-btn mt-5 w-full">
                    {{ __('ui.errors.403.action') }}
                </a>
            </div>

            <p class="mt-6 text-center text-xs tabular-nums text-[var(--text-muted)]">2026 Fasilkom UNSIKA</p>
        </div>
    </main>
@endsection
