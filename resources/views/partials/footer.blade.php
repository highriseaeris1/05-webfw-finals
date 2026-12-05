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

<footer
    aria-label="Identitas kelompok"
    style="margin-top: auto; padding: 32px 16px 20px; border-top: 1px solid #dde3ec; background: #ffffff; color: #5b6778; font-size: 12px; line-height: 1.6; text-align: center;"
>
    <div style="max-width: 1120px; margin: 0 auto;">
        <p style="margin: 0 0 8px; color: #1b2430; font-size: 13px;">
            Nama kelompok: <strong>{{ $identitasKelompok['nama'] }}</strong>
        </p>

        <p style="margin: 0; font-weight: 600;">Anggota:</p>
        <ul style="display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 18px; margin: 8px 0 0; padding: 0; list-style: none;">
            @foreach ($identitasKelompok['anggota'] as $anggota)
                <li>{{ $anggota['nama'] }} - {{ $anggota['npm'] }}</li>
            @endforeach
        </ul>
    </div>
</footer>
