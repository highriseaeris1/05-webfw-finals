@extends('layouts.panel')

@section('title', 'Umur Barang | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header>
            <h1 class="text-[22px] font-semibold leading-tight text-[#1B2430]">Umur barang</h1>
            <p class="mt-1 text-[13px] text-[#6B7685]">
                Barang tersedia yang melewati batas simpan. Ajukan pemusnahan untuk barang di atas 3 tahun agar disetujui Pengawas.
            </p>
        </header>

        <div class="flex flex-wrap gap-2">
            @foreach (['1' => 'Lebih dari 1 tahun', '2' => 'Lebih dari 2 tahun', '3' => 'Lebih dari 3 tahun'] as $nilai => $label)
                <a
                    href="{{ route('admin.umur-barang.index', ['rentang' => $nilai]) }}"
                    @if ($rentang === $nilai) aria-current="page" @endif
                    @class([
                        'inline-flex h-[32px] items-center gap-2 rounded-full border px-3 text-xs font-medium transition',
                        'border-[#1F3A5F] bg-[#E8EEF6] text-[#1F3A5F]' => $rentang === $nilai,
                        'border-[#DDE3EC] bg-white text-[#6B7685] hover:border-[#1F3A5F] hover:text-[#1F3A5F]' => $rentang !== $nilai,
                    ])
                >
                    {{ $label }}
                    <span class="rounded-full bg-white/70 px-1.5 py-0.5 text-[11px] font-semibold">{{ $jumlahPerRentang[$nilai] }}</span>
                </a>
            @endforeach
        </div>

        <div class="overflow-x-auto rounded-xl border border-[#DDE3EC] bg-white">
            <table class="min-w-full text-left text-[13px]">
                <thead class="bg-[#F4F6FA] text-xs font-medium text-[#6B7685]">
                    <tr>
                        <th scope="col" class="px-5 py-2.5">Barang</th>
                        <th scope="col" class="px-5 py-2.5">Kategori</th>
                        <th scope="col" class="px-5 py-2.5">Tanggal ditemukan</th>
                        <th scope="col" class="px-5 py-2.5">Umur</th>
                        <th scope="col" class="px-5 py-2.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DDE3EC]">
                    @forelse ($barang as $item)
                        @php $umur = (int) $item->tanggal_ditemukan->diffInYears(now()); @endphp
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#1B2430]">{{ $item->nama_barang }}</td>
                            <td class="px-5 py-3.5 text-[#1B2430]">{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-[#1B2430]">{{ $item->tanggal_ditemukan->format('d M Y') }}</td>
                            <td class="px-5 py-3.5">
                                <x-badge :variant="$umur >= 3 ? 'danger' : ($umur >= 2 ? 'warning' : 'neutral')">
                                    {{ $umur }} tahun
                                </x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                @if (in_array($item->id, $usulanAktif, true))
                                    <span class="text-xs text-[#6B7685]">Menunggu persetujuan</span>
                                @else
                                    <form method="POST" action="{{ route('admin.umur-barang.ajukan', $item) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex h-[30px] items-center justify-center rounded-[8px] border border-[#DDE3EC] bg-white px-3 text-xs font-medium text-[#1F3A5F] transition hover:border-[#1F3A5F] hover:bg-[#F4F6FA]"
                                        >
                                            Ajukan pemusnahan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-[#6B7685]">
                                Tidak ada barang tersedia pada rentang umur ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barang->hasPages())
            <div>{{ $barang->links() }}</div>
        @endif
    </div>
@endsection
