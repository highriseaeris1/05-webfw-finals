@extends('layouts.public')

@section('title')
{{ __('ui.faq.title') }} · Lost and Found Fasilkom
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container lf-faq-page">
    <header class="lf-faq-page__head">
        <p class="lf-meta-label">{{ __('ui.faq.title') }}</p>
        <h1 class="lf-faq-page__title">{{ __('ui.faq.heading') }}</h1>
        <p class="lf-faq-page__lead">{{ __('ui.faq.intro') }}</p>
    </header>

    <section aria-label="{{ __('ui.faq.heading') }}" class="lf-faq-list">
        @foreach ($items as $item)
            <details class="lf-faq-item">
                <summary class="lf-faq-item__question">{{ $item['question'] }}</summary>
                <p class="lf-faq-item__answer">{{ $item['answer'] }}</p>
            </details>
        @endforeach
    </section>

    <section class="lf-card lf-faq-help" aria-labelledby="faq-help-heading">
        <h2 id="faq-help-heading" class="lf-faq-help__title">{{ __('ui.faq.still_need_title') }}</h2>
        <p class="lf-faq-help__body">{{ __('ui.faq.still_need_body') }}</p>
        <p class="lf-faq-help__note">{{ __('ui.faq.contact_note') }}</p>
        <div class="lf-faq-help__actions">
            <button type="button" class="lf-btn lf-btn-sm" data-dialog-open="visitor-guide-dialog">
                {{ __('ui.header.guide') }}
            </button>
            <a href="{{ route('pengajuan.cek-status') }}" class="lf-btn lf-btn-secondary lf-btn-sm no-underline">
                {{ __('ui.header.track_status') }}
            </a>
            <a href="{{ route('beranda') }}" class="lf-btn lf-btn-secondary lf-btn-sm no-underline">
                {{ __('ui.footer.home') }}
            </a>
        </div>
    </section>
</main>
@endsection
