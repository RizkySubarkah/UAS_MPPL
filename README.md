# Sistem Pelayanan Administrasi Digital Kelurahan

Aplikasi pelayanan administrasi surat menyurat kelurahan berbasis **Flutter (Mobile)** dan **Laravel (REST API)** dengan basis data **MySQL**.

---

## 1. Persyaratan Sistem
- **PHP** >= 8.2 (dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`, `curl`)
- **Composer** >= 2.0
- **MySQL** (misal via Laragon atau XAMPP)
- **Flutter SDK** >= 3.x & Android Studio / SDK

---

## 2. Pemasangan & Menjalankan Backend (Laravel)

1. **Masuk ke folder backend:**
   ```bash
   cd backend
   ```

2. **Pasang dependensi Composer:**
   ```bash
   composer install
   ```

3. **Salin environment template:**
   ```bash
   copy .env.example .env
   ```

4. **Buat Database MySQL:**
   - Buat database baru bernama `kelurahan_digital` di MySQL lokal Anda:
     ```sql
     CREATE DATABASE kelurahan_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan Migrasi & Seeder Database:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Jalankan Server Pengembangan:**
   ```bash
   php artisan serve --port=8000
   ```
   API akan berjalan di `http://127.0.0.1:8000/api`.

---

## 3. Akun Demo

Database seeder telah menyediakan dua akun demo awal:
- **Akun Petugas / Admin:**
  - Email: `admin@kelurahan.test`
  - Password: *Dapat dilihat pada file `.env` lokal Anda (`ADMIN_PASSWORD`)*
- **Akun Warga Demo:**
  - Email: `warga@kelurahan.test`
  - Password: *Dapat dilihat pada file `.env` lokal Anda (`WARGA_PASSWORD`)*

> **Catatan Keamanan:** Nilai password akun demo tidak disimpan di repositori Git dan dikonfigurasi secara lokal melalui file `.env`.

---

## 4. Menjalankan Pengujian Otomatis (Feature Test)

Pengujian otomatis backend diisolasi pada database pengujian terpisah (`kelurahan_digital_test`) sehingga aman dan tidak menyentuh database utama:

1. Buat database pengujian di MySQL (hanya sekali):
   ```sql
   CREATE DATABASE kelurahan_digital_test;
   ```
2. Jalankan rangkaian pengujian otomatis:
   ```bash
   php artisan test
   ```
   Atau dengan format terperinci:
   ```bash
   .\vendor\bin\phpunit --testdox
   ```

---

## 5. Dokumentasi API
Daftar seluruh endpoint, skema permintaan, dan contoh respons dapat dilihat pada dokumen:
- [`docs/API.md`](docs/API.md)
