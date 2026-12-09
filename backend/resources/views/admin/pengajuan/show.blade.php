@extends('layouts.admin')

@section('title', 'Detail Pengajuan #' . $pengajuan->id_pengajuan . ' - Kelurahan Digital')

@section('content')
@php
    $namaPemohon = $pengajuan->user?->nama ?? '-';
    $emailPemohon = $pengajuan->user?->email ?? '-';
    $namaSurat = $pengajuan->jenisSurat?->nama_surat ?? '-';
    $persyaratanSurat = $pengajuan->jenisSurat?->persyaratan ?? '-';
    $tanggalSingkat = \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('j M Y, H:i');
    $tanggalLengkap = \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->locale('id')->translatedFormat('d F Y H:i');

    $statusSekarang = $pengajuan->status;
    $isMenunggu = $statusSekarang === 'Menunggu';
    $isDiproses = $statusSekarang === 'Diproses';
    $isDisetujui = $statusSekarang === 'Disetujui';
    $isDitolak = $statusSekarang === 'Ditolak';

    // Konfigurasi 3 langkah timeline sesuai status saat ini (Detail.dc.html)
    $steps = [
        [
            'num' => '1',
            'label' => 'Diajukan',
            'done' => true,
            'rejected' => false,
            'bg' => '#D9F2E3',
            'fg' => '#0B5A2E',
            'line' => true,
            'lineBg' => '#2E9E5B',
        ],
        [
            'num' => '2',
            'label' => 'Diperiksa',
            'done' => ! $isMenunggu,
            'rejected' => false,
            'bg' => $isMenunggu ? '#0B4F4A' : '#D9F2E3',
            'fg' => $isMenunggu ? '#ffffff' : '#0B5A2E',
            'line' => true,
            'lineBg' => $isFinal ? ($isDitolak ? '#D64545' : '#2E9E5B') : '#DCE8E4',
        ],
        [
            'num' => '3',
            'label' => 'Keputusan',
            'done' => $isDisetujui,
            'rejected' => $isDitolak,
            'bg' => $isDisetujui ? '#D9F2E3' : ($isDitolak ? '#FBE0DE' : ($isDiproses ? '#0B4F4A' : '#E3ECE9')),
            'fg' => $isDisetujui ? '#0B5A2E' : ($isDitolak ? '#8F1D14' : ($isDiproses ? '#ffffff' : '#4B6662')),
            'line' => false,
            'lineBg' => '#DCE8E4',
        ],
    ];

    $optionDefs = [
        'Diproses' => [
            'desc' => 'Mulai memeriksa berkas',
            'icon' => 'M21 12a9 9 0 1 1-3-6.7M21 4v5h-5',
            'tint' => '#DCEBFF',
            'ink' => '#0F3E8A',
        ],
        'Disetujui' => [
            'desc' => 'Berkas lengkap dan sesuai',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12.5l2.7 2.7L16 9.5',
            'tint' => '#D9F2E3',
            'ink' => '#0B5A2E',
        ],
        'Ditolak' => [
            'desc' => 'Berkas tidak sesuai, catatan wajib',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 9l6 6M15 9l-6 6',
            'tint' => '#FBE0DE',
            'ink' => '#8F1D14',
        ],
    ];

    $selectedOldStatus = old('status');
    $isInitialReject = $selectedOldStatus === 'Ditolak';
    $isInitialFinal = in_array($selectedOldStatus, ['Disetujui', 'Ditolak'], true);
@endphp

<!-- Navigasi Kembali -->
<a href="{{ route('admin.pengajuan.index') }}" class="kd-back-link">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M19 12H5M11 6l-6 6 6 6"></path>
    </svg>
    <span>Kembali ke daftar pengajuan</span>
</a>

