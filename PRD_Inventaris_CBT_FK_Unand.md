# Product Requirements Document (PRD)
# SIM-CBT FK Unand — Sistem Informasi Manajemen Inventaris Infrastruktur TI Ruang CBT

| Metadata Dokumen | Keterangan |
|---|---|
| **Nama Produk** | **SIM-CBT FK Unand** (Sistem Informasi Manajemen Inventaris Infrastruktur TI Ruang CBT) |
| **Konteks Akademik** | Tugas Besar Peserta Magang Laboratorium TKITI — Departemen Sistem Informasi, Universitas Andalas |
| **Objek Sistem** | Ruang CBT/UTBK Fakultas Kedokteran Universitas Andalas (Lab 1, Lab 2, dan Server Room) |
| **Versi Dokumen** | 1.0 (Selaras dengan implementasi web aktual) |
| **Tanggal** | 11 Desember 2026 |
| **Tech Stack** | Laravel 10 (PHP 8.2), MySQL (`tkiti_inventaris`), Blade + Tailwind CSS, PHPUnit |

---

## 1. Latar Belakang & Tujuan Produk

### 1.1 Latar Belakang
Ruang CBT/UTBK Fakultas Kedokteran Universitas Andalas (FK Unand) memiliki 2 ruang ujian utama (**Lab 1** dan **Lab 2** dengan kapasitas masing-masing 50 komputer peserta menggunakan penataan **Pola B: 25 meja × 2 bilik bersekat**) serta 1 **Server Room** yang menampung server lokal CBT, core router, managed switch, CCTV, Access Point, jalur kabel jaringan, dan UPS/Stabilizer.

Sebelum maupun **saat ujian berlangsung**, Aslab bertugas sebagai pengawas lapangan bersama dokter/pengawas di ruang CBT untuk memastikan setiap komputer klien dan perangkat pendukung siap pakai, memantau kondisi bilik secara langsung, serta melaporkan kendala kepada teknisi lab agar segera ditangani. Tanpa sistem terpusat, pencatatan posisi meja/bilik, status kesiapan ruangan, dan riwayat perbaikan sulit dipantau secara cepat.

### 1.2 Tujuan Produk
1. Menyediakan **dashboard kesiapan ruang ujian** yang langsung menampilkan jumlah komputer siap pakai per ruangan (mis. *Lab 1: 48/50 Komputer Siap Pakai*) dan daftar kerusakan yang belum tertangani.
2. Menerapkan **konvensi lokasi Pola B** (`no_meja` 1–25 dan `no_bilik` 1–2, kode `L1-M01-B1`) agar gangguan pada satu meja langsung mengidentifikasi kedua bilik di meja tersebut, sekaligus mengakomodasi perangkat non-meja dalam satu tabel inventaris.
3. Memisahkan wewenang secara tegas antara **Admin (Teknisi/Penanggung Jawab Lab)** dan **User (Aslab / Pengawas Ujian)**.
4. Mengotomatisasi sinkronisasi kondisi perangkat ketika laporan pengecekan/kerusakan dibuat, diproses, dan diselesaikan.
5. Memenuhi seluruh ketentuan Tugas Besar Magang Lab TKITI (Login/Logout ter-hash, 2 Role, Dashboard, 3 Modul CRUD, Database relasional, dan kesiapan deployment di 1 VM Proxmox).

---

## 2. Pengguna & Matriks Hak Akses (RBAC)

Sistem memiliki **2 peran (role)** yang diatur melalui middleware `auth`, `guest`, `role:admin` (`EnsureUserHasRole`), dan otorisasi pemilik tiket pada controller:

| Peran | Deskripsi Pengguna | Tujuan Penggunaan |
|---|---|---|
| **Admin** (`admin`) | Teknisi / Penanggung Jawab Lab CBT | Mengelola master ruangan, inventaris perangkat TI, dan menindaklanjuti seluruh laporan kerusakan hingga selesai. |
| **User** (`user`) | Aslab / Pengawas Ujian (bersama Dokter/Pengawas di ruang CBT) | Memantau kesiapan lab & perangkat sebelum ujian, mendampingi pengawasan saat ujian berlangsung, dan langsung melaporkan kendala perangkat per meja/bilik. |

