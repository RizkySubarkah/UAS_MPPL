# Progress Log - Sistem Pelayanan Administrasi Digital Kelurahan

**Dokumen Acuan:** `PRD.md` (Versi 2.0) & `docs/PRD-ADDENDUM-ADMIN-WEB.md`  
**Terakhir Diperbarui:** 9 Desember 2026  
**Status Keseluruhan:** W-4 Selesai — Desain Web Admin & Beranda Publik diterapkan (`102` test backend dengan `502` assertions lulus, uji asap `php artisan serve` lulus)

---

## Ringkasan Checkpoint

| Checkpoint | Deskripsi | Status | Tanggal Selesai | Catatan |
|---|---|:---:|:---:|---|
| **CP-1** | Pemeriksaan lingkungan (read-only) & repository | **SELESAI** | 2026-10-23 | Lingkungan siap, tanpa modifikasi/coding/DB |
| **CP-2** | Setup backend (Laravel di `backend/`, `.env`, Sanctum) | **SELESAI** | 2026-10-23 | Laravel 13, Sanctum, DB kosong dibuat, server & koneksi DB 200 OK |
| **CP-3** | Migration, Model, Relasi, Seeder (Admin & Dummy) | **SELESAI** | 2026-10-23 | 4 tabel bisnis + Sanctum, 4 Model Eloquent, Seeder akun demo & jenis surat |
| **CP-4** | Auth API (Register, Login, Logout, Role Middleware) | **SELESAI** | 2026-10-23 | Skenario 1, 2, 3, 19, 21 + enforce warga lulus (11 test, 43 assertion) |
| **CP-5** | Modul Jenis Surat (Publik & Admin) | **SELESAI** | 2026-10-23 | Skenario 4 & 14, CRUD Admin tanpa delete, uji asap server asli (22 test, 83 assertion) |
| **CP-6** | Modul Pengajuan, Status & Otorisasi Pemilik | **SELESAI** | 2026-10-23 | Skenario 5, 8-13, 15, 20 + Ringkasan Admin, uji asap demo account (39 test, 128 assertion) |
| **CP-7** | Modul Upload & Download Dokumen Privat | **SELESAI** | 2026-11-03 | Skenario 6, 7, 22 + storage privat, kuota 5, tanpa storage:link (54 test, 181 assertion) |
| **CP-8** | Backend Feature Test lengkap & Dokumentasi API | **SELESAI** | 2026-11-03 | Dokumentasi lengkap `docs/API.md`, `README.md`, 54 test lulus |
| **CP-9** | Setup Flutter di `mobile/`, Auth, Token Storage, Base URL | **SELESAI** | 2026-11-03 | Flutter project, Provider, HTTP, Auth flow, 401 redirect, widget test lulus |
| **W-1** | Fondasi Web Admin (Service Status, Login Session, Layout Blade, Dashboard) | **SELESAI** | 2026-11-12 | Skenario 23-26, 32 lulus, service terpusat, 62 test lulus |
| **W-2** | Pengelolaan Pengajuan & Dokumen Web Admin (Daftar, Detail, Status, Dokumen) | **SELESAI** | 2026-11-12 | Skenario 27-30 lulus, isolasi disk privat, 73 test lulus |
| **CP-10** | Layar & Fitur Warga (Katalog, Form, Riwayat, Detail, Upload Dokumen) | **SELESAI** | 2026-11-18 | 4 Langkah selesai, 18 widget/unit test lulus, integrasi API & isolasi data tervalidasi |
| **W-3** | Pengelolaan Jenis Surat Web Admin (CRUD tanpa delete, filter, toggle status) | **SELESAI** | 2026-12-04 | 5 Langkah selesai, 24 test W-3 (105 assertions), regresi 97 test backend & 18 test Flutter lulus |
| **W-4** | Penerapan Desain Web Admin & Beranda Katalog Publik (`DESIGN.md`) | **SELESAI** | 2026-12-09 | CSS `admin.css`, Plus Jakarta Sans, sidebar kiri, `/` katalog publik, 102 test backend lulus |
| **CP-11** | Layar Admin (Mobile) | Dialihkan | - | Dialihkan ke Web Admin (W-1, W-2, W-3, & W-4) sesuai arsitektur disetujui |
| **CP-12** | Integrasi End-to-End & Uji Skenario 1-32 | Menunggu | - | - |
| **CP-13** | Dokumentasi UAS Final (README, Diagram, Bukti Uji) | Menunggu | - | - |

---

## Laporan Pelaksanaan Bagian W-4: Penerapan Desain Web Admin & Beranda Publik

### 1. Perubahan yang Dilakukan
- **Stylesheet & Font:** Menambahkan [`backend/public/css/admin.css`](../backend/public/css/admin.css) (token warna `#0B4F4A`, `#F2A93B`, radius, badge, form, responsif) dan Google Fonts `Plus Jakarta Sans` tanpa paket Composer/npm tambahan.
- **Beranda Katalog Publik (`GET /`):** Menambahkan [`HomeController.php`](../backend/app/Http/Controllers/HomeController.php) dan [`home.blade.php`](../backend/resources/views/home.blade.php) mengikuti `Main.dc.html` (memuat jenis surat **aktif** dari database dengan persyaratan per baris serta placeholder alamat/jam/kontak), dan memperbarui [`docs/PRD-ADDENDUM-ADMIN-WEB.md`](PRD-ADDENDUM-ADMIN-WEB.md).
- **Layout Sidebar & Partials:** Memperbarui [`layouts/admin.blade.php`](../backend/resources/views/layouts/admin.blade.php) memakai sidebar kiri (`partials/admin-sidebar.blade.php` dengan badge jumlah `Menunggu` via View Composer di [`AppServiceProvider.php`](../backend/app/Providers/AppServiceProvider.php)), `partials/status-badge.blade.php`, `partials/flash-alerts.blade.php`, `partials/pagination.blade.php`, `partials/svg-hero.blade.php`, dan `partials/svg-balai-login.blade.php`.
- **Halaman Admin:** Memperbarui [`login.blade.php`](../backend/resources/views/admin/auth/login.blade.php) (split layout `Login.dc.html`, judul "Masuk", toggle password, tanpa frasa panel admin), [`dashboard.blade.php`](../backend/resources/views/admin/dashboard.blade.php) (angka nyata, bar proporsi aman saat total 0, tabel 5 pengajuan terbaru), [`admin/pengajuan/index.blade.php`](../backend/resources/views/admin/pengajuan/index.blade.php) (chip filter status & paginasi), [`admin/pengajuan/show.blade.php`](../backend/resources/views/admin/pengajuan/show.blade.php) (kartu pemohon, dokumen, tile radio keputusan asli, catatan wajib `Ditolak`, tombol simpan nonaktif sampai dipilih, konfirmasi final, kotak ringkasan saat final), serta view [`admin/jenis_surat/`](../backend/resources/views/admin/jenis_surat/).

### 2. Hasil Pengujian & Uji Asap
- **`php artisan test` (`kelurahan_digital_test`):** `102 passed (502 assertions)` (`12.76s`).
- **Uji Asap `php artisan serve`:** `GET /` → `200`, `GET /admin/login` → `200`, `GET /admin` (tamu) → `302` (dialihkan ke `/admin/login`), `GET /css/admin.css` → `200`.
- **Database Utama (`kelurahan_digital`):** `users: 4`, `jenis_surat: 3`, `pengajuan: 4`, `dokumen: 6` (utuh tanpa perubahan).

---

## Laporan Pelaksanaan Bagian W-3: Pengelolaan Jenis Surat Web Admin