<!-- Header Detail Pengajuan -->
<div class="kd-page-head">
    <div>
        <div class="kd-eyebrow" style="font-weight: 700;">Pengajuan #{{ $pengajuan->id_pengajuan }}</div>
        <h1 class="kd-h1">{{ $namaSurat }}</h1>
        <div class="kd-subtitle">Diajukan {{ $tanggalSingkat }} oleh {{ $namaPemohon }}</div>
    </div>
    @include('partials.status-badge', ['status' => $pengajuan->status, 'large' => true])
</div>

<div class="kd-detail-grid">
    <!-- Kolom Kiri: Data Pemohon & Dokumen Terunggah -->
    <div class="kd-detail-left">
        <!-- Kartu Data Pemohon -->
        <section class="kd-card">
            <h2 class="kd-h2">Data pemohon</h2>
            <div class="kd-meta-grid">
                <div class="kd-meta-item">
                    <span class="kd-meta-label">NAMA</span>
                    <span class="kd-meta-val">{{ $namaPemohon }}</span>
                </div>
                <div class="kd-meta-item">
                    <span class="kd-meta-label">EMAIL</span>
                    <span class="kd-meta-val">{{ $emailPemohon }}</span>
                </div>
                <div class="kd-meta-item">
                    <span class="kd-meta-label">JENIS SURAT</span>
                    <span class="kd-meta-val">{{ $namaSurat }}</span>
                </div>
                <div class="kd-meta-item">
                    <span class="kd-meta-label">DIAJUKAN</span>
                    <span class="kd-meta-val">{{ $tanggalLengkap }}</span>
                </div>
                @if ($pengajuan->catatan)
                    <div class="kd-meta-item" style="flex: 1 1 100%;">
                        <span class="kd-meta-label">CATATAN PETUGAS</span>
                        <span class="kd-meta-val" style="font-weight: 500; line-height: 1.55;">{{ $pengajuan->catatan }}</span>
                    </div>
                @endif
            </div>
        </section>

        <!-- Kartu Dokumen Terunggah -->
        <section class="kd-card" style="gap: 16px;">
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px;">
                    <h2 class="kd-h2">Dokumen terunggah</h2>
                    <span style="font-size: 13px; font-weight: 700; color: #4B6662;">
                        {{ $pengajuan->dokumen->count() }} berkas terlampir
                    </span>
                </div>
                <span style="font-size: 14px; line-height: 1.5; color: #4B6662;">
                    Persyaratan: {{ $persyaratanSurat }}
                </span>
            </div>

            @if ($pengajuan->dokumen->isEmpty())
                <div class="kd-empty" style="padding: 28px 16px; border: 1px dashed #DCE8E4; border-radius: 14px;">
                    <div class="kd-empty-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5"></path>
                        </svg>
                    </div>
                    <p>Belum ada dokumen terunggah.</p>
                    <span>Warga pemohon belum melampirkan berkas persyaratan untuk pengajuan ini.</span>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @foreach ($pengajuan->dokumen as $dok)
                        @php
                            $ext = strtoupper(pathinfo((string) $dok->file, PATHINFO_EXTENSION) ?: 'BERKAS');
                        @endphp
                        <div class="kd-doc-item">
                            <span class="kd-doc-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M9 13h6M9 17h6"></path>
                                </svg>
                            </span>
                            <span style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px;">
                                <b style="font-size: 15px; font-weight: 700; color: #10302D;">{{ $dok->nama_dokumen }}</b>
                                <span style="font-size: 13px; color: #4B6662;">
                                    Berkas {{ $ext }} &middot; Diunggah {{ \Carbon\Carbon::parse($dok->created_at)->locale('id')->translatedFormat('j M Y, H:i') }}
                                </span>
                            </span>
                            <a href="{{ route('admin.dokumen.show', $dok->id_dokumen) }}"
                               target="_blank"
                               rel="noopener"
                               class="kd-btn kd-btn--secondary kd-btn--sm"
                               style="flex: none;">
                                <span>Buka</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 3h6v6M10 14L21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"></path>
                                </svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <!-- Kolom Kanan: Panel Keputusan Petugas -->
    <section class="kd-card kd-detail-right" style="gap: 22px;">
        <h2 class="kd-h2">Keputusan petugas</h2>

        <!-- Garis Waktu 3 Langkah -->
        <div style="display: flex; align-items: flex-start;">
            @foreach ($steps as $t)
                <div style="display: flex; flex-direction: column; align-items: center; gap: 8px; width: 76px;">
                    <span style="width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; background: {{ $t['bg'] }}; color: {{ $t['fg'] }};">
                        @if ($t['done'])
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12.5l4.5 4.5L19 7"></path>
                            </svg>
                        @elseif ($t['rejected'])
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6L6 18M6 6l12 12"></path>
                            </svg>
                        @else
                            {{ $t['num'] }}
                        @endif
                    </span>
                    <span style="font-size: 12px; font-weight: 700; color: #35524F;">{{ $t['label'] }}</span>
                </div>
                @if ($t['line'])
                    <div style="flex: 1; height: 2px; margin-top: 15px; background: {{ $t['lineBg'] }};"></div>
                @endif
            @endforeach
        </div>

        @if ($isFinal)
            <!-- Kotak Ringkasan Keputusan Final (Menggantikan Form) -->
            <div style="display: flex; flex-direction: column; gap: 14px; padding: 18px; border-radius: 16px; border: 1px solid #DCE8E4; background: #F4F7F6;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                    <span style="font-size: 14px; font-weight: 800; color: #0B4F4A;">Keputusan Telah Final</span>
                    @include('partials.status-badge', ['status' => $pengajuan->status])
                </div>

                <p style="margin: 0; font-size: 14px; line-height: 1.55; color: #35524F;">
                    Pengajuan yang telah berstatus <strong>{{ $pengajuan->status }}</strong> bersifat permanen dan tidak dapat diubah lagi statusnya.
                </p>

                @if ($pengajuan->catatan)
                    <div style="padding: 12px 14px; border-radius: 12px; background: {{ $isDitolak ? '#FBE0DE' : '#FFFFFF' }}; border: 1px solid {{ $isDitolak ? 'rgba(214, 69, 69, 0.25)' : '#DCE8E4' }}; color: {{ $isDitolak ? '#8F1D14' : '#10302D' }};">
                        <div style="font-size: 11px; font-weight: 800; letter-spacing: 0.08em; margin-bottom: 4px;">CATATAN KEPUTUSAN</div>
                        <div style="font-size: 14px; line-height: 1.5;">{{ $pengajuan->catatan }}</div>
                    </div>
                @endif
            </div>
        @else
            <!-- Formulir Keputusan -->
            <form action="{{ route('admin.pengajuan.status', $pengajuan->id_pengajuan) }}"
                  method="POST"
                  id="formStatusPengajuan"
                  style="display: flex; flex-direction: column; gap: 20px;">
                @csrf
                @method('PATCH')

                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <span class="kd-label">Pilih keputusan</span>

                    @foreach ($allowedTransitions as $statusOption)
                        @php
                            $def = $optionDefs[$statusOption] ?? [
                                'desc' => 'Ubah status pengajuan',
                                'icon' => 'M5 12h14',
                                'tint' => '#E3ECE9',
                                'ink' => '#4B6662',
                            ];
                            $isChecked = $selectedOldStatus === $statusOption;
                        @endphp
                        <label class="kd-radio-tile {{ $isChecked ? 'is-selected' : '' }}" data-decision-tile>
                            <input type="radio"
                                   name="status"
                                   value="{{ $statusOption }}"
                                   class="kd-radio-native"
                                   {{ $isChecked ? 'checked' : '' }}
                                   required>
                            <span style="flex: none; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: {{ $def['tint'] }}; color: {{ $def['ink'] }};">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="{{ $def['icon'] }}"></path>
                                </svg>
                            </span>
                            <span style="display: flex; flex-direction: column; gap: 2px;">
                                <b style="font-size: 15px; font-weight: 700;">{{ $statusOption }}</b>
                                <span style="font-size: 13px; color: #4B6662;">{{ $def['desc'] }}</span>
                            </span>
                        </label>
                    @endforeach

                    @error('status')
                        <span class="kd-invalid-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="kd-field">
                    <div class="kd-label-row">
                        <label for="catatan" class="kd-label">Catatan untuk warga</label>
                        <span id="catatanHint" style="font-size: 12px; color: {{ $isInitialReject ? '#8F1D14' : '#4B6662' }}; font-weight: {{ $isInitialReject ? '700' : '500' }};">
                            {{ $isInitialReject ? 'Wajib diisi saat menolak' : 'Opsional' }}
                        </span>
                    </div>
                    <textarea id="catatan"
                              name="catatan"
                              rows="4"
                              placeholder="Tulis catatan pemeriksaan"
                              class="kd-textarea {{ ($errors->has('catatan') || $isInitialReject) ? 'is-invalid' : '' }}">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <span class="kd-invalid-text">{{ $message }}</span>
                    @enderror
                </div>

                <div id="finalStatusNote"
                     class="kd-alert kd-alert--warning"
                     style="{{ $isInitialFinal ? '' : 'display: none;' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none; margin-top: 1px;">
                        <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM12 16v-4M12 8h.01"></path>
                    </svg>
                    <span>Status ini bersifat final dan tidak bisa diubah lagi setelah disimpan.</span>
                </div>

                <button type="submit"
                        id="btnSubmitStatus"
                        class="kd-btn kd-btn--primary kd-btn--lg"
                        style="width: 100%;"
                        {{ $selectedOldStatus ? '' : 'disabled' }}>
                    Simpan keputusan
                </button>
            </form>
        @endif
    </section>