### Matriks Hak Akses per Fitur

| Fitur / Modul | Admin (`role = 'admin'`) | User (`role = 'user'`) |
|---|---|---|
| **Autentikasi** (`/login`, `/logout`, `/register`) | Ya | Ya (pendaftar baru otomatis mendapat role `user`) |
| **Dashboard Kesiapan** (`/dashboard`) | Ya | Ya |
| **Modul 1: Ruangan CBT** (`/ruangan`) | **CRUD Penuh** (Create, Read, Update, Delete + lihat denah Pola B) | **Read Only** (lihat daftar, detail ruang, & denah Pola B; aksi tulis ditolak `403`) |
| **Modul 2: Perangkat TI** (`/perangkat`) | **CRUD Penuh** (Create, Read, Update, Delete + filter per ruangan) | **Read Only** (lihat per ruangan, cari/filter, buka detail; aksi tulis ditolak `403`) |
| **Modul 3: Pengecekan & Perbaikan** (`/pemeliharaan`) | **CRUD Penuh** atas seluruh catatan + mengisi `tindakan`, `status_penanganan`, `catatan_teknisi`, dan `tanggal_selesai` | **CRUD Terbatas**: buat catatan cek/kerusakan, lihat semua/miliknya, serta edit/hapus **hanya miliknya sendiri selama berstatus `Menunggu`** (`403` jika milik orang lain atau sudah `Diproses`/`Selesai`) |

---

## 3. Arsitektur & Sistem Desain Antarmuka

- **Arsitektur Aplikasi:** Monolith MVC Laravel (`routes/web.php` → `app/Http/Controllers/*` → `app/Models/*` → `resources/views/*`).
- **Navigasi:** **Top Navigation Bar** horizontal responsif dengan 4 menu utama (`Dashboard`, `Ruangan CBT`, `Perangkat TI`, `Pengecekan & Perbaikan`), info pengguna aktif, tombol `Keluar`, dan menu dropdown untuk layar kecil.
- **Identitas Visual (Blush Pink, Sage Matcha & Warm Cream Editorial):**
  - Latar belakang bernuansa cream (`#FCF7F4`) dengan pola grid halus.
  - Aksen primer **Blush Rose** (`#E15888`, `#FCEAF0`) dan aksen sekunder **Sage Matcha** (`#687E4E`, `#E6F0DA`).
  - Tipografi: *Playfair Display* (judul editorial italic), *Plus Jakarta Sans* (UI & keterbacaan), dan *JetBrains Mono* (kode aset, IP address, kode posisi `L1-M01-B1`).
  - Tata letak daftar data menggunakan **pengelompokan per ruangan** dan **kartu horizontal 3 kolom** yang ringkas (menampilkan nama & status pada daftar, sedangkan atribut teknis lengkap berada di halaman Detail).

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### 4.1 Autentikasi & Keamanan Sesi (`AuthController`)
- **FR-AUTH-01 (Login):** Pengguna masuk menggunakan **Username atau Email** dan **Password** pada halaman `/login` dengan form yang minimalis (`autocomplete="off"`).
- **FR-AUTH-02 (Hashing Password):** Seluruh password disimpan dalam bentuk hash **bcrypt** (`Hash::make` / cast `'hashed'`).
- **FR-AUTH-03 (Proteksi Kegagalan Login):** Jika kredensial salah, sistem menampilkan pesan error generik (*"Username/email atau password yang Anda masukkan salah."*) dan **mengosongkan kembali kedua input** (`login` dan `password`) agar tidak meninggalkan jejak username di komputer lab bersama.
- **FR-AUTH-04 (Rate Limiting / Anti Brute-Force):** Login dibatasi maksimal **5 percobaan gagal dalam 60 detik** per kombinasi `login|IP` menggunakan Laravel `RateLimiter`. Percobaan ke-6 diblokir sementara dengan pesan hitung mundur detik.
- **FR-AUTH-05 (Register & Logout):** Halaman `/register` membuat akun baru dengan role terkunci `'user'`. Tombol keluar (`POST /logout`) menghapus sesi, menginvalidasi session ID, dan meregenerasi CSRF token.

