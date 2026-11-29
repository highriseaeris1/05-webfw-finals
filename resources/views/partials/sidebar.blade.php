@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();

    $menu = $isAdmin
        ? [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
            ['label' => 'Permintaan', 'route' => 'admin.permintaan.index', 'active' => 'admin.permintaan.*'],
            ['label' => 'Barang', 'route' => 'admin.barang.index', 'active' => 'admin.barang.*'],
            ['label' => 'Kategori', 'route' => 'admin.kategori.index', 'active' => 'admin.kategori.*'],
            ['label' => 'Umur barang', 'route' => 'admin.umur-barang.index', 'active' => 'admin.umur-barang.*'],
            ['label' => 'Riwayat', 'route' => 'admin.riwayat.index'],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
        ]
        : [
            ['label' => 'Dashboard', 'route' => 'pengawas.dashboard'],
            ['label' => 'Pemusnahan', 'route' => 'pengawas.pemusnahan.index', 'active' => 'pengawas.pemusnahan.*'],
            ['label' => 'Riwayat', 'route' => 'pengawas.riwayat.index'],
            ['label' => 'Laporan', 'route' => 'pengawas.laporan.index', 'active' => 'pengawas.laporan.*'],
        ];
@endphp

<aside class="flex w-full shrink-0 flex-col gap-6 bg-[#1F3A5F] px-4 py-5 md:min-h-screen md:w-60">
    <div class="flex items-center gap-2.5">
        <img
            src="{{ asset('icon.png') }}"
            alt="Logo Lost and Found Fasilkom"
            width="32"
            height="32"
            class="h-8 w-8 rounded-lg object-contain"
        >
        <div>
            <p class="text-sm font-semibold text-white">Lost and Found</p>
            <p class="text-[11px] text-[#C9D4E5]">{{ $isAdmin ? 'Panel admin' : 'Panel pengawas' }}</p>
        </div>
    </div>

    <nav class="flex flex-1 flex-col gap-1" aria-label="Menu {{ $isAdmin ? 'admin' : 'pengawas' }}">
        @foreach ($menu as $item)
            @php
                $active = isset($item['route']) && request()->routeIs($item['active'] ?? $item['route']);
            @endphp

            @if (isset($item['route']))
                <a
                    href="{{ route($item['route']) }}"
                    @if ($active) aria-current="page" @endif
                    @class([
                        'flex items-center rounded-lg px-3 py-2.5 text-[13px] transition',
                        'bg-[#2C4A73] font-medium text-white' => $active,
                        'text-[#C9D4E5] hover:bg-[#2C4A73]/60 hover:text-white' => ! $active,
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @else
                <span
                    aria-disabled="true"
                    title="Segera hadir"
                    class="flex cursor-not-allowed items-center rounded-lg px-3 py-2.5 text-[13px] text-[#C9D4E5]/50"
                >
                    {{ $item['label'] }}
                </span>
            @endif
        @endforeach
    </nav>

    <div class="mt-auto flex flex-col gap-2 border-t border-white/10 pt-4">
        <div class="flex items-center gap-2 text-[13px] text-white">
            <svg class="h-4 w-4 shrink-0 text-[#C9D4E5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
            </svg>
            <span class="truncate">{{ $user->name }}</span>
        </div>

        @include('partials.theme-toggle', ['tone' => 'sidebar'])

        <a href="{{ route('password.edit') }}" class="text-xs text-[#C9D4E5] underline underline-offset-2 transition hover:text-white">
            Ubah kata sandi
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-xs text-[#C9D4E5] underline underline-offset-2 transition hover:text-white">
                Keluar
            </button>
        </form>
    </div>
</aside>
