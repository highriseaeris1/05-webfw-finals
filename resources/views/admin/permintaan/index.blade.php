@extends('layouts.panel')

@section('title', 'Kelola Permintaan | Lost and Found Fasilkom')

@push('styles')
    <style>
        .filter {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
            margin-bottom: 24px;
            padding: 16px;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 12px;
        }
        .filter label {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 12px;
            font-weight: 500;
            color: #6b7685;
        }
        .filter input,
        .filter select {
            min-width: 160px;
            padding: 12px;
            border: 1px solid #dde3ec;
            border-radius: 10px;
            font: inherit;
            color: #1b2430;
            background: #ffffff;
        }
        .filter input[name="q"] { min-width: 260px; }
        .button,
        .reset {
            display: inline-block;
            padding: 12px 16px;
            border: 1px solid #1f3a5f;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }
        .button { background: #1f3a5f; color: #ffffff; }
        .reset { border-color: #dde3ec; background: #ffffff; color: #1f3a5f; }
        .button.small,
        .reset.small { padding: 6px 12px; font-size: 12px; line-height: 15px; }
        .button.small { border-radius: 8px; }
        .reset.small { border-radius: 8px; }
        .summary { margin-bottom: 12px; color: #6b7685; font-size: 13px; }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            background: #ffffff;
            border-radius: 12px;
        }
        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #dde3ec;
            text-align: left;
            font-size: 13px;
            vertical-align: top;
        }
        th {
            padding: 10px 14px;
            background: #f4f6fa;
            color: #6b7685;
            font-size: 12px;
            font-weight: 500;
        }
        tbody tr:last-child td { border-bottom: 0; }
        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 500;
            line-height: 13px;
        }
        .badge-success { background: #e3f4ea; color: #1e7b45; }
        .badge-warning { background: #fff1d6; color: #8a5a00; }
        .badge-info { background: #e5eefb; color: #1f4fa3; }
        .badge-danger { background: #fde7e7; color: #b3261e; }
        .badge-neutral { background: #f4f6fa; color: #6b7685; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-start; }
        .actions form { margin: 0; }
        .tolak summary { cursor: pointer; font-size: 12px; font-weight: 500; color: #b3261e; }
        .tolak textarea {
            display: block;
            margin-top: 6px;
            width: 220px;
            padding: 8px 10px;
            border: 1px solid #dde3ec;
            border-radius: 10px;
            font: inherit;
            font-size: 12px;
        }
        .muted { color: #6b7685; font-size: 12px; }
        .empty {
            padding: 24px;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 12px;
            color: #6b7685;
        }
        .pagination { margin-top: 16px; }
    </style>
@endpush

@section('content')
    <div class="flex flex-col gap-6">
        <header>
            <h1 class="text-[22px] font-semibold leading-tight text-[#1B2430]">Kelola permintaan</h1>
            <p class="mt-1 text-[13px] text-[#6B7685]">Periksa pengajuan pengambilan, lalu setujui atau tolak.</p>
        </header>


        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Barang tersedia', 'value' => $ringkasan['barangTersedia']],
                ['label' => 'Permintaan diajukan', 'value' => $ringkasan['permintaanDiajukan']],
                ['label' => 'Terambil bulan ini', 'value' => $ringkasan['terambilBulanIni']],
                ['label' => 'Barang > 1 tahun', 'value' => $ringkasan['barangLebihSatuTahun']],
            ] as $metric)
                <div class="rounded-[10px] border border-[#DDE3EC] bg-white p-3">
                    <p class="text-xs text-[#6B7685]">{{ $metric['label'] }}</p>
                    <p class="mt-0.5 text-2xl font-semibold text-[#1B2430]">{{ $metric['value'] }}</p>
                </div>
            @endforeach

        </div>

        @if ($errors->any())
            <div class="rounded-[10px] border border-[#F3C1C1] bg-[#FDE7E7] px-3 py-2 text-sm text-[#B3261E]" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $statusLabels = collect(\App\Enums\StatusPermintaan::cases())
                ->mapWithKeys(fn ($status) => [$status->value => $status->label()]);
            $bisaAksi = auth()->check() && auth()->user()->isAdmin();
        @endphp

        <form class="filter" method="GET" action="{{ route('admin.permintaan.index') }}">
            <label>
                Cari kode resi, nama pemohon, atau nama barang
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    maxlength="100"
                    placeholder="Contoh: LF-20261109, Rina, atau proyektor"
                >
            </label>

            <label>
                Status
                <select name="status">
                    <option value="">Semua status</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label>
                Tanggal awal
                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
            </label>

            <label>
                Tanggal akhir
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            </label>

            <button class="button" type="submit">Terapkan</button>
            <a class="reset" href="{{ route('admin.permintaan.index') }}">Reset</a>
        </form>

        @if ($permintaan->isEmpty())
            <div class="empty">Belum ada permintaan yang sesuai dengan filter.</div>
        @else
            <p class="summary">Menampilkan {{ $permintaan->total() }} permintaan.</p>

            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>Kode resi</th>
                            <th>Nomor permintaan</th>
                            <th>Pemohon</th>
                            <th>Barang</th>
                            <th>Tanggal pengajuan</th>
                            <th>Status</th>
                            <th>Diproses oleh</th>
                            @if ($bisaAksi)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permintaan as $item)
                            <tr>
                                <td>{{ $item->kode_resi }}</td>
                                <td>{{ $item->nomor_permintaan }}</td>
                                <td>{{ $item->nama_pemohon }}</td>
                                <td>
                                    @forelse ($item->detailPermintaan as $detail)
                                        <div>{{ $detail->barang?->nama_barang ?? '-' }}</div>
                                    @empty
                                        -
                                    @endforelse
                                </td>
                                <td>{{ $item->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->status->badgeVariant() }}">{{ $item->status->label() }}</span>
                                </td>
                                <td>{{ $item->pemroses?->name ?? '-' }}</td>

                                @if ($bisaAksi)
                                    <td class="actions">
                                        <a class="reset small" href="{{ route('admin.permintaan.berkas.show', $item) }}">
                                            Periksa identitas
                                        </a>

                                        @if ($item->status === \App\Enums\StatusPermintaan::Diajukan)
                                            <form method="POST" action="{{ route('admin.permintaan.setujui', $item) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="button small" type="submit">Setujui</button>
                                            </form>

                                            <details class="tolak">
                                                <summary>Tolak</summary>
                                                <form method="POST" action="{{ route('admin.permintaan.tolak', $item) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <textarea name="alasan_admin" rows="2" minlength="5" maxlength="1000" required placeholder="Alasan penolakan"></textarea>
                                                    <button class="reset small" type="submit">Kirim</button>
                                                </form>
                                            </details>
                                        @elseif ($item->status === \App\Enums\StatusPermintaan::Disetujui)
                                            <form method="POST" action="{{ route('admin.permintaan.diambil', $item) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="button small" type="submit">Tandai diambil</button>
                                            </form>
                                        @elseif ($item->status === \App\Enums\StatusPermintaan::Diambil)
                                            <span class="muted">{{ $item->tanggal_diproses?->format('d/m/Y H:i') ?? 'Sudah diambil' }}</span>
                                        @else
                                            <span class="muted" title="{{ $item->alasan_admin }}">{{ \Illuminate\Support\Str::limit($item->alasan_admin ?? 'Ditolak', 40) }}</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $permintaan->links() }}
            </div>
        @endif
    </div>
@endsection
