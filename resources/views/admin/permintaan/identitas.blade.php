@extends('layouts.panel')

@section('title', 'Periksa Identitas | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <div>
            <a
                href="{{ route('admin.permintaan.index') }}"
                class="inline-flex items-center gap-1 text-xs font-medium text-[#1F3A5F] underline underline-offset-2"
            >
                <span aria-hidden="true">&larr;</span> Kembali ke daftar permintaan
            </a>
            <h1 class="mt-3 text-[22px] font-semibold leading-tight text-[#1B2430]">Periksa identitas pemohon</h1>
            <p class="mt-1 text-[13px] text-[#6B7685]">
                Cocokkan data, foto KTP/KTM, selfie, dan ciri barang sebelum menyetujui permintaan.
            </p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
            <section class="rounded-2xl border border-[#DDE3EC] bg-white p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-[#1B2430]">Data pemohon</h2>
                        <p class="mt-1 text-xs text-[#6B7685]">Data ini hanya dapat dilihat oleh Admin.</p>
                    </div>
                    @php
                        $badgeClasses = [
                            'diajukan' => 'bg-[#FFF1D6] text-[#8A5A00]',
                            'disetujui' => 'bg-[#E5EEFB] text-[#1F4FA3]',
                            'diambil' => 'bg-[#F4F6FA] text-[#6B7685]',
                            'ditolak' => 'bg-[#FDE7E7] text-[#B3261E]',
                        ];
                    @endphp
                    <span class="rounded-[6px] px-2 py-1 text-xs font-medium {{ $badgeClasses[$permintaan->status->value] ?? 'bg-[#F4F6FA] text-[#6B7685]' }}">
                        {{ $permintaan->status->label() }}
                    </span>
                </div>

                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-[#6B7685]">Kode resi</dt>
                        <dd class="mt-1 text-sm font-medium text-[#1B2430]">{{ $permintaan->kode_resi }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#6B7685]">Nomor permintaan</dt>
                        <dd class="mt-1 text-sm font-medium text-[#1B2430]">{{ $permintaan->nomor_permintaan }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#6B7685]">Nama pemohon</dt>
                        <dd class="mt-1 text-sm text-[#1B2430]">{{ $permintaan->nama_pemohon }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#6B7685]">Email</dt>
                        <dd class="mt-1 text-sm text-[#1B2430]">{{ $permintaan->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#6B7685]">NPM atau NIK</dt>
                        <dd class="mt-1 text-sm text-[#1B2430]">{{ $permintaan->npm_nik }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#6B7685]">Tanggal pengajuan</dt>
                        <dd class="mt-1 text-sm text-[#1B2430]">
                            {{ $permintaan->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-5 border-t border-[#DDE3EC] pt-5">
                    <h3 class="text-sm font-semibold text-[#1B2430]">Barang yang diajukan</h3>
                    <ul class="mt-2 flex flex-col gap-2 text-sm text-[#1B2430]">
                        @forelse ($permintaan->detailPermintaan as $detail)
                            <li class="rounded-[8px] bg-[#F4F6FA] px-3 py-2">
                                {{ $detail->barang?->nama_barang ?? 'Barang tidak ditemukan' }}
                                @if ($detail->barang?->kategori)
                                    <span class="text-xs text-[#6B7685]">— {{ $detail->barang->kategori->nama_kategori }}</span>
                                @endif
                            </li>
                        @empty
                            <li class="text-sm text-[#6B7685]">Tidak ada detail barang.</li>
                        @endforelse
                    </ul>
                </div>

                @if ($permintaan->alasan_admin)
                    <div class="mt-5 rounded-[10px] border border-[#F3C1C1] bg-[#FDE7E7] px-3 py-2 text-sm text-[#B3261E]">
                        <span class="font-medium">Alasan Admin:</span> {{ $permintaan->alasan_admin }}
                    </div>
                @endif
            </section>

            <section class="flex flex-col gap-4">
                <div class="rounded-2xl border border-[#DDE3EC] bg-white p-4">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-semibold text-[#1B2430]">Foto KTP/KTM</h2>
                        @if ($permintaan->foto_identitas)
                            <a
                                href="{{ route('admin.permintaan.identitas.berkas', [$permintaan, 'identitas']) }}"
                                target="_blank"
                                rel="noopener"
                                class="text-xs font-medium text-[#1F3A5F] underline underline-offset-2"
                            >
                                Buka penuh
                            </a>
                        @endif
                    </div>

                    @if ($permintaan->foto_identitas)
                        <img
                            src="{{ route('admin.permintaan.identitas.berkas', [$permintaan, 'identitas']) }}"
                            alt="Foto KTP atau KTM pemohon"
                            class="mt-3 max-h-[320px] w-full rounded-[10px] border border-[#DDE3EC] object-contain"
                        >
                    @else
                        <p class="mt-3 rounded-[8px] bg-[#F4F6FA] px-3 py-6 text-center text-sm text-[#6B7685]">
                            Foto KTP/KTM tidak tersedia.
                        </p>
                    @endif
                </div>

                <div class="rounded-2xl border border-[#DDE3EC] bg-white p-4">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-semibold text-[#1B2430]">Foto selfie</h2>
                        @if ($permintaan->foto_selfie)
                            <a
                                href="{{ route('admin.permintaan.identitas.berkas', [$permintaan, 'selfie']) }}"
                                target="_blank"
                                rel="noopener"
                                class="text-xs font-medium text-[#1F3A5F] underline underline-offset-2"
                            >
                                Buka penuh
                            </a>
                        @endif
                    </div>

                    @if ($permintaan->foto_selfie)
                        <img
                            src="{{ route('admin.permintaan.identitas.berkas', [$permintaan, 'selfie']) }}"
                            alt="Foto selfie pemohon"
                            class="mt-3 max-h-[320px] w-full rounded-[10px] border border-[#DDE3EC] object-contain"
                        >
                    @else
                        <p class="mt-3 rounded-[8px] bg-[#F4F6FA] px-3 py-6 text-center text-sm text-[#6B7685]">
                            Foto selfie tidak tersedia.
                        </p>
                    @endif
                </div>
            </section>
        </div>
    </div>
@endsection