### 1. Tujuan & Ruang Lingkup
Menyediakan antarmuka web khusus Admin/Petugas Kelurahan untuk mengelola katalog jenis layanan surat beserta persyaratan dokumennya secara penuh melalui Web Admin Laravel (Blade + Bootstrap 5), diselesaikan dalam 5 langkah bertahap:
1. **Langkah 1 (Controller, Routing & Navigasi):**
   - Membangun [`AdminJenisSuratController`](../backend/app/Http/Controllers/Admin/AdminJenisSuratController.php) dengan method `index()`, `create()`, `store()`, `edit()`, `update()`, dan `toggleAktif()` menggunakan model `JenisSurat` serta relasi `withCount('pengajuan')`.
   - Mendaftarkan 6 route terproteksi (`admin.jenis-surat.*`) pada [`routes/web.php`](../backend/routes/web.php) di bawah middleware `['auth:web', 'role:admin']`.
   - Menghubungkan menu navbar **Jenis Surat** pada [`layouts/admin.blade.php`](../backend/resources/views/layouts/admin.blade.php) dari placeholder `#` ke `route('admin.jenis-surat.index')`.
2. **Langkah 2 (Halaman Index Jenis Surat):**
   - Membuat tampilan [`admin/jenis_surat/index.blade.php`](../backend/resources/views/admin/jenis_surat/index.blade.php) lengkap dengan kartu ringkasan statistik (Total, Aktif, Nonaktif), filter status (`?status=aktif|nonaktif`), tabel layanan dengan lencana status dan jumlah berkas pengajuan terkait, paginasi, *empty state*, serta form `PATCH` inline dengan proteksi CSRF dan konfirmasi JavaScript untuk aksi aktifkan/nonaktifkan.
3. **Langkah 3 (Form Tambah & Ubah Jenis Surat):**
   - Membuat tampilan [`admin/jenis_surat/create.blade.php`](../backend/resources/views/admin/jenis_surat/create.blade.php) (`POST` ke `admin.jenis-surat.store`) dan [`admin/jenis_surat/edit.blade.php`](../backend/resources/views/admin/jenis_surat/edit.blade.php) (`PUT` ke `admin.jenis-surat.update`).
   - Dilengkapi proteksi `@csrf`, `old()` input fallback saat validasi gagal, pesan error per field, checkbox switch status aktif dengan fallback `hidden` value `0`, serta pemberitahuan jumlah permohonan aktif pada halaman edit.
4. **Langkah 4 (Automated Feature Testing W-3):**
   - Membuat test suite [`AdminWebJenisSuratTest.php`](../backend/tests/Feature/AdminWebJenisSuratTest.php) yang menguji 24 skenario: authorization (Admin vs Warga 403 vs Tamu redirect), daftar & filter status, penghitungan relasi pengajuan, empty state, validasi create & update (`nama_surat` wajib maks 150, `persyaratan` wajib, `deskripsi` opsional), toggle status aktif/nonaktif, ketiadaan route DELETE permanen (HTTP 405), dan keutuhan data pengajuan historis.
5. **Langkah 5 (Regression Test & Pembaruan Dokumentasi):**
   - Menjalankan regression test backend menyeluruh (`php artisan test`), regression test Flutter (`flutter test`), dan analisis statis (`flutter analyze`), serta memperbarui `docs/PROGRESS.md`.

### 2. Aturan Bisnis & Keamanan yang Diterapkan
- **CRUD Tanpa Delete Permanen:** Route HTTP `DELETE` untuk jenis surat sengaja tidak disediakan (menghasilkan `405 Method Not Allowed`). Penghentian layanan dilakukan melalui fitur toggle nonaktif agar relasi foreign key (`onDelete('restrict')`) dan data pengajuan historis warga tetap utuh.
- **Filter Status Aktif/Nonaktif:** Petugas dapat memfilter daftar layanan berdasarkan status `Aktif` atau `Nonaktif` beserta tombol reset.
- **Validasi Terpusat:** Menggunakan `StoreJenisSuratRequest` dan `UpdateJenisSuratRequest` yang sudah teruji (`nama_surat` wajib maks 150 karakter, `persyaratan` wajib, `deskripsi` opsional, `aktif` boolean).
- **Authorization & Escaping:** Seluruh rute berada di bawah session guard `auth:web` dan middleware `role:admin`, seluruh form menggunakan `@csrf`, dan output HTML Blade memakai escaping standar `{{ ... }}`.

### 3. File Dibuat & Dimodifikasi pada W-3
- **Controller & Routing:**
  - [`backend/app/Http/Controllers/Admin/AdminJenisSuratController.php`](../backend/app/Http/Controllers/Admin/AdminJenisSuratController.php) *(baru)*
  - [`backend/routes/web.php`](../backend/routes/web.php) *(diubah: tambah 6 route `admin.jenis-surat.*`)*
- **Views (Blade + Bootstrap 5 CDN):**
  - [`backend/resources/views/layouts/admin.blade.php`](../backend/resources/views/layouts/admin.blade.php) *(diubah: tautan navbar Jenis Surat)*
  - [`backend/resources/views/admin/jenis_surat/index.blade.php`](../backend/resources/views/admin/jenis_surat/index.blade.php) *(baru)*
  - [`backend/resources/views/admin/jenis_surat/create.blade.php`](../backend/resources/views/admin/jenis_surat/create.blade.php) *(baru)*
  - [`backend/resources/views/admin/jenis_surat/edit.blade.php`](../backend/resources/views/admin/jenis_surat/edit.blade.php) *(baru)*
- **Feature Test:**
  - [`backend/tests/Feature/AdminWebJenisSuratTest.php`](../backend/tests/Feature/AdminWebJenisSuratTest.php) *(baru: 24 test, 105 assertions)*

### 4. Hasil Pengujian Otomatis & Regresi

#### A. Feature Test W-3 Terisolasi (`AdminWebJenisSuratTest`)
```text
Tests:  24 passed (105 assertions)
```

#### B. Regression Test Backend Menyeluruh (`php artisan test`)
```text
Tests:  97 passed (395 assertions)
Duration: 46.74s
```
- Seluruh 73 test sebelumnya (API Auth, Jenis Surat, Pengajuan, Dokumen, serta Web Admin W-1 & W-2) dan 24 test W-3 lulus 100% tanpa regression pada database testing terisolasi `kelurahan_digital_test`.

#### C. Regression Test & Analisis Flutter (`mobile/`)
- **`flutter test`:** `18 passed` (`All tests passed!`) — seluruh test CP-9 dan CP-10 tetap lulus.
- **`flutter analyze`:** `No issues found! (ran in 53.6s)` — `0 issues`.

#### D. Integritas Basis Data Utama (`kelurahan_digital`)
- Pemeriksaan pasca-pengujian pada database utama `kelurahan_digital`:
  - `users`: **4 baris**
  - `jenis_surat`: **3 baris**
  - `pengajuan`: **4 baris**
  - `dokumen`: **6 baris**
  *(Terkonfirmasi 100% aman dan tidak tersentuh oleh eksekusi test).*

### 5. Status
**SELESAI (W-3)** pada 2026-12-04. Berhenti dan menunggu instruksi selanjutnya untuk tahap berikutnya (CP-12 E2E).

---

## Laporan Pelaksanaan Checkpoint 10 (CP-10): Layar & Fitur Warga (Mobile Flutter)

### 1. Tujuan & Ruang Lingkup
Mengimplementasikan antarmuka dan logika bisnis aplikasi mobile warga berbasis Flutter Android secara menyeluruh, terintegrasi dengan REST API Laravel, mencakup empat langkah kerja terstruktur:
1. **Langkah 1 (Fondasi Data, Jaringan, & State Management):**
   - Membuat model data: [`JenisSuratModel`](../mobile/lib/models/jenis_surat_model.dart), [`PengajuanModel`](../mobile/lib/models/pengajuan_model.dart), dan [`DokumenModel`](../mobile/lib/models/dokumen_model.dart).
   - Menambahkan method `postMultipart()` pada [`ApiService`](../mobile/lib/services/api_service.dart) berbasis `http.MultipartRequest` dengan injeksi otomatis Bearer token untuk pengunggahan berkas biner.
   - Membuat provider state management: [`JenisSuratProvider`](../mobile/lib/providers/jenis_surat_provider.dart) dan [`PengajuanProvider`](../mobile/lib/providers/pengajuan_provider.dart), serta mendaftarkannya pada [`main.dart`](../mobile/lib/main.dart).
