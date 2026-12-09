@php
    $statusVal = $status ?? '';
    $isLarge = $large ?? false;

    $badgeConfig = match ($statusVal) {
        'Menunggu' => [
            'class' => 'kd-badge--menunggu',
            'icon' => 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
            'label' => 'Menunggu',
        ],
        'Diproses' => [
            'class' => 'kd-badge--diproses',
            'icon' => 'M21 12a9 9 0 1 1-3-6.7M21 4v5h-5',
            'label' => 'Diproses',
        ],
        'Disetujui' => [
            'class' => 'kd-badge--disetujui',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12.5l2.7 2.7L16 9.5',
            'label' => 'Disetujui',
        ],
        'Ditolak' => [
            'class' => 'kd-badge--ditolak',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 9l6 6M15 9l-6 6',
            'label' => 'Ditolak',
        ],
        'Aktif' => [
            'class' => 'kd-badge--aktif',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12.5l2.7 2.7L16 9.5',
            'label' => 'Aktif',
        ],
        'Nonaktif' => [
            'class' => 'kd-badge--nonaktif',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 12h6',
            'label' => 'Nonaktif',
        ],
        default => [
            'class' => 'kd-badge--nonaktif',
            'icon' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM12 16v-4M12 8h.01',
            'label' => $statusVal ?: '-',
        ],
    };

    $iconSize = $isLarge ? 18 : 14;
@endphp
<span class="kd-badge {{ $badgeConfig['class'] }} {{ $isLarge ? 'kd-badge--lg' : '' }}">
    <svg width="{{ $iconSize }}" height="{{ $iconSize }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="{{ $badgeConfig['icon'] }}"></path>
    </svg>
    <span>{{ $badgeConfig['label'] }}</span>
</span>
