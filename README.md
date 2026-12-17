# Point of Sale (POS) System

Sistem POS (Point of Sale) modern untuk mengelola transaksi penjualan, produk, stok, laporan, dan kasir secara mudah dan efisien. Project ini dibangun menggunakan **Laravel 13** dan membutuhkan **PHP versi 8.4** (atau minimal PHP 8.3).

---

## 🛠️ Persiapan Sistem (Prerequisites)

Sebelum menjalankan project, pastikan perangkat Anda telah terinstal tools berikut:

1. **PHP (versi 8.4 atau minimal 8.3)**
   - Pastikan extension php seperti `pdo_mysql`, `mbstring`, `openssl`, `xml`, dan `curl` sudah diaktifkan.
2. **Composer** (Dependency Manager untuk PHP).
3. **Database Server** (MySQL / MariaDB via Laragon, XAMPP, atau sejenisnya).
4. **Web Browser** terupdate.

---

## 🚀 Langkah-Langkah Menjalankan Project

Ikuti langkah-langkah di bawah ini untuk memulai project di lokal komputer Anda:

### 1. Clone atau Buka Folder Project
Pastikan Anda sudah berada di direktori project:
```bash
cd c:\laragon\www\learn\my-pos
```

### 2. Instalasi Dependency PHP
Jalankan perintah berikut untuk mengunduh semua library/packages yang dibutuhkan oleh Laravel:
```bash
composer install
```

### 3. Duplikat File Environment
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
*(Di Windows PowerShell atau Command Prompt, Anda bisa menyalinnya secara manual atau gunakan perintah `copy .env.example .env`)*.

### 4. Generate Application Key
Generate key keamanan untuk aplikasi Laravel:
```bash
php artisan key:generate
```

### 5. Konfigurasi Database
Buka file `.env` yang baru dibuat menggunakan text editor Anda, lalu sesuaikan bagian database berikut dengan server lokal Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```
*Catatan: Buatlah sebuah database kosong di MySQL dengan nama yang sesuai dengan isi `DB_DATABASE` (misal: `my_pos`).*

### 6. Jalankan Migrasi Database dan Seeders
Jalankan perintah ini untuk membuat tabel-tabel di database beserta data awal/bawaan (jika ada):
```bash
php artisan migrate
```
Jika project Anda memiliki data contoh/dummy, jalankan juga:
```bash
php artisan db:seed
```

### 7. Menjalankan Server Lokal
Jalankan development server Laravel menggunakan Artisan:
```bash
php artisan serve
```
Setelah server berjalan, Anda dapat mengakses aplikasi di web browser Anda melalui alamat:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**