2. **Langkah 2 (Katalog Layanan & Form Pengajuan Surat):**
   - Membangun layar katalog surat [`KatalogSuratScreen`](../mobile/lib/screens/katalog_surat_screen.dart) yang mengambil data dari `GET /api/jenis-surat`, hanya menampilkan surat aktif (`aktif == true`), menampilkan nama surat, deskripsi, persyaratan, serta tombol aksi "Ajukan Surat Ini".
   - Membangun layar formulir permohonan [`FormPengajuanScreen`](../mobile/lib/screens/form_pengajuan_screen.dart) dengan dropdown surat aktif, kartu rincian persyaratan surat terpilih, pengiriman `POST /api/pengajuan`, indikator loading, penanganan pesan error validasi (422), dan kartu ringkasan sukses (nomor pengajuan, tanggal, status `Menunggu`).
3. **Langkah 3 (Riwayat Permohonan & Filter Status):**
   - Membangun layar riwayat pengajuan [`RiwayatPengajuanScreen`](../mobile/lib/screens/riwayat_pengajuan_screen.dart) dari endpoint `GET /api/pengajuan`.
   - Menyediakan 5 filter chip status: `Semua`, `Menunggu`, `Diproses`, `Disetujui`, dan `Ditolak`.
   - Menampilkan nomor pengajuan, nama surat, tanggal lokal Indonesia (`D MMMM YYYY, HH:mm WIB`), lencana status berwarna, dan catatan petugas (terutama saat ditolak).
   - Menghubungkan navigasi dari [`WargaHomeScreen`](../mobile/lib/screens/warga_home_screen.dart) dan tombol pintas dari [`FormPengajuanScreen`](../mobile/lib/screens/form_pengajuan_screen.dart).
4. **Langkah 4 (Detail Pengajuan & Upload Dokumen Privat):**
   - Membangun layar detail [`DetailPengajuanScreen`](../mobile/lib/screens/detail_pengajuan_screen.dart) dari endpoint `GET /api/pengajuan/{id}`.
   - Menampilkan kartu status, catatan petugas kelurahan, jenis surat & persyaratan resmi, serta daftar dokumen persyaratan yang sudah terunggah.
   - Mengimplementasikan modal upload berkas menggunakan `FilePicker`: input label nama dokumen, validasi format (PDF, JPG, JPEG, PNG), validasi ukuran (maksimal 2 MB), dan pengiriman via `postMultipart()` ke `POST /api/pengajuan/{id}/dokumen`.
   - Penegakan aturan bisnis: upload hanya diizinkan saat status `Menunggu` atau `Diproses` dan kuota `< 5`. Upload terkunci otomatis saat status `Disetujui` atau `Ditolak` atau jika kuota 5 dokumen telah terpenuhi.

### 2. File Dibuat & Dimodifikasi pada CP-10
- **Model Data:**
  - [`mobile/lib/models/jenis_surat_model.dart`](../mobile/lib/models/jenis_surat_model.dart) (deserialisasi jenis surat aktif)
  - [`mobile/lib/models/dokumen_model.dart`](../mobile/lib/models/dokumen_model.dart) (metadata berkas dan URL unduh)
  - [`mobile/lib/models/pengajuan_model.dart`](../mobile/lib/models/pengajuan_model.dart) (eager loading relasi dan helper aturan bisnis)
- **Providers & Services:**
  - [`mobile/lib/providers/jenis_surat_provider.dart`](../mobile/lib/providers/jenis_surat_provider.dart) (state katalog jenis surat)
  - [`mobile/lib/providers/pengajuan_provider.dart`](../mobile/lib/providers/pengajuan_provider.dart) (state riwayat, detail, submit, dan upload)
  - [`mobile/lib/services/api_service.dart`](../mobile/lib/services/api_service.dart) (penambahan method `postMultipart`)
  - [`mobile/lib/main.dart`](../mobile/lib/main.dart) (registrasi provider di MultiProvider)
- **Screens (Antarmuka Pengguna):**
  - [`mobile/lib/screens/katalog_surat_screen.dart`](../mobile/lib/screens/katalog_surat_screen.dart) (katalog layanan warga)
  - [`mobile/lib/screens/form_pengajuan_screen.dart`](../mobile/lib/screens/form_pengajuan_screen.dart) (formulir permohonan surat)
  - [`mobile/lib/screens/riwayat_pengajuan_screen.dart`](../mobile/lib/screens/riwayat_pengajuan_screen.dart) (riwayat permohonan & filter status)
  - [`mobile/lib/screens/detail_pengajuan_screen.dart`](../mobile/lib/screens/detail_pengajuan_screen.dart) (detail surat, daftar berkas, & modal upload)
  - [`mobile/lib/screens/warga_home_screen.dart`](../mobile/lib/screens/warga_home_screen.dart) (pembaruan menu navigasi beranda warga)
- **Pengujian (Tests):**
  - [`mobile/test/models_and_providers_test.dart`](../mobile/test/models_and_providers_test.dart) (unit test model & provider)
  - [`mobile/test/katalog_and_form_pengajuan_test.dart`](../mobile/test/katalog_and_form_pengajuan_test.dart) (widget test katalog & form)
  - [`mobile/test/riwayat_pengajuan_test.dart`](../mobile/test/riwayat_pengajuan_test.dart) (widget test riwayat & filter chip)
  - [`mobile/test/detail_pengajuan_test.dart`](../mobile/test/detail_pengajuan_test.dart) (widget test detail & aturan upload)

### 3. Hasil Pengujian Otomatis

#### A. Analisis Statis Flutter (`flutter analyze`)
```text
Analyzing mobile...
No issues found! (ran in 3.8s)
```
- **Hasil:** `0 issues found` (bebas dari error, warning, dan deprecated API).

#### B. Pengujian Unit & Widget Flutter (`flutter test`)
```text
00:00 +0: C:/.../detail_pengajuan_test.dart: DetailPengajuanScreen menampilkan informasi permohonan, jenis surat, dan dokumen terlampir
00:01 +1: C:/.../katalog_and_form_pengajuan_test.dart: WargaHomeScreen menampilkan menu Katalog Surat dan Buat Pengajuan
00:01 +2: C:/.../katalog_and_form_pengajuan_test.dart: KatalogSuratScreen menampilkan judul dan komponen layar
00:02 +3: C:/.../katalog_and_form_pengajuan_test.dart: FormPengajuanScreen menampilkan persyaratan saat jenis surat dipilih
00:02 +4: C:/.../login_screen_test.dart: Form Login menampilkan elemen UI utama dan tanda wajib *
00:03 +5: C:/.../login_screen_test.dart: Validasi form Login muncul ketika tombol Masuk ditekan dengan input kosong
00:04 +6: C:/.../models_and_providers_test.dart: JenisSuratModel Unit Tests Berhasil deserialisasi dari format JSON API backend
00:04 +7: C:/.../models_and_providers_test.dart: JenisSuratModel Unit Tests Menangani nilai deskripsi nullable dan aktif boolean dengan benar
00:04 +8: C:/.../models_and_providers_test.dart: DokumenModel Unit Tests Berhasil deserialisasi dari format JSON API backend
00:04 +9: C:/.../models_and_providers_test.dart: PengajuanModel Unit Tests Berhasil deserialisasi lengkap dengan relasi jenis_surat dan dokumen
00:04 +10: C:/.../models_and_providers_test.dart: PengajuanModel Unit Tests Helper canUploadDokumen mematuhi aturan bisnis kuota dan status final
00:04 +11: C:/.../models_and_providers_test.dart: Provider State Management Tests JenisSuratProvider inisialisasi dan manipulasi state lokal
00:04 +12: C:/.../models_and_providers_test.dart: Provider State Management Tests PengajuanProvider inisialisasi, filter status, dan pembersihan state
00:05 +13: C:/.../riwayat_pengajuan_test.dart: WargaHomeScreen menampilkan menu Riwayat Pengajuan Surat
00:06 +14: C:/.../riwayat_pengajuan_test.dart: RiwayatPengajuanScreen menampilkan judul dan seluruh filter chip status
00:06 +15: C:/.../riwayat_pengajuan_test.dart: RiwayatPengajuanScreen menampilkan kartu pengajuan dan tombol Lihat Detail
00:07 +16: C:/.../detail_pengajuan_test.dart: Aturan Bisnis: Pengajuan final (Disetujui/Ditolak) tidak menampilkan tombol unggah dokumen
00:07 +17: C:/.../detail_pengajuan_test.dart: Aturan Bisnis: Batas maksimal 5 dokumen mencegah upload dokumen ke-6
00:08 +18: All tests passed!
```
- **Total Pengujian Mobile:** 18 pengujian (100% lulus, 0 gagal) pada 5 berkas test suite.

