# Sistem Informasi Rekam Medis Digital Klinik K-One Animal Care

## Deskripsi

Sistem Informasi Rekam Medis Digital (SIMRD) adalah aplikasi berbasis web yang dirancang untuk mengelola data pasien, rekam medis, inventaris obat, dan transaksi di klinik hewan. Sistem ini bertujuan untuk menggantikan pencatatan manual dengan sistem digital yang lebih efisien, akurat, dan mudah diakses.

## Fitur Utama

### 1. Manajemen Pengguna & Akses

- **Multi-Role System**: Terdapat tiga level akses pengguna:
  - **Staff**: Manajemen data pasien, obat, terapi, dan transaksi.
  - **Dokter**: Input dan update rekam medis, diagnosis, dan treatment plan.
  - **Admin**: Manajemen pengguna, data master, dan konfigurasi sistem.
- **Autentikasi**: Login aman dengan email dan password.

### 2. Manajemen Pasien

- **Registrasi Pasien**: Pendaftaran hewan peliharaan baru dengan detail lengkap (nama, jenis, ras, usia, warna, dll).
- **Data Pemilik**: Informasi detail pemilik hewan.
- **Riwayat Pasien**: Akses cepat ke seluruh riwayat rekam medis setiap hewan.

### 3. Rekam Medis Digital

- **Wizard-Based Input**: Proses input rekam medis yang terstruktur dalam 6 langkah:
  1. Pemeriksaan Umum (Anamnesis, Suhu, Berat Badan)
  2. Pemeriksaan Fisik
  3. Diagnosis
  4. Treatment Plan
  5. Resep Obat
  6. Pemeriksaan Lanjutan
- **Draft & Resume**: Kemampuan menyimpan draft rekam medis dan melanjutkannya nanti.
- **History Tracking**: Pencatatan riwayat pemeriksaan untuk setiap kunjungan.

### 4. Manajemen Inventaris Obat

- **CRUD Obat**: Manajemen data obat dengan informasi lengkap (nama, satuan, harga, stok, tanggal expired).
- **Stok Otomatis**: Stok obat berkurang secara otomatis saat digunakan dalam resep.
- **Notifikasi Expired**: Peringatan untuk obat yang mendekati tanggal kadaluwarsa.

### 5. Manajemen Tindakan

- **CRUD Tindakan**: Manajemen daftar tindakan medis yang tersedia (vaksinasi, operasi, dll).
- **Harga Standar**: Penetapan harga dasar untuk setiap tindakan.

### 6. Transaksi & Pembayaran

- **Kasir**: Interface untuk mencatat transaksi pembayaran.
- **Detail Tagihan**: Rincian biaya dari tindakan, obat, dan jasa lainnya.
- **History Transaksi**: Pencatatan riwayat pembayaran.

## Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Frontend**: Vue 3, Bootstrap 5
- **Database**: MySQL
- **Tools**: DataTables.js, FontAwesome

## Instalasi

### Prasyarat

- PHP >= 8.2
- MySQL >= 8.0
- Composer
- Node.js & NPM

### Langkah Instalasi

1. Clone repository:

   ```bash
   git clone <repository-url>
   cd Sistem-Rekam-Medis-Digital
   ```

2. Install dependencies:

   ```bash
   composer install
   npm install
   ```

3. Konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

   Edit file `.env` sesuai dengan konfigurasi database Anda:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Generate application key:

   ```bash
   php artisan key:generate
   ```

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Seed database (opsional):

   ```bash
   php artisan db:seed
   ```

7. Start development server:

   ```bash
   php artisan serve
   ```

8. Compile assets:
   ```bash
   npm run dev
   ```

## Struktur Proyek

```
Sistem-Rekam-Medis-Digital/
├── app/                    # Source code aplikasi
├── bootstrap/              # Bootstrap Laravel
├── config/                 # Konfigurasi aplikasi
├── database/               # Migrations dan seeders
├── public/                 # File publik (CSS, JS, images)
├── resources/              # Frontend assets (Vue components, views)
├── routes/                 # Definisi routes
├── storage/                # Storage files
└── vendor/                 # Composer dependencies
```

## Penggunaan

1. Akses aplikasi di browser: `http://localhost:8000`
2. Login dengan akun:
   - Email: `[EMAIL_ADDRESS]`
   - Password: `password`

## Kontribusi

Silakan ikuti kontribusi guidelines yang berlaku.

## Lisensi

MIT License
