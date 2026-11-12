@extends('layouts.admin')

@section('title', 'Detail Pengajuan #' . $pengajuan->id_pengajuan . ' - Admin Kelurahan Digital')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Kembali ke Daftar Pengajuan
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Detail Pengajuan & Pemohon -->
    <div class="col-12 col-lg-7">
        <!-- Informasi Pemohon & Permohonan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Informasi Permohonan</h5>
                    <span class="text-muted small">ID: #{{ $pengajuan->id_pengajuan }}</span>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th class="text-muted ps-0" style="width: 35%;">Nama Pemohon</th>
                                <td class="fw-semibold">{{ $pengajuan->user?->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Email Pemohon</th>
                                <td>{{ $pengajuan->user?->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Jenis Surat</th>
                                <td class="fw-semibold text-primary">{{ $pengajuan->jenisSurat?->nama_surat ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Persyaratan Standar</th>
                                <td>{{ $pengajuan->jenisSurat?->persyaratan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Tanggal Pengajuan</th>
                                <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Status Saat Ini</th>
                                <td>
                                    @if ($pengajuan->status === 'Menunggu')
                                        <span class="badge bg-warning text-dark px-2 py-1">Menunggu</span>
                                    @elseif ($pengajuan->status === 'Diproses')
                                        <span class="badge bg-info text-white px-2 py-1">Diproses</span>
                                    @elseif ($pengajuan->status === 'Disetujui')
                                        <span class="badge bg-success px-2 py-1">Disetujui</span>
                                    @elseif ($pengajuan->status === 'Ditolak')
                                        <span class="badge bg-danger px-2 py-1">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary px-2 py-1">{{ $pengajuan->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0 align-top">Catatan Petugas</th>
                                <td>{{ $pengajuan->catatan ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Berkas Dokumen Pendukung -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Dokumen Persyaratan</h5>
                    <span class="badge bg-light text-dark">{{ $pengajuan->dokumen->count() }} berkas terlampir</span>
                </div>
            </div>
            <div class="card-body pt-0">
                @if ($pengajuan->dokumen->isEmpty())
                    <p class="text-muted mb-0 small">Belum ada dokumen persyaratan yang diunggah oleh warga pemohon.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach ($pengajuan->dokumen as $dok)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">{{ $dok->nama_dokumen }}</div>
                                    <small class="text-muted">
                                        Diunggah: {{ \Carbon\Carbon::parse($dok->created_at)->locale('id')->translatedFormat('d F Y H:i') }}
                                    </small>
                                </div>
                                <a href="{{ route('admin.dokumen.show', $dok->id_dokumen) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Buka File &rarr;
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Formulir Pembaruan Status -->
    <div class="col-12 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">Tindakan Keputusan Petugas</h5>
            </div>
            <div class="card-body pt-0">
                @if ($isFinal)
                    <div class="alert alert-secondary mb-0">
                        <div class="d-flex align-items-center mb-2">
                            <strong class="me-2">Keputusan Telah Final:</strong>
                            <span class="badge {{ $pengajuan->status === 'Disetujui' ? 'bg-success' : 'bg-danger' }}">
                                {{ $pengajuan->status }}
                            </span>
                        </div>
                        <p class="small text-muted mb-0">
                            Pengajuan yang telah berstatus <strong>{{ $pengajuan->status }}</strong> bersifat permanen dan tidak dapat diubah lagi statusnya.
                        </p>
                    </div>
                @else
                    <form action="{{ route('admin.pengajuan.status', $pengajuan->id_pengajuan) }}" method="POST" id="formStatusPengajuan" onsubmit="return konfirmasiStatusFinal();">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Pilih Status Baru <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="">-- Pilih Keputusan --</option>
                                @foreach ($allowedTransitions as $statusOption)
                                    <option value="{{ $statusOption }}" {{ old('status') === $statusOption ? 'selected' : '' }}>
                                        {{ $statusOption }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted">
                                Hanya status yang sah dari tahap <strong>{{ $pengajuan->status }}</strong> yang tersedia.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label fw-semibold">
                                Catatan / Keterangan
                                <small class="text-danger">(Wajib jika status Ditolak)</small>
                            </label>
                            <textarea name="catatan"
                                      id="catatan"
                                      rows="4"
                                      class="form-control @error('catatan') is-invalid @enderror"
                                      placeholder="Tuliskan catatan proses atau alasan lengkap jika pengajuan ditolak...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-semibold" id="btnSubmitStatus">
                                Simpan Perubahan Status
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function konfirmasiStatusFinal() {
    var statusSelect = document.getElementById('status');
    var selectedStatus = statusSelect ? statusSelect.value : '';

    if (selectedStatus === 'Disetujui' || selectedStatus === 'Ditolak') {
        return confirm('Perhatian: Status "' + selectedStatus + '" bersifat final dan tidak dapat diubah lagi setelah disimpan. Apakah Anda yakin ingin melanjutkan?');
    }

    return true;
}
</script>
@endpush