#### C. Backend Test Suite (`php artisan test`)
```text
OK (73 tests, 290 assertions)
```
- **Total Pengujian Backend:** 73 tests (100% lulus, 0 gagal), 290 assertions.

### 4. Hasil Pengujian Integrasi API Nyata & Keamanan
1. **Detail Pengajuan (`GET /api/pengajuan/{id}`):** HTTP 200 OK, memuat seluruh relasi `jenis_surat` dan `dokumen`.
2. **Validasi Format Berkas:** Berkas berekstensi `.txt` ditolak HTTP 422 (`"Format file dokumen hanya boleh berupa PDF, JPG, JPEG, atau PNG."`).
3. **Validasi Ukuran Berkas:** Berkas berukuran 2.3 MB (>2 MB) ditolak HTTP 422 (`"Ukuran file dokumen maksimal 2 MB."`).
4. **Unggah Berkas Valid 1 s/d 5:** Tersimpan di storage privat `storage/app/private/dokumen/{id}/` dengan nama acak aman (**HTTP 201 Created**).
5. **Batas Maksimal Kuota (Unggah ke-6):** Ditolak HTTP 422 (`"Maksimal 5 dokumen per pengajuan. Kuota dokumen telah terpenuhi."`).
6. **Kunci Status Final:**
   - Pengajuan berstatus `Ditolak`: unggah berkas ditolak HTTP 422 (`"Dokumen hanya dapat diunggah saat status pengajuan 'Menunggu' atau 'Diproses'."`).
   - Pengajuan berstatus `Disetujui`: unggah berkas ditolak HTTP 422 (`"Dokumen hanya dapat diunggah saat status pengajuan 'Menunggu' atau 'Diproses'."`).
7. **Isolasi Data Antar-Warga:**
   - Warga 2 mengakses detail pengajuan Warga 1: **HTTP 403 Forbidden** (`"Akses ditolak. Anda tidak memiliki izin untuk melihat pengajuan ini."`).
   - Warga 2 mengunggah berkas ke pengajuan Warga 1: **HTTP 403 Forbidden** (`"Akses ditolak. Anda tidak memiliki izin untuk mengunggah dokumen ke pengajuan ini."`).
   - Warga 2 mengunduh berkas privat milik Warga 1: **HTTP 403 Forbidden** (`"Akses ditolak. Anda tidak memiliki izin untuk mengunduh dokumen ini."`).
   - Tamu tanpa token mengakses berkas: **HTTP 401 Unauthorized** (`"Unauthenticated. Silakan login terlebih dahulu."`).

### 5. Status
**SELESAI (CP-10)** pada 2026-11-18. Berhenti dan menunggu peninjauan dari pengguna.

---

## Laporan Pelaksanaan Bagian W-1 & W-2: Antarmuka Web Admin (Fondasi & Pengajuan)

### 1. Tujuan & Ruang Lingkup
1. **Bagian W-1 (Fondasi Web Admin):**
   - Memusatkan aturan transisi status (`Menunggu` → `Diproses` → `Disetujui`/`Ditolak`), finalitas status, validasi wajib catatan saat `Ditolak`, serta penghitungan ringkasan ke satu class service terpusat: [`PengajuanStatusService`](backend/app/Services/PengajuanStatusService.php).
   - Memakai service tersebut bersama antara API (`PengajuanController`) dan Web Admin tanpa mengubah kontrak respons API.
   - Mengimplementasikan alur login dan logout Web Admin (`GET /admin/login`, `POST /admin/login`, `POST /admin/logout`) berbasis session guard `web`, CSRF token, rate limiting 5 percobaan/menit, regenerasi session ID saat login, invalidasi session saat logout, dan penolakan warga tanpa sesi.
   - Mengalihkan route root `GET /` ke `/admin/login` serta menghapus view welcome bawaan (`welcome.blade.php`).
   - Menyusun master layout Blade [`layouts/admin.blade.php`](backend/resources/views/layouts/admin.blade.php) berbasis Bootstrap 5 via CDN dengan navbar (Dashboard, Pengajuan, Jenis Surat, Nama Admin, Logout) dan flash alert notifikasi berbahasa Indonesia.
   - Membangun dashboard admin `GET /admin` berisi kartu ringkasan status permohonan dengan logika yang sama dengan API.
   - Mengamankan seluruh route `/admin/*` dengan `auth:web` dan `role:admin`; tamu dialihkan ke `/admin/login`.
2. **Bagian W-2 (Pengajuan & Dokumen Privat):**
   - Mengembangkan daftar pengajuan `GET /admin/pengajuan` dengan urutan terbaru (`latest`), kolom pemohon (nama & email), jenis surat, tanggal terformat lokal Indonesia, lencana status dengan warna DAN teks, filter status (`?status=`), dan paginasi 10 item per halaman.
   - Mengembangkan detail pengajuan `GET /admin/pengajuan/{id}` menampilkan data pemohon, jenis surat, status, catatan, dan daftar berkas persyaratan dengan tautan buka file.
   - Mengembangkan pembaruan status `PATCH /admin/pengajuan/{id}/status` menggunakan service W-1: opsi dropdown hanya status yang sah dari status saat ini, catatan wajib untuk `Ditolak`, konfirmasi JavaScript sebelum menyimpan status final, form disembunyikan jika status sudah final, dan error validasi ditampilkan dekat kolom dengan old input tetap terjaga.
   - Mengembangkan pembukaan dokumen privat `GET /admin/dokumen/{id}` dari disk privat `local` (`storage/app/private`) khusus admin terautentikasi session web: tamu dialihkan ke login, Warga ditolak HTTP 403, file fisik hilang mengembalikan HTTP 404, dan path internal filesystem tidak pernah bocor.
   - Memastikan seluruh output menggunakan escaping Blade (`{{ ... }}`) tanpa `{!! !!}` untuk data pengguna.

### 2. File Dibuat & Dimodifikasi
- **Service:**
  - [`PengajuanStatusService.php`](backend/app/Services/PengajuanStatusService.php) (logika transisi status, finalitas, dan ringkasan terpusat)
- **Controllers & Middleware:**
  - [`AdminAuthController.php`](backend/app/Http/Controllers/Admin/AdminAuthController.php) (login, logout, throttle, session guard web)
  - [`AdminDashboardController.php`](backend/app/Http/Controllers/Admin/AdminDashboardController.php) (dashboard admin)
  - [`AdminPengajuanController.php`](backend/app/Http/Controllers/Admin/AdminPengajuanController.php) (daftar, detail, update status)
  - [`AdminDokumenController.php`](backend/app/Http/Controllers/Admin/AdminDokumenController.php) (streaming dokumen privat berotorisasi)
  - [`PengajuanController.php`](backend/app/Http/Controllers/PengajuanController.php) (refactor memakai service terpusat)
  - [`EnsureUserRole.php`](backend/app/Http/Middleware/EnsureUserRole.php) (dukungan abort 403 web & 403 json API)
  - [`bootstrap/app.php`](backend/bootstrap/app.php) (pengalihan tamu unauthenticated ke `/admin/login`)
  - [`routes/web.php`](backend/routes/web.php) (rute web admin terproteksi)
