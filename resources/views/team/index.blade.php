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

    <section aria-label="{{ __('ui.team.members_heading') }}">
        <ul class="lf-team-members">
            <li>
                <a
                    href="{{ $maintainer['url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="lf-team-member lf-team-member--link"
                >
                    <span class="lf-team-member__avatar" aria-hidden="true">
                        <img
                            src="{{ $maintainer['avatar'] }}"
                            alt=""
                            width="40"
                            height="40"
                            loading="lazy"
                            class="lf-team-member__avatar-img"
                        >
                    </span>
                    <span class="lf-team-member__name">{{ $maintainer['name'] }}</span>
                    <span class="lf-team-member__github">{{ __('ui.team.github_link') }}</span>
                </a>
            </li>
            @foreach ($members as $member)
                <li>
                    @if ($member['url'])
                        <a
                            href="{{ $member['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="lf-team-member lf-team-member--link"
                        >
                            <span class="lf-team-member__avatar" aria-hidden="true">
                                <img
                                    src="{{ $member['avatar'] }}"
                                    alt=""
                                    width="40"
                                    height="40"
                                    loading="lazy"
                                    class="lf-team-member__avatar-img"
                                >
                            </span>
                            <span class="lf-team-member__name">{{ $member['nama'] }}</span>
                            <span class="lf-team-member__npm">{{ $member['npm'] }}</span>
                        </a>
                    @else
                        {{-- Tanpa profil GitHub atas permintaan anggota yang bersangkutan: inisial sebagai penampung avatar. --}}
                        <div class="lf-team-member">
                            <span class="lf-team-member__avatar lf-team-member__avatar--initials" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($member['nama'], 0, 1)) }}
                            </span>
                            <span class="lf-team-member__name">{{ $member['nama'] }}</span>
                            <span class="lf-team-member__npm">{{ $member['npm'] }}</span>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>
</main>
@endsection
