# Rancangan Sistem Informasi Manajemen Inventaris Infrastruktur TI Ruang CBT FK Unand

Dokumen ini merangkum rancangan sistem inventaris untuk **Ruang CBT/UTBK Fakultas Kedokteran Universitas Andalas (FK Unand)** yang diselaraskan dengan ketentuan **Tugas Besar Peserta Magang Laboratorium TKITI**.

---

## 1. Tujuan & Kesesuaian Ketentuan Tugas Besar

| Ketentuan Tugas Besar | Rancangan pada Sistem Ini |
|---|---|
| Tema: Inventaris Infrastruktur TI di Kampus | Inventaris perangkat TI di **Lab 1**, **Lab 2**, dan **Server Room** Ruang CBT FK Unand |
| 2 Peran (Role) | **Admin** (Teknisi/Penanggung Jawab Lab) & **User** (Aslab/Pengawas/Petugas Cek) |
| Login & Logout (Password Hash) | Autentikasi berbasis session/token dengan password ter-hash (`bcrypt` / `argon2`) |
| Dashboard | Ringkasan kesiapan PC per ruang ujian, jumlah perangkat per status, & daftar kendala aktif |
| 3 Modul CRUD (di luar Login & Dashboard) | 1. **Ruangan**, 2. **Inventaris Perangkat TI**, 3. **Pengecekan & Pemeliharaan** |
| Database | **MySQL** atau **PostgreSQL** |
| Deployment | 1 VM di **Proxmox** dari Aslab TKITI |

---

## 2. Ruang Lingkup Ruangan & Perangkat

### A. Pembagian Ruangan & Layout Meja/Bilik (Pola B)
1. **Lab 1 (Ruang Ujian CBT 1)** — **25 meja × 2 bilik bersekat = kapasitas 50 komputer** + CCTV, WiFi/Access Point, dan jalur kabel jaringan.
2. **Lab 2 (Ruang Ujian CBT 2)** — **25 meja × 2 bilik bersekat = kapasitas 50 komputer** + CCTV, WiFi/Access Point, dan jalur kabel jaringan.
3. **Server Room** — Server lokal CBT, Switch, Router, Access Point, serta perangkat pendukung daya (**UPS / Stabilizer**).

**Konvensi Penomoran Posisi Komputer (Pola B — Per Meja):**
* Setiap lab terdiri dari **Meja 01 s.d. Meja 25**, dan tiap meja memiliki **Bilik 1** dan **Bilik 2** (dipisahkan sekat).
* Contoh kode lokasi/posisi: `L1-M01-B1` (Lab 1, Meja 01, Bilik 1), `L1-M01-B2` (Lab 1, Meja 01, Bilik 2), hingga `L1-M25-B2` dan `L2-M25-B2`.
* Dengan mencatat `no_meja` dan `no_bilik`, jika terjadi gangguan listrik/jaringan di satu meja (misal Meja 05), kedua bilik di meja tersebut langsung teridentifikasi.

### B. Kategori & Status Perangkat
* **Kategori Perangkat:**
  * `Komputer / PC Klien`
  * `Server Lokal CBT`
  * `Perangkat Jaringan` (Switch, Router, Access Point / WiFi)
  * `Kabel & Infrastruktur Jaringan`
  * `Keamanan & Monitoring` (CCTV)
  * `Daya & Pendukung` (UPS / Stabilizer)
* **Status Kondisi Perangkat:**
  * `Baik` — Siap digunakan untuk ujian CBT/UTBK.
  * `Rusak Ringan` — Masih bisa menyala/dipakai sementara namun perlu perbaikan (misal mouse/headset bermasalah).
  * `Rusak Berat` — Tidak dapat digunakan untuk ujian, perlu perbaikan besar atau penggantian.
  * `Sedang Diperbaiki` — Sedang dalam proses penanganan oleh teknisi.
  * `Diganti / Afkir` *(opsional)* — Unit lama yang sudah diganti agar riwayat aset tetap tercatat.

> [!TIP]
> Untuk perangkat non-meja seperti **CCTV**, **Access Point**, atau **kabel jaringan**, biarkan `no_meja` dan `no_bilik` kosong (`NULL`), lalu gunakan kolom `jumlah` (default `1`) dan `lokasi_detail` (misal `Rack Server`, `Plafon Depan`, atau `Jalur Meja 01-12`) agar tetap rapi dalam satu tabel inventaris.

---

## 3. Rancangan Fitur & 3 Modul CRUD

### Fitur Wajib Dasar
1. **Autentikasi (`Login` & `Logout`)**
   * Validasi username/email dan password ter-hash.
   * Proteksi rute berdasarkan role (`Admin` vs `User`).
