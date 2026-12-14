@extends('layouts.public')

@section('title')
{{ __('ui.team.title') }} · Lost and Found Fasilkom
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container lf-team-page">
    <header class="lf-team-page__head">
        <p class="lf-meta-label">{{ __('ui.team.cohort') }}</p>
        <h1 class="lf-team-page__title">{{ __('ui.team.heading') }}</h1>
    </header>

    {{-- Entri pemelihara tampil sebagai kartu utama tanpa jabatan apa pun. --}}
    <a
        href="https://github.com/highriseaeris1"
        target="_blank"
        rel="noopener noreferrer"
        data-avatar-pop
        class="lf-team-watcher"
    >
        <img
            src="https://avatars.githubusercontent.com/u/289398232?s=96&amp;v=4"
            alt="Team Watcher"
            width="56"
            height="56"
            loading="lazy"
            class="lf-team-watcher__avatar"
        >
        <span class="lf-team-watcher__body">
            <span class="lf-team-watcher__name">Team Watcher</span>
            <span class="lf-team-watcher__meta">{{ __('ui.team.github_profile') }}</span>
        </span>
        <svg class="lf-team-watcher__go" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 3H3v10h10v-3.5M9.5 2.5H13v3.5M13 2.5 7.5 8" />
        </svg>
        <span class="sr-only">({{ __('ui.team.open_in_new_tab') }})</span>
    </a>

    <section aria-labelledby="team-members-heading">
        <h2 id="team-members-heading" class="lf-team-page__section-title">{{ __('ui.team.members_heading') }}</h2>

        <ul class="lf-team-members">
            <li class="lf-team-member">
                <span class="lf-team-member__name">Atika Sari Ramadhani</span>
                <span class="lf-team-member__npm">2410631170013</span>
            </li>
            <li class="lf-team-member">
                <span class="lf-team-member__name">Ratu Bilqis Febriyani</span>
                <span class="lf-team-member__npm">2410631170044</span>
            </li>
            <li class="lf-team-member">
                <span class="lf-team-member__name">Ibnu Rahman Mulmuflihun</span>
                <span class="lf-team-member__npm">2410631170075</span>
            </li>
            <li class="lf-team-member">
                <span class="lf-team-member__name">Deandra Putra Yuriansyah</span>
                <span class="lf-team-member__npm">2410631170133</span>
            </li>
        </ul>
    </section>

</main>
@endsection
