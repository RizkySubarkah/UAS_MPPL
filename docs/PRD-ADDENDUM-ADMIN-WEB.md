# PRD Addendum: Web Admin Interface

**Dokumen Induk:** `PRD.md` (Versi 2.0)  
**Catatan:** Ketentuan dalam addendum ini memiliki prioritas lebih tinggi jika terjadi konflik dengan dokumen induk.

---

## 1. Latar Belakang & Tujuan
Menyediakan antarmuka web khusus untuk Admin/Petugas Kelurahan guna memproses pengajuan surat dan memeriksa dokumen warga secara langsung melalui browser desktop menggunakan server-side rendering (Blade + Bootstrap 5 CDN) tanpa mengubah kontrak REST API yang sudah ada.

---

## 2. Ketentuan Umum & Keamanan
1. **Autentikasi & Guard:**
   - Menggunakan session guard `web` (bukan token Sanctum).
   - Dilengkapi proteksi CSRF di setiap formulir web (login, logout, pembaruan status).
   - Regenerasi session ID saat login berhasil (`$request->session()->regenerate()`) untuk mencegah session fixation.
   - Invalidasi session saat logout (`$request->session()->invalidate()`, `$request->session()->regenerateToken()`).
   - Rate limiting / throttle login: maksimal 5 percobaan gagal per menit.
2. **Otorisasi Role:**
   - Semua route di bawah `/admin/*` (kecuali `/admin/login`) wajib dilindungi autentikasi session dan verifikasi role `admin`.
   - Tamu / pengunjung yang belum login dialihkan ke `/admin/login`.
   - Pengguna dengan role `warga` ditolak masuk ke web admin dengan pesan kesalahan yang jelas dan sesi langsung dibatalkan/tanpa sesi login.
   - Pengguna warga yang terautentikasi lewat token API (Sanctum) tidak dapat mengakses route web admin.
3. **Penyajian Data:**
   - Semua output variabel pengguna di Blade wajib di-escape secara aman (menggunakan `{{ ... }}`, dilarang menggunakan `{!! !!}`).
   - Path internal filesystem tidak pernah dibocorkan ke URL atau HTML.
   - Format tanggal menggunakan format lokal Indonesia (contoh: `d F Y H:i` atau `12 November 2026 14:00`).

---

## 3. Spesifikasi Fitur

### Bagian W-1: Fondasi Web Admin
1. **Pusat Logika Status (Service/Action Pattern):**
   - Aturan transisi status pengajuan dan penyimpanan perubahan status + catatan dienkapsulasi ke dalam satu class service (misalnya `PengajuanStatusService`).
   - Service ini dipakai bersama oleh endpoint API lama (`PATCH /api/admin/pengajuan/{id}/status`) dan Controller Web yang baru (`PATCH /admin/pengajuan/{id}/status`).
   - Seluruh pengujian lama (CP-1 s/d CP-8) harus tetap lulus 100%.
2. **Autentikasi Web Admin:**
   - `GET /admin/login` : Menampilkan form login admin (Email, Password, Remember token opsional, CSRF).
   - `POST /admin/login` : Memproses autentikasi, throttle 5/menit, validasi role `admin`. Jika warga, login dibatalkan dan dikembalikan dengan pesan error.
   - `POST /admin/logout` : Logout sesi web admin, invalidasi sesi, redirect ke `/admin/login`.
   - `GET /` : Menampilkan halaman beranda katalog layanan publik (memuat jenis surat aktif dari database dan tautan masuk ke `/admin/login`); template `welcome.blade.php` bawaan dihapus.
3. **Layout & Tampilan Blade:**
   - Diperbarui pada **W-4** menggunakan stylesheet khusus [`public/css/admin.css`](../backend/public/css/admin.css) dan font `Plus Jakarta Sans` sesuai [`docs/DESIGN.md`](DESIGN.md) (menggantikan tampilan Bootstrap standar).
   - Navigasi menggunakan sidebar kiri (Dashboard `/admin`, Pengajuan `/admin/pengajuan`, Jenis Surat `/admin/jenis-surat`, nama petugas, dan tombol Keluar POST) yang menumpuk di atas pada layar sempit.
   - Tampilan flash notification untuk pesan sukses (`session('success')`) dan error (`session('error')`).
   - Seluruh teks dan label antarmuka menggunakan Bahasa Indonesia.
