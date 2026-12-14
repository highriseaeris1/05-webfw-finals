@php
    // Satu kontrol hantu mengirim locale lawan dari yang sedang aktif.
    $localeAktif = app()->getLocale();
    $localeLain = $localeAktif === 'en' ? 'id' : 'en';
    $labelGanti = $localeLain === 'en' ? __('ui.locale.switch_to_en') : __('ui.locale.switch_to_id');
@endphp

<form method="POST" action="{{ route('locale.update') }}">
    @csrf
    <input type="hidden" name="locale" value="{{ $localeLain }}">

    <button
        type="submit"
        lang="{{ $localeLain }}"
        class="lf-locale-btn"
        aria-label="{{ $labelGanti }}"
        title="{{ $labelGanti }}"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <circle cx="8" cy="8" r="6" />
            <path stroke-linecap="round" d="M2 8h12M8 2c1.4 1.7 2 3.7 2 6s-.6 4.3-2 6c-1.4-1.7-2-3.7-2-6s.6-4.3 2-6Z" />
        </svg>
        <span class="tabular-nums">{{ strtoupper($localeAktif) }}</span>
    </button>
</form>
