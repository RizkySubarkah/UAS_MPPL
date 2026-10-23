# Progress Log - Sistem Pelayanan Administrasi Digital Kelurahan

**Dokumen Acuan:** `PRD.md` (Versi 2.0)  
**Terakhir Diperbarui:** 23 Oktober 2026  
**Status Keseluruhan:** CP-5 Selesai (Menunggu Tinjauan Pengguna)

---

## Ringkasan Checkpoint

| Checkpoint | Deskripsi | Status | Tanggal Selesai | Catatan |
|---|---|:---:|:---:|---|
| **CP-1** | Pemeriksaan lingkungan (read-only) & repository | **SELESAI** | 2026-10-23 | Lingkungan siap, tanpa modifikasi/coding/DB |
| **CP-2** | Setup backend (Laravel di `backend/`, `.env`, Sanctum) | **SELESAI** | 2026-10-23 | Laravel 13, Sanctum, DB kosong dibuat, server & koneksi DB 200 OK |
| **CP-3** | Migration, Model, Relasi, Seeder (Admin & Dummy) | **SELESAI** | 2026-10-23 | 4 tabel bisnis + Sanctum, 4 Model Eloquent, Seeder akun demo & jenis surat |
| **CP-4** | Auth API (Register, Login, Logout, Role Middleware) | **SELESAI** | 2026-10-23 | Skenario 1, 2, 3, 19, 21 + enforce warga lulus (11 test, 43 assertion) |
| **CP-5** | Modul Jenis Surat (Publik & Admin) | **SELESAI** | 2026-10-23 | Skenario 4 & 14, CRUD Admin tanpa delete, uji asap server asli (22 test, 83 assertion) |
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
   - **Database Utama:** `kelurahan_digital` (MySQL 8.0.30 via Laragon).
   - **Database Pengujian:** `kelurahan_digital_test` (terisolasi untuk PHPUnit).
2. **Karakteristik Modul Jenis Surat:**
   - Endpoint publik (`GET /api/jenis-surat`, `GET /api/jenis-surat/{id}`) hanya menampilkan data dengan `aktif = true`. Detail surat nonaktif merespons 404.
   - Endpoint admin (`GET /api/admin/jenis-surat`) menampilkan semua jenis surat termasuk nonaktif.
   - Tidak ada endpoint penghapusan permanen (`DELETE`) sesuai PRD 4 FR-09 dan Aturan Bisnis 12 (data historis terjaga). Pengelolaan status dilakukan via `PATCH /api/admin/jenis-surat/{id}/aktif`.
3. **Format Respons API Seragam (PRD Bagian 9):**
   - Sukses: `{ "message": "...", "data": { ... } }`
   - Gagal: `{ "message": "...", "errors": { ... } }`
   - Menggunakan `JenisSuratResource` untuk standarisasi transformasi data.

---

## Laporan Pelaksanaan Checkpoint 5 (CP-5)

### 1. Tujuan
1. Membangun endpoint publik modul jenis surat:
   - `GET /api/jenis-surat` (FR-03: hanya menampilkan jenis surat yang aktif).
   - `GET /api/jenis-surat/{id}` (FR-03: menampilkan detail surat aktif; jika nonaktif atau tidak ditemukan return 404 JSON).
2. Membangun endpoint admin modul jenis surat (dilindungi middleware `auth:sanctum` dan `role:admin`):
   - `GET /api/admin/jenis-surat` (FR-09: menampilkan semua surat termasuk nonaktif).
   - `POST /api/admin/jenis-surat` (FR-09: menambah jenis surat, default `aktif = true`).
   - `PUT/PATCH /api/admin/jenis-surat/{id}` (FR-09: memperbarui data jenis surat).
   - `PATCH /api/admin/jenis-surat/{id}/aktif` (FR-09: mengaktifkan / menonaktifkan status surat).
   - Menjamin **tidak ada endpoint delete permanen** demi integritas data historis.
3. Menyusun Form Request validasi (`StoreJenisSuratRequest`, `UpdateJenisSuratRequest`, `UpdateStatusJenisSuratRequest`).
4. Menyusun `JenisSuratResource` untuk konsistensi struktur respons API.
5. Menulis dan menjalankan Feature Test untuk Skenario 4 dan 14, serta uji otorisasi (403, 401), validasi (422), dan filter aktif/nonaktif.
6. Melakukan uji asap read-only langsung pada server aplikasi terhadap database `kelurahan_digital`.

### 2. Pemeriksaan Awal
- Database `kelurahan_digital` telah memiliki tabel `jenis_surat` berisi 3 data awal hasil seeder CP-3.
- Skema tabel telah mendukung `id_jenis_surat`, `nama_surat`, `deskripsi`, `persyaratan`, `aktif`, dan timestamps. Tidak diperlukan migrasi baru.

### 3. Perubahan yang Dilakukan
1. **Form Requests:**
   - [`StoreJenisSuratRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/StoreJenisSuratRequest.php): validasi `nama_surat` (required, max 150), `persyaratan` (required), `deskripsi` (nullable), `aktif` (nullable boolean).
   - [`UpdateJenisSuratRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/UpdateJenisSuratRequest.php): validasi pembaruan surat.
   - [`UpdateStatusJenisSuratRequest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Requests/UpdateStatusJenisSuratRequest.php): validasi `aktif` (required boolean).
2. **API Resource:**
   - [`JenisSuratResource.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Resources/JenisSuratResource.php): memetakan `id_jenis_surat`, `nama_surat`, `deskripsi`, `persyaratan`, `aktif` (boolean), dan timestamps.