### 4.2 Dashboard Kesiapan CBT (`DashboardController`)
- **FR-DASH-01 (KPI Kondisi Perangkat):** Menampilkan 5 kartu ringkasan: **Total Perangkat** (beserta total unit aktif), **Kondisi Baik**, **Rusak Ringan**, **Rusak Berat**, dan **Sedang Diperbaiki**.
- **FR-DASH-02 (Indikator Kesiapan per Ruangan):**
  - Untuk ruang ujian berkapasitas meja (`kapasitas > 0`, seperti Lab 1 dan Lab 2), menghitung unit `'Komputer / PC Klien'` berstatus `'Baik'` dibandingkan kapasitas ruangan (mis. `48/50 Komputer Siap Pakai`), persentase kesiapan, progress bar, dan jumlah kendala aktif.
  - Untuk ruangan infrastruktur non-meja (`kapasitas = 0`, seperti Server Room), menghitung rasio perangkat berstatus `'Baik'` dibanding total perangkat aktif di ruangan tersebut.
- **FR-DASH-03 (Daftar Kendala Aktif):** Menampilkan maksimal 8 laporan kerusakan terbaru dengan status `Menunggu` atau `Diproses`, lengkap dengan tautan langsung ke detail penanganan.

### 4.3 Modul 1 — Manajemen Ruangan CBT (`RuanganController`)
- **FR-RNG-01 (Daftar & Pencarian):** Menampilkan daftar ruangan beserta `kode_ruang`, `nama_ruang`, `jumlah_meja`, `kapasitas`, total aset terpasang, indikator kesiapan, serta pencarian berdasarkan kode, nama, atau keterangan.
- **FR-RNG-02 (Tambah & Edit — Admin Only):** Mengelola `kode_ruang` (unik, otomatis uppercase), `nama_ruang`, `jumlah_meja` (0–100), `kapasitas` (0–500), dan `keterangan`.
- **FR-RNG-03 (Denah Meja & Bilik Pola B):** Pada halaman detail ruangan (`/ruangan/{id}`), jika `jumlah_meja > 0`, sistem merender grid visual **Meja 01 s.d. Meja N**, masing-masing berisi slot **Bilik 1 (`B1`)** dan **Bilik 2 (`B2`)** dengan pewarnaan status kondisi:
  - Jika salah satu bilik bermasalah, kartu meja otomatis ditandai badge **`Perlu Cek`**.
  - Klik kotak `B1`/`B2` terisi membuka halaman Detail perangkat tersebut (`/perangkat/{id}`).
  - Klik kotak kosong bagi Admin menampilkan `+ Isi` yang langsung mengarah ke form tambah perangkat dengan `ruangan_id`, `no_meja`, dan `no_bilik` terisi otomatis.
- **FR-RNG-04 (Daftar Perangkat Non-Meja):** Di bawah denah, menampilkan perangkat non-meja di ruangan tersebut (CCTV, Access Point, jalur kabel, atau seluruh perangkat pada Server Room).
- **FR-RNG-05 (Validasi Hapus):** Penghapusan ruangan ditolak jika ruangan masih memiliki perangkat terdaftar (`restrictOnDelete` + validasi controller dengan pesan error).

