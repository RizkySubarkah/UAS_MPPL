# Progress Log - Sistem Pelayanan Administrasi Digital Kelurahan

**Dokumen Acuan:** `PRD.md` (Versi 2.0)  
**Terakhir Diperbarui:** 23 Oktober 2026  
**Status Keseluruhan:** CP-4 Selesai (Menunggu Tinjauan Pengguna)

---

## Ringkasan Checkpoint

| Checkpoint | Deskripsi | Status | Tanggal Selesai | Catatan |
|---|---|:---:|:---:|---|
| **CP-1** | Pemeriksaan lingkungan (read-only) & repository | **SELESAI** | 2026-10-23 | Lingkungan siap, tanpa modifikasi/coding/DB |
| **CP-2** | Setup backend (Laravel di `backend/`, `.env`, Sanctum) | **SELESAI** | 2026-10-23 | Laravel 13, Sanctum, DB kosong dibuat, server & koneksi DB 200 OK |
| **CP-3** | Migration, Model, Relasi, Seeder (Admin & Dummy) | **SELESAI** | 2026-10-23 | 4 tabel bisnis + Sanctum, 4 Model Eloquent, Seeder akun demo & jenis surat |
| **CP-4** | Auth API (Register, Login, Logout, Role Middleware) | **SELESAI** | 2026-10-23 | Skenario 1, 2, 3, 19, 21 + enforce warga lulus (11 test, 43 assertion) |
| **CP-5** | Modul Jenis Surat (Publik & Admin) | Menunggu | - | Skenario 4, 14, 15 |
| **CP-6** | Modul Pengajuan, Status & Otorisasi Pemilik | Menunggu | - | Skenario 5, 8-13, 20 |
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
   - **Database Utama:** `kelurahan_digital` (MySQL 8.0.30 via Laragon). Berisi data asli/seeder lokal (4 tabel bisnis + 2 tabel teknis).
   - **Database Pengujian:** `kelurahan_digital_test`. Seluruh automated test (PHPUnit / Feature Test) diisolasi 100% ke database ini. Database utama dilindungi pengaman ganda di level `phpunit.xml`, `.env.testing`, dan exception assertion di `tests/TestCase.php`.
2. **Karakteristik Skema & Autentikasi:**
   - Tabel `users` menggunakan Primary Key `id_user` dan kolom nama `nama`.
   - Autentikasi API menggunakan Bearer Token via **Laravel Sanctum**.
   - Role pengguna dibatasi hanya dua: `warga` dan `admin`. Registrasi publik selalu menghasilkan `role = 'warga'` (input role dari client diabaikan).
3. **Format Respons API Seragam (PRD Bagian 9):**
   - Sukses: `{ "message": "...", "data": { ... } }`
   - Gagal: `{ "message": "...", "errors": { ... } }`
   - Dikonfigurasi di `bootstrap/app.php` sehingga seluruh exception `/api/*` (401 unauthenticated, 403 forbidden, 404 not found, 422 validation) selalu mengembalikan format JSON seragam berbahasa Indonesia sekalipun client tidak menyertakan header `Accept: application/json`.
4. **Penyimpanan Dokumen:**
   - Menggunakan private storage Laravel (`storage/app/private`), diakses via controller terotorisasi.
5. **Keamanan Kredensial:**
   - Password rahasia tidak pernah dicatat di Git, log, maupun dokumentasi markdown. Template `.env.example` hanya berisi variabel kosong.

---

## Laporan Pelaksanaan Checkpoint 4 (CP-4)

### 1. Tujuan
1. Membangun endpoint autentikasi API:
   - `POST /api/register` (FR-01: validasi input, hash password, role otomatis `warga`).
   - `POST /api/login` (FR-02: kredensial salah return 401; kredensial benar return 200, Bearer token Sanctum, dan data user termasuk role).
   - `POST /api/logout` (FR-02: menghapus personal access token yang sedang aktif).