3. **Controller:**
   - [`JenisSuratController.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/app/Http/Controllers/JenisSuratController.php):
     - `index`: filter `where('aktif', true)`.
     - `show`: query surat aktif; return 404 jika nonaktif/tidak ada.
     - `adminIndex`: mengambil semua data surat.
     - `store`: membuat jenis surat baru (default aktif = true).
     - `update`: memperbarui atribut jenis surat.
     - `updateStatus`: memperbarui kolom `aktif`.
4. **Routing:**
   - [`routes/api.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/routes/api.php): mendaftarkan rute publik dan admin untuk `JenisSuratController`.
5. **Feature Test Suite:**
   - [`JenisSuratTest.php`](file:///c:/Kuliah/SMT%205/MANAJEMEN%20PROYEK%20PERANGKAT%20LUNAK/UAS/backend/tests/Feature/JenisSuratTest.php): 11 skenario pengujian komprehensif.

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

OK (22 tests, 83 assertions)
```
- **Total Pengujian Keseluruhan:** 22 passed (100% lulus, 0 gagal).
- **Total Asersi:** 83 assertions passed.

#### B. Uji Asap Read-Only pada Server Asli (`kelurahan_digital`)
Server Laravel dijalankan via `php artisan serve --port=8000`, kemudian endpoint publik dipanggil:

* **Perintah:**
  ```powershell
  Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/jenis-surat" -Method Get | ConvertTo-Json -Depth 5
  ```
* **Hasil Output:**
  ```json
  {
      "message": "Daftar jenis surat aktif berhasil diambil.",
      "data": [
          {
              "id_jenis_surat": 1,
              "nama_surat": "Surat Keterangan Domisili",
              "deskripsi": "Surat keterangan tempat tinggal / domisili warga di wilayah kelurahan.",
              "persyaratan": "1. Foto KTP atau Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW",
              "aktif": true,
              "created_at": "2026-10-23T11:14:41.000000Z",
              "updated_at": "2026-10-23T11:14:41.000000Z"
          },
          {
              "id_jenis_surat": 2,
              "nama_surat": "Surat Keterangan Tidak Mampu",
              "deskripsi": "Surat keterangan untuk keperluan bantuan sosial, beasiswa, atau jaminan kesehatan warga prasejahtera.",
              "persyaratan": "1. Foto KTP dan Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW\n3. Foto rumah / tempat tinggal",
              "aktif": true,
              "created_at": "2026-10-23T11:14:41.000000Z",
              "updated_at": "2026-10-23T11:14:41.000000Z"
          },
          {
              "id_jenis_surat": 3,
              "nama_surat": "Surat Pengantar KTP",
              "deskripsi": "Surat pengantar untuk penerbitan baru atau perpanjangan KTP elektronik.",
              "persyaratan": "1. Foto Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW\n3. Surat Kehilangan dari Kepolisian (jika KTP hilang)",
              "aktif": true,
              "created_at": "2026-10-23T11:14:41.000000Z",
              "updated_at": "2026-10-23T11:14:41.000000Z"
          }
      ]
  }
  ```
* **Hasil:** Tepat menampilkan 3 data jenis surat hasil seeder.

#### C. Verifikasi Keutuhan Data `kelurahan_digital`
Setelah uji asap selesai, verifikasi SQL dilakukan untuk memastikan tidak ada data yang termodifikasi:
- `users`: **2 baris**
- `jenis_surat`: **3 baris**
- `pengajuan`: **0 baris**
- `dokumen`: **0 baris**
*Data pada database `kelurahan_digital` terbukti 100% utuh dan tidak berubah.*

---

### 5. Hasil
Modul Jenis Surat untuk publik dan admin telah selesai diimplementasikan, seluruh skenario uji (PRD 4, 14, serta aturan nonaktif/otorisasi/validasi) telah lulus, dan uji asap pada server asli berhasil menampilkan data seeder secara read-only.

---

### 6. Status
**SELESAI (CP-5)**. Berhenti dan menunggu peninjauan dari pengguna.

---

### 7. Masalah Tersisa
Tidak ada kendala teknis.

---

### 8. Rekomendasi Langkah Berikutnya (CP-6)
Setelah pengguna meninjau dan memberikan persetujuan untuk CP-6:
1. Membangun modul Pengajuan Surat (`PengajuanController`):
   - `GET /api/pengajuan` (FR-07: Warga melihat pengajuannya sendiri, Admin melihat semua pengajuan dengan opsi filter `?status=`).
   - `POST /api/pengajuan` (FR-04: Warga mengajukan surat aktif, status otomatis `Menunggu`, `id_user` dari token, `tanggal_pengajuan` waktu sekarang, jenis surat nonaktif ditolak 422).
   - `GET /api/pengajuan/{id}` (FR-07: detail pengajuan; warga lain ditolak 403).
   - `PATCH /api/admin/pengajuan/{id}/status` (FR-08: Admin mengubah status ke `Diproses`, `Disetujui`, atau `Ditolak`. Penolakan wajib catatan. Status final tidak bisa diubah).
   - `GET /api/admin/ringkasan` (FR-08 / Ringkasan jumlah pengajuan per status).
2. Menulis Feature Test untuk Skenario 5, 8, 9, 10, 11, 12, 13, 15, dan 20.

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
