@extends('layouts.public')

@section('title')
{{ __('ui.berhasil.title') }}
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container max-w-[40rem] py-10">
    <div class="lf-card p-7">
        <h1 class="mb-2 text-2xl font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.berhasil.heading') }}</h1>
        <p class="m-0 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.berhasil.intro') }}</p>

        @if (session('kode_resi'))
            <!-- Hook data-save-receipt dibaca app.js; app.js menyimpan kode ke localStorage lf_riwayat (maks. 10). -->
            <div class="lf-code-box" data-save-receipt="{{ session('kode_resi') }}">
                <p class="lf-code-label">{{ __('ui.berhasil.receipt_label') }}</p>
                <p class="lf-code font-mono">{{ session('kode_resi') }}</p>
            </div>

            <div class="lf-alert lf-alert-warning" role="alert">
                <p class="m-0">{!! __('ui.berhasil.local_storage_warning') !!}</p>
            </div>


            <div class="mt-4">
                <button
                    class="lf-btn lf-btn-secondary lf-btn-sm"
                    type="button"
                    data-copy-text="{{ session('kode_resi') }}"
                    data-copy-label="{{ __('ui.berhasil.copy') }}"
                    data-copied-label="{{ __('ui.berhasil.copied') }}"
                >
                    {{ __('ui.berhasil.copy') }}
                </button>
            </div>
        @else
            <div class="lf-alert lf-alert-warning mt-5" role="alert">
                {{ __('ui.cek_status.not_found_home_hint') }}
            </div>
        @endif

        <div class="lf-alert mt-5">
            <p class="m-0">{{ __('ui.berhasil.pickup_note') }}</p>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a class="lf-btn" href="{{ route('pengajuan.cek-status') }}">{{ __('ui.berhasil.check_status') }}</a>
            <a class="lf-btn lf-btn-secondary" href="{{ url('/') }}">{{ __('ui.berhasil.back_home') }}</a>
        </div>
    </div>
</main>
@endsection
