@extends('layouts.panel')

@section('title', 'Pemusnahan Barang | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header>
            <h1 class="text-[22px] font-semibold leading-tight text-[#1B2430]">Persetujuan pemusnahan</h1>
            <p class="mt-1 text-[13px] text-[#6B7685]">
                Usulan pemusnahan dari Admin untuk barang tersedia yang berumur lebih dari 3 tahun.
            </p>
        </header>

        <section class="flex flex-col gap-3">
            <div>
                <h2 class="text-base font-semibold text-[#1B2430]">Menunggu keputusan ({{ $usulan->total() }})</h2>
                <p class="mt-0.5 text-xs text-[#6B7685]">Setujui untuk menandai barang dimusnahkan, atau tolak dengan alasan.</p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#DDE3EC] bg-white">
                <table class="min-w-full text-left text-[13px]">
                    <thead class="bg-[#F4F6FA] text-xs font-medium text-[#6B7685]">
                        <tr>
                            <th scope="col" class="px-4 py-2.5">Barang</th>
                            <th scope="col" class="px-4 py-2.5">Kategori</th>
                            <th scope="col" class="px-4 py-2.5">Tanggal ditemukan</th>
                            <th scope="col" class="px-4 py-2.5">Diajukan oleh</th>
                            <th scope="col" class="px-4 py-2.5">Tanggal usulan</th>
                            <th scope="col" class="px-4 py-2.5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DDE3EC]">
                        @forelse ($usulan as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-[#1B2430]">{{ $item->barang?->nama_barang ?? '—' }}</td>
                                <td class="px-4 py-3 text-[#6B7685]">{{ $item->barang?->kategori?->nama_kategori ?? '—' }}</td>
                                <td class="px-4 py-3 text-[#1B2430]">{{ $item->barang?->tanggal_ditemukan?->format('d M Y') ?? '—' }}</td>
                                <td class="px-4 py-3 text-[#6B7685]">{{ $item->pengusul?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-[#6B7685]">{{ $item->tanggal_pengajuan?->format('d M Y H:i') ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-start gap-2">
                                        <form method="POST" action="{{ route('pengawas.pemusnahan.setujui', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="inline-flex h-[30px] items-center justify-center rounded-[8px] bg-[#1F3A5F] px-3 text-xs font-medium text-white transition hover:bg-[#2C4A73]"
                                            >
                                                Setujui
                                            </button>
                                        </form>

                                        <details>
                                            <summary class="cursor-pointer text-xs font-semibold text-[#B3261E]">Tolak</summary>
                                            <form method="POST" action="{{ route('pengawas.pemusnahan.tolak', $item) }}" class="mt-2 flex flex-col gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <textarea
                                                    name="alasan_pengawas"
                                                    rows="2"
                                                    minlength="5"
                                                    maxlength="500"
                                                    required
                                                    placeholder="Alasan penolakan"
                                                    class="w-56 rounded-[8px] border border-[#DDE3EC] bg-white px-2 py-1.5 text-xs text-[#1B2430] outline-none focus:border-[#1F3A5F]"
                                                ></textarea>
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-[28px] items-center justify-center rounded-[8px] border border-[#F3C1C1] bg-[#FDE7E7] px-3 text-xs font-medium text-[#B3261E]"
                                                >
                                                    Kirim
                                                </button>
                                            </form>
                                        </details>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-[#6B7685]">
                                    Tidak ada usulan pemusnahan yang menunggu keputusan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($usulan->hasPages())
                <div>{{ $usulan->links() }}</div>
            @endif
        </section>

        <section class="flex flex-col gap-3">
            <h2 class="text-base font-semibold text-[#1B2430]">Keputusan terakhir</h2>

            <div class="overflow-x-auto rounded-xl border border-[#DDE3EC] bg-white">
                <table class="min-w-full text-left text-[13px]">
                    <thead class="bg-[#F4F6FA] text-xs font-medium text-[#6B7685]">
                        <tr>
                            <th scope="col" class="px-4 py-2.5">Barang</th>
                            <th scope="col" class="px-4 py-2.5">Status</th>
                            <th scope="col" class="px-4 py-2.5">Diputuskan oleh</th>
                            <th scope="col" class="px-4 py-2.5">Tanggal keputusan</th>
                            <th scope="col" class="px-4 py-2.5">Alasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DDE3EC]">
                        @forelse ($riwayat as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-[#1B2430]">{{ $item->barang?->nama_barang ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :variant="$item->status->badgeVariant()">{{ $item->status->label() }}</x-badge>
                                </td>
                                <td class="px-4 py-3 text-[#6B7685]">{{ $item->penyetuju?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-[#6B7685]">{{ $item->tanggal_keputusan?->format('d M Y H:i') ?? '—' }}</td>
                                <td class="px-4 py-3 text-[#6B7685]">{{ $item->alasan_pengawas ?? $item->alasan ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-[#6B7685]">
                                    Belum ada keputusan pemusnahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