- **Views (Blade + Bootstrap 5 CDN):**
  - [`layouts/admin.blade.php`](backend/resources/views/layouts/admin.blade.php)
  - [`admin/auth/login.blade.php`](backend/resources/views/admin/auth/login.blade.php)
  - [`admin/dashboard.blade.php`](backend/resources/views/admin/dashboard.blade.php)
  - [`admin/pengajuan/index.blade.php`](backend/resources/views/admin/pengajuan/index.blade.php)
  - [`admin/pengajuan/show.blade.php`](backend/resources/views/admin/pengajuan/show.blade.php)
  - *Dihapus:* `backend/resources/views/welcome.blade.php`
- **Feature Tests:**
  - [`AdminWebAuthTest.php`](backend/tests/Feature/AdminWebAuthTest.php) (8 pengujian)
  - [`AdminWebPengajuanTest.php`](backend/tests/Feature/AdminWebPengajuanTest.php) (11 pengujian)
  - [`ExampleTest.php`](backend/tests/Feature/ExampleTest.php) (assert redirect root)

### 3. Hasil Pengujian Otomatis (`php artisan test`)
```text
OK (73 tests, 290 assertions)
```
- **Total Pengujian:** 73 tests (100% lulus, 0 gagal).
- **Total Asersi:** 290 assertions.
- **Skenario Addendum Terverifikasi:**
  - Skenario 23: Login Web Admin Berhasil (`POST /admin/login`) -> Sesi aktif, redirect dashboard.
  - Skenario 24: Login Web Admin Gagal (Password salah & Throttle 5x/menit) -> Kembali dengan error.
  - Skenario 25: Warga Login Web Admin Ditolak -> Ditolak dengan pesan jelas, tanpa sesi tersimpan.
  - Skenario 26: Logout Web Admin (`POST /admin/logout`) -> Sesi diinvalidasi, redirect ke login.
  - Skenario 27: Daftar Pengajuan Web Admin -> Urut terbaru, kolom pemohon, jenis surat, tanggal ID, lencana warna & teks, filter status, paginasi 10.
  - Skenario 28: Detail Pengajuan Web Admin -> Data pemohon, jenis surat, status, catatan, daftar dokumen terlampir.
  - Skenario 29: Update Status Web Admin -> Service terpusat, validasi transisi, catatan penolakan wajib, form disembunyikan bila status sudah final.
  - Skenario 30: Akses Dokumen Privat Web Admin -> Berkas streaming untuk admin, tamu dialihkan, warga 403, 404 jika file fisik hilang, path internal terlindungi.
  - Skenario 32: Proteksi Route Web Admin -> Tamu unauthenticated dialihkan ke `/admin/login`.
  - Keamanan Token: Pengguna role Warga yang login via Bearer token API tidak dapat membuka rute web admin.

### 4. Hasil Uji Asap Server (`php artisan serve`) & Integritas Basis Data Utama
- `GET /admin/login` -> **HTTP 200 OK**.
- `GET /admin` (tanpa sesi login) -> **HTTP 302** Redirect ke `http://127.0.0.1:8000/admin/login`.
- `GET /` -> **HTTP 302** Redirect ke `http://127.0.0.1:8000/admin/login`.
- **Integritas Basis Data Utama (`kelurahan_digital`):**
  - `pengajuan`: **0 baris**
  - `dokumen`: **0 baris**
  *(Database utama terkonfirmasi 100% bersih tanpa modifikasi data uji).*

---

## Catatan Keputusan Arsitektur & Konfigurasi

1. **Nama Database Utama vs Database Pengujian:**
   - **Database Utama:** `kelurahan_digital` (MySQL 8.0.30 via Laragon). Berisi data awal seeder lokal.
   - **Database Pengujian:** `kelurahan_digital_test` (terisolasi untuk PHPUnit).
2. **Karakteristik Modul Pengajuan Surat (PRD Bagian 4 & 7):**
   - **Pembuatan Pengajuan:** Hanya role `warga` yang dapat membuat pengajuan. Input dari warga hanya `id_jenis_surat` aktif. `id_user` diambil dari token, `tanggal_pengajuan` diisi otomatis `now()`, `status` awal adalah `Menunggu`, dan kolom `catatan` diabaikan jika dikirim oleh warga (hanya boleh diisi Admin).
   - **Otorisasi Akses:** Warga hanya dapat melihat daftar dan detail pengajuan miliknya sendiri. Akses terhadap pengajuan milik orang lain menghasilkan **HTTP 403 Forbidden**. Admin dapat melihat seluruh pengajuan beserta ringkasan status.
   - **Aturan Transisi Status:**
     - `Menunggu` → `Diproses`, `Disetujui`, atau `Ditolak`
     - `Diproses` → `Disetujui` atau `Ditolak`
     - `Disetujui` dan `Ditolak` bersifat **final** (percobaan mengubah kembali ditolak HTTP 422).
     - Status `Ditolak` **wajib** menyertakan catatan penolakan (HTTP 422 jika kosong).
3. **Format Respons API Seragam (PRD Bagian 9):**
   - Menggunakan `PengajuanResource` dan `DokumenResource` untuk standarisasi transformasi data dan pencegahan N+1 query via eager loading (`jenisSurat`, `user`, `dokumen`).
4. **Keamanan Kredensial:**
   - Password dan token rahasia tidak pernah ditampilkan secara penuh pada dokumentasi markdown, commit, maupun log.

---

## Laporan Pelaksanaan Checkpoint 9 (CP-9)

### 1. Tujuan
1. Menginisialisasi proyek Flutter di folder `mobile/` dengan paket `kelurahan_digital` (platform Android).
2. Memasang dependensi: `http`, `provider`, `shared_preferences`, dan `file_picker`.
3. Mengonfigurasi `AndroidManifest.xml` dengan izin `android.permission.INTERNET` dan `android:usesCleartextTraffic="true"` untuk keperluan pengembangan lokal.
4. Membangun struktur kode:
   - `lib/config/app_config.dart` (Base URL terpusat `http://10.0.2.2:8000/api`).
   - `lib/services/api_service.dart` (Klien HTTP dengan injeksi token Bearer dan auto-redirect saat 401).
   - `lib/models/user_model.dart` (Model pengguna `id_user`, `nama`, `email`, `role`).
   - `lib/providers/auth_provider.dart` (State management autentikasi, persistensi token & user di `SharedPreferences`).
   - `lib/screens/` (`SplashScreen`, `LoginScreen`, `RegisterScreen`, `WargaHomeScreen`, `AdminDashboardScreen`).
5. Menyediakan validasi form, indikator loading, pesan error berbahasa Indonesia, serta pengalihan halaman berdasarkan role.
6. Menulis widget test untuk form login dan menjalankan analisis kode.

### 2. Hasil & Pengujian
- **`flutter analyze`:** `No issues found! (ran in 65.3s)`.
- **`flutter test`:** 2 widget tests lulus (`All tests passed!`).
- **Verifikasi Database Utama (`kelurahan_digital`):** `pengajuan` dan `dokumen` tetap 0 baris.
- **Status:** **SELESAI (CP-9)** pada 2026-11-03.

---

## Laporan Pelaksanaan Checkpoint 8 (CP-8)

