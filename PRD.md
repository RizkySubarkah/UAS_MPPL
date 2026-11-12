# PRD.md

# Product Requirements Document

## Sistem Pelayanan Administrasi Digital Kelurahan

**Status:** Final untuk proyek UAS
**Versi:** 2.0 (revisi dari 1.0: keputusan teknis dilengkapi, celah logika ditutup)
**Platform:** Flutter (mobile), Laravel (REST API), MySQL
**Pengguna:** Warga dan Admin/Petugas Kelurahan

---

## 0. Gambaran Sederhana (untuk pemula)

Bayangkan kantor kelurahan yang punya loket surat. Aplikasi ini memindahkan loket itu ke HP.

| Bagian | Perannya | Analogi |
|---|---|---|
| **Flutter** | Aplikasi di HP yang dilihat dan disentuh pengguna | Meja loket dan formulir |
| **Laravel (REST API)** | Program di server yang menerima permintaan, memeriksa aturan, lalu menyimpan atau mengambil data | Petugas di balik loket |
| **MySQL** | Tempat data disimpan | Lemari arsip |

Alur utamanya hanya ini:

1. Warga daftar dan login.
2. Warga memilih jenis surat, mengisi pengajuan, lalu mengunggah dokumen persyaratan.
3. Admin membuka pengajuan, memeriksa dokumen, lalu memutuskan: `Diproses`, `Disetujui`, atau `Ditolak` (disertai alasan).
4. Warga melihat status dan catatan dari Admin.

Hanya itu. Sengaja dibuat kecil supaya benar-benar selesai, bisa dijalankan, dan bisa didemokan.

---

## 1. Tujuan dan Prinsip

### Tujuan
1. Warga bisa melihat jenis surat dan mengajukan permohonan secara digital.
2. Warga bisa mengunggah dokumen persyaratan.
3. Admin bisa memeriksa dan memperbarui status pengajuan.
4. Warga bisa melihat status dan catatan hasil pemeriksaan.
5. Aplikasi **berjalan dan teruji** untuk demo UAS (bukan sekadar dokumen).

### Prinsip
- Sederhana, aman, bisa dijalankan, bisa dijelaskan oleh mahasiswa saat demo.
- Jangan menambah fitur, aktor, atau tabel bisnis di luar dokumen ini tanpa persetujuan pengguna.
- Gunakan **data dummy** saja. Jangan memakai data pribadi warga yang nyata.

---

## 2. Teknologi dan Keputusan Teknis

| Hal | Keputusan |
|---|---|
| Mobile | Flutter (Android sebagai target utama pengujian) |
| Backend | Laravel (pakai versi yang sudah terpasang jika kompatibel; cek dulu, jangan upgrade tanpa izin) |
| Database | MySQL (lewat Laragon di Windows) |
| Autentikasi API | **Laravel Sanctum** (token Bearer). Tabel `personal_access_tokens` dari Sanctum **disetujui** sebagai tabel teknis. |
| Penyimpanan file | **Storage privat** Laravel (`storage/app/private`), bukan folder publik |
| Paket Flutter yang disarankan | `http`, `provider`, `shared_preferences` atau `flutter_secure_storage`, `file_picker` |
| Alamat API dari emulator Android | `http://10.0.2.2:8000/api` (bukan `localhost`). Dari HP fisik: IP laptop di jaringan Wi-Fi yang sama. |
| Git | Disarankan. `.env` wajib masuk `.gitignore`. |

### Definisi "empat tabel"
Tabel **bisnis** hanya empat: `users`, `jenis_surat`, `pengajuan`, `dokumen`.
Tabel teknis bawaan Laravel/Sanctum (`migrations`, `personal_access_tokens`, dan sejenisnya) **tidak dihitung** dan boleh ada. Tidak boleh ada tabel bisnis kelima tanpa persetujuan.

---

## 3. Aktor dan Hak Akses

Hanya dua aktor.

### 3.1 Warga
- Daftar akun, login, logout.
- Melihat jenis surat aktif beserta deskripsi dan persyaratan.
- Membuat pengajuan dan mengunggah dokumen.
- Melihat daftar, detail, status, dan catatan **pengajuan miliknya sendiri**.
- Mengunduh dokumen miliknya sendiri.

### 3.2 Admin/Petugas
- Login dan logout.
- Melihat ringkasan jumlah pengajuan per status.
- Melihat semua pengajuan dan detailnya, serta memeriksa/mengunduh dokumen.
- Mengubah status pengajuan dan menulis catatan.
- Mengelola jenis surat: lihat semua (termasuk nonaktif), tambah, ubah, aktifkan/nonaktifkan.

