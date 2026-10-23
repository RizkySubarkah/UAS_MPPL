# Progress Log - Sistem Pelayanan Administrasi Digital Kelurahan

**Dokumen Acuan:** `PRD.md` (Versi 2.0)  
**Terakhir Diperbarui:** 23 Oktober 2026  
**Status Keseluruhan:** CP-3 Selesai (Menunggu Tinjauan Pengguna)

---

## Ringkasan Checkpoint

| Checkpoint | Deskripsi | Status | Tanggal Selesai | Catatan |
|---|---|:---:|:---:|---|
| **CP-1** | Pemeriksaan lingkungan (read-only) & repository | **SELESAI** | 2026-10-23 | Lingkungan siap, tanpa modifikasi/coding/DB |
| **CP-2** | Setup backend (Laravel di `backend/`, `.env`, Sanctum) | **SELESAI** | 2026-10-23 | Laravel 13, Sanctum, DB kosong dibuat, server & koneksi DB 200 OK |
| **CP-3** | Migration, Model, Relasi, Seeder (Admin & Dummy) | **SELESAI** | 2026-10-23 | 4 tabel bisnis + Sanctum, 4 Model Eloquent, Seeder akun demo & jenis surat |
| **CP-4** | Auth API (Register, Login, Logout, Role Middleware) | Menunggu | - | - |
| **CP-5** | Modul Jenis Surat (Publik & Admin) | Menunggu | - | - |
| **CP-6** | Modul Pengajuan, Status & Otorisasi Pemilik | Menunggu | - | - |
| **CP-7** | Modul Upload & Download Dokumen Privat | Menunggu | - | - |
| **CP-8** | Backend Feature Test lengkap & Dokumentasi API | Menunggu | - | - |
| **CP-9** | Setup Flutter di `mobile/`, Auth, Token Storage, Base URL | Menunggu | - | - |
| **CP-10** | Layar Warga (Mobile) | Menunggu | - | - |
| **CP-11** | Layar Admin (Mobile) | Menunggu | - | - |
| **CP-12** | Integrasi End-to-End & Uji Skenario 1-22 | Menunggu | - | - |
| **CP-13** | Dokumentasi UAS Final (README, Diagram, Bukti Uji) | Menunggu | - | - |

---

## Catatan Keputusan Arsitektur & Konfigurasi

1. **Nama Database:**
   - Ditetapkan: `kelurahan_digital` (MySQL 8.0.30 via Laragon).
   - Status: Telah dimigrasi dan terisi data seeder. Tepat 4 tabel bisnis (`users`, `jenis_surat`, `pengajuan`, `dokumen`) dan 2 tabel teknis (`migrations`, `personal_access_tokens`).
2. **Karakteristik Skema Khusus Laravel:**
   - Tabel `users` menggunakan Primary Key `id_user` (bukan default `id`) dan kolom nama `nama` (bukan default `name`).
   - Model Eloquent `User` mendefinisikan `protected $primaryKey = 'id_user';`.
   - Foreign key pada `pengajuan.id_jenis_surat` diatur dengan aturan `RESTRICT` (tanpa cascade delete) sesuai PRD 6.5 dan PRD 7.12.
3. **Penyimpanan Dokumen:**
   - Menggunakan private storage Laravel (`storage/app/private`), diakses via controller terotorisasi.
