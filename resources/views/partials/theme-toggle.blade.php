@php
    $tone = $tone ?? 'default';

    $kelas = $tone === 'sidebar'
        ? 'inline-flex h-[29px] w-full items-center justify-center rounded-lg border border-white/20 bg-transparent px-3 text-[12px] font-medium text-[#C9D4E5] transition hover:border-white/40 hover:bg-white/10'
        : 'inline-flex h-[29px] items-center justify-center rounded-lg border border-[#DDE3EC] bg-white px-3 text-[12px] font-medium text-[#1F3A5F] transition hover:border-[#1F3A5F] hover:bg-[#F4F6FA]';
@endphp

<button
    type="button"
    data-theme-toggle
    class="{{ $kelas }}"
    aria-label="Tema: sistem"
    title="Tema: sistem"
>
    <span data-theme-label>Tema: sistem</span>
</button>
