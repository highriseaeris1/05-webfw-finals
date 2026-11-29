@extends('layouts.panel')

@section('title', 'Riwayat Pengambilan | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header>
            <h1 class="text-[22px] font-semibold leading-tight text-[#1B2430]">Riwayat pengambilan</h1>
            <p class="mt-1 text-[13px] text-[#6B7685]">
                Catatan permanen barang yang telah diserahkan kepada pemohon beserta petugas yang menyerahkan.
            </p>
        </header>

        <form method="GET" action="{{ route(auth()->user()->isAdmin() ? 'admin.riwayat.index' : 'pengawas.riwayat.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="w-full sm:max-w-sm">
                <label for="q" class="sr-only">Cari riwayat</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari kode resi, pemohon, atau nama barang"
                    class="h-[42px] w-full rounded-[10px] border border-[#DDE3EC] bg-white px-3 text-sm text-[#1B2430] outline-none transition placeholder:text-[#6B7685] focus:border-[#1F3A5F] focus:ring-2 focus:ring-[#DDE3EC]"
                >
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex h-[42px] items-center justify-center rounded-[10px] bg-[#1F3A5F] px-4 text-sm font-medium text-white transition hover:bg-[#2C4A73]"
                >
                    Cari
                </button>

                @if ($search !== '')
                    <a
                        href="{{ route(auth()->user()->isAdmin() ? 'admin.riwayat.index' : 'pengawas.riwayat.index') }}"
                        class="inline-flex h-[42px] items-center justify-center rounded-[10px] border border-[#DDE3EC] bg-white px-4 text-sm font-medium text-[#1F3A5F] transition hover:border-[#1F3A5F] hover:bg-[#F4F6FA]"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto rounded-xl border border-[#DDE3EC] bg-white">
            <table class="min-w-full text-left text-[13px]">
                <thead class="bg-[#F4F6FA] text-xs font-medium text-[#6B7685]">
                    <tr>
                        <th scope="col" class="px-5 py-2.5">Kode resi</th>
                        <th scope="col" class="px-5 py-2.5">Pemohon</th>
                        <th scope="col" class="px-5 py-2.5">Barang</th>
                        <th scope="col" class="px-5 py-2.5">Tanggal diambil</th>
                        <th scope="col" class="px-5 py-2.5">Diserahkan oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DDE3EC]">
                    @forelse ($riwayat as $item)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#1B2430]">{{ $item->permintaan?->kode_resi ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-[#1B2430]">{{ $item->permintaan?->nama_pemohon ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-[#1B2430]">{{ $item->barang?->nama_barang ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-[#1B2430]">{{ $item->tanggal_diambil?->format('d M Y H:i') ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-[#6B7685]">{{ $item->admin?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-[#6B7685]">
                                Belum ada riwayat pengambilan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayat->hasPages())
            <div>{{ $riwayat->links() }}</div>
        @endif
    </div>
@endsection