4. **Akun Demo & Keamanan:**
   - Kredensial akun demo dibaca langsung dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`, `WARGA_EMAIL`, `WARGA_PASSWORD`).
   - Password rahasia tidak pernah dicatat di Git, log, maupun dokumentasi markdown. Template `.env.example` hanya berisi variabel kosong.

---

## Laporan Pelaksanaan Checkpoint 3 (CP-3)

### 1. Tujuan
1. Menyesuaikan migrasi tabel `users` bawaan Laravel agar sesuai dengan PRD (`id_user`, `nama`, `email`, `password`, `role`, `timestamps`).
2. Membuat migrasi untuk tabel bisnis: `jenis_surat`, `pengajuan`, dan `dokumen` dengan foreign key yang tepat (tanpa cascade delete pada `jenis_surat`).
3. Menghapus migrasi bawaan yang tidak dibutuhkan (`cache`, `jobs`, `password_reset_tokens`, `sessions`) dan menyetel `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` di `.env` dan `.env.example` agar tidak ada tabel tambahan selain `personal_access_tokens`.
4. Membuat model Eloquent (`User`, `JenisSurat`, `Pengajuan`, `Dokumen`) dengan primary key dan relasi yang lengkap.
5. Membuat seeder: 1 akun admin, 1 akun warga demo, dan 3 jenis surat dummy, dengan kredensial akun dibaca dari `.env`.
6. Menjalankan `php artisan migrate` dan `php artisan db:seed` satu kali pada database `kelurahan_digital`.
7. Melakukan verifikasi database (daftar tabel, struktur kolom, integritas foreign key, jumlah baris seeder) dan membuat commit Git lokal.

### 2. Pemeriksaan Awal
- Database `kelurahan_digital` masih kosong (0 tabel).
- Terdapat migrasi default Laravel 13 untuk cache, jobs, dan sessions yang perlu dibersihkan agar tidak menambah tabel di luar PRD.

### 3. Perubahan yang Dilakukan
1. **Pembersihan & Pengaturan Migrasi:**
   - Menghapus file migrasi bawaan `create_cache_table.php` dan `create_jobs_table.php`.
   - Mengubah `0001_01_01_000000_create_users_table.php`: hanya membuat tabel `users` dengan kolom: `id_user` (BIGINT UNSIGNED PK), `nama` (VARCHAR 100), `email` (VARCHAR 150 UNIQUE), `password` (VARCHAR 255), `role` (VARCHAR 20, default 'warga'), dan timestamps. Skema `password_reset_tokens` dan `sessions` ditiadakan.
   - Membuat `2026_10_23_120100_create_jenis_surat_table.php` untuk tabel `jenis_surat`.
   - Membuat `2026_10_23_120200_create_pengajuan_table.php` untuk tabel `pengajuan` (`id_user` onDelete cascade, `id_jenis_surat` onDelete restrict).
   - Membuat `2026_10_23_120300_create_dokumen_table.php` untuk tabel `dokumen` (`id_pengajuan` onDelete cascade).
   - Mempertahankan migrasi teknis `2026_10_23_110439_create_personal_access_tokens_table.php` milik Sanctum.
2. **Konfigurasi Environment Driver & Akun Demo:**
   - Memperbarui [`.env`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/.env) dan [`.env.example`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/.env.example):
     - `SESSION_DRIVER=file`
     - `CACHE_STORE=file`
     - `QUEUE_CONNECTION=sync`
     - Menambahkan variabel `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `WARGA_EMAIL`, `WARGA_PASSWORD`.
3. **Penyusunan Model Eloquent:**
   - [`backend/app/Models/User.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Models/User.php): Menggunakan `HasApiTokens`, `$primaryKey = 'id_user'`, fillable (`nama`, `email`, `password`, `role`), hash password cast, dan relasi `hasMany` ke `Pengajuan`.
   - [`backend/app/Models/JenisSurat.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Models/JenisSurat.php): `$table = 'jenis_surat'`, `$primaryKey = 'id_jenis_surat'`, boolean cast `aktif`, dan relasi `hasMany` ke `Pengajuan`.
   - [`backend/app/Models/Pengajuan.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Models/Pengajuan.php): `$table = 'pengajuan'`, `$primaryKey = 'id_pengajuan'`, datetime cast `tanggal_pengajuan`, relasi `belongsTo` ke `User` dan `JenisSurat`, serta `hasMany` ke `Dokumen`.
   - [`backend/app/Models/Dokumen.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Models/Dokumen.php): `$table = 'dokumen'`, `$primaryKey = 'id_dokumen'`, dan relasi `belongsTo` ke `Pengajuan`.
