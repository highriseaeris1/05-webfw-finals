@props([
    'user',
    'size' => 'sm',
])

@php
    $dim = $size === 'md' ? 28 : 24;
@endphp

<div
    class="lf-user-avatar lf-user-avatar--{{ $size }}"
    title="{{ $user->name }}"
    aria-hidden="true"
>
    <span class="lf-user-avatar__fallback">{{ $user->avatarInitial() }}</span>
    <img
        src="{{ route('panel.users.avatar', ['user' => $user, 'v' => $user->avatarCacheFingerprint()]) }}"
        alt=""
        width="{{ $dim }}"
        height="{{ $dim }}"
        loading="lazy"
        decoding="async"
        data-avatar-img
        class="lf-user-avatar__img"
    >
</div>
