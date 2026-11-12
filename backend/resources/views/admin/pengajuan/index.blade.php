@extends('layouts.admin')

@section('title', 'Daftar Pengajuan Surat - Pelayanan Digital Kelurahan')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h2 class="fw-bold mb-1">Pengajuan Surat Warga</h2>
        <p class="text-muted mb-0">Kelola dan periksa seluruh permohonan surat administrasi warga.</p>
    </div>
    <div class="col-md-5 mt-3 mt-md-0">
        <!-- Filter Status -->
        <form action="{{ route('admin.pengajuan.index') }}" method="GET" class="d-flex gap-2 justify-content-md-end">
            <select name="status" class="form-select w-auto">
                <option value="">-- Semua Status --</option>
                <option value="Menunggu" {{ $currentStatus === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Diproses" {{ $currentStatus === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Disetujui" {{ $currentStatus === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $currentStatus === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if ($currentStatus)
                <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">No.</th>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanList as $index => $pengajuan)
                        <tr>
                            <td class="ps-3 text-muted">
                                {{ $pengajuanList->firstItem() + $index }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $pengajuan->user?->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $pengajuan->user?->email ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $pengajuan->jenisSurat?->nama_surat ?? '-' }}</span>
                            </td>
                            <td>
                                <span>{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y H:i') }}</span>
                            </td>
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
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.pengajuan.show', $pengajuan->id_pengajuan) }}" class="btn btn-sm btn-outline-primary">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <p class="mb-1 fw-semibold">Tidak ada pengajuan surat yang ditemukan.</p>
                                <small>Silakan ubah filter status atau tunggu permohonan baru dari warga.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($pengajuanList->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Menampilkan {{ $pengajuanList->firstItem() }} sampai {{ $pengajuanList->lastItem() }} dari total {{ $pengajuanList->total() }} permohonan
                </small>
                <div>
                    {{ $pengajuanList->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