### 1. Tujuan
1. Menyusun dokumentasi spesifikasi REST API backend lengkap di [`docs/API.md`](docs/API.md) mencakup seluruh 18 endpoint (Autentikasi, Jenis Surat, Pengajuan, Dokumen, dan Admin) beserta skema permintaan, aturan otorisasi, dan contoh respons JSON.
2. Menyusun panduan instalasi dan pengujian backend di root [`README.md`](README.md), termasuk instruksi `composer install`, `.env`, migrasi, seeder, server lokal, pengujian terisolasi, serta petunjuk akun demo tanpa menuliskan password rahasia.
3. Memastikan seluruh 54 backend feature test lulus dan terdokumentasi.

### 2. Hasil & Status
- **Status:** **SELESAI (CP-8)** pada 2026-11-03.
- Seluruh endpoint API backend telah terdokumentasi rapi tanpa perubahan kode backend.

---

## Laporan Pelaksanaan Checkpoint 7 (CP-7)

### 1. Tujuan
1. Membangun endpoint upload dokumen:
   - `POST /api/pengajuan/{id}/dokumen` (FR-05: hanya Warga pemilik pengajuan; Admin dan Warga lain 403; id tidak ditemukan 404; validasi mimes `pdf,jpg,jpeg,png` dan max 2 MB; hanya saat status `Menunggu` atau `Diproses`; maksimal 5 dokumen per pengajuan).
2. Membangun sistem penyimpanan dokumen privat:
   - File disimpan di `storage/app/private` (disk `local`) dengan nama file acak di subfolder per pengajuan (`dokumen/{id_pengajuan}`).
   - Kolom `file` menyimpan path relatif; `nama_dokumen` menyimpan label dokumen.
   - Tanpa `storage:link` dan tanpa file di `public/`.
   - Rollback file fisik jika transaksi DB gagal (mencegah file yatim).
3. Membangun endpoint daftar dokumen:
   - `GET /api/pengajuan/{id}/dokumen` (FR-05 & FR-07: hanya pemilik pengajuan atau Admin; Warga lain 403).
4. Membangun endpoint unduh dokumen privat:
   - `GET /api/dokumen/{id}` (FR-06: otorisasi via `DokumenPolicy`; hanya pemilik atau Admin; Warga lain 403; tanpa token 401; dokumen/file fisik tidak ada 404 JSON).
5. Menyembunyikan path internal (`dokumen.file`) dari seluruh respons API dan menggantikannya dengan `url_unduh` (`/api/dokumen/{id}`).
6. Menulis dan menjalankan Feature Test komprehensif (Skenario 6, 7, 22 dan variasi negatif/otorisasi) dengan `Storage::fake`.
7. Melakukan verifikasi read-only terhadap limit upload PHP, akses publik `/storage/dokumen` (404), dan integritas DB `kelurahan_digital`.

### 2. Pemeriksaan Awal
- `upload_max_filesize` dan `post_max_size` PHP terkonfigurasi 2G (jauh di atas batas 2 MB, aman dari limitasi engine).
- Endpoint publik `/storage/dokumen` merespons 404 Not Found (storage privat aman, tanpa symlink publik).
- Database utama `kelurahan_digital` terjaga dengan 0 baris `pengajuan` dan 0 baris `dokumen`.

### 3. Perubahan yang Dilakukan
1. **Form Request:**
   - [`UploadDokumenRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/UploadDokumenRequest.php): validasi `nama_dokumen` (required, maks 150) dan `file` (required, mimes:pdf,jpg,jpeg,png, max:2048 KB).
2. **Policy Otorisasi:**
   - [`DokumenPolicy.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Policies/DokumenPolicy.php): otorisasi akses unduh dokumen untuk Admin atau pemilik pengajuan.
3. **API Resources:**
   - [`DokumenResource.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Resources/DokumenResource.php): memetakan `id_dokumen`, `id_pengajuan`, `nama_dokumen`, `url_unduh`, dan `created_at` tanpa membocorkan path fisik internal.
4. **Controller:**
   - [`DokumenController.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Controllers/DokumenController.php):
     - `store`: upload multipart, enkapsulasi DB transaction + rollback file jika gagal, validasi kuota 5 dan status pengajuan.
     - `index`: daftar dokumen berotorisasi via policy `PengajuanPolicy`.
     - `show`: streaming download file privat via policy `DokumenPolicy` dan respon 404 JSON jika file fisik hilang.
5. **Konfigurasi Filesystem:**
   - [`backend/config/filesystems.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/config/filesystems.php): menonaktifkan serving publik (`'serve' => false`) pada disk local private.
6. **Feature Test Suite:**
   - [`DokumenTest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/tests/Feature/DokumenTest.php): 15 skenario pengujian komprehensif dengan `Storage::fake`.

---

### 4. Pengujian & Hasil Nyata

#### A. Eksekusi Feature Test Otomatis (`vendor/bin/phpunit --testdox`)
```text
PHPUnit 12.5.40 by Sebastian Bergmann and contributors.
Runtime:       PHP 8.3.25
Configuration: C:\Kuliah\SMT 5\MANAJEMEN PROYEK PERANGKAT LUNAK\UAS\backend\phpunit.xml

Dokumen (Tests\Feature\Dokumen)
 ✔ Warga dapat mengunggah dokumen valid
 ✔ Upload file tipe tidak valid ditolak 422
 ✔ Upload file lebih dari 2mb ditolak 422
 ✔ Upload dengan nama dokumen kosong ditolak 422
 ✔ Warga upload ke pengajuan warga lain ditolak 403
 ✔ Admin mencoba upload dokumen ditolak 403
 ✔ Upload saat status final ditolak 422
 ✔ Upload dokumen ke enam ditolak 422
 ✔ Mengunduh dokumen tanpa token ditolak 401
 ✔ Warga lain mengunduh dokumen ditolak 403
 ✔ Pemilik dan admin dapat mengunduh dokumen
 ✔ Mengunduh dokumen dengan file fisik hilang mengembalikan 404
 ✔ Detail pengajuan menampilkan dokumen tanpa bocor path
 ✔ Daftar dokumen pengajuan dapat diambil oleh pemilik
 ✔ Warga lain ditolak 403 melihat daftar dokumen pengajuan

OK (54 tests, 181 assertions)
```
- **Total Pengujian Keseluruhan:** 54 pengujian (100% lulus, 0 gagal).
- **Total Asersi:** 181 assertions passed.

#### B. Pemetaan Skenario PRD yang Terverifikasi di CP-7
| No PRD | Deskripsi Skenario | Hasil Aktual | Status |
|---|---|---|:---:|
| **6** | Warga upload dokumen valid | Tersimpan di private storage nama acak, tercatat di DB | **Lulus** |
| **7** | Upload file tipe/ukuran tidak valid (.txt, .exe, >2 MB) | Ditolak HTTP 422 dengan pesan jelas | **Lulus** |
| **22** | Unduh file tanpa token / bukan pemilik | Tanpa token 401, bukan pemilik 403 | **Lulus** |
| **Auth** | Unduh file oleh pemilik dan Admin | Diterima HTTP 200 via streaming response | **Lulus** |
| **Sec** | Path internal dokumen (`dokumen.file`) | Disembunyikan, diganti `url_unduh` di seluruh respons API | **Lulus** |
| **Sec** | Upload ke pengajuan orang lain / oleh Admin | Ditolak HTTP 403 Forbidden | **Lulus** |
| **Biz** | Upload saat status pengajuan sudah final | Ditolak HTTP 422 | **Lulus** |
| **Biz** | Batas maksimal 5 dokumen per pengajuan | Dokumen ke-6 ditolak HTTP 422 | **Lulus** |
| **Fail** | Dokumen ada di DB tapi file fisik hilang | Ditolak HTTP 404 JSON | **Lulus** |

