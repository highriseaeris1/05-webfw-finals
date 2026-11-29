<header class="border-b border-[#DDE3EC] bg-white">
    <div class="mx-auto flex w-full max-w-[1120px] flex-wrap items-center justify-between gap-4 px-5 py-4">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 no-underline">
            <img
                src="{{ asset('icon.png') }}"
                alt="Logo Lost and Found Fasilkom"
                width="36"
                height="36"
                class="h-9 w-9 rounded-lg object-contain"
            >
            <span>
                <span class="block text-[15px] font-semibold leading-tight text-[#1B2430]">Lost and Found Fasilkom</span>
                <span class="mt-0.5 block text-[11px] leading-tight text-[#6B7685]">Sistem Informasi Barang Temuan</span>
            </span>
        </a>

        <nav class="flex flex-wrap items-center gap-4 text-[13px]" aria-label="Navigasi publik">
            @include('partials.theme-toggle')

            <a href="{{ route('pengajuan.cek-status') }}" class="font-medium text-[#1F3A5F] no-underline hover:underline">
                Cek status
            </a>
            <a
                href="{{ route('login') }}"
                class="inline-flex h-[29px] items-center justify-center rounded-lg border border-[#DDE3EC] bg-white px-3 text-[13px] font-medium text-[#1F3A5F] no-underline transition hover:border-[#1F3A5F] hover:bg-[#F4F6FA]"
            >
                Masuk staf
            </a>
        </nav>
    </div>
</header>