2. Membangun middleware otorisasi berbasis role (`role`) yang menolak pengguna dengan kode 403 jika role tidak sesuai, dan menyediakan route pengujian `GET /api/admin/ping`.
3. Memastikan seluruh endpoint `/api/*` mengembalikan respons JSON seragam (termasuk 401, 403, 404, dan 422) tanpa bergantung pada header `Accept: application/json`.
4. Mengisolasi lingkungan pengujian otomatis ke database khusus `kelurahan_digital_test` tanpa menyentuh atau menghapus data di `kelurahan_digital`.
5. Menulis dan menjalankan Feature Test untuk Skenario 1, 2, 3, 19, dan 21 serta tes pencegahan eskalasi role admin saat registrasi.
6. Membuat satu commit Git lokal dan memperbarui dokumentasi progress.

### 2. Pemeriksaan Awal & Keamanan Database Pengujian
- Database utama `kelurahan_digital` telah terisi data awal dari CP-3 (2 user, 3 jenis surat).
- Untuk memenuhi protokol keamanan database, database terpisah `kelurahan_digital_test` dibuat di MySQL lokal.
- File konfigurasi `phpunit.xml` dan `.env.testing` dikonfigurasi secara eksplisit agar seluruh runner pengujian terarah ke `kelurahan_digital_test`.
- Base test class `tests/TestCase.php` dipasangi assertion proteksi yang akan langsung melempar Exception jika mendeteksi koneksi mengarah ke `kelurahan_digital`.

#### Konfigurasi `phpunit.xml` (Bagian PHP Environment):
```xml
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="APP_MAINTENANCE_DRIVER" value="file"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="BROADCAST_CONNECTION" value="null"/>
        <env name="CACHE_STORE" value="array"/>
        <env name="DB_CONNECTION" value="mysql"/>
        <env name="DB_HOST" value="127.0.0.1"/>
        <env name="DB_PORT" value="3306"/>
        <env name="DB_DATABASE" value="kelurahan_digital_test"/>
        <env name="DB_USERNAME" value="root"/>
        <env name="DB_PASSWORD" value=""/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
        <env name="PULSE_ENABLED" value="false"/>
        <env name="TELESCOPE_ENABLED" value="false"/>
        <env name="NIGHTWATCH_ENABLED" value="false"/>
    </php>
```
*Konfirmasi: `kelurahan_digital` sama sekali tidak dirujuk pada `phpunit.xml` maupun `.env.testing`.*

### 3. Perubahan yang Dilakukan
1. **Form Requests:**
   - [`RegisterRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/RegisterRequest.php): validasi `nama` (max 100), `email` (valid, max 150, unique `users`), `password` (min 8, confirmed). Pesan kesalahan dalam Bahasa Indonesia.
   - [`LoginRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/LoginRequest.php): validasi `email` dan `password`.
