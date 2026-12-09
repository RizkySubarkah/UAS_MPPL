@extends('layouts.admin')

@section('title', 'Ubah Jenis Surat - Kelurahan Digital')

@section('content')
<div style="max-width: 720px; width: 100%; display: flex; flex-direction: column; gap: 24px;">
    <a href="{{ route('admin.jenis-surat.index') }}" class="kd-back-link">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5M11 6l-6 6 6 6"></path>
        </svg>
        <span>Kembali ke daftar jenis surat</span>
    </a>

    <div>
        <div class="kd-eyebrow">Katalog Layanan</div>
        <h1 class="kd-h1">Ubah Jenis Surat</h1>
        <p class="kd-subtitle">Perbarui rincian informasi dan persyaratan dokumen untuk layanan surat.</p>
    </div>

    @if ($jenisSurat->pengajuan_count > 0)
        <div role="alert" class="kd-alert kd-alert--warning">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none;">
                <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM12 16v-4M12 8h.01"></path>
            </svg>
            <span>
                Jenis surat ini telah digunakan dalam <strong>{{ $jenisSurat->pengajuan_count }} permohonan</strong> warga. Perubahan hanya memengaruhi pengajuan baru, sedangkan data historis tetap utuh.
            </span>
        </div>
    @endif

    <section class="kd-card">
        <form action="{{ route('admin.jenis-surat.update', $jenisSurat->id_jenis_surat) }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('PUT')

            <div class="kd-field">
                <label for="nama_surat" class="kd-label">
                    Nama Jenis Surat <span style="color: #8F1D14;">*</span>
                </label>
                <div class="kd-input-wrap">
                    <span class="kd-input-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M9 13h6M9 17h6"></path>
                        </svg>
                    </span>
                    <input type="text"
                           id="nama_surat"
                           name="nama_surat"
                           value="{{ old('nama_surat', $jenisSurat->nama_surat) }}"
                           placeholder="Contoh: Surat Keterangan Usaha (SKU)"
                           maxlength="150"
                           required
                           class="kd-input kd-input--with-icon @error('nama_surat') is-invalid @enderror">
                </div>
                @error('nama_surat')
                    <span class="kd-invalid-text">{{ $message }}</span>
                @else
                    <span class="kd-help-text">Maksimal 150 karakter. Nama layanan yang tampil pada katalog permohonan warga.</span>
                @enderror
            </div>

            <div class="kd-field">
                <label for="deskripsi" class="kd-label">
                    Deskripsi Layanan <span style="font-weight: 500; color: #4B6662;">(Opsional)</span>
                </label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="3"
                          placeholder="Tuliskan keterangan ringkas mengenai fungsi dan peruntukan surat ini..."
                          class="kd-textarea @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $jenisSurat->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="kd-invalid-text">{{ $message }}</span>
                @else
                    <span class="kd-help-text">Penjelasan singkat tentang kegunaan surat bagi pemohon.</span>
                @enderror
            </div>

            <div class="kd-field">
                <label for="persyaratan" class="kd-label">
                    Persyaratan Dokumen <span style="color: #8F1D14;">*</span>
                </label>
                <textarea id="persyaratan"
                          name="persyaratan"
                          rows="5"
                          required
                          placeholder="Tuliskan daftar berkas persyaratan yang harus diunggah warga..."
                          class="kd-textarea @error('persyaratan') is-invalid @enderror">{{ old('persyaratan', $jenisSurat->persyaratan) }}</textarea>
                @error('persyaratan')
                    <span class="kd-invalid-text">{{ $message }}</span>
                @else
                    <span class="kd-help-text">Tuliskan satu persyaratan per baris agar tampil rapi pada katalog warga.</span>
                @enderror
            </div>

            <div class="kd-field">
                <input type="hidden" name="aktif" value="0">
                <label for="aktif" class="kd-switch-wrap">
                    <input type="checkbox"
                           id="aktif"
                           name="aktif"
                           value="1"
                           {{ old('aktif', $jenisSurat->aktif ? '1' : '0') == '1' ? 'checked' : '' }}>
                    <span style="display: flex; flex-direction: column; gap: 2px;">
                        <b style="font-size: 15px; font-weight: 700; color: #10302D;">Status Aktif (Tersedia untuk Warga)</b>
                        <span style="font-size: 13px; color: #4B6662;">Jika dinonaktifkan, jenis surat ini akan disembunyikan dari katalog aplikasi warga.</span>
                    </span>
                </label>
                @error('aktif')
                    <span class="kd-invalid-text">{{ $message }}</span>
                @enderror
            </div>

            <div style="height: 1px; background: #E3ECE9;"></div>

            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                <button type="submit" class="kd-btn kd-btn--primary kd-btn--lg">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.jenis-surat.index') }}" class="kd-btn kd-btn--muted kd-btn--lg">
                    Kembali
                </a>
            </div>
        </form>
    </section>
</div>
@endsection