**Akun Admin dibuat lewat seeder**, bukan registrasi publik.

---

## 4. Persyaratan Fungsional

### FR-01 Registrasi Warga
Input: `nama`, `email`, `password` (+ konfirmasi). Email unik. Password di-hash. Role otomatis `warga` (input `role` dari aplikasi **diabaikan**).

### FR-02 Login dan Logout
Login dengan email dan password. Berhasil: kembalikan token dan data user (termasuk `role`). Gagal: respons 401 dengan pesan jelas. Logout menghapus token yang dipakai.

### FR-03 Daftar Jenis Surat
Warga melihat jenis surat **aktif** saja (nama, deskripsi, persyaratan). Endpoint ini publik.

### FR-04 Pengajuan Surat
Warga memilih jenis surat **aktif**, lalu mengirim pengajuan. Sistem mengisi otomatis: `id_user` (dari token), `tanggal_pengajuan` (waktu sekarang), `status = Menunggu`. Kolom `catatan` pada pengajuan **hanya diisi Admin** (lihat FR-08).

### FR-05 Upload Dokumen
Warga mengunggah satu atau lebih file ke pengajuan **miliknya**.
- Tipe diizinkan: PDF, JPG, JPEG, PNG.
- Ukuran maksimal: 2 MB per file.
- Maksimal 5 dokumen per pengajuan.
- Hanya boleh saat status pengajuan `Menunggu` atau `Diproses`.
- File disimpan di storage privat dengan **nama acak** (bukan nama asli). Nama asli/label disimpan di `nama_dokumen`, path disimpan di `file`.

### FR-06 Akses Dokumen
File tidak bisa dibuka lewat URL tebakan. Dokumen diunduh lewat endpoint API yang mewajibkan token, dan hanya **pemilik pengajuan** atau **Admin** yang boleh.

### FR-07 Riwayat dan Detail Pengajuan
- Warga: hanya pengajuannya sendiri (tanggal, jenis surat, status, dokumen, catatan).
- Admin: semua pengajuan, bisa difilter berdasarkan status.
- Mengakses pengajuan milik orang lain mengembalikan **403** (atau 404; pilih satu dan konsisten, dokumentasikan).

### FR-08 Pemeriksaan dan Keputusan (Admin)
Admin mengubah status menjadi `Diproses`, `Disetujui`, atau `Ditolak`, dengan catatan.
- `Ditolak` **wajib** disertai catatan, jika tidak maka 422.
- Aturan perpindahan status ada di bagian 7.

### FR-09 Pengelolaan Jenis Surat (Admin)
Tambah, lihat, ubah, dan aktifkan/nonaktifkan. **Tidak ada hapus permanen** (supaya data historis tetap konsisten).

### FR-10 Validasi dan Pesan Kesalahan
Validasi dilakukan di backend dan juga di form Flutter. Format respons seragam (bagian 9). Pesan dalam Bahasa Indonesia.

---

## 5. Batasan Fitur

**Termasuk:** dua role, registrasi/login, daftar jenis surat, pengajuan, upload dokumen, pemeriksaan dan status, catatan Admin, MySQL, pengujian, dokumentasi UAS.

**Tidak termasuk:** integrasi Dukcapil/sistem pemerintah, tanda tangan elektronik, QR verifikasi, pembayaran, notifikasi SMS/WhatsApp/email, peta/RT/RW/anggaran/portal publik, persetujuan bertingkat atau tanda tangan Lurah, AI pemeriksa dokumen, deployment produksi, data pribadi nyata, **pembuatan file surat PDF hasil akhir**, edit atau hapus pengajuan oleh Warga, reset password, dan aplikasi web admin terpisah.

---

## 6. Rancangan Database

Nama kolom bisnis di bawah ini **dipertahankan**. Kolom `created_at` dan `updated_at` ada di semua tabel.

### 6.1 `users`
| Kolom | Tipe | Aturan |
|---|---|---|
| `id_user` | BIGINT UNSIGNED | PK, auto increment |
| `nama` | VARCHAR(100) | wajib |
| `email` | VARCHAR(150) | wajib, unik |
| `password` | VARCHAR(255) | wajib, hash |
| `role` | VARCHAR(20) | wajib, hanya `warga` atau `admin` |