2. **Dashboard Kesiapan CBT**
   * Kartu ringkasan total perangkat, jumlah perangkat `Baik`, `Rusak Ringan`, `Rusak Berat`, dan `Sedang Diperbaiki`.
   * Indikator kesiapan ruang ujian (contoh: *Lab 1: 48/50 Komputer Siap Pakai*).
   * Daftar laporan kerusakan terbaru yang belum selesai ditangani.

### Tiga Modul CRUD Utama

#### Modul 1: Manajemen Ruangan
Mengelola daftar lokasi/ruangan infrastruktur CBT (`Lab 1`, `Lab 2`, `Server Room`).
* **Create:** Tambah ruangan baru (kode ruang, nama ruang, jumlah meja, kapasitas komputer/bilik, keterangan).
* **Read:** Lihat daftar ruangan beserta jumlah meja, kapasitas, & total perangkat terpasang.
* **Update:** Ubah nama ruangan, jumlah meja, kapasitas, atau keterangan.
* **Delete:** Hapus data ruangan (dengan validasi jika masih memiliki perangkat).

#### Modul 2: Manajemen Inventaris Perangkat TI
Mengelola seluruh aset TI di Ruang CBT.
* **Create:** Tambah perangkat baru (nama, kategori, merk/spesifikasi, kode aset, ruangan, `no_meja` [1–25], `no_bilik` [1/2], `lokasi_detail` [untuk non-meja / label `L1-M01-B1`], IP address *(opsional)*, tahun pengadaan, jumlah, kondisi).
* **Read:** Daftar perangkat lengkap dengan **pencarian** dan **filter** (berdasarkan Ruangan, Nomor Meja, Kategori, atau Status Kondisi).
* **Update:** Edit informasi perangkat atau ubah kondisi perangkat.
* **Delete:** Hapus data perangkat.

#### Modul 3: Pengecekan & Pemeliharaan
Mencatat hasil pengecekan rutin sebelum/sesudah ujian serta proses perbaikan atau penggantian perangkat.
* **Create:** Catat hasil pengecekan / laporan kerusakan (pilih perangkat, kondisi temuan, deskripsi keluhan, tanggal cek).
* **Read:** Lihat riwayat pengecekan & status perbaikan per perangkat atau per ruangan.
* **Update:** Perbarui tindakan (`Perbaikan`, `Ganti Komponen`, `Ganti Unit`, `Normal / Tidak Ada Masalah`), status penanganan (`Menunggu`, `Diproses`, `Selesai`), catatan teknisi, dan tanggal selesai.
* **Delete:** Hapus entri log pengecekan jika terjadi salah input.

> [!IMPORTANT]
> Saat laporan kerusakan dibuat (status `Menunggu`/`Diproses`), status perangkat pada Modul 2 sebaiknya otomatis berubah menjadi `Rusak Ringan`/`Rusak Berat`/`Sedang Diperbaiki`, dan kembali menjadi `Baik` ketika penanganan berstatus `Selesai`.

---

## 4. Matriks Hak Akses (Admin vs User)

| Modul / Fitur | Admin (Teknisi / Penanggung Jawab) | User (Aslab / Pengawas / Petugas Cek) |
|---|---|---|
| Login, Logout & Dashboard | Ya | Ya |
| **Modul 1: Ruangan** | **CRUD Penuh** (Create, Read, Update, Delete) | **Read Only** (Lihat daftar & detail ruang) |
| **Modul 2: Inventaris Perangkat** | **CRUD Penuh** (Create, Read, Update, Delete) | **Read Only** (Lihat, cari, & filter perangkat) |
| **Modul 3: Pengecekan & Pemeliharaan** | **CRUD Penuh** + Update Tindakan & Status Selesai | **CRUD Terbatas** (Buat laporan cek/rusak, lihat, edit/hapus laporan miliknya selama belum diproses) |

---

## 5. Rancangan Database (ERD & Struktur Tabel)

### Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ pemeliharaan : "mencatat / menangani"
    ruangan ||--o{ perangkat : "menempatkan"
    perangkat ||--o{ pemeliharaan : "memiliki riwayat"

    users {
        int id PK
        varchar nama
        varchar username UK
        varchar password_hash
        enum role
        datetime created_at
    }

    ruangan {
        int id PK
        varchar kode_ruang UK
        varchar nama_ruang
        int jumlah_meja
        int kapasitas
        text keterangan
        datetime created_at
    }

    perangkat {
        int id PK
        int ruangan_id FK
        varchar kode_aset UK
        varchar nama_perangkat
        varchar kategori
        text merk_spesifikasi
        int no_meja
        int no_bilik
        varchar lokasi_detail
        varchar ip_address
        year tahun_pengadaan
        int jumlah
        enum kondisi
        text catatan
        datetime updated_at
    }

    pemeliharaan {
        int id PK
        int perangkat_id FK
        int user_id FK
        date tanggal_cek
        enum kondisi_temuan
        text keluhan
        enum tindakan
        enum status_penanganan
        text catatan_teknisi
        date tanggal_selesai
        datetime created_at
    }
```

### Rincian Nilai `ENUM` & Penomoran Lokasi (Pola B)
* `users.role`: `'admin'`, `'user'`
* `perangkat.kondisi`: `'Baik'`, `'Rusak Ringan'`, `'Rusak Berat'`, `'Sedang Diperbaiki'`, `'Diganti'`
* `perangkat.no_meja` & `perangkat.no_bilik`: `no_meja` bernilai `1`–`25`, `no_bilik` bernilai `1` atau `2` (kosong/`NULL` untuk perangkat non-meja seperti Server, Switch, Router, CCTV, AP).
* `perangkat.lokasi_detail`: Label gabungan seperti `'L1-M01-B1'` atau deskripsi posisi non-meja seperti `'Rack Server'` / `'Plafon Depan'`.
* `pemeliharaan.kondisi_temuan`: `'Baik'`, `'Rusak Ringan'`, `'Rusak Berat'`
* `pemeliharaan.tindakan`: `'Tidak Ada'`, `'Perbaikan'`, `'Ganti Komponen'`, `'Ganti Unit'`
* `pemeliharaan.status_penanganan`: `'Menunggu'`, `'Diproses'`, `'Selesai'`

---

## 6. Alur Pengecekan & Penanganan Perangkat

```mermaid
flowchart TD
    A["Petugas / User Cek Perangkat di Lab 1, Lab 2, atau Server Room"] --> B{"Apakah Kondisi Baik?"}
    B -- "Ya" --> C["Catat Pengecekan Normal (Status: Selesai, Kondisi: Baik)"]
    B -- "Tidak (Rusak)" --> D["Buat Laporan Kerusakan (Rusak Ringan / Rusak Berat)"]
    D --> E["Admin Terima Laporan & Ubah Status Perangkat jadi Sedang Diperbaiki"]
    E --> F{"Tindakan Penanganan"}
    F -- "Bisa Diperbaiki" --> G["Lakukan Perbaikan / Ganti Komponen"]
    F -- "Tidak Bisa Diperbaiki" --> H["Ganti Unit Baru & Tandai Unit Lama"]
    G --> I["Tandai Penanganan Selesai & Kondisi Perangkat Kembali Baik"]
    H --> I
```

---

## 7. Checklist Teknis, Deployment Proxmox & Tugas Besar

### A. Persiapan Teknis & Deployment (Proxmox)
- [ ] Tentukan Tech Stack yang paling dikuasai (contoh: **Laravel + MySQL**, **Express/Node.js + PostgreSQL**, atau **Django/Flask + PostgreSQL**).
- [ ] Catat detail VM Proxmox dari Aslab: **IP Address**, **OS** (Ubuntu/Debian), **user SSH**, **port yang dibuka**, dan **RAM/Storage**.
- [ ] Konfigurasi database (MySQL/PostgreSQL) dan simpan kredensial di file `.env` (jangan di-hardcode).
- [ ] Siapkan Web Server / Reverse Proxy (**Nginx** atau **Apache**) dan process manager (**PHP-FPM** / **PM2** / **systemd**).
- [ ] Uji akses aplikasi dari luar VM (browser) dan pastikan login admin/user serta seluruh CRUD berjalan lancar.

### B. Checklist Administrasi Tugas Besar TKITI
- [ ] **Mentoring 1:** Validasi rancangan 3 modul, ERD, dan tech stack bersama mentor (isi tabel log & minta tanda tangan).
- [ ] **Mentoring 2:** Review implementasi fitur CRUD, autentikasi hash, dan role Admin/User.
- [ ] **Mentoring 3:** Review hasil deployment di VM Proxmox dan persiapan presentasi.
- [ ] **Laporan TB:** Susun sesuai template resmi (masukkan ERD, flowchart, deskripsi modul, dan bukti screenshot aplikasi + proses deployment).
- [ ] **PPT Presentasi:** Siapkan demo alur sistem, penjelasan arsitektur kode, dan penjelasan langkah deployment di VM Proxmox.