</div>
@endsection

@if (! $isFinal)
@push('scripts')
<script>
(function () {
    var form = document.getElementById('formStatusPengajuan');
    if (!form) return;

    var radios = form.querySelectorAll('input[name="status"]');
    var tiles = form.querySelectorAll('[data-decision-tile]');
    var saveBtn = document.getElementById('btnSubmitStatus');
    var catatanHint = document.getElementById('catatanHint');
    var catatanInput = document.getElementById('catatan');
    var finalNote = document.getElementById('finalStatusNote');
    var hasServerCatatanError = {{ $errors->has('catatan') ? 'true' : 'false' }};

    function syncUI() {
        var selected = null;
        radios.forEach(function (radio) {
            var tile = radio.closest('[data-decision-tile]');
            if (radio.checked) {
                selected = radio.value;
                if (tile) tile.classList.add('is-selected');
            } else {
                if (tile) tile.classList.remove('is-selected');
            }
        });

        var isReject = selected === 'Ditolak';
        var isFinal = selected === 'Disetujui' || isReject;

        if (saveBtn) {
            saveBtn.disabled = !selected;
        }

        if (catatanHint) {
            catatanHint.textContent = isReject ? 'Wajib diisi saat menolak' : 'Opsional';
            catatanHint.style.color = isReject ? '#8F1D14' : '#4B6662';
            catatanHint.style.fontWeight = isReject ? '700' : '500';
        }

        if (catatanInput) {
            if (isReject || hasServerCatatanError) {
                catatanInput.classList.add('is-invalid');
            } else {
                catatanInput.classList.remove('is-invalid');
            }
        }

        if (finalNote) {
            finalNote.style.display = isFinal ? 'flex' : 'none';
        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', syncUI);
    });

    form.addEventListener('submit', function (e) {
        var checked = form.querySelector('input[name="status"]:checked');
        var val = checked ? checked.value : '';
        if (val === 'Disetujui' || val === 'Ditolak') {
            var ok = window.confirm('Perhatian: Status "' + val + '" bersifat final dan tidak dapat diubah lagi setelah disimpan. Apakah Anda yakin ingin melanjutkan?');
            if (!ok) {
                e.preventDefault();
            }
        }
    });

    syncUI();
})();
</script>
@endpush
@endif