**Catatan Laravel (wajib dipahami agent):** karena PK bukan `id`, model `User` harus mengatur `protected $primaryKey = 'id_user';`. Kolom `nama` dipakai sebagai pengganti `name`. Pemetaan ini wajib dicatat di README/PROGRESS.

### 6.2 `jenis_surat`
| Kolom | Tipe | Aturan |
|---|---|---|
| `id_jenis_surat` | BIGINT UNSIGNED | PK, auto increment |
| `nama_surat` | VARCHAR(150) | wajib |
| `deskripsi` | TEXT | opsional |
| `persyaratan` | TEXT | wajib |
| `aktif` | BOOLEAN | default `true` |

### 6.3 `pengajuan`
| Kolom | Tipe | Aturan |
|---|---|---|
| `id_pengajuan` | BIGINT UNSIGNED | PK, auto increment |
| `id_user` | BIGINT UNSIGNED | FK ke `users.id_user` |
| `id_jenis_surat` | BIGINT UNSIGNED | FK ke `jenis_surat.id_jenis_surat` |
| `tanggal_pengajuan` | DATETIME | wajib, diisi sistem |
| `status` | VARCHAR(20) | default `Menunggu`; nilai: `Menunggu`, `Diproses`, `Disetujui`, `Ditolak` |
| `catatan` | TEXT | opsional, diisi Admin |

### 6.4 `dokumen`
| Kolom | Tipe | Aturan |
|---|---|---|
| `id_dokumen` | BIGINT UNSIGNED | PK, auto increment |
| `id_pengajuan` | BIGINT UNSIGNED | FK ke `pengajuan.id_pengajuan` |
| `nama_dokumen` | VARCHAR(150) | wajib (label/nama asli file) |
| `file` | VARCHAR(255) | wajib (path di storage privat) |

### 6.5 Relasi
- `users` 1 : N `pengajuan`
- `jenis_surat` 1 : N `pengajuan`
- `pengajuan` 1 : N `dokumen`

Gunakan foreign key database (tanpa cascade delete pada `jenis_surat`) dan relasi Eloquent. Tipe kolom FK harus sama dengan PK yang dirujuk.

---

## 7. Aturan Bisnis

1. Hanya pengguna login yang bisa membuat pengajuan.
2. Role ditentukan dan diperiksa di **backend** (middleware), bukan dipercaya dari aplikasi. Menyembunyikan tombol di Flutter **bukan** keamanan.
3. Warga hanya mengakses data miliknya.
4. Admin tidak bisa dibuat lewat registrasi publik.
5. Status awal pengajuan: `Menunggu`.
6. Hanya Admin yang boleh mengubah status.
7. Perpindahan status yang diizinkan:
   - `Menunggu` → `Diproses`, `Disetujui`, atau `Ditolak`
   - `Diproses` → `Disetujui` atau `Ditolak`
   - `Disetujui` dan `Ditolak` bersifat **final** (tidak bisa diubah lagi). Percobaan mengubahnya ditolak dengan 422.
8. Penolakan wajib disertai catatan.
9. Dokumen harus terkait dengan pengajuan yang valid dan milik pengunggah.
10. Upload hanya saat status `Menunggu` atau `Diproses`.
11. Jenis surat nonaktif tidak bisa dipilih untuk pengajuan baru, tetapi pengajuan lama yang memakainya tetap utuh dan tampil normal.
12. Jenis surat tidak pernah dihapus permanen, hanya dinonaktifkan.
13. Jika Warga ditolak karena dokumen kurang, Warga membuat pengajuan baru (tidak ada fitur edit ulang).
14. Semua akun demo memakai data dummy.

---

## 8. Persyaratan Nonfungsional

**Keamanan**
- Password di-hash dengan mekanisme standar Laravel.
- Validasi di backend; endpoint dilindungi autentikasi dan otorisasi role.
- Tidak ada akses lintas pengguna pada pengajuan dan dokumen.
- Tidak ada password/token/rahasia di kode, log, dokumentasi, atau Git. Sediakan `.env.example` dengan nilai kosong atau placeholder.
- Akun Admin dan Warga demo dibuat seeder; email dan password diambil dari `.env` (atau nilai dummy yang jelas ditandai "khusus lokal") dan tidak dipakai di luar lingkungan pengembangan.

**Kemudahan penggunaan**
- UI sederhana, konsisten, Bahasa Indonesia, kolom wajib diberi tanda, ada indikator loading, pesan error mudah dipahami.