4. **Dashboard Admin:**
   - `GET /admin` : Menampilkan ringkasan statistik jumlah pengajuan per status (`Menunggu`, `Diproses`, `Disetujui`, `Ditolak`) dan total pengajuan, menggunakan logika penghitungan yang konsisten dengan API `GET /api/admin/ringkasan`.

### Bagian W-2: Pengajuan Surat & Dokumen Privat Web Admin
1. **Daftar Pengajuan (`GET /admin/pengajuan`):**
   - Menampilkan seluruh pengajuan diurutkan dari yang terbaru (`latest`).
   - Kolom tabel: Nama Pemohon, Jenis Surat, Tanggal Pengajuan (terformat Indonesia), Status (lencana/badge dengan warna dan teks yang jelas), Aksi (tautan ke detail pengajuan).
   - Filter status opsional (`?status=Menunggu|Diproses|Disetujui|Ditolak`).
   - Paginasi 10 item per halaman (`paginate(10)`).
2. **Detail Pengajuan (`GET /admin/pengajuan/{id}`):**
   - Menampilkan data lengkap pemohon (nama, email), jenis surat, tanggal pengajuan, status saat ini, catatan admin.
   - Daftar dokumen pendukung yang diunggah warga, dengan tautan aman untuk membuka file (`GET /admin/dokumen/{id}`).
   - Form pembaruan status:
     - Dropdown status hanya menampilkan opsi transisi yang diizinkan dari status saat ini.
     - Field catatan wajib diisi jika memilih status `Ditolak`.
     - Konfirmasi dialog JavaScript sederhana sebelum menyimpan jika memilih status final (`Disetujui` atau `Ditolak`).
     - Jika status pengajuan saat ini sudah berstatus final (`Disetujui` atau `Ditolak`), form pembaruan status disembunyikan.
     - Validasi error ditampilkan dekat dengan kolom input terkait, dengan nilai input lama tetap terjaga (`old()`).
3. **Update Status Pengajuan (`PATCH /admin/pengajuan/{id}/status`):**
   - Memanggil class service terpusat (`PengajuanStatusService`).
   - Redirect kembali ke halaman detail pengajuan dengan flash notification sukses atau error.
4. **Buka Dokumen Privat Web Admin (`GET /admin/dokumen/{id}`):**
   - Streaming/download file dokumen dari storage privat (`storage/app/private`).
   - Otorisasi ketat: hanya admin terautentikasi sesi web yang dapat mengakses. Tamu dialihkan ke login, Warga ditolak (403).
   - Jika record dokumen ada tetapi file fisik hilang di disk, kembalikan respons 404 (bukan crash 500).
   - Path internal filesystem tidak pernah dibocorkan.

---

## 4. Matriks Skenario Pengujian Addendum

| No | Skenario | Deskripsi | Hasil yang Diharapkan |
|---|---|---|---|
| **23** | Login Web Admin Berhasil | Admin login via `POST /admin/login` dengan kredensial valid | Sesi terbuat, redirect ke `/admin` dashboard |
| **24** | Login Web Admin Gagal | Login dengan password salah atau melebihi throttle 5x | Gagal login, kembali ke form login dengan pesan error |
| **25** | Login Web Admin Ditolak untuk Warga | Warga mencoba login di web admin | Ditolak dengan pesan jelas, tanpa sesi tersimpan |
| **26** | Logout Web Admin | Admin melakukan `POST /admin/logout` | Sesi diinvalidasi, token diregenerasi, redirect ke `/admin/login` |
| **27** | Daftar Pengajuan Web Admin | Admin membuka `GET /admin/pengajuan` | Menampilkan tabel pengajuan terbaru, format tanggal ID, badge status, filter status, paginasi 10 |
| **28** | Detail Pengajuan Web Admin | Admin membuka `GET /admin/pengajuan/{id}` | Menampilkan detail pemohon, jenis surat, status, catatan, dan daftar dokumen |
| **29** | Update Status Web Admin | Admin mengubah status via `PATCH /admin/pengajuan/{id}/status` | Menggunakan service terpusat, validasi transisi & catatan penolakan, form tersembunyi jika final |
| **30** | Akses Dokumen Privat Web Admin | Admin membuka `GET /admin/dokumen/{id}` | Mengembalikan file streaming untuk Admin, 404 jika file hilang, 403 untuk Warga |
| **31** | *(Reserved)* | Pengelolaan Jenis Surat Web Admin | - |
| **32** | Proteksi Route Web Admin | Pengunjung tamu mengakses `/admin/*` | Dialihkan ke `/admin/login` |