### 4.4 Modul 2 — Inventaris Perangkat TI (`PerangkatController`)
- **FR-PRG-01 (Kategorisasi per Ruangan & Kartu Minimalis):**
  - Halaman awal `/perangkat` menampilkan kartu pilihan ruangan (**Lab 1**, **Lab 2**, **Server Room**, serta **Semua Ruangan**) dengan ringkasan jumlah perangkat & kendala, serta kolom pencarian cepat.
  - Ketika ruangan dipilih (atau pencarian/filter aktif), sistem menampilkan daftar kartu **3 kolom horizontal** yang minimalis (hanya menampilkan **Nama Perangkat**, badge **Kondisi**, tombol **Detail**, dan tombol **Hapus** bagi Admin—sedangkan tombol **Edit** berada di halaman Detail).
- **FR-PRG-02 (Pencarian & Filter Lengkap):** Mendukung pencarian (`kode_aset`, `nama_perangkat`, `merk_spesifikasi`, `lokasi_detail`, `ip_address`) serta filter **Ruangan**, **Nomor Meja** (`1`–`25` atau `Non-Meja`), **Kategori** (6 kategori), dan **Kondisi** (5 kondisi).
- **FR-PRG-03 (Tambah & Edit dengan Aturan Pola B — Admin Only):**
  - Mendukung 6 kategori: `Komputer / PC Klien`, `Server Lokal CBT`, `Perangkat Jaringan`, `Kabel & Infrastruktur Jaringan`, `Keamanan & Monitoring`, dan `Daya & Pendukung`.
  - Mendukung 5 kondisi: `Baik`, `Rusak Ringan`, `Rusak Berat`, `Sedang Diperbaiki`, `Diganti`.
  - Jika `no_meja` diisi, `no_bilik` wajib diisi (dan sebaliknya).
  - Tidak memperbolehkan pengisian `no_meja`/`no_bilik` pada ruangan dengan `jumlah_meja = 0` (mis. Server Room) atau melebihi batas `jumlah_meja` ruangan.
  - Mencegah bentrok posisi meja/bilik antar perangkat aktif (`kondisi != 'Diganti'`).
  - Otomatis membentuk `lokasi_detail` berformat `{KODE_RUANG}-M{01..25}-B{1|2}` (mis. `L1-M05-B2`) jika dibiarkan kosong saat meja & bilik dipilih.
- **FR-PRG-04 (Detail Perangkat):** Menampilkan seluruh metadata aset (kode aset, kategori, ruangan, posisi, IP address, tahun pengadaan, jumlah unit, merk & spesifikasi, catatan) beserta riwayat pengecekan & pemeliharaan terkait dan tombol pintas `+ Catat Pengecekan / Lapor Kerusakan`.

### 4.5 Modul 3 — Pengecekan & Pemeliharaan (`PemeliharaanController`)
- **FR-PML-01 (Kategorisasi per Ruangan & Filter):**
  - Halaman awal `/pemeliharaan` menampilkan kartu ruangan (**Lab 1**, **Lab 2**, **Server Room**, **Semua Ruangan**) dengan jumlah total catatan dan jumlah laporan aktif (`Menunggu`/`Diproses`).
  - Pengguna role `user` memiliki toggle `Semua Laporan` dan `Laporan Saya`.
  - Daftar log ditampilkan dalam grid **kartu horizontal 3 kolom** yang ringkas (Nama Perangkat, badge Status Penanganan, badge Kondisi Temuan, tombol `Detail`, dan `Hapus` bila berhak).
  - Mendukung filter berdasarkan **Ruangan**, **Perangkat**, **Kondisi Temuan**, dan **Status Penanganan**.
- **FR-PML-02 (Pencatatan Cek & Laporan Kerusakan):**
  - Jika `kondisi_temuan = 'Baik'`: deskripsi keluhan bersifat opsional (otomatis terisi catatan pengecekan rutin bila kosong), dan untuk User status langsung menjadi **`Selesai`** (`tindakan = 'Tidak Ada'`, `tanggal_selesai = tanggal_cek`).
  - Jika `kondisi_temuan` adalah `'Rusak Ringan'` atau `'Rusak Berat'`: deskripsi `keluhan` wajib diisi, dan untuk User status awal menjadi **`Menunggu`**.