**Keandalan**
- Data tersimpan di MySQL. Operasi penting tidak boleh melaporkan sukses sebelum benar-benar tersimpan (gunakan transaksi bila perlu, misalnya saat upload banyak file).

**Pemeliharaan**
- Kode dipisah per tanggung jawab (route, controller, request validation, model, middleware).
- Penamaan konsisten. Konfigurasi sensitif di `.env`.
- README menjelaskan instalasi, cara menjalankan, akun demo, dan cara menguji.

---

## 9. Rancangan API

Semua endpoint di bawah prefiks `/api`. Selain yang bertanda **Publik**, wajib header `Authorization: Bearer <token>`.

### Format respons seragam
Sukses:
```json
{ "message": "Pengajuan berhasil dibuat", "data": { } }
```
Gagal:
```json
{ "message": "Data tidak valid", "errors": { "email": ["Email sudah terdaftar"] } }
```
Kode HTTP: `200/201` sukses, `401` belum login / kredensial salah, `403` tidak berhak, `404` tidak ditemukan, `422` validasi gagal.

### Daftar endpoint
| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | `/register` | Publik | Registrasi Warga |
| POST | `/login` | Publik | Login, mengembalikan token dan user |
| POST | `/logout` | Login | Logout |
| GET | `/jenis-surat` | Publik | Daftar jenis surat **aktif** |
| GET | `/jenis-surat/{id}` | Publik | Detail jenis surat aktif |
| GET | `/pengajuan` | Warga/Admin | Warga: miliknya; Admin: semua (opsional filter `?status=`) |
| POST | `/pengajuan` | Warga | Buat pengajuan |
| GET | `/pengajuan/{id}` | Pemilik/Admin | Detail pengajuan (termasuk daftar dokumen) |
| POST | `/pengajuan/{id}/dokumen` | Pemilik | Upload dokumen (multipart) |
| GET | `/pengajuan/{id}/dokumen` | Pemilik/Admin | Daftar dokumen pengajuan |
| GET | `/dokumen/{id}` | Pemilik/Admin | **Unduh/lihat file** (terotorisasi) |
| GET | `/admin/ringkasan` | Admin | Jumlah pengajuan per status |
| PATCH | `/admin/pengajuan/{id}/status` | Admin | Ubah status dan catatan |
| GET | `/admin/jenis-surat` | Admin | Semua jenis surat (termasuk nonaktif) |
| POST | `/admin/jenis-surat` | Admin | Tambah jenis surat |
| PUT/PATCH | `/admin/jenis-surat/{id}` | Admin | Ubah jenis surat |
| PATCH | `/admin/jenis-surat/{id}/aktif` | Admin | Aktif/nonaktifkan |

### Aturan validasi ringkas
- Register: `nama` wajib maks 100; `email` wajib, format valid, unik; `password` wajib min 8 dan terkonfirmasi.
- Pengajuan: `id_jenis_surat` wajib, ada, dan `aktif = true`.
- Upload: `nama_dokumen` wajib maks 150; `file` wajib, tipe `pdf,jpg,jpeg,png`, maks 2 MB.
- Status: `status` wajib salah satu dari `Diproses|Disetujui|Ditolak`; `catatan` wajib jika `Ditolak`.
- Jenis surat: `nama_surat` wajib maks 150; `persyaratan` wajib.

---

## 10. Antarmuka Flutter

Satu aplikasi; tampilan berbeda sesuai `role` dari respons login.

### Area Warga
1. Login dan registrasi
2. Beranda: daftar jenis surat
3. Detail jenis surat dan persyaratan
4. Form pengajuan + pilih dan upload dokumen
5. Daftar pengajuan saya
6. Detail pengajuan: status, catatan, dokumen
7. Logout

### Area Admin
1. Login
2. Dashboard ringkas (jumlah per status)
3. Daftar pengajuan (filter status)
4. Detail pengajuan dan dokumen
5. Ubah status + isi catatan
6. Daftar dan form pengelolaan jenis surat
7. Logout

Token disimpan di perangkat. Jika API membalas 401, aplikasi kembali ke halaman login. Setiap layar menangani tiga kondisi: loading, error, dan data kosong.

---

## 11. Dokumen Perancangan

Simpan di `docs/`:
- Use Case Diagram (2 aktor)
- ERD (4 tabel, 3 relasi)
- Activity Diagram alur pengajuan surat
- Sequence Diagram dari pengajuan sampai status diperbarui
- Penjelasan singkat tiap diagram

