@php
    // Data identitas kelompok dipusatkan di sini agar cukup diperbarui di satu tempat.
    $identitasKelompok = [
        'nama' => 'Lost & Found',
        'anggota' => [
            ['nama' => 'Atika Sari Ramadhani', 'npm' => '2410631170013'],
            ['nama' => 'Ratu Bilqis Febriyani', 'npm' => '2410631170044'],
            ['nama' => 'Ibnu Rahman Mulmuflihun', 'npm' => '2410631170075'],
            ['nama' => 'Deandra Putra Yuriansyah', 'npm' => '2410631170133'],
        ],
    ];
@endphp

<footer aria-label="Identitas kelompok" class="footer-identitas mt-auto">
    <div class="footer-identitas__inner">
        <div class="footer-identitas__identity text-center md:text-left">
            <p class="footer-identitas__label text-[11px] font-semibold uppercase tracking-[0.18em]">
                Kelompok
            </p>
            <p class="footer-identitas__name mt-1 text-[15px] font-semibold">
                {{ $identitasKelompok['nama'] }}
            </p>
        </div>

        <ul class="footer-identitas__list">
            @foreach ($identitasKelompok['anggota'] as $anggota)
                <li class="footer-identitas__card rounded-lg px-3 py-2">
                    <span class="footer-identitas__name block text-[12.5px] font-medium">
                        {{ $anggota['nama'] }}
                    </span>
                    <span class="footer-identitas__npm mt-0.5 block text-[11px] tabular-nums">
                        {{ $anggota['npm'] }}
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</footer>
