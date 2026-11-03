# Dokumentasi REST API - Sistem Pelayanan Administrasi Digital Kelurahan

Dokumentasi lengkap endpoint API backend sistem administrasi digital kelurahan.

**Format Respons Umum:**
- Header `Content-Type: application/json`
- Header autentikasi: `Authorization: Bearer <token_sanctum>` (untuk endpoint non-publik)
- Format Sukses:
  ```json
  {
    "message": "Pesan keberhasilan",
    "data": { ... }
  }
  ```
- Format Error / Validasi:
  ```json
  {
    "message": "Pesan kesalahan",
    "errors": {
      "field_name": ["Detail pesan kesalahan"]
    }
  }
  ```

---

## 1. Modul Autentikasi

### 1.1 Registrasi Warga
- **Method & URL:** `POST /api/register`
- **Akses:** Publik
- **Body (JSON):**
  | Parameter | Tipe | Wajib | Keterangan |
  |---|---|---|---|
  | `nama` | string | Ya | Maksimal 100 karakter |
  | `email` | string | Ya | Valid email, unik di database, maks 150 |
  | `password` | string | Ya | Minimal 8 karakter |
  | `password_confirmation` | string | Ya | Sama dengan `password` |
- **Respons Sukses (201 Created):**
  ```json
  {
    "message": "Registrasi warga berhasil.",
    "data": {
      "user": {
        "id_user": 3,
        "nama": "Budi Santoso",
        "email": "budi@example.com",
        "role": "warga",
        "created_at": "2026-11-03T15:00:00.000000Z",
        "updated_at": "2026-11-03T15:00:00.000000Z"
      }
    }
  }
  ```
- **Respons Error (422 Unprocessable Entity):**
  ```json
  {
    "message": "Data yang diberikan tidak valid.",
    "errors": {
      "email": ["Email sudah terdaftar."]
    }
  }
  ```

### 1.2 Login Pengguna
- **Method & URL:** `POST /api/login`
- **Akses:** Publik
- **Body (JSON):**
  | Parameter | Tipe | Wajib | Keterangan |
  |---|---|---|---|
  | `email` | string | Ya | Email terdaftar |
  | `password` | string | Ya | Password akun |
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Login berhasil.",
    "data": {
      "token": "1|abcde12345tokenstring...",
      "user": {
        "id_user": 2,
        "nama": "Warga Demo",
        "email": "warga@kelurahan.test",
        "role": "warga"
      }
    }
  }
  ```
- **Respons Error (401 Unauthorized):**
  ```json
  {
    "message": "Email atau password salah."
  }
  ```

### 1.3 Logout Pengguna
- **Method & URL:** `POST /api/logout`
- **Akses:** Terautentikasi (Bearer Token)
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Berhasil logout.",
    "data": null
  }
  ```

---

## 2. Modul Jenis Surat (Publik)

### 2.1 Daftar Jenis Surat Aktif
- **Method & URL:** `GET /api/jenis-surat`
- **Akses:** Publik
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Daftar jenis surat aktif berhasil diambil.",
    "data": [
      {
        "id_jenis_surat": 1,
        "nama_surat": "Surat Keterangan Domisili",
        "deskripsi": "Surat keterangan tempat tinggal warga di kelurahan.",
        "persyaratan": "1. Foto KTP atau Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW",
        "aktif": true,
        "created_at": "2026-10-23T11:14:41.000000Z",
        "updated_at": "2026-10-23T11:14:41.000000Z"
      }
    ]
  }
  ```

### 2.2 Detail Jenis Surat Aktif
- **Method & URL:** `GET /api/jenis-surat/{id}`
- **Akses:** Publik
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Detail jenis surat berhasil diambil.",
    "data": {
      "id_jenis_surat": 1,
      "nama_surat": "Surat Keterangan Domisili",
      "deskripsi": "Surat keterangan tempat tinggal warga di kelurahan.",
      "persyaratan": "1. Foto KTP atau Kartu Keluarga (KK)\n2. Surat Pengantar RT/RW",
      "aktif": true,
      "created_at": "2026-10-23T11:14:41.000000Z",
      "updated_at": "2026-10-23T11:14:41.000000Z"
    }
  }
  ```
- **Respons Error (404 Not Found):**
  ```json
  {
    "message": "Jenis surat tidak ditemukan atau berstatus nonaktif."
  }
  ```

---

## 3. Modul Pengajuan Surat