Agent boleh membuat sumber diagram dalam **Mermaid** atau **PlantUML** supaya mudah dirender/diimpor. Hasilnya harus diperiksa secara visual dan konseptual oleh pengguna.

---

## 12. Rencana Pengujian dan Kriteria Penerimaan

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Warga mendaftar dengan data valid | Akun dibuat, role `warga` |
| 2 | Daftar dengan email duplikat | Ditolak (422) |
| 3 | Login benar dan login password salah | Berhasil / ditolak (401) |
| 4 | Warga melihat jenis surat aktif | Hanya yang aktif tampil |
| 5 | Warga membuat pengajuan | Tersimpan, status `Menunggu` |
| 6 | Warga upload dokumen valid | Tersimpan dan tercatat di `dokumen` |
| 7 | Upload file tipe/ukuran tidak valid | Ditolak (422) |
| 8 | Warga melihat status pengajuannya | Data benar |
| 9 | Warga membuka pengajuan/dokumen milik Warga lain | Ditolak (403/404) |
| 10 | Admin melihat daftar dan detail pengajuan | Semua pengajuan tampil |
| 11 | Admin mengubah status + catatan | Tersimpan |
| 12 | Admin menolak tanpa catatan | Ditolak (422) |
| 13 | Warga melihat status terbaru | Status sesuai pembaruan Admin |
| 14 | Admin menambah dan mengubah jenis surat | Tersimpan |
| 15 | Pengajuan dengan jenis surat nonaktif | Ditolak (422) |
| 16 | Data tetap ada setelah aplikasi dimuat ulang | Data utuh |
| 17 | Flutter terhubung ke API Laravel | Alur utama jalan di emulator/HP |
| 18 | Ikuti README dari awal | Proyek berjalan |
| 19 | Warga mengakses endpoint `/admin/*` | Ditolak (403) |
| 20 | Mengubah status pengajuan yang sudah final | Ditolak (422) |
| 21 | Mengakses API tanpa token | Ditolak (401) |
| 22 | Buka file dokumen tanpa token / bukan pemilik | Ditolak |

Catatan hasil uji: nomor, langkah, hasil diharapkan, hasil aktual, status lulus/gagal. Backend diuji dengan **Laravel Feature Test** dan/atau Postman; alur Flutter diuji manual dengan tangkapan layar sebagai bukti.

---

## 13. Struktur Folder

```text
kelurahan-digital/
├── PRD.md
├── README.md
├── backend/      # Project Laravel
├── mobile/       # Project Flutter
└── docs/         # Diagram, PROGRESS.md, bukti pengujian
```

Jangan memindahkan atau menimpa project yang sudah ada sebelum memeriksa isi folder dan meminta persetujuan.

---

## 14. Roadmap Checkpoint

Setiap checkpoint **berdiri sendiri** dan diakhiri pembaruan `docs/PROGRESS.md`. Kerjakan satu per satu, tunggu pengguna meninjau sebelum lanjut.

| CP | Isi | Selesai jika |
|---|---|---|
| **CP-1** | Pemeriksaan lingkungan (read-only): Git, PHP, Composer, Laravel, Flutter, Android SDK, MySQL/Laragon | `PROGRESS.md` berisi hasil cek dan rekomendasi |
| **CP-2** | Setup backend: project Laravel di `backend/`, konfigurasi `.env` ke MySQL, Sanctum | `php artisan serve` jalan dan koneksi DB berhasil |
| **CP-3** | Migration + model + relasi + seeder (Admin dan data dummy) | Tabel terbentuk, seeder berhasil |
| **CP-4** | Auth: register, login, logout, middleware role | Skenario 1-3, 19, 21 lulus |
| **CP-5** | Jenis surat: endpoint publik dan admin | Skenario 4, 14, 15 (bagian jenis surat) lulus |
| **CP-6** | Pengajuan + status + otorisasi pemilik | Skenario 5, 8-13, 20 lulus |
| **CP-7** | Upload dan unduh dokumen privat | Skenario 6, 7, 22 lulus |
| **CP-8** | Feature test backend lengkap + dokumentasi API | Semua tes backend lulus |
| **CP-9** | Setup Flutter, login/registrasi, penyimpanan token, konfigurasi base URL | Login dari aplikasi ke API berhasil |
| **CP-10** | Layar Warga | Alur Warga lengkap di emulator |
| **CP-11** | Layar Admin | Alur Admin lengkap di emulator |
| **CP-12** | Uji integrasi end-to-end dan perbaikan bug | Skenario 1-22 tercatat |
| **CP-13** | Dokumentasi UAS: README, diagram, hasil uji | Semua dokumen di `docs/` lengkap |