- **FR-PML-03 (Penanganan oleh Admin):** Admin dapat memperbarui `tindakan` (`Tidak Ada`, `Perbaikan`, `Ganti Komponen`, `Ganti Unit`), `status_penanganan` (`Menunggu`, `Diproses`, `Selesai`), `tanggal_selesai` (otomatis tanggal hari ini saat `Selesai` bila kosong), `catatan_teknisi`, serta opsi menandai unit sebagai `Diganti` jika `tindakan = 'Ganti Unit'` dan `status_penanganan = 'Selesai'`.
- **FR-PML-04 (Sinkronisasi Otomatis Kondisi Perangkat):** Setiap penyimpanan atau pembaruan log pengecekan otomatis memperbarui kolom `perangkat.kondisi`:
  - `status_penanganan = 'Menunggu'` → `perangkat.kondisi = kondisi_temuan` (`Baik` / `Rusak Ringan` / `Rusak Berat`).
  - `status_penanganan = 'Diproses'` → `perangkat.kondisi = 'Sedang Diperbaiki'`.
  - `status_penanganan = 'Selesai'` → `perangkat.kondisi = 'Baik'` (atau `'Diganti'` bila opsi afkir dicentang saat `Ganti Unit`).

---

## 5. Rancangan Basis Data (Skema Tabel & Relasi)

### 5.1 Entity-Relationship Diagram (ERD)
```mermaid
erDiagram
    users ||--o{ pemeliharaan : "mencatat"
    ruangan ||--o{ perangkat : "menempatkan"
    perangkat ||--o{ pemeliharaan : "memiliki riwayat"

    users {
        bigint id PK
        varchar name
        varchar username UK
        varchar email UK
        varchar password
        enum role "admin | user"
        varchar unit_kerja
        timestamps created_at_updated_at
    }

    ruangan {
        bigint id PK
        varchar kode_ruang UK
        varchar nama_ruang
        smallint jumlah_meja
        smallint kapasitas
        text keterangan
        timestamps created_at_updated_at
    }

    perangkat {
        bigint id PK
        bigint ruangan_id FK
        varchar kode_aset UK
        varchar nama_perangkat
        enum kategori
        text merk_spesifikasi
        tinyint no_meja
        tinyint no_bilik
        varchar lokasi_detail
        varchar ip_address
        year tahun_pengadaan
        int jumlah
        enum kondisi
        text catatan
        timestamps created_at_updated_at
    }

    pemeliharaan {
        bigint id PK
        bigint perangkat_id FK
        bigint user_id FK
        date tanggal_cek
        enum kondisi_temuan
        text keluhan
        enum tindakan
        enum status_penanganan
        text catatan_teknisi
        date tanggal_selesai
        timestamps created_at_updated_at
    }
```

### 5.2 Aturan Integritas Referensial
- `perangkat.ruangan_id` → `ruangan.id` (`RESTRICT ON DELETE`) — mencegah ruangan terhapus saat masih berisi perangkat.
- `pemeliharaan.perangkat_id` → `perangkat.id` (`CASCADE ON DELETE`) — log pemeliharaan ikut terhapus saat perangkat dihapus.
- `pemeliharaan.user_id` → `users.id` (`CASCADE ON DELETE`).

---

## 6. Data Awal (Seeder `DatabaseSeeder`)

1. **Akun Pengguna Default** (password seluruh akun demo: `password123`, tersimpan dalam hash `bcrypt`):
   - `admin` (`admin@cbt-fk.unand.ac.id`) — Role `admin` (Teknisi Lab CBT FK Unand)
   - `aslab1` (`aslab1@cbt-fk.unand.ac.id`) — Role `user` (Aslab Petugas Cek 1)
   - `pengawas` (`pengawas@cbt-fk.unand.ac.id`) — Role `user` (Pengawas Ujian CBT)