#### C. Verifikasi Keutuhan Database Utama `kelurahan_digital`
```sql
SELECT 'users' AS tabel, COUNT(*) AS total_baris FROM users
UNION ALL SELECT 'jenis_surat', COUNT(*) FROM jenis_surat
UNION ALL SELECT 'pengajuan', COUNT(*) FROM pengajuan
UNION ALL SELECT 'dokumen', COUNT(*) FROM dokumen;
```
- `users`: **2 baris**
- `jenis_surat`: **3 baris**
- `pengajuan`: **0 baris**
- `dokumen`: **0 baris**
*Database utama terkonfirmasi 100% bersih tanpa data pengujian atau file fisik asing.*

---

### 5. Hasil
Modul Upload dan Unduh Dokumen Privat telah selesai diimplementasikan sesuai FR-05, FR-06, dan skenario pengujian PRD dengan proteksi storage privat, nama file acak, dan otorisasi policy.

---

### 6. Status
**SELESAI (CP-7)**. Berhenti dan menunggu peninjauan dari pengguna.

---

### 7. Masalah Tersisa
Tidak ada kendala teknis.

---

### 8. Rekomendasi Langkah Berikutnya (CP-8)
Setelah pengguna meninjau dan memberikan persetujuan untuk CP-8:
1. Menyusun dokumentasi spesifikasi REST API backend lengkap di `docs/API_DOCUMENTATION.md` atau `docs/API.md`.
2. Menjalankan peninjauan menyeluruh terhadap seluruh Feature Test backend (Auth, Jenis Surat, Pengajuan, Dokumen).
3. Memastikan seluruh backend siap 100% untuk diintegrasikan dengan aplikasi Flutter di CP-9.

---

## Arsip: Laporan Pelaksanaan Checkpoint 6 (CP-6)

### 1. Tujuan
1. Membangun endpoint pengajuan surat:
   - `POST /api/pengajuan` (FR-04: hanya role `warga`, validasi jenis surat aktif, otomatis isi `id_user`, `tanggal_pengajuan`, status `Menunggu`, catatan diabaikan).
   - `GET /api/pengajuan` (FR-07: Warga melihat pengajuannya sendiri, Admin melihat semua pengajuan, urut terbaru, filter opsional `?status=`).
   - `GET /api/pengajuan/{id}` (FR-07: detail pengajuan, hanya pemilik atau Admin, warga lain ditolak 403, tidak ada return 404).
2. Membangun endpoint pemeriksaan dan status Admin:
   - `PATCH /api/admin/pengajuan/{id}/status` (FR-08: Admin mengubah status ke `Diproses`, `Disetujui`, `Ditolak`. Penolakan wajib catatan. Status final tidak dapat diubah).
   - `GET /api/admin/ringkasan` (FR-08: jumlah pengajuan per status dan total; status tanpa pengajuan tetap bernilai 0).
3. Mengimplementasikan Form Request (`StorePengajuanRequest`, `IndexPengajuanRequest`, `UpdateStatusPengajuanRequest`), Policy otorisasi (`PengajuanPolicy`), dan API Resource (`PengajuanResource`, `DokumenResource`).
4. Menulis Feature Test komprehensif untuk Skenario 5, 8, 9, 10, 11, 12, 13, 15, 20, ditambah aturan otorisasi dan transisi status pada database `kelurahan_digital_test`.
5. Melakukan uji asap read-only pada server asli menggunakan akun demo tanpa mengubah data di `kelurahan_digital`.

### 2. Pemeriksaan Awal
- Database `kelurahan_digital` telah memiliki tabel `pengajuan` dengan relasi FK ke `users` (`CASCADE`) dan `jenis_surat` (`RESTRICT`).
- Data baris pengajuan pada database utama saat ini bernilai 0.

### 3. Perubahan yang Dilakukan
1. **Form Requests:**
   - [`StorePengajuanRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/StorePengajuanRequest.php): validasi `id_jenis_surat` wajib ada dan harus berstatus `aktif = true`.
   - [`IndexPengajuanRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/IndexPengajuanRequest.php): validasi filter `status` opsional (`in:Menunggu,Diproses,Disetujui,Ditolak`).
   - [`UpdateStatusPengajuanRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/UpdateStatusPengajuanRequest.php): validasi `status` (`in:Diproses,Disetujui,Ditolak`) dan `catatan` (wajib jika status `Ditolak`).
2. **Policy Otorisasi:**
   - [`PengajuanPolicy.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Policies/PengajuanPolicy.php): memastikan hanya pemilik pengajuan atau Admin yang dapat melihat detail pengajuan.
3. **API Resources:**
   - [`PengajuanResource.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Resources/PengajuanResource.php): memetakan atribut pengajuan, relasi `jenisSurat`, `pemohon` (untuk Admin), dan `dokumen`.
   - [`DokumenResource.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Resources/DokumenResource.php): memetakan daftar dokumen terkait pengajuan.
4. **Controller:**
   - [`PengajuanController.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Controllers/PengajuanController.php):
     - `index`: filter data sesuai role pemanggil, filter status, dan eager loading.
     - `store`: blokir Admin (403), set otomatis user ID, tanggal pengajuan, status `Menunggu`, dan kosongkan catatan.
     - `show`: verifikasi otorisasi pemilik vs orang lain (403).
     - `updateStatus`: menegakkan aturan transisi status, finalitas status, dan keharusan catatan penolakan dalam satu transaksi DB.
     - `ringkasan`: menghitung jumlah pengajuan per status (Menunggu, Diproses, Disetujui, Ditolak) dan total.
5. **Routing API:**
   - [`routes/api.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/routes/api.php): mendaftarkan route `/pengajuan`, `/pengajuan/{id}`, `/admin/ringkasan`, dan `/admin/pengajuan/{id}/status`.