### 3.1 Daftar Pengajuan
- **Method & URL:** `GET /api/pengajuan`
- **Query Parameter:** `?status=Menunggu|Diproses|Disetujui|Ditolak` (opsional)
- **Akses:** Warga (melihat miliknya) / Admin (melihat semua)
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Daftar pengajuan berhasil diambil.",
    "data": [
      {
        "id_pengajuan": 1,
        "id_user": 2,
        "id_jenis_surat": 1,
        "tanggal_pengajuan": "2026-11-03T10:00:00.000000Z",
        "status": "Menunggu",
        "catatan": null,
        "created_at": "2026-11-03T10:00:00.000000Z",
        "updated_at": "2026-11-03T10:00:00.000000Z",
        "jenis_surat": {
          "id_jenis_surat": 1,
          "nama_surat": "Surat Keterangan Domisili",
          "aktif": true
        },
        "dokumen": []
      }
    ]
  }
  ```

### 3.2 Membuat Pengajuan Baru
- **Method & URL:** `POST /api/pengajuan`
- **Akses:** Khusus Warga (Admin ditolak 403)
- **Body (JSON):**
  | Parameter | Tipe | Wajib | Keterangan |
  |---|---|---|---|
  | `id_jenis_surat` | integer | Ya | Harus merujuk jenis surat yang aktif |
- **Respons Sukses (201 Created):**
  ```json
  {
    "message": "Pengajuan berhasil dibuat.",
    "data": {
      "id_pengajuan": 1,
      "id_user": 2,
      "id_jenis_surat": 1,
      "tanggal_pengajuan": "2026-11-03T10:00:00.000000Z",
      "status": "Menunggu",
      "catatan": null,
      "jenis_surat": { ... },
      "dokumen": []
    }
  }
  ```

### 3.3 Detail Pengajuan
- **Method & URL:** `GET /api/pengajuan/{id}`
- **Akses:** Pemilik Pengajuan atau Admin (Warga lain ditolak 403)
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Detail pengajuan berhasil diambil.",
    "data": {
      "id_pengajuan": 1,
      "id_user": 2,
      "id_jenis_surat": 1,
      "tanggal_pengajuan": "2026-11-03T10:00:00.000000Z",
      "status": "Menunggu",
      "catatan": null,
      "jenis_surat": { ... },
      "dokumen": [
        {
          "id_dokumen": 1,
          "id_pengajuan": 1,
          "nama_dokumen": "KTP Asli",
          "url_unduh": "http://127.0.0.1:8000/api/dokumen/1",
          "created_at": "2026-11-03T10:05:00.000000Z"
        }
      ]
    }
  }
  ```

---

## 4. Modul Dokumen Persyaratan

### 4.1 Upload Dokumen
- **Method & URL:** `POST /api/pengajuan/{id}/dokumen`
- **Akses:** Khusus Warga Pemilik Pengajuan (Status Menunggu / Diproses)
- **Content-Type:** `multipart/form-data`
- **Body:**
  | Parameter | Tipe | Wajib | Keterangan |
  |---|---|---|---|
  | `nama_dokumen` | string | Ya | Maksimal 150 karakter |
  | `file` | file | Ya | Tipe: PDF, JPG, JPEG, PNG. Maksimal 2 MB |
- **Respons Sukses (201 Created):**
  ```json
  {
    "message": "Dokumen berhasil diunggah.",
    "data": {
      "id_dokumen": 1,
      "id_pengajuan": 1,
      "nama_dokumen": "KTP Asli",
      "url_unduh": "http://127.0.0.1:8000/api/dokumen/1",
      "created_at": "2026-11-03T10:05:00.000000Z"
    }
  }
  ```

### 4.2 Daftar Dokumen Pengajuan
- **Method & URL:** `GET /api/pengajuan/{id}/dokumen`
- **Akses:** Pemilik Pengajuan atau Admin (Warga lain ditolak 403)
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Daftar dokumen berhasil diambil.",
    "data": [
      {
        "id_dokumen": 1,
        "id_pengajuan": 1,
        "nama_dokumen": "KTP Asli",
        "url_unduh": "http://127.0.0.1:8000/api/dokumen/1",
        "created_at": "2026-11-03T10:05:00.000000Z"
      }
    ]
  }
  ```

### 4.3 Mengunduh Dokumen Privat
- **Method & URL:** `GET /api/dokumen/{id}`
- **Akses:** Pemilik Pengajuan atau Admin (Warga lain 403, tanpa token 401)
- **Respons:** File binary stream (PDF/Gambar) dengan nama file yang disesuaikan.

---

## 5. Modul Admin

### 5.1 Ringkasan Status Pengajuan
- **Method & URL:** `GET /api/admin/ringkasan`
- **Akses:** Admin
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Ringkasan pengajuan berhasil diambil.",
    "data": {
      "Menunggu": 5,
      "Diproses": 2,
      "Disetujui": 8,
      "Ditolak": 1,
      "total": 16
    }
  }
  ```

### 5.2 Perbarui Status & Catatan Pengajuan
- **Method & URL:** `PATCH /api/admin/pengajuan/{id}/status`
- **Akses:** Admin
- **Body (JSON):**
  | Parameter | Tipe | Wajib | Keterangan |
  |---|---|---|---|
  | `status` | string | Ya | Nilai: `Diproses`, `Disetujui`, atau `Ditolak` |
  | `catatan` | string | Kondisional | Wajib jika status `Ditolak`, opsional jika lainnya |
- **Respons Sukses (200 OK):**
  ```json
  {
    "message": "Status pengajuan berhasil diperbarui.",
    "data": {
      "id_pengajuan": 1,
      "status": "Disetujui",
      "catatan": "Berkas lengkap dan telah disetujui."
    }
  }
  ```

### 5.3 Kelola Jenis Surat (Admin)
- `GET /api/admin/jenis-surat`: Menampilkan semua jenis surat (termasuk yang nonaktif).
- `POST /api/admin/jenis-surat`: Menambah jenis surat baru (`nama_surat`, `persyaratan`, `deskripsi`).
- `PUT|PATCH /api/admin/jenis-surat/{id}`: Mengubah nama, persyaratan, atau deskripsi.
- `PATCH /api/admin/jenis-surat/{id}/aktif`: Mengubah status aktif (`{"aktif": true|false}`).
- *Catatan: Tidak ada endpoint penghapusan permanen (DELETE).*
