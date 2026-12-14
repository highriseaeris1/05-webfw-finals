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

        <nav class="lf-faq-page__index" aria-label="{{ __('ui.faq.heading') }}">
            <ul class="lf-faq-index">
                @foreach ($categories as $category)
                    <li>
                        <a href="#faq-{{ $category['key'] }}" class="lf-chip no-underline">
                            {{ $category['title'] }}
                            <span class="lf-faq-index__count">{{ count($category['items']) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </header>

    @foreach ($categories as $category)
        <section class="lf-faq-category" aria-labelledby="faq-{{ $category['key'] }}-heading">
            <h2 id="faq-{{ $category['key'] }}-heading" class="lf-faq-category__title">
                <span id="faq-{{ $category['key'] }}"></span>
                {{ $category['title'] }}
                <span class="lf-faq-category__count">{{ count($category['items']) }}</span>
            </h2>

            <div class="lf-faq-list">
                @foreach ($category['items'] as $item)
                    <details class="lf-faq-item">
                        <summary class="lf-faq-item__question">{{ $item['question'] }}</summary>
                        <p class="lf-faq-item__answer">{{ $item['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endforeach

    <section class="lf-card lf-faq-help" aria-labelledby="faq-help-heading">
        <h2 id="faq-help-heading" class="lf-faq-help__title">{{ __('ui.faq.still_need_title') }}</h2>
        <p class="lf-faq-help__body">{{ __('ui.faq.still_need_body') }}</p>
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