6. **Feature Test Suite:**
   - [`PengajuanTest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/tests/Feature/PengajuanTest.php): 17 skenario uji otomatis.

---

### 4. Pengujian & Hasil Nyata

#### A. Eksekusi Feature Test Otomatis (`vendor/bin/phpunit --testdox`)
```text
PHPUnit 12.5.40 by Sebastian Bergmann and contributors.
Runtime:       PHP 8.3.25
Configuration: C:\Kuliah\SMT 5\MANAJEMEN PROYEK PERANGKAT LUNAK\UAS\backend\phpunit.xml

Auth (Tests\Feature\Auth)
 ✔ Warga dapat mendaftar dengan data valid
 ✔ Daftar dengan email duplikat ditolak
 ✔ Input role admin saat register tetap menghasilkan role warga
 ✔ Login dengan kredensial benar berhasil
 ✔ Login dengan password salah ditolak 401
 ✔ Logout berhasil menghapus token
 ✔ Warga mengakses endpoint admin ditolak 403
 ✔ Admin dapat mengakses endpoint admin
 ✔ Mengakses api tanpa token ditolak 401 dan berformat json

Example (Tests\Feature\Example)
 ✔ The application returns a successful response

Example (Tests\Unit\Example)
 ✔ That true is true

Jenis Surat (Tests\Feature\JenisSurat)
 ✔ Publik hanya melihat jenis surat aktif
 ✔ Publik dapat melihat detail jenis surat aktif
 ✔ Detail jenis surat nonaktif mengembalikan 404
 ✔ Detail jenis surat tidak ditemukan mengembalikan 404
 ✔ Admin dapat menambah jenis surat baru
 ✔ Admin dapat mengubah jenis surat
 ✔ Admin dapat mengubah status aktif nonaktif jenis surat
 ✔ Admin melihat semua jenis surat termasuk nonaktif
 ✔ Warga ditolak 403 saat mengakses endpoint admin jenis surat
 ✔ Akses tanpa token ditolak 401 saat membuka endpoint admin jenis surat
 ✔ Validasi gagal 422 saat menambah jenis surat

Pengajuan (Tests\Feature\Pengajuan)
 ✔ Warga dapat membuat pengajuan valid
 ✔ Catatan dari warga diabaikan saat membuat pengajuan
 ✔ Pengajuan dengan jenis surat nonaktif ditolak 422
 ✔ Admin membuat pengajuan ditolak 403
 ✔ Warga melihat detail pengajuannya sendiri
 ✔ Warga membuka pengajuan milik warga lain ditolak 403
 ✔ Admin melihat daftar dan detail semua pengajuan
 ✔ Warga hanya melihat pengajuan miliknya sendiri
 ✔ Admin mengubah status dan catatan pengajuan
 ✔ Admin menolak tanpa catatan ditolak 422
 ✔ Warga melihat status terbaru setelah diperbarui admin
 ✔ Mengubah status pengajuan yang sudah final ditolak 422
 ✔ Transisi status tidak diizinkan ditolak 422
 ✔ Filter status pengajuan berfungsi
 ✔ Warga mengakses endpoint admin pengajuan ditolak 403
 ✔ Admin ringkasan menghitung jumlah pengajuan per status
 ✔ Akses pengajuan tanpa token ditolak 401

OK (39 tests, 128 assertions)
```
- **Total Pengujian Keseluruhan:** 39 pengujian (100% lulus, 0 gagal).
- **Total Asersi:** 128 assertions passed.

#### B. Pemetaan Skenario PRD yang Terverifikasi di CP-6
| No PRD | Deskripsi Skenario | Hasil Aktual | Status |
|---|---|---|:---:|
| **5** | Warga membuat pengajuan | Tersimpan, status `Menunggu`, HTTP 201 | **Lulus** |
| **8** | Warga melihat status pengajuannya | Data benar, HTTP 200 | **Lulus** |
| **9** | Warga membuka pengajuan milik Warga lain | Ditolak HTTP 403 Forbidden | **Lulus** |
| **10** | Admin melihat daftar dan detail semua pengajuan | Semua pengajuan tampil beserta pemohon, HTTP 200 | **Lulus** |
| **11** | Admin mengubah status + catatan | Tersimpan, HTTP 200 | **Lulus** |
| **12** | Admin menolak tanpa catatan | Ditolak HTTP 422 Unprocessable Entity | **Lulus** |
| **13** | Warga melihat status terbaru hasil pembaruan Admin | Status terbaru (`Disetujui`) dan catatan tampil | **Lulus** |
| **15** | Pengajuan dengan jenis surat nonaktif | Ditolak HTTP 422 | **Lulus** |
| **20** | Mengubah status pengajuan yang sudah final | Ditolak HTTP 422 | **Lulus** |
| **Role** | Admin mencoba membuat pengajuan | Ditolak HTTP 403 Forbidden | **Lulus** |
| **Sec** | Catatan dari Warga saat buat pengajuan | Diabaikan (disimpan `null`) | **Lulus** |
| **Sec** | Akses tanpa token Bearer | Ditolak HTTP 401 Unauthenticated | **Lulus** |
| **Filter**| Filter `?status=` valid dan invalid | Filter status bekerja, status invalid return 422 | **Lulus** |
| **Stat** | Ringkasan jumlah pengajuan per status (Admin) | Menghitung jumlah per status & total secara presisi | **Lulus** |

#### C. Uji Asap Server Asli Menggunakan Akun Demo (`kelurahan_digital`)
Uji asap dijalankan secara *read-only* dengan alur login demo, pemanggilan endpoint, dan logout:

1. **Login Warga Demo (`warga@kelurahan.test`):**
   - Respons: `Login berhasil.`
   - Panggilan `GET /api/pengajuan`: Mengembalikan array kosong `[]` (karena database utama belum memiliki pengajuan).
   - Logout Warga: `Berhasil logout.`
2. **Login Admin Demo (`admin@kelurahan.test`):**
   - Respons: `Login berhasil.`
   - Panggilan `GET /api/pengajuan`: Mengembalikan array kosong `[]`.
   - Panggilan `GET /api/admin/ringkasan`:
     ```json
     {
         "message": "Ringkasan pengajuan berhasil diambil.",
         "data": {
             "Menunggu": 0,
             "Diproses": 0,
             "Disetujui": 0,
             "Ditolak": 0,
             "total": 0
         }
     }
     ```
   - Logout Admin: `Berhasil logout.`
3. **Verifikasi Jumlah Baris Database Utama (`kelurahan_digital`):**
   ```sql
   SELECT 'users' AS tabel, COUNT(*) AS total_baris FROM users
   UNION ALL SELECT 'jenis_surat', COUNT(*) FROM jenis_surat
   UNION ALL SELECT 'pengajuan', COUNT(*) FROM pengajuan
   UNION ALL SELECT 'dokumen', COUNT(*) FROM dokumen;
   ```
   - `users`: **2 baris**
   - `jenis_surat`: **3 baris**
   - `pengajuan`: **0 baris** *(terkonfirmasi tidak ada data dummy/pengujian yang masuk)*
   - `dokumen`: **0 baris**

---

### 5. Hasil
Modul Pengajuan, Pemeriksaan Status Admin, Otorisasi Pemilik, dan Ringkasan telah selesai diimplementasikan dengan 100% lulus seluruh skenario uji otomatis (128 assertions), serta lulus uji asap live server secara aman.

---

### 6. Status
**SELESAI (CP-6)**. Berhenti dan menunggu peninjauan dari pengguna.

---

### 7. Masalah Tersisa
Tidak ada kendala teknis.

---

### 8. Rekomendasi Langkah Berikutnya (CP-7)
Setelah pengguna meninjau dan memberikan persetujuan untuk CP-7:
1. Membangun modul Dokumen & Penyimpanan Privat (`DokumenController`):
   - `POST /api/pengajuan/{id}/dokumen` (FR-05: Warga upload dokumen ke pengajuannya; tipe file `pdf,jpg,jpeg,png`, maksimal 2 MB per file, maksimal 5 dokumen per pengajuan; hanya saat status `Menunggu` atau `Diproses`; disimpan di storage privat `storage/app/private` dengan nama acak).
   - `GET /api/pengajuan/{id}/dokumen` (FR-05 & FR-07: daftar dokumen milik pengajuan).
   - `GET /api/dokumen/{id}` (FR-06: streaming/download file dokumen berotorisasi untuk pemilik atau Admin; direct URL di luar controller diblokir).
2. Menulis Feature Test untuk Skenario 6, 7, dan 22.

---

## Arsip: Laporan Pelaksanaan Checkpoint 5 (CP-5)

### 1. Tujuan
Penyusunan modul Jenis Surat untuk publik dan admin tanpa fitur delete permanen.

### 2. Hasil & Status CP-5
CP-5 dinyatakan **SELESAI** pada 2026-10-23.

---

## Arsip: Laporan Pelaksanaan Checkpoint 4 (CP-4)

### 1. Tujuan
Penyusunan modul autentikasi (Register, Login, Logout), role middleware, exception handling seragam JSON, isolasi database pengujian, dan Feature Test Skenario 1, 2, 3, 19, 21.

### 2. Hasil & Status CP-4
CP-4 dinyatakan **SELESAI** pada 2026-10-23.

---

## Arsip: Laporan Pelaksanaan Checkpoint 3 (CP-3)

### 1. Tujuan
Penyusunan migrasi 4 tabel bisnis, model Eloquent beserta relasi, dan database seeder.

### 2. Hasil & Status CP-3
CP-3 dinyatakan **SELESAI** pada 2026-10-23.

---

## Arsip: Laporan Pelaksanaan Checkpoint 2 (CP-2)

### 1. Tujuan
Inisialisasi Git repository, pembuatan skeleton Laravel di `backend/`, setup Sanctum, konfigurasi database lokal `kelurahan_digital`, dan verifikasi server `serve`.

### 2. Hasil & Status CP-2
CP-2 dinyatakan **SELESAI** pada 2026-10-23.

---

## Arsip: Laporan Pelaksanaan Checkpoint 1 (CP-1)

### 1. Tujuan
Pemeriksaan lingkungan pengembangan (read-only) dan repository.

### 2. Hasil & Status CP-1
CP-1 dinyatakan **SELESAI** pada 2026-10-23.
