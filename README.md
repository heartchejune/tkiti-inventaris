# SIM-CBT FK Unand — Sistem Informasi Manajemen Inventaris Infrastruktur TI Ruang CBT FK Unand

Aplikasi web Laravel untuk pengelolaan inventaris infrastruktur TI di **Lab 1**, **Lab 2** (layout Pola B: 25 meja × 2 bilik bersekat = 50 komputer/lab), dan **Server Room** Ruang CBT/UTBK Fakultas Kedokteran Universitas Andalas (Tugas Besar Magang Laboratorium TKITI).

## Fitur & Modul Utama
- **Autentikasi & Role (`Admin` vs `User`)**: Login menggunakan username atau email dengan password ter-hash (`bcrypt`), Logout, dan Register petugas cek.
- **Dashboard Kesiapan CBT**: Ringkasan perangkat per kondisi (`Baik`, `Rusak Ringan`, `Rusak Berat`, `Sedang Diperbaiki`), indikator kesiapan komputer per ruang ujian (misal *Lab 1: 48/50 Komputer Siap Pakai*), grafik distribusi kategori & kondisi, serta daftar kendala aktif.
- **Modul 1 — Manajemen Ruangan**: CRUD ruangan (Admin) & Read Only + Denah Pola B Meja 01–25 × Bilik 1–2 (Admin & User), validasi penghapusan jika ruangan masih memiliki perangkat.
- **Modul 2 — Inventaris Perangkat TI**: CRUD perangkat (Admin) & Read Only + pencarian/filter Ruangan, Nomor Meja, Kategori, dan Kondisi (Admin & User). Mendukung kode posisi Pola B (`L1-M01-B1`) serta perangkat non-meja (`CCTV`, `AP`, `Server`, `Switch`, `Router`, `Kabel`, `UPS`).
- **Modul 3 — Pengecekan & Pemeliharaan**: Catat pengecekan rutin normal (otomatis `Selesai`) maupun laporan kerusakan (otomatis menyinkronkan kondisi perangkat ke `Rusak Ringan`/`Rusak Berat`, `Sedang Diperbaiki` saat diproses, dan kembali `Baik` saat `Selesai`).

## Akun Demo (Seeder)
| Peran | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin (Teknisi Lab)** | `admin` | `admin@cbt-fk.unand.ac.id` | `password123` |
| **User (Aslab / Petugas Cek)** | `aslab1` | `aslab1@cbt-fk.unand.ac.id` | `password123` |
| **User (Pengawas)** | `pengawas` | `pengawas@cbt-fk.unand.ac.id` | `password123` |

## Cara Menjalankan di Lokal
1. Nyalakan **MySQL** (Laragon/XAMPP) dan buat database `tkiti_inventaris`.
2. Pastikan konfigurasi `.env` sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tkiti_inventaris
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migrasi, seeder, dan server lokal:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan serve
   ```
4. Buka di browser: `http://127.0.0.1:8000`

## Pengujian Otomatis
```bash
php artisan test
```
