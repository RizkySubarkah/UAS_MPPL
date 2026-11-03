# Progress Log - Sistem Pelayanan Administrasi Digital Kelurahan

**Dokumen Acuan:** `PRD.md` (Versi 2.0)  
**Terakhir Diperbarui:** 3 November 2026  
**Status Keseluruhan:** CP-9 Selesai (Menunggu Tinjauan Pengguna)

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
| **CP-10** | Layar Warga (Mobile) | Menunggu | - | - |
| **CP-11** | Layar Admin (Mobile) | Menunggu | - | - |
| **CP-12** | Integrasi End-to-End & Uji Skenario 1-22 | Menunggu | - | - |
| **CP-13** | Dokumentasi UAS Final (README, Diagram, Bukti Uji) | Menunggu | - | - |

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