4. **Penyusunan Seeder:**
   - [`backend/database/seeders/UserSeeder.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/database/seeders/UserSeeder.php): Membaca email & password dari `.env`, membuat 1 akun admin dan 1 akun warga demo.
   - [`backend/database/seeders/JenisSuratSeeder.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/database/seeders/JenisSuratSeeder.php): Membuat 3 jenis surat awal (Surat Keterangan Domisili, Surat Keterangan Tidak Mampu, Surat Pengantar KTP).
   - [`backend/database/seeders/DatabaseSeeder.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/database/seeders/DatabaseSeeder.php): Memanggil `UserSeeder` dan `JenisSuratSeeder`.

---

### 4. Pengujian & Hasil Nyata

#### A. Eksekusi Migrasi & Seeder
- `php artisan migrate`: Berhasil mengeksekusi 5 file migrasi tanpa error.
- `php artisan db:seed`: Berhasil mengeksekusi `UserSeeder` dan `JenisSuratSeeder`.

#### B. Daftar Tabel Database (`SHOW TABLES`)
```text
Tables_in_kelurahan_digital:
- dokumen                  (Bisnis 1)
- jenis_surat              (Bisnis 2)
- pengajuan                (Bisnis 3)
- users                    (Bisnis 4)
- migrations               (Teknis Laravel)
- personal_access_tokens   (Teknis Sanctum)
```
*Tepat 4 tabel bisnis dan 2 tabel teknis.*

#### C. Struktur Tabel Bisnis

1. **`users`**
   | Field | Type | Null | Key | Default | Extra |
   |---|---|---|---|---|---|
   | `id_user` | bigint unsigned | NO | PRI | NULL | auto_increment |
   | `nama` | varchar(100) | NO | | NULL | |
   | `email` | varchar(150) | NO | UNI | NULL | |
   | `password` | varchar(255) | NO | | NULL | |
   | `role` | varchar(20) | NO | | warga | |
   | `created_at` | timestamp | YES | | NULL | |
   | `updated_at` | timestamp | YES | | NULL | |

2. **`jenis_surat`**
   | Field | Type | Null | Key | Default | Extra |
   |---|---|---|---|---|---|
   | `id_jenis_surat` | bigint unsigned | NO | PRI | NULL | auto_increment |
   | `nama_surat` | varchar(150) | NO | | NULL | |
   | `deskripsi` | text | YES | | NULL | |
   | `persyaratan` | text | NO | | NULL | |
   | `aktif` | tinyint(1) | NO | | 1 | |
   | `created_at` | timestamp | YES | | NULL | |
   | `updated_at` | timestamp | YES | | NULL | |

3. **`pengajuan`**
   | Field | Type | Null | Key | Default | Extra |
   |---|---|---|---|---|---|
   | `id_pengajuan` | bigint unsigned | NO | PRI | NULL | auto_increment |
   | `id_user` | bigint unsigned | NO | MUL | NULL | (FK ke users.id_user) |
   | `id_jenis_surat` | bigint unsigned | NO | MUL | NULL | (FK ke jenis_surat.id_jenis_surat) |
   | `tanggal_pengajuan` | datetime | NO | | NULL | |
   | `status` | varchar(20) | NO | | Menunggu | |
   | `catatan` | text | YES | | NULL | |
   | `created_at` | timestamp | YES | | NULL | |
   | `updated_at` | timestamp | YES | | NULL | |

4. **`dokumen`**
   | Field | Type | Null | Key | Default | Extra |
   |---|---|---|---|---|---|
   | `id_dokumen` | bigint unsigned | NO | PRI | NULL | auto_increment |
   | `id_pengajuan` | bigint unsigned | NO | MUL | NULL | (FK ke pengajuan.id_pengajuan) |
   | `nama_dokumen` | varchar(150) | NO | | NULL | |
   | `file` | varchar(255) | NO | | NULL | |
   | `created_at` | timestamp | YES | | NULL | |
   | `updated_at` | timestamp | YES | | NULL | |

#### D. Verifikasi Foreign Key & Referential Integrity
- `dokumen_id_pengajuan_foreign`: `DELETE_RULE = CASCADE`
- `pengajuan_id_user_foreign`: `DELETE_RULE = CASCADE`
- `pengajuan_id_jenis_surat_foreign`: `DELETE_RULE = RESTRICT` *(tanpa cascade delete pada jenis_surat)*

#### E. Jumlah Baris Data Hasil Seeder
| Tabel | Jumlah Baris | Data Terisi |
|---|:---:|---|
| `users` | 2 | 1 Admin (`admin@kelurahan.test`) & 1 Warga (`warga@kelurahan.test`) |
| `jenis_surat` | 3 | SK Domisili, SKTM, Pengantar KTP (semua aktif) |
| `pengajuan` | 0 | Kosong (akan diisi via alur pengujian / aplikasi) |
| `dokumen` | 0 | Kosong (akan diisi via alur pengujian / aplikasi) |

---

### 5. Hasil
Struktur database dan model Eloquent backend telah 100% selaras dengan PRD. Seeder berhasil mengisi akun demo dan data referensi awal tanpa ada tabel tambahan di luar ruang lingkup.

---

### 6. Status
**SELESAI (CP-3)**. Berhenti dan menunggu peninjauan dari pengguna.

---

### 7. Masalah Tersisa
Tidak ada kendala teknis.

---

### 8. Rekomendasi Langkah Berikutnya (CP-4)
Setelah pengguna meninjau dan memberikan persetujuan untuk CP-4:
1. Membuat `AuthController` untuk menangani endpoint autentikasi:
   - `POST /api/register` (FR-01: validasi input, hash password, role otomatis `warga`)
   - `POST /api/login` (FR-02: autentikasi kredensial, return Bearer token Sanctum dan data user)
   - `POST /api/logout` (FR-02: revoke token Sanctum aktif)
2. Membuat middleware untuk otorisasi berbasis role (`role:admin`, `role:warga`).
3. Menjalankan pengujian autentikasi (Skenario 1, 2, 3, 19, dan 21 sesuai tabel rencana pengujian PRD).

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
