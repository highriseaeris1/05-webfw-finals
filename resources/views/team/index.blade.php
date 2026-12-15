@extends('layouts.public')

@section('title')
{{ __('ui.team.title') }} · Lost and Found Fasilkom
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container lf-team-page">
    {{-- Latar kabut biru bergerak lembut khusus halaman Tim Pengembang, muncul saat pengunjung berdiam. --}}
    <div class="lf-team-ambience" data-team-ambience aria-hidden="true">
        <span class="lf-team-orb lf-team-orb--a"></span>
        <span class="lf-team-orb lf-team-orb--b"></span>
    </div>

    <div class="lf-team-shell">
        <header class="lf-team-page__head">
            <p class="lf-meta-label">{{ __('ui.team.cohort') }}</p>
            <h1 class="lf-team-page__title">{{ __('ui.team.heading') }}</h1>
            <p class="lf-team-page__lead">{{ __('ui.team.intro') }}</p>
        </header>

        <ul class="lf-team-list" aria-label="{{ __('ui.team.members_heading') }}">
            {{-- Seluruh pengembang ditaruh dalam satu daftar seragam; baris ini hanya menyimpan efek interaktif halus pada hover/klik. --}}
            <li class="lf-team-list__item">
                <a
                    href="{{ $maintainer['url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="lf-team-row lf-team-row--link lf-team-row--credit"
                    data-credit-easter
                    data-default-meta="{{ __('ui.team.github_link') }}"
                    data-easter-notes="{{ json_encode(__('ui.team.easter_notes')) }}"
                >
                    <span class="lf-team-row__avatar" aria-hidden="true">
                        <img
                            src="{{ $maintainer['avatar'] }}"
                            alt=""
                            width="42"
                            height="42"
                            loading="lazy"
                            class="lf-team-row__avatar-img"
                        >
                    </span>
                    <span class="lf-team-row__body">
                        <span class="lf-team-row__name">{{ $maintainer['name'] }}</span>
                        <span class="lf-team-row__meta" data-credit-meta>{{ __('ui.team.github_link') }}</span>
                    </span>
                    <span class="lf-team-row__ext" aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5.5 3.5h7v7" />
                            <path d="M12.5 3.5 4 12" />
                        </svg>
                    </span>
                </a>
            </li>

            @foreach ($members as $member)
                <li class="lf-team-list__item">
                    @if ($member['url'])
                        <a
                            href="{{ $member['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="lf-team-row lf-team-row--link"
                        >
                            <span class="lf-team-row__avatar" aria-hidden="true">
                                <img
                                    src="{{ $member['avatar'] }}"
                                    alt=""
                                    width="42"
                                    height="42"
                                    loading="lazy"
                                    class="lf-team-row__avatar-img"
                                >
                            </span>
                            <span class="lf-team-row__body">
                                <span class="lf-team-row__name">{{ $member['nama'] }}</span>
                                <span class="lf-team-row__meta">{{ $member['npm'] }}</span>
                            </span>
                            <span class="lf-team-row__ext" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5.5 3.5h7v7" />
                                    <path d="M12.5 3.5 4 12" />
                                </svg>
                            </span>
                        </a>
                    @else
                        {{-- Tanpa profil GitHub atas permintaan anggota yang bersangkutan: inisial sebagai penampung avatar. --}}
                        <div class="lf-team-row">
                            <span class="lf-team-row__avatar lf-team-member__avatar--initials" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($member['nama'], 0, 1)) }}
                            </span>
                            <span class="lf-team-row__body">
                                <span class="lf-team-row__name">{{ $member['nama'] }}</span>
                                <span class="lf-team-row__meta">{{ $member['npm'] }}</span>
                            </span>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>

        <div class="mt-8 text-center">
            <a class="lf-link inline-block text-[13px]" href="{{ route('beranda') }}">&larr; {{ __('ui.team.back_home') }}</a>
        </div>
    </div>
</main>
@endsection
