@props(['variant' => 'neutral'])

@php
    $variants = [
        'success' => 'lf-badge lf-badge-success',
        'danger' => 'lf-badge lf-badge-danger',
        'info' => 'lf-badge lf-badge-info',
        'warning' => 'lf-badge lf-badge-warning',
        'neutral' => 'lf-badge lf-badge-neutral',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-medium '.($variants[$variant] ?? $variants['neutral'])]) }}>
    {{ $slot }}
</span>
