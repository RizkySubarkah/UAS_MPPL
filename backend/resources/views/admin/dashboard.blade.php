@extends('layouts.admin')

@section('title', 'Dashboard - Kelurahan Digital')

@section('content')
@php
    $menunggu = (int) ($ringkasan['Menunggu'] ?? 0);
    $diproses = (int) ($ringkasan['Diproses'] ?? 0);
    $disetujui = (int) ($ringkasan['Disetujui'] ?? 0);
    $ditolak = (int) ($ringkasan['Ditolak'] ?? 0);
    $total = (int) ($ringkasan['total'] ?? 0);
    $selesai = $disetujui + $ditolak;

    $statCards = [
        [
            'label' => 'Menunggu',
            'value' => $menunggu,
            'hint' => 'Perlu diperiksa',
            'tint' => '#FFF1D6',
            'ink' => '#7A4B00',
            'icon' => 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
        ],
        [
            'label' => 'Diproses',
            'value' => $diproses,
            'hint' => 'Sedang ditangani',
            'tint' => '#DCEBFF',
            'ink' => '#0F3E8A',
            'icon' => 'M21 12a9 9 0 1 1-3-6.7M21 4v5h-5',
        ],
        [
            'label' => 'Disetujui',
            'value' => $disetujui,
            'hint' => 'Sudah selesai',
            'tint' => '#D9F2E3',
            'ink' => '#0B5A2E',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12.5l2.7 2.7L16 9.5',
        ],
        [
            'label' => 'Ditolak',
            'value' => $ditolak,
            'hint' => 'Disertai catatan',
            'tint' => '#FBE0DE',
            'ink' => '#8F1D14',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 9l6 6M15 9l-6 6',
        ],
    ];

    $barItems = [
        ['label' => 'Menunggu', 'n' => $menunggu, 'c' => '#E5A52B'],
        ['label' => 'Diproses', 'n' => $diproses, 'c' => '#3B7DDD'],
        ['label' => 'Disetujui', 'n' => $disetujui, 'c' => '#2E9E5B'],
        ['label' => 'Ditolak', 'n' => $ditolak, 'c' => '#D64545'],
    ];
@endphp

<!-- Header Sapaan -->
<div class="kd-page-head">
    <div>
        <div class="kd-eyebrow">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}</div>
        <h1 class="kd-h1">Selamat datang, {{ Auth::user()?->nama ?? 'Petugas' }}</h1>
    </div>
</div>

<!-- 4 Kartu Statistik -->
<div class="kd-stat-row">
    @foreach ($statCards as $stat)
        <a href="{{ route('admin.pengajuan.index', ['status' => $stat['label']]) }}" class="kd-stat-card">
            <div class="kd-stat-top">
                <span class="kd-stat-label">{{ $stat['label'] }}</span>
                <span class="kd-stat-icon" style="background: {{ $stat['tint'] }}; color: {{ $stat['ink'] }};">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $stat['icon'] }}"></path>
                    </svg>
                </span>
            </div>
            <div class="kd-stat-value">{{ $stat['value'] }}</div>
            <div class="kd-stat-hint">{{ $stat['hint'] }}</div>
        </a>
    @endforeach
</div>

<!-- Alur Pengajuan & Bar Proporsi -->
<section class="kd-card" style="margin-bottom: 24px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: baseline; gap: 8px;">
        <h2 class="kd-h2">Alur pengajuan</h2>
        <span style="font-size: 14px; font-weight: 600; color: #4B6662;">Total {{ $total }} pengajuan</span>
    </div>

    <div class="kd-stages">
        <div class="kd-stage-box" style="background: #FFF1D6; color: #7A4B00;">
            <span style="font-size: 13px; font-weight: 700;">Menunggu</span>
            <span style="font-size: 32px; line-height: 1.1; font-weight: 800;">{{ $menunggu }}</span>
            <span style="font-size: 13px;">Perlu diperiksa</span>
        </div>

        <span style="flex: none; align-self: center; color: #5C7773; display: flex;" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
        </span>

        <div class="kd-stage-box" style="background: #DCEBFF; color: #0F3E8A;">
            <span style="font-size: 13px; font-weight: 700;">Diproses</span>
            <span style="font-size: 32px; line-height: 1.1; font-weight: 800;">{{ $diproses }}</span>
            <span style="font-size: 13px;">Sedang ditangani</span>
        </div>

        <span style="flex: none; align-self: center; color: #5C7773; display: flex;" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
        </span>

        <div class="kd-stage-box" style="background: #D9F2E3; color: #0B5A2E;">
            <span style="font-size: 13px; font-weight: 700;">Selesai</span>
            <span style="font-size: 32px; line-height: 1.1; font-weight: 800;">{{ $selesai }}</span>
            <span style="font-size: 13px;">{{ $disetujui }} disetujui &middot; {{ $ditolak }} ditolak</span>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 12px;">
        <div class="kd-bar-track" aria-label="Proporsi status pengajuan">
            @if ($total > 0)
                @foreach ($barItems as $bar)
                    @if ($bar['n'] > 0)
                        <div style="width: {{ number_format(($bar['n'] / $total) * 100, 2, '.', '') }}%; background: {{ $bar['c'] }};"></div>
                    @endif
                @endforeach
            @else
                <div style="width: 100%; background: #E3ECE9;"></div>
            @endif
        </div>

        <div class="kd-bar-legend">
            @foreach ($barItems as $bar)
                <span class="kd-legend-item">
                    <span class="kd-legend-dot" style="background: {{ $bar['c'] }};"></span>
                    <span>{{ $bar['label'] }} &middot; {{ $bar['n'] }}</span>
                </span>
            @endforeach
        </div>
    </div>
</section>
@endsection