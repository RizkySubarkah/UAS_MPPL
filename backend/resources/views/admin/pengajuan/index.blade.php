@extends('layouts.admin')

@section('title', 'Daftar Pengajuan - Kelurahan Digital')

@section('content')
@php
    $filterOptions = [
        ['value' => null, 'label' => 'Semua'],
        ['value' => 'Menunggu', 'label' => 'Menunggu'],
        ['value' => 'Diproses', 'label' => 'Diproses'],
        ['value' => 'Disetujui', 'label' => 'Disetujui'],
        ['value' => 'Ditolak', 'label' => 'Ditolak'],
    ];
@endphp

<!-- Header Halaman -->
<div class="kd-page-head">
    <div>
        <div class="kd-eyebrow">Pengelolaan Permohonan</div>
        <h1 class="kd-h1">Daftar Pengajuan Surat</h1>
        <p class="kd-subtitle">Periksa dokumen persyaratan dan tetapkan keputusan status permohonan warga.</p>
    </div>
</div>

<!-- Chip Filter Status -->
<div class="kd-chips" role="navigation" aria-label="Filter status pengajuan">
    @foreach ($filterOptions as $opt)
        @php
            $isActive = $opt['value'] === null ? empty($currentStatus) : $currentStatus === $opt['value'];
            $url = $opt['value'] === null
                ? route('admin.pengajuan.index')
                : route('admin.pengajuan.index', ['status' => $opt['value']]);
        @endphp
        <a href="{{ $url }}" class="kd-chip {{ $isActive ? 'is-active' : '' }}">
            <span>{{ $opt['label'] }}</span>
        </a>
    @endforeach
</div>

<!-- Tabel Pengajuan -->
<section class="kd-card-table">
    <div class="kd-card-table-head">
        <h2 class="kd-h2">
            {{ $currentStatus ? 'Pengajuan ' . $currentStatus : 'Semua Pengajuan' }}
        </h2>
        <span style="font-size: 13px; font-weight: 600; color: #4B6662;">
            Total {{ $pengajuanList->total() }} permohonan
        </span>
    </div>

    @if ($pengajuanList->isEmpty())
        <div class="kd-empty">
            <div class="kd-empty-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M9 13h6M9 17h6"></path>
                </svg>
            </div>
            <p>Tidak ada pengajuan surat yang ditemukan.</p>
            <span>Silakan ubah filter status atau tunggu permohonan baru dari warga.</span>
            @if ($currentStatus)
                <a href="{{ route('admin.pengajuan.index') }}" class="kd-btn kd-btn--secondary kd-btn--sm" style="margin-top: 6px;">
                    Tampilkan semua pengajuan
                </a>
            @endif
        </div>
    @else
        <div class="kd-table-wrap">
            <table class="kd-table" aria-label="Daftar pengajuan surat warga">
                <thead>
                    <tr>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuanList as $pengajuan)
                        @php
                            $namaPemohon = $pengajuan->user?->nama ?? '-';
                            $emailPemohon = $pengajuan->user?->email ?? '-';
                            $inisial = $namaPemohon !== '-' ? mb_strtoupper(mb_substr($namaPemohon, 0, 1)) : '?';
                        @endphp
                        <tr>
                            <td>
                                <div class="kd-applicant">
                                    <span class="kd-applicant-avatar">{{ $inisial }}</span>
                                    <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                                        <span style="font-weight: 700; color: #10302D;">{{ $namaPemohon }}</span>
                                        <span style="font-size: 12px; color: #4B6662;">{{ $emailPemohon }}</span>
                                    </div>
                                </div>
                            </td>
                            <td style="color: #35524F; font-weight: 600;">
                                {{ $pengajuan->jenisSurat?->nama_surat ?? '-' }}
                            </td>
                            <td style="color: #35524F;">
                                {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y H:i') }}
                            </td>
                            <td>
                                @include('partials.status-badge', ['status' => $pengajuan->status])
                            </td>
                            <td>
                                <a href="{{ route('admin.pengajuan.show', $pengajuan->id_pengajuan) }}" class="kd-btn kd-btn--primary kd-btn--sm">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($pengajuanList->hasPages())
            <div class="kd-pagination-bar">
                <span style="font-size: 13px; color: #4B6662;">
                    Menampilkan {{ $pengajuanList->firstItem() }} sampai {{ $pengajuanList->lastItem() }} dari {{ $pengajuanList->total() }} permohonan
                </span>
                {{ $pengajuanList->links('partials.pagination') }}
            </div>
        @endif
    @endif
</section>
@endsection
