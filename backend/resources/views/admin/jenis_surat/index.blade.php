@extends('layouts.admin')

@section('title', 'Pengelolaan Jenis Surat - Kelurahan Digital')

@section('content')
@php
    $filterOptions = [
        ['value' => null, 'label' => 'Semua'],
        ['value' => 'aktif', 'label' => 'Aktif'],
        ['value' => 'nonaktif', 'label' => 'Nonaktif'],
    ];
@endphp

<!-- Header Halaman -->
<div class="kd-page-head">
    <div>
        <div class="kd-eyebrow">Katalog Layanan Kelurahan</div>
        <h1 class="kd-h1">Pengelolaan Jenis Surat</h1>
        <p class="kd-subtitle">Kelola katalog layanan permohonan surat administrasi warga, persyaratan dokumen, dan ketersediaan layanan.</p>
    </div>
    <a href="{{ route('admin.jenis-surat.create') }}" class="kd-btn kd-btn--primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5v14M5 12h14"></path>
        </svg>
        <span>+ Tambah Jenis Surat</span>
    </a>
</div>

<!-- Ringkasan Statistik -->
<div class="kd-stat-row">
    <div class="kd-stat-card">
        <div class="kd-stat-top">
            <span class="kd-stat-label">Total Jenis Surat</span>
            <span class="kd-stat-icon" style="background: #E3F1ED; color: #0B4F4A;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"></path>
                </svg>
            </span>
        </div>
        <div class="kd-stat-value">{{ $totalSemua }}</div>
        <div class="kd-stat-hint">Semua layanan terdaftar</div>
    </div>

    <div class="kd-stat-card">
        <div class="kd-stat-top">
            <span class="kd-stat-label">Jenis Surat Aktif</span>
            <span class="kd-stat-icon" style="background: #D9F2E3; color: #0B5A2E;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12.5l2.7 2.7L16 9.5"></path>
                </svg>
            </span>
        </div>
        <div class="kd-stat-value">{{ $totalAktif }}</div>
        <div class="kd-stat-hint">Tersedia untuk warga</div>
    </div>

    <div class="kd-stat-card">
        <div class="kd-stat-top">
            <span class="kd-stat-label">Jenis Surat Nonaktif</span>
            <span class="kd-stat-icon" style="background: #E3ECE9; color: #4B6662;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 12h6"></path>
                </svg>
            </span>
        </div>
        <div class="kd-stat-value">{{ $totalNonaktif }}</div>
        <div class="kd-stat-hint">Disembunyikan dari katalog</div>
    </div>
</div>

<!-- Chip Filter Status -->
<div class="kd-chips" role="navigation" aria-label="Filter status jenis surat">
    @foreach ($filterOptions as $opt)
        @php
            $isActive = $opt['value'] === null ? empty($currentStatus) : $currentStatus === $opt['value'];
            $url = $opt['value'] === null
                ? route('admin.jenis-surat.index')
                : route('admin.jenis-surat.index', ['status' => $opt['value']]);
        @endphp
        <a href="{{ $url }}" class="kd-chip {{ $isActive ? 'is-active' : '' }}">
            <span>{{ $opt['label'] }}</span>
        </a>
    @endforeach
</div>

<!-- Tabel Daftar Jenis Surat -->
<section class="kd-card-table">
    <div class="kd-card-table-head">
        <h2 class="kd-h2">Daftar Layanan Surat</h2>
        <span style="font-size: 13px; font-weight: 600; color: #4B6662;">
            Total {{ $jenisSuratList->total() }} jenis surat
        </span>
    </div>

    @if ($jenisSuratList->isEmpty())
        <div class="kd-empty">
            <div class="kd-empty-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"></path>
                </svg>
            </div>
            <p>Tidak ada jenis surat yang ditemukan.</p>
            <span>Silakan ubah filter status atau tambahkan jenis surat baru.</span>
            @if ($currentStatus)
                <a href="{{ route('admin.jenis-surat.index') }}" class="kd-btn kd-btn--secondary kd-btn--sm" style="margin-top: 6px;">
                    Tampilkan semua layanan
                </a>
            @endif
        </div>
    @else
        <div class="kd-table-wrap">
            <table class="kd-table" aria-label="Daftar jenis surat">
                <thead>
                    <tr>
                        <th>Nama Surat</th>
                        <th>Deskripsi</th>
                        <th>Persyaratan</th>
                        <th>Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jenisSuratList as $item)
                        <tr>
                            <td style="font-weight: 700; color: #0B4F4A; min-width: 180px;">
                                {{ $item->nama_surat }}
                            </td>
                            <td style="color: #35524F; max-width: 240px;">
                                @if ($item->deskripsi)
                                    {{ $item->deskripsi }}
                                @else
                                    <span style="color: #5C7773; font-style: italic;">- Tidak ada deskripsi -</span>
                                @endif
                            </td>
                            <td style="color: #35524F; min-width: 220px;">
                                <div style="white-space: pre-line; line-height: 1.5;">{{ $item->persyaratan }}</div>
                            </td>
                            <td>
                                <span style="display: inline-flex; padding: 6px 12px; border-radius: 999px; background: #F4F7F6; border: 1px solid #DCE8E4; font-size: 13px; font-weight: 700; color: #10302D; white-space: nowrap;">
                                    {{ $item->pengajuan_count }} berkas
                                </span>
                            </td>
                            <td>
                                @include('partials.status-badge', ['status' => $item->aktif ? 'Aktif' : 'Nonaktif'])
                            </td>
                            <td>
                                <div style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: nowrap;">
                                    <a href="{{ route('admin.jenis-surat.edit', $item->id_jenis_surat) }}" class="kd-btn kd-btn--secondary kd-btn--sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.jenis-surat.toggle-aktif', $item->id_jenis_surat) }}"
                                          method="POST"
                                          style="display: inline;"
                                          onsubmit="return confirm('{{ $item->aktif ? 'Apakah Anda yakin ingin menonaktifkan jenis surat \''. addslashes($item->nama_surat) .'\'? Layanan tidak akan muncul di katalog warga.' : 'Apakah Anda yakin ingin mengaktifkan kembali jenis surat \''. addslashes($item->nama_surat) .'\' agar warga dapat mengajukan permohonan?' }}');">
                                        @csrf
                                        @method('PATCH')
                                        @if ($item->aktif)
                                            <button type="submit" class="kd-btn kd-btn--warning kd-btn--sm">
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit" class="kd-btn kd-btn--success kd-btn--sm">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($jenisSuratList->hasPages())
            <div class="kd-pagination-bar">
                <span style="font-size: 13px; color: #4B6662;">
                    Menampilkan {{ $jenisSuratList->firstItem() }} sampai {{ $jenisSuratList->lastItem() }} dari {{ $jenisSuratList->total() }} jenis surat
                </span>
                {{ $jenisSuratList->links('partials.pagination') }}
            </div>
        @endif
    @endif
</section>
@endsection
