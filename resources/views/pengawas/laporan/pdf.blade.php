@php
    $periode = \Illuminate\Support\Carbon::parse($tanggalAwal)->translatedFormat('d/m/Y')
        .' s.d. '.
        \Illuminate\Support\Carbon::parse($tanggalAkhir)->translatedFormat('d/m/Y');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('messages.pdf.title') }}</title>
    <style>
        @page {
            margin: 22px 24px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            color: #1b2430;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #1f3a5f;
            margin-bottom: 14px;
            padding-bottom: 10px;
        }

        .header .system {
            color: #6b7685;
            font-size: 10px;
        }

        h1 {
            font-size: 18px;
            margin: 3px 0 0;
        }

        .meta {
            color: #6b7685;
            font-size: 9px;
            margin-top: 6px;
        }

        .summary {
            border-collapse: collapse;
            margin-bottom: 14px;
            width: 100%;
        }

        .summary td {
            border: 1px solid #dde3ec;
            padding: 6px 8px;
            width: 20%;
        }

        .summary .label {
            color: #6b7685;
            font-size: 9px;
        }

        .summary .value {
            font-size: 15px;
            font-weight: bold;
            margin-top: 2px;
        }

        table.detail {
            border-collapse: collapse;
            width: 100%;
        }

        table.detail th {
            background: #eef2f7;
            border: 1px solid #dde3ec;
            font-size: 9px;
            padding: 5px 6px;
            text-align: left;
        }

        table.detail td {
            border: 1px solid #dde3ec;
            padding: 5px 6px;
            vertical-align: top;
        }

        table.detail tr {
            page-break-inside: avoid;
        }

        .empty {
            color: #6b7685;
            padding: 12px;
            text-align: center;
        }

        .footer {
            color: #6b7685;
            font-size: 9px;
            margin-top: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="system">{{ __('messages.pdf.system') }}</div>
        <h1>{{ __('messages.pdf.title') }}</h1>
        <div class="meta">
            {{ __('messages.pdf.period') }}: <strong>{{ $periode }}</strong>
            &nbsp;|&nbsp; {{ __('messages.pdf.printed') }}: {{ $dicetakPada->translatedFormat('d/m/Y H:i') }}
            &nbsp;|&nbsp; {{ __('messages.pdf.printed_by') }}: {{ $dicetakOleh }}
        </div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">{{ __('ui.table.request_number_long') === 'Nomor permintaan' ? __('ui.dashboard_metric.total_requests') : __('ui.dashboard_metric.total_requests') }}</div>
                <div class="value">{{ $ringkasan['total'] }}</div>
            </td>
            <td>
                <div class="label">{{ \App\Enums\StatusPermintaan::Diajukan->label() }}</div>
                <div class="value">{{ $ringkasan['diajukan'] }}</div>
            </td>
            <td>
                <div class="label">{{ \App\Enums\StatusPermintaan::Disetujui->label() }}</div>
                <div class="value">{{ $ringkasan['disetujui'] }}</div>
            </td>
            <td>
                <div class="label">{{ \App\Enums\StatusPermintaan::Diambil->label() }}</div>
                <div class="value">{{ $ringkasan['diambil'] }}</div>
            </td>
            <td>
                <div class="label">{{ \App\Enums\StatusPermintaan::Ditolak->label() }}</div>
                <div class="value">{{ $ringkasan['ditolak'] }}</div>
            </td>
        </tr>
    </table>

    <table class="detail">
        <thead>
            <tr>
                <th style="width: 24px;">{{ __('ui.table.no') }}</th>
                <th style="width: 88px;">{{ __('messages.pdf.column.receipt') }}</th>
                <th style="width: 68px;">{{ __('messages.pdf.column.request_number') }}</th>
                <th style="width: 100px;">{{ __('messages.pdf.column.applicant') }}</th>
                <th style="width: 100px;">{{ __('messages.pdf.column.item') }}</th>
                <th style="width: 78px;">{{ __('messages.pdf.column.id_number') }}</th>
                <th style="width: 86px;">{{ __('messages.pdf.column.submitted_at') }}</th>
                <th style="width: 58px;">{{ __('messages.pdf.column.status') }}</th>
                <th style="width: 86px;">{{ __('messages.pdf.column.processed_by') }}</th>
                <th style="width: 86px;">{{ __('messages.pdf.column.processed_at') }}</th>
                <th>{{ __('messages.pdf.column.admin_reason') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($permintaan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode_resi }}</td>
                    <td>{{ $item->nomor_permintaan }}</td>
                    <td>{{ $item->nama_pemohon }}</td>
                    <td>{{ $item->daftarNamaBarang() }}</td>
                    <td>{{ $item->npm_nik }}</td>
                    <td>{{ $item->tanggal_pengajuan?->translatedFormat('d/m/Y H:i') ?? '—' }}</td>
                    <td>{{ $item->status->label() }}</td>
                    <td>{{ $item->pemroses?->name ?? '—' }}</td>
                    <td>{{ $item->tanggal_diproses?->translatedFormat('d/m/Y H:i') ?? '—' }}</td>
                    <td>{{ $item->alasan_admin ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="11">{{ __('messages.pdf.empty') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        {{ __('messages.pdf.footer') }}
    </div>
</body>
</html>
