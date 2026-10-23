# Progress Log - Sistem Pelayanan Administrasi Digital Kelurahan

**Dokumen Acuan:** `PRD.md` (Versi 2.0)  
**Terakhir Diperbarui:** 23 Oktober 2026  
**Status Keseluruhan:** CP-6 Selesai (Menunggu Tinjauan Pengguna)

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
| **CP-7** | Modul Upload & Download Dokumen Privat | Menunggu | - | Skenario 6, 7, 22 |
| **CP-8** | Backend Feature Test lengkap & Dokumentasi API | Menunggu | - | - |
| **CP-9** | Setup Flutter di `mobile/`, Auth, Token Storage, Base URL | Menunggu | - | - |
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

## Laporan Pelaksanaan Checkpoint 6 (CP-6)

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
