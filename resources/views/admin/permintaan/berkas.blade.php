@extends('layouts.panel')

@section('title', 'Periksa Identitas Pemohon | Lost and Found Fasilkom')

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
                Cocokkan data pemohon, foto KTP/KTM, dan selfie sebelum menyetujui atau menolak permintaan.
            </p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="flex flex-col gap-6">
                <section class="rounded-2xl border border-[#DDE3EC] bg-white p-5 sm:p-6">
                    <h2 class="text-base font-semibold text-[#1B2430]">Data permintaan</h2>

                    <dl class="mt-4 grid gap-4 text-[13px] sm:grid-cols-2">
                        <div>
                            <dt class="text-xs text-[#6B7685]">Kode resi</dt>
                            <dd class="mt-0.5 font-semibold text-[#1B2430]">{{ $permintaan->kode_resi }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#6B7685]">Nomor permintaan</dt>
                            <dd class="mt-0.5 text-[#1B2430]">{{ $permintaan->nomor_permintaan }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#6B7685]">Nama pemohon</dt>
                            <dd class="mt-0.5 text-[#1B2430]">{{ $permintaan->nama_pemohon }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#6B7685]">Email</dt>
                            <dd class="mt-0.5 break-all text-[#1B2430]">{{ $permintaan->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#6B7685]">NPM atau NIK</dt>
                            <dd class="mt-0.5 text-[#1B2430]">{{ $permintaan->npm_nik }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#6B7685]">Tanggal pengajuan</dt>
                            <dd class="mt-0.5 text-[#1B2430]">{{ $permintaan->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="grid gap-4 lg:grid-cols-2">
                    <div class="rounded-2xl border border-[#DDE3EC] bg-white p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-base font-semibold text-[#1B2430]">Foto KTP/KTM</h2>
                            @if ($adaIdentitas)
                                <a
                                    href="{{ route('admin.permintaan.berkas.identitas', $permintaan) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="text-xs font-medium text-[#1F3A5F] underline underline-offset-2"
                                >
                                    Buka tab baru
                                </a>
                            @endif
                        </div>

                        @if ($adaIdentitas)
                            <a
                                href="{{ route('admin.permintaan.berkas.identitas', $permintaan) }}"
                                target="_blank"
                                rel="noopener"
                                class="mt-4 block overflow-hidden rounded-xl border border-[#DDE3EC] bg-[#F4F6FA]"
                            >
                                <img
                                    src="{{ route('admin.permintaan.berkas.identitas', $permintaan) }}"
                                    alt="Foto KTP atau KTM {{ $permintaan->nama_pemohon }}"
                                    class="h-80 w-full object-contain"
                                >
                            </a>
                        @else
                            <div class="mt-4 rounded-[10px] border border-dashed border-[#DDE3EC] bg-[#F4F6FA] px-4 py-8 text-center">
                                <p class="text-sm font-medium text-[#1B2430]">Berkas KTP/KTM tidak tersedia</p>
                                <p class="mt-1 text-xs text-[#6B7685]">Data contoh mungkin belum memiliki file fisik.</p>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-[#DDE3EC] bg-white p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-base font-semibold text-[#1B2430]">Foto selfie</h2>
                            @if ($adaSelfie)
                                <a
                                    href="{{ route('admin.permintaan.berkas.selfie', $permintaan) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="text-xs font-medium text-[#1F3A5F] underline underline-offset-2"
                                >
                                    Buka tab baru
                                </a>
                            @endif
                        </div>

                        @if ($adaSelfie)
                            <a
                                href="{{ route('admin.permintaan.berkas.selfie', $permintaan) }}"
                                target="_blank"
                                rel="noopener"
                                class="mt-4 block overflow-hidden rounded-xl border border-[#DDE3EC] bg-[#F4F6FA]"
                            >
                                <img
                                    src="{{ route('admin.permintaan.berkas.selfie', $permintaan) }}"
                                    alt="Foto selfie {{ $permintaan->nama_pemohon }}"
                                    class="h-80 w-full object-contain"
                                >
                            </a>
                        @else
                            <div class="mt-4 rounded-[10px] border border-dashed border-[#DDE3EC] bg-[#F4F6FA] px-4 py-8 text-center">
                                <p class="text-sm font-medium text-[#1B2430]">Berkas selfie tidak tersedia</p>
                                <p class="mt-1 text-xs text-[#6B7685]">Data contoh mungkin belum memiliki file fisik.</p>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            <aside class="flex h-fit flex-col gap-4">
                <div class="rounded-2xl border border-[#DDE3EC] bg-white p-5">
                    <h2 class="text-base font-semibold text-[#1B2430]">Status permintaan</h2>
                    <div class="mt-3">
                        <x-badge :variant="$permintaan->status->badgeVariant()">
                            {{ $permintaan->status->label() }}
                        </x-badge>
                    </div>
                    <p class="mt-3 text-[13px] text-[#6B7685]">
                        Setelah identitas dicocokkan, gunakan tombol Setujui atau Tolak di daftar permintaan.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#DDE3EC] bg-white p-5">
                    <h2 class="text-base font-semibold text-[#1B2430]">Barang yang diklaim</h2>

                    <ul class="mt-3 flex flex-col gap-2 text-[13px] text-[#1B2430]">
                        @forelse ($permintaan->detailPermintaan as $detail)
                            <li>{{ $detail->barang?->nama_barang ?? '-' }}</li>
                        @empty
                            <li class="text-[#6B7685]">Belum ada detail barang.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="rounded-2xl border border-[#DDE3EC] bg-[#F4F6FA] p-4 text-xs text-[#6B7685]">
                    Berkas KTP/KTM dan selfie bersifat privat. Hanya Admin yang dapat membukanya melalui halaman ini.
                </div>
            </aside>
        </div>
    </div>
@endsection
