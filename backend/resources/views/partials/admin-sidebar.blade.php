@php
    $namaPetugas = Auth::user()?->nama ?? 'Petugas';
    $inisialPetugas = mb_strtoupper(mb_substr($namaPetugas, 0, 1));
    $isDashboard = request()->routeIs('admin.dashboard');
    $isPengajuan = request()->routeIs('admin.pengajuan.*');
    $isJenisSurat = request()->routeIs('admin.jenis-surat.*');
@endphp

<aside class="sb">
    <a href="{{ route('admin.dashboard') }}" class="kd-brand">
        <span class="kd-brand-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 21V8l8-5 8 5v13M9 21v-6h6v6M4 21h16"></path>
            </svg>
        </span>
        <span class="kd-brand-text">
            <b>Kelurahan Digital</b>
            <span>Portal Petugas</span>
        </span>
    </a>

    <nav class="kd-nav" aria-label="Menu utama">
        <span class="kd-nav-section">MENU</span>

        <a href="{{ route('admin.dashboard') }}"
           class="kd-nav-link {{ $isDashboard ? 'is-active' : '' }}"
           @if ($isDashboard) aria-current="page" @endif>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 3h8v8H3zM13 3h8v5h-8zM13 11h8v10h-8zM3 14h8v7H3z"></path>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.pengajuan.index') }}"
           class="kd-nav-link {{ $isPengajuan ? 'is-active' : '' }}"
           @if ($isPengajuan) aria-current="page" @endif>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M9 13h6M9 17h6"></path>
            </svg>
            <span>Pengajuan</span>
            <span class="kd-nav-badge">{{ $menungguCount ?? 0 }}</span>
        </a>

        <a href="{{ route('admin.jenis-surat.index') }}"
           class="kd-nav-link {{ $isJenisSurat ? 'is-active' : '' }}"
           @if ($isJenisSurat) aria-current="page" @endif>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"></path>
            </svg>
            <span>Jenis Surat</span>
        </a>
    </nav>

    <div class="kd-sidebar-footer">
        <div class="kd-user-box">
            <span class="kd-user-avatar">{{ $inisialPetugas }}</span>
            <span class="kd-user-meta">
                <b>{{ $namaPetugas }}</b>
                <span>Akun petugas</span>
            </span>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="kd-logout-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"></path>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