2. **Controller Autentikasi:**
   - [`AuthController.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Controllers/AuthController.php):
     - `register`: memaksa `role = 'warga'`, mengembalikan 201 Created dengan data user.
     - `login`: memverifikasi hash password, mengembalikan 401 jika salah (`Email atau password salah.`), mengembalikan token Sanctum dan user jika benar.
     - `logout`: menghapus token aktif (`currentAccessToken()->delete()`).
3. **Role Middleware:**
   - [`EnsureUserRole.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Middleware/EnsureUserRole.php): memeriksa role user yang terautentikasi. Mengembalikan 403 Forbidden dengan pesan jelas jika role tidak cocok.
   - Didaftarkan dengan alias `role` di [`bootstrap/app.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/bootstrap/app.php).
4. **Pengaturan Global JSON & Exception Handling:**
   - Di `bootstrap/app.php`: `redirectGuestsTo` diatur mengembalikan `null` untuk request `/api/*` (mencegah error redirect ke HTML `route('login')`).
   - Handler exception untuk 401, 403, 404, dan 422 diseragamkan ke format JSON standar PRD Bagian 9.
5. **Rute API:**
   - [`routes/api.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/routes/api.php): mendaftarkan `/register`, `/login` (bernama `login`), `/logout` (middleware `auth:sanctum`), dan `/admin/ping` (middleware `['auth:sanctum', 'role:admin']`).
6. **Feature Test Suite:**
   - [`AuthTest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/tests/Feature/AuthTest.php): mencakup 9 skenario uji autentikasi dan otorisasi.

---

### 4. Pengujian & Hasil Nyata

#### A. Eksekusi Feature Test (`vendor/bin/phpunit --testdox` / `php artisan test`)
Perintah pengujian dijalankan pada lingkungan terisolasi `kelurahan_digital_test`:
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

OK (11 tests, 43 assertions)
```
- **Total Pengujian:** 11 passed (100% lulus, 0 gagal).
- **Total Assertion:** 43 passed.

#### B. Pemetaan Skenario PRD yang Terverifikasi
| No PRD | Deskripsi Skenario | Hasil Aktual | Status |
|---|---|---|:---:|
| **1** | Warga mendaftar dengan data valid | Akun dibuat, role `warga`, HTTP 201 | **Lulus** |
| **2** | Daftar dengan email duplikat | Ditolak HTTP 422 dengan pesan validasi email | **Lulus** |
| **Extra**| Input `role=admin` saat registrasi warga | Input diabaikan, role di DB tetap `warga` | **Lulus** |
| **3a** | Login dengan kredensial benar | HTTP 200, token Bearer Sanctum & data role dikembalikan | **Lulus** |
| **3b** | Login dengan password salah | Ditolak HTTP 401 dengan pesan "Email atau password salah." | **Lulus** |
| **Auth** | Logout dengan token Bearer | HTTP 200, token aktif terhapus dari tabel personal_access_tokens | **Lulus** |
| **19** | Warga mengakses endpoint `/api/admin/ping` | Ditolak HTTP 403 Forbidden | **Lulus** |
| **Auth** | Admin mengakses endpoint `/api/admin/ping` | Diterima HTTP 200 OK | **Lulus** |
| **21** | Akses API tanpa token (termasuk tanpa header Accept JSON) | Ditolak HTTP 401 Unauthenticated & tetap format JSON | **Lulus** |

#### C. Verifikasi Keutuhan Database Utama `kelurahan_digital`
Setelah seluruh tes otomatis selesai dijalankan:
```sql
SELECT 'users' AS tabel, COUNT(*) AS total_baris FROM users
UNION ALL SELECT 'jenis_surat', COUNT(*) FROM jenis_surat
UNION ALL SELECT 'pengajuan', COUNT(*) FROM pengajuan
UNION ALL SELECT 'dokumen', COUNT(*) FROM dokumen;
```
Hasil pemeriksaan nyata:
- `users`: **2 baris** (akun demo admin dan warga tetap utuh).
- `jenis_surat`: **3 baris** (data seeder tetap utuh).
- `pengajuan`: **0 baris**.
- `dokumen`: **0 baris**.
*Data pada database `kelurahan_digital` terbukti tidak tersentuh atau terhapus oleh runner pengujian.*

---

### 5. Hasil
Modul Autentikasi API (Register, Login, Logout, dan Role Middleware) telah selesai diimplementasikan, berfungsi sesuai spesifikasi PRD, lolos seluruh pengujian otomatis dengan 43 assertion, dan diisolasi dengan aman dari database utama.

---

### 6. Status
**SELESAI (CP-4)**. Berhenti dan menunggu peninjauan dari pengguna.

---

### 7. Masalah Tersisa
Tidak ada kendala teknis.

---

### 8. Rekomendasi Langkah Berikutnya (CP-5)
Setelah pengguna meninjau dan memberikan persetujuan untuk CP-5:
1. Membuat `JenisSuratController` untuk menangani:
   - `GET /api/jenis-surat` (FR-03: publik, hanya jenis surat aktif).
   - `GET /api/jenis-surat/{id}` (FR-03: publik, detail jenis surat aktif).
   - `GET /api/admin/jenis-surat` (FR-09: admin, semua jenis surat termasuk nonaktif).
   - `POST /api/admin/jenis-surat` (FR-09: admin, tambah jenis surat baru).
   - `PUT/PATCH /api/admin/jenis-surat/{id}` (FR-09: admin, ubah jenis surat).
   - `PATCH /api/admin/jenis-surat/{id}/aktif` (FR-09: admin, aktifkan/nonaktifkan status surat).
2. Memastikan tidak ada fitur hapus permanen (`DELETE`) pada jenis surat sesuai PRD 4 FR-09 dan Aturan Bisnis 12.
3. Menulis Feature Test untuk Skenario 4, 14, dan 15.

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