Izin database: sebelum migrasi pertama, konfirmasikan nama database target ke pengguna. Jangan pernah menjalankan `migrate:fresh`, `migrate:refresh`, `db:wipe`, atau menghapus data tanpa persetujuan eksplisit.

---

## 15. Instruksi Wajib untuk AI Agent

1. Baca seluruh `PRD.md` sebelum mengubah apa pun.
2. Bertindak sebagai pengembang pendamping untuk mahasiswa pemula: jelaskan dengan Bahasa Indonesia yang sederhana dan ringkas, dan jelaskan **mengapa**, bukan hanya apa.
3. Periksa kondisi repository dan lingkungan sebelum membuat perubahan. Jangan menimpa atau menghapus project yang sudah ada.
4. Kerjakan **satu checkpoint per sesi/perintah**. Jangan menjalankan seluruh roadmap sekaligus.
5. Setiap checkpoint: buat perubahan yang koheren, jalankan pemeriksaan yang relevan, lalu perbarui `docs/PROGRESS.md` (apa yang selesai, apa yang belum, langkah berikutnya) agar sesi berikutnya bisa lanjut tanpa menebak.
6. **Dilarang tanpa persetujuan eksplisit:** perintah destruktif, menghapus data, mengubah database yang sudah berisi data, mengubah konfigurasi global, memasang atau memperbarui software.
7. Jangan menaruh password, token, atau rahasia di kode, log, dokumentasi, atau Git.
8. Jangan menambah aktor, tabel bisnis, integrasi eksternal, atau fitur di luar PRD. Jika ada konflik antara asumsi agent dan PRD ini, ikuti PRD dan tanya pengguna.
9. Pertahankan nama tabel dan kolom di PRD. Perubahan hanya jika teknis memang perlu, dengan alasan dan persetujuan terlebih dahulu.
10. **Jangan mengklaim sesuatu berhasil dijalankan atau lulus uji** kecuali perintah benar-benar dijalankan dan hasilnya diperiksa. Tampilkan hasil aslinya.
11. Jika perintah gagal: jelaskan penyebab, tampilkan error yang relevan, usulkan perbaikan yang aman.
12. Hindari perubahan di luar checkpoint aktif.
13. Jika ada informasi penting yang belum jelas, ajukan pertanyaan singkat sebelum mengambil keputusan berisiko.
14. Gunakan data dummy dan akun demo saja.

### Format laporan tiap checkpoint
- **Tujuan**
- **Pemeriksaan awal**
- **Perubahan yang dilakukan** (daftar file dibuat/diubah)
- **Pengujian** (perintah dan hasil nyata)
- **Hasil**
- **Status:** selesai / terhambat
- **Masalah tersisa**
- **Langkah berikutnya**

**Checkpoint pertama (CP-1) hanya pemeriksaan lingkungan dan repository.** Jangan membuat aplikasi, menginstal apa pun, atau menyentuh database.

---

## 16. Definisi Selesai

- Ruang lingkup dan diagram sesuai PRD.
- Backend Laravel berjalan dan terhubung ke MySQL.
- Aplikasi Flutter berjalan di target pengujian yang tersedia.
- Warga bisa membuat pengajuan dan mengunggah dokumen; Admin bisa memeriksa dan memperbarui status.
- Pembatasan akses dan validasi utama sudah diuji (skenario 1-22 tercatat).
- Tidak ada rahasia yang terpublikasi (`.env` tidak ada di Git).
- README, diagram, dan hasil pengujian tersedia.
- Mahasiswa dapat menjelaskan alur dasar sistem saat demonstrasi.

---

## 17. Catatan Akhir

Dokumen ini adalah acuan utama implementasi. Perubahan ruang lingkup harus disetujui pengguna terlebih dahulu.

**Instruksi awal untuk Antigravity:** Baca PRD ini, lakukan **CP-1 saja** (pemeriksaan lingkungan dan repository secara read-only), buat `docs/PROGRESS.md` berisi hasil pemeriksaan dan rekomendasi langkah berikutnya, lalu berhenti dan tunggu pengguna meninjau. Jangan coding, jangan menginstal software, dan jangan menyentuh database sebelum itu.
