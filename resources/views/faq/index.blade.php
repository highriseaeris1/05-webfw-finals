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

    @foreach ($categories as $category)
        <section class="lf-faq-category" aria-labelledby="faq-{{ $category['key'] }}-heading">
            <h2 id="faq-{{ $category['key'] }}-heading" class="lf-faq-category__title">
                <span id="faq-{{ $category['key'] }}"></span>
                {{ $category['title'] }}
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

    <section class="lf-faq-help" aria-labelledby="faq-help-heading">
        <h2 id="faq-help-heading" class="lf-faq-help__title">{{ __('ui.faq.still_need_title') }}</h2>
        <p class="lf-faq-help__body">
            {{ __('ui.faq.still_need_body') }}
            <button type="button" class="lf-link" data-dialog-open="visitor-guide-dialog">{{ __('ui.header.guide') }}</button>
            &middot;
            <a href="{{ route('pengajuan.cek-status') }}" class="lf-link">{{ __('ui.header.track_status') }}</a>
        </p>
    </section>
</main>
@endsection
