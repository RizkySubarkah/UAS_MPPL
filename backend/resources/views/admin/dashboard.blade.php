@extends('layouts.admin')

@section('title', 'Dashboard Admin - Pelayanan Digital Kelurahan')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Dashboard Pelayanan</h2>
        <p class="text-muted mb-0">Selamat datang kembali, <strong>{{ Auth::user()->nama }}</strong>. Berikut ringkasan status pengajuan surat saat ini.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="/admin/pengajuan" class="btn btn-primary">
            Lihat Daftar Pengajuan &rarr;
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Card Menunggu -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Menunggu</span>
                <div class="d-flex align-items-center justify-content-between mt-2">
                    <h3 class="fw-bold mb-0 text-warning">{{ $ringkasan['Menunggu'] }}</h3>
                    <span class="badge bg-warning text-dark">Perlu Tindakan</span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/pengajuan?status=Menunggu" class="text-decoration-none small text-warning fw-semibold">
                    Filter Pengajuan Menunggu &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Card Diproses -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-info border-4 h-100">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Diproses</span>
                <div class="d-flex align-items-center justify-content-between mt-2">
                    <h3 class="fw-bold mb-0 text-info">{{ $ringkasan['Diproses'] }}</h3>
                    <span class="badge bg-info text-white">Sedang Ditelaah</span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/pengajuan?status=Diproses" class="text-decoration-none small text-info fw-semibold">
                    Filter Pengajuan Diproses &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Card Disetujui -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Disetujui</span>
                <div class="d-flex align-items-center justify-content-between mt-2">
                    <h3 class="fw-bold mb-0 text-success">{{ $ringkasan['Disetujui'] }}</h3>
                    <span class="badge bg-success">Final Selesai</span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/pengajuan?status=Disetujui" class="text-decoration-none small text-success fw-semibold">
                    Filter Pengajuan Disetujui &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Card Ditolak -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-danger border-4 h-100">
            <div class="card-body">
                <span class="text-muted small fw-semibold text-uppercase">Ditolak</span>
                <div class="d-flex align-items-center justify-content-between mt-2">
                    <h3 class="fw-bold mb-0 text-danger">{{ $ringkasan['Ditolak'] }}</h3>
                    <span class="badge bg-danger">Final Ditolak</span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/admin/pengajuan?status=Ditolak" class="text-decoration-none small text-danger fw-semibold">
                    Filter Pengajuan Ditolak &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Total Statistik -->
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Total Seluruh Permohonan</h5>
                <div class="d-flex align-items-baseline">
                    <h1 class="display-5 fw-bold text-primary me-3 mb-0">{{ $ringkasan['total'] }}</h1>
                    <span class="text-muted">Total pengajuan surat yang tercatat pada sistem.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pintasan Operasional -->
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Tindakan Cepat</h5>
                <p class="text-muted small mb-3">Periksa berkas persyaratan pemohon dan tetapkan keputusan penerbitan surat.</p>
                <div class="d-flex gap-2">
                    <a href="/admin/pengajuan" class="btn btn-outline-primary">Daftar Semua Pengajuan</a>
                    <a href="/admin/pengajuan?status=Menunggu" class="btn btn-warning text-dark">Buka Antrean Baru</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
