<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Kelurahan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div style="width: 100%; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: #10302D; background: #F4F7F6;">
        <!-- Hero & Navbar -->
        <header class="kd-hero">
            @include('partials.svg-hero')

            <nav class="kd-hero-nav" aria-label="Navigasi beranda">
                <a href="{{ url('/') }}" style="display: flex; align-items: center; gap: 12px; color: #0B4F4A;">
                    <span style="width: 44px; height: 44px; border-radius: 14px; background: #0B4F4A; color: #F2A93B; display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 21V8l8-5 8 5v13M9 21v-6h6v6M4 21h16"></path>
                        </svg>
                    </span>
                    <span style="display: flex; flex-direction: column; line-height: 1.2;">
                        <b style="font-size: 18px; font-weight: 800;">Kelurahan Digital</b>
                        <span style="font-size: 12px; font-weight: 600; color: #35524F;">Portal Petugas</span>
                    </span>
                </a>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                    <a href="#layanan" style="padding: 10px 16px; color: #0B4F4A; font-weight: 600; font-size: 15px; border-radius: 999px;">Layanan</a>
                    <a href="#alur" style="padding: 10px 16px; color: #0B4F4A; font-weight: 600; font-size: 15px; border-radius: 999px;">Alur</a>
                    <a href="{{ route('admin.login') }}" style="padding: 12px 24px; background: #0B4F4A; color: #ffffff; font-weight: 700; font-size: 15px; border-radius: 999px;">Masuk</a>
                </div>
            </nav>

            <div class="kd-hero-content">
                <div style="max-width: 560px; display: flex; flex-direction: column; gap: 24px; align-items: flex-start;">
                    <span style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px; background: #ffffff; color: #0B4F4A; font-weight: 700; font-size: 12px; letter-spacing: 0.08em;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #F2A93B;"></span>PORTAL PETUGAS KELURAHAN
                    </span>
                    <h1 class="kd-hero-title">
                        Layanan surat kelurahan, <span class="kd-hero-highlight">tanpa antre.</span>
                    </h1>
                    <p style="margin: 0; font-size: 18px; line-height: 1.6; color: #2F4F4B; max-width: 480px;">
                        Periksa pengajuan warga, cek dokumennya, lalu putuskan statusnya dalam satu tempat. Warga mengajukan dari aplikasi di HP.
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                        <a href="{{ route('admin.login') }}" class="kd-pill-btn" style="background: #0B4F4A; color: #ffffff;">
                            <span>Masuk</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                        <a href="#layanan" class="kd-pill-btn" style="background: #ffffff; color: #0B4F4A;">Lihat layanan</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Katalog Layanan -->
        <section id="layanan" style="max-width: 1200px; margin: 0 auto; padding: 96px 24px 88px;">
            <div style="max-width: 620px; display: flex; flex-direction: column; gap: 14px;">
                <span style="font-size: 12px; font-weight: 800; letter-spacing: 0.12em; color: #B26B00;">KATALOG LAYANAN</span>
                <h2 style="margin: 0; font-size: clamp(28px, 3.4vw, 42px); font-weight: 800; letter-spacing: -0.02em; line-height: 1.1; color: #0B4F4A;">
                    Surat yang bisa diajukan warga
                </h2>
                <p style="margin: 0; font-size: 17px; line-height: 1.6; color: #35524F;">
                    {{ $jenisSuratList->count() > 0 ? $jenisSuratList->count() . ' jenis surat tersedia' : 'Jenis surat yang tersedia' }} di aplikasi warga. Setiap pengajuan disertai dokumen persyaratan yang Anda periksa di sini.
                </p>
            </div>

            @php
                $cardThemes = [
                    ['tint' => '#D9F2E3', 'ink' => '#0B5A2E', 'icon' => 'M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10'],
                    ['tint' => '#FFF1D6', 'ink' => '#7A4B00', 'icon' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z'],
                    ['tint' => '#DCEBFF', 'ink' => '#0F3E8A', 'icon' => 'M3 5h18v14H3zM14 10h4M14 14h3M8 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM5 17c0-1.7 1.5-3 3-3s3 1.3 3 3'],
                ];
            @endphp

            <div style="display: flex; flex-wrap: wrap; gap: 24px; margin-top: 48px;">
                @forelse ($jenisSuratList as $index => $surat)
                    @php
                        $namaLower = mb_strtolower($surat->nama_surat);
                        if (str_contains($namaLower, 'domisili')) {
                            $theme = $cardThemes[0];
                        } elseif (str_contains($namaLower, 'tidak mampu') || str_contains($namaLower, 'sktm')) {
                            $theme = $cardThemes[1];
                        } elseif (str_contains($namaLower, 'ktp')) {
                            $theme = $cardThemes[2];
                        } else {
                            $theme = $cardThemes[$index % count($cardThemes)];
                        }

                        $barisSyarat = array_values(array_filter(
                            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $surat->persyaratan)),
                            fn ($line) => $line !== ''
                        ));
                    @endphp

                    <article style="flex: 1 1 300px; background: #ffffff; border-radius: 24px; padding: 28px; border: 1px solid #DCE8E4; display: flex; flex-direction: column; gap: 16px;">
                        <span style="width: 56px; height: 56px; border-radius: 18px; display: flex; align-items: center; justify-content: center; background: {{ $theme['tint'] }}; color: {{ $theme['ink'] }};">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $theme['icon'] }}"></path>
                            </svg>
                        </span>
                        <h3 style="margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.01em; color: #0B4F4A;">{{ $surat->nama_surat }}</h3>
                        <p style="margin: 0; font-size: 15px; line-height: 1.6; color: #35524F;">
                            {{ $surat->deskripsi ?: 'Layanan pengajuan surat administrasi kelurahan bagi warga.' }}
                        </p>
                        <div style="height: 1px; background: #E3ECE9;"></div>
                        <div style="font-size: 12px; font-weight: 800; letter-spacing: 0.1em; color: #5C7773;">PERSYARATAN</div>
                        <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px;">
                            @foreach ($barisSyarat as $syarat)
                                <li style="display: flex; align-items: flex-start; gap: 10px; font-size: 15px; line-height: 1.45; color: #10302D;">
                                    <span style="flex: none; width: 22px; height: 22px; border-radius: 50%; background: {{ $theme['tint'] }}; color: {{ $theme['ink'] }}; display: flex; align-items: center; justify-content: center;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12.5l4.5 4.5L19 7"></path>
                                        </svg>
                                    </span>
                                    <span>{{ $syarat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @empty
                    <div class="kd-card" style="width: 100%;">
                        <div class="kd-empty">
                            <div class="kd-empty-icon">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"></path>
                                </svg>
                            </div>
                            <p>Belum ada layanan surat aktif saat ini.</p>
                            <span>Petugas kelurahan dapat menambahkan dan mengaktifkan layanan surat melalui portal petugas.</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Alur Pengajuan -->
        <section id="alur" style="background: #0B4F4A; color: #ffffff;">
            <div style="max-width: 1200px; margin: 0 auto; padding: 88px 24px; display: flex; flex-direction: column; gap: 48px;">
                <div style="max-width: 620px; display: flex; flex-direction: column; gap: 14px;">
                    <span style="font-size: 12px; font-weight: 800; letter-spacing: 0.12em; color: #F2A93B;">ALUR PENGAJUAN</span>
                    <h2 style="margin: 0; font-size: clamp(28px, 3.4vw, 42px); font-weight: 800; letter-spacing: -0.02em; line-height: 1.1;">
                        Dari HP warga sampai keputusan petugas
                    </h2>
                </div>

                @php
                    $alurLangkah = [
                        ['no' => '1', 'judul' => 'Warga mengajukan', 'isi' => 'Memilih jenis surat dan mengunggah dokumen persyaratan dari aplikasi.'],
                        ['no' => '2', 'judul' => 'Petugas memeriksa', 'isi' => 'Membuka pengajuan, lalu memeriksa dokumen yang diunggah warga.'],
                        ['no' => '3', 'judul' => 'Keputusan dicatat', 'isi' => 'Memilih Diproses, Disetujui, atau Ditolak. Penolakan wajib disertai catatan.'],
                        ['no' => '4', 'judul' => 'Warga melihat hasil', 'isi' => 'Status dan catatan petugas langsung tampil di aplikasi warga.'],
                    ];
                @endphp

                <div style="display: flex; flex-wrap: wrap; gap: 32px;">
                    @foreach ($alurLangkah as $langkah)
                        <div style="flex: 1 1 220px; display: flex; flex-direction: column; gap: 14px; padding-top: 22px; border-top: 2px dashed rgba(255,255,255,0.35);">
                            <span style="width: 44px; height: 44px; border-radius: 50%; background: #F2A93B; color: #0B2F2C; font-weight: 800; font-size: 17px; display: flex; align-items: center; justify-content: center;">
                                {{ $langkah['no'] }}
                            </span>
                            <h3 style="margin: 0; font-size: 19px; font-weight: 800;">{{ $langkah['judul'] }}</h3>
                            <p style="margin: 0; font-size: 15px; line-height: 1.6; color: rgba(255,255,255,0.82);">{{ $langkah['isi'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div style="display: flex; flex-direction: column; gap: 14px; padding: 24px; border-radius: 20px; background: rgba(255,255,255,0.08);">
                    <div style="font-size: 13px; font-weight: 700; color: rgba(255,255,255,0.82);">Status yang dilihat warga di aplikasinya</div>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                        @include('partials.status-badge', ['status' => 'Menunggu'])
                        @include('partials.status-badge', ['status' => 'Diproses'])
                        @include('partials.status-badge', ['status' => 'Disetujui'])
                        @include('partials.status-badge', ['status' => 'Ditolak'])
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer style="background: #072E2B; color: rgba(255,255,255,0.82);">
            <div style="max-width: 1200px; margin: 0 auto; padding: 48px 24px; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 32px;">
                <div style="display: flex; flex-direction: column; gap: 10px; max-width: 420px;">
                    <b style="font-size: 18px; font-weight: 800; color: #ffffff;">Kelurahan Digital</b>
                    <span style="font-size: 14px; line-height: 1.6;">Proyek UAS Manajemen Proyek Perangkat Lunak.</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 14px; line-height: 1.6;">
                    <span>Alamat: [ALAMAT KELURAHAN]</span>
                    <span>Jam layanan: [JAM LAYANAN]</span>
                    <span>Kontak: [NOMOR KONTAK]</span>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