2. **Ruangan:**
   - `L1` — Lab 1 (Ruang Ujian CBT 1): `jumlah_meja = 25`, `kapasitas = 50`
   - `L2` — Lab 2 (Ruang Ujian CBT 2): `jumlah_meja = 25`, `kapasitas = 50`
   - `SRV` — Server Room: `jumlah_meja = 0`, `kapasitas = 0`
3. **Perangkat (Total 113 Aset):**
   - **Lab 1:** 50 PC Klien (`L1-M01-B1` s.d. `L1-M25-B2`: 48 `Baik`, 1 `Rusak Ringan` di `L1-M05-B1`, 1 `Sedang Diperbaiki` di `L1-M12-B2`) + 4 perangkat non-meja (2 CCTV, 1 Access Point, 1 jalur kabel UTP 25 titik).
   - **Lab 2:** 50 PC Klien (`L2-M01-B1` s.d. `L2-M25-B2`: 49 `Baik`, 1 `Rusak Berat` di `L2-M08-B1`) + 3 perangkat non-meja (1 CCTV, 1 Access Point kondisi `Rusak Ringan`, 1 jalur kabel UTP 25 titik).
   - **Server Room:** 6 perangkat inti (Server Lokal CBT Utama, Server Lokal CBT Cadangan, Core Router, Managed Switch Distribusi 2 unit, UPS Rackmount & Stabilizer 2 unit, CCTV Server Room).
4. **Log Pemeliharaan:** 7 entri awal yang merepresentasikan kondisi `Diproses`, `Menunggu`, dan `Selesai`.

---

## 7. Kebutuhan Non-Fungsional & Pengujian

### 7.1 Keamanan & Keandalan
- Semua rute aplikasi (kecuali `/login` dan `/register`) wajib melewati middleware `auth`.
- Seluruh form dilindungi token CSRF (`@csrf`).
- Validasi input sisi server lengkap termasuk format IPv4/IPv6, rentang tahun pengadaan, validasi meja/bilik berpasangan, dan pencegahan slot duplikat.
- Kredensial database dikelola melalui file `.env` (tidak di-hardcode di kode sumber).

### 7.2 Pengujian Otomatis (`PHPUnit`)
- Cakupan uji pada `tests/Feature/SimTkitiTest.php` dan `ExampleTest.php`: **10 skenario uji (154 assertions)** meliputi:
  - Redirect guest ke `/login`, login via `username` dan `email`, verifikasi hash `bcrypt`, serta logout.
  - Pengosongan kolom input saat gagal login dan proteksi rate limiting setelah 5 percobaan gagal.
  - Registrasi pengguna baru ber-role `user`.
  - Tampilan Dashboard kesiapan ruang CBT untuk Admin & User.
  - CRUD Ruangan (Admin) vs Read Only (User) serta blokir hapus ruangan berisi perangkat.
  - CRUD Perangkat Pola B (Admin), pencegahan bentrok slot aktif, perangkat non-meja, serta Read Only (User).
  - Alur Pengecekan & Pemeliharaan (normal otomatis `Selesai`, kerusakan sinkron ke `Rusak Ringan`/`Rusak Berat` → `Sedang Diperbaiki` → `Baik`, serta pembatasan edit/hapus milik sendiri saat `Menunggu`).
  - Verifikasi penuh `DatabaseSeeder` dan rendering seluruh halaman.

### 7.3 Target Deployment (VM Proxmox TKITI)
- **Web Server:** Nginx / Apache dengan PHP-FPM (`>= 8.1`) mengarah ke direktori `public/`.
- **Database:** MySQL / MariaDB pada VM yang sama dengan kredensial pada `.env` (`APP_ENV=production`, `APP_DEBUG=false`).
- **Inisialisasi Produksi:** `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --seed`, `php artisan config:cache`, dan pengaturan izin tulis direktori `storage/` serta `bootstrap/cache/`.
