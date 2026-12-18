# LAPORAN MAGANG
**LABORATORIUM TATA KELOLA DAN INFRASTRUKTUR TEKNOLOGI INFORMASI (TKITI)**  
**DEPARTEMEN SISTEM INFORMASI**  
**FAKULTAS TEKNOLOGI INFORMASI**  
**UNIVERSITAS ANDALAS**  
**2026**

> [!NOTE]
> Dokumen ini disusun mengikuti struktur template laporan resmi Laboratorium TKITI, berdasarkan *Product Requirements Document (PRD)* dan kondisi aktual sistem **SIM-CBT FK Unand** yang telah diimplementasikan. Bagian bertanda `[...]` (seperti nama mahasiswa, NIM, dosen/aslab pembimbing, serta tangkapan layar) dapat langsung disesuaikan dan diisi sebelum dicetak atau dikumpulkan.

---

## KATA PENGANTAR

Puji syukur ke hadirat Allah SWT atas rahmat dan karunia-Nya sehingga penulis dapat menyelesaikan kegiatan magang di Laboratorium Tata Kelola dan Infrastruktur Teknologi Informasi (TKITI), Departemen Sistem Informasi, Fakultas Teknologi Informasi, Universitas Andalas, beserta penyusunan laporan magang yang berjudul **"Sistem Informasi Manajemen Inventaris dan Pemeliharaan Infrastruktur TI Ruang CBT/UTBK Fakultas Kedokteran Universitas Andalas (SIM-CBT FK Unand)"**.

Laporan ini disusun sebagai bentuk pertanggungjawaban pelaksanaan tugas besar magang yang mencakup perancangan, pembangunan aplikasi web berbasis Laravel dan MySQL, serta perancangan *deployment* pada Virtual Machine (VM) di lingkungan virtualisasi Proxmox. Sistem ini dirancang untuk membantu Teknisi Lab dan Asisten Laboratorium (Aslab) / Pengawas Ujian dalam memantau kesiapan komputer klien dan perangkat pendukung sebelum maupun saat ujian berbasis komputer (*Computer-Based Test*) berlangsung bersama dokter/pengawas.

Penulis mengucapkan terima kasih kepada:
1. Kepala Laboratorium TKITI Departemen Sistem Informasi FTI Universitas Andalas beserta seluruh jajaran pengelola laboratorium.
2. Kakak tingkat dan Asisten Laboratorium (Aslab) pembimbing yang telah memberikan arahan, masukan, serta pendampingan selama kegiatan magang berlangsung.
3. Rekan-rekan sesama peserta magang yang telah berkolaborasi dan bertukar pikiran selama proses pengembangan sistem.

Penulis menyadari laporan ini masih memiliki keterbatasan. Oleh karena itu, kritik dan saran yang membangun sangat diharapkan demi penyempurnaan sistem di masa mendatang.

Padang, Desember 2026  

Penulis  
`[Nama Mahasiswa]`  
`[NIM]`

---

## DAFTAR ISI

- **KATA PENGANTAR**
- **DAFTAR ISI**
- **BAB I PENDAHULUAN**
  - 1.1 Latar Belakang
  - 1.2 Rumusan Masalah
  - 1.3 Tujuan
  - 1.4 Batasan Masalah
  - 1.5 Manfaat
- **BAB II LANDASAN TEORI**
  - 2.1 Infrastruktur Teknologi Informasi
  - 2.2 Inventaris dan Manajemen Aset TI
  - 2.3 Virtualisasi dan Proxmox
  - 2.4 Teknologi Web dan Database yang Dipakai
- **BAB III ANALISIS DAN PERANCANGAN**
  - 3.1 Analisis Kebutuhan (Kebutuhan Admin dan User)
  - 3.2 Rancangan Tampilan (Login, Dashboard, dan Modul)
- **BAB IV IMPLEMENTASI DAN PEMBAHASAN**
  - 4.1 Implementasi Website (Login, Dashboard, 3 Modul, disertai Tangkapan Layar)
  - 4.2 Deployment di Proxmox (Spesifikasi VM, Langkah Pemasangan, Konfigurasi)
- **BAB V KESIMPULAN**
  - 5.1 Kesimpulan
  - 5.2 Saran
- **DAFTAR PUSTAKA**
- **LAMPIRAN**
  - 1. File Mentoring

---

## BAB I  
## PENDAHULUAN

### 1.1 Latar Belakang
Pelaksanaan ujian berbasis komputer (*Computer-Based Test* / CBT maupun UTBK) di Fakultas Kedokteran Universitas Andalas (FK Unand) menuntut tingkat keandalan infrastruktur teknologi informasi yang sangat tinggi. Ruang CBT FK Unand terdiri atas dua ruang ujian utama, yaitu **Lab 1** dan **Lab 2** yang masing-masing menampung 50 unit komputer peserta dengan tata letak **25 meja × 2 bilik bersekat**, serta satu **Server Room** yang menaungi server lokal CBT, *core router*, *managed switch*, perangkat jaringan, CCTV, dan sistem catu daya cadangan (UPS/Stabilizer).

Sebelum maupun saat ujian berlangsung, Aslab bertugas sebagai pengawas lapangan bersama dokter/pengawas untuk memastikan seluruh komputer klien dan perangkat pendukung siap digunakan, serta segera melaporkan apabila terjadi kendala teknis di bilik tertentu. Tanpa sistem pencatatan yang terpusat, penelusuran lokasi meja/bilik yang bermasalah, pemantauan kesiapan ruangan secara *real-time*, dan riwayat perbaikan perangkat oleh teknisi sulit dilakukan secara cepat dan akurat.

Oleh karena itu, dibangun **SIM-CBT FK Unand**, sebuah aplikasi web manajemen inventaris dan pemeliharaan infrastruktur TI yang memisahkan wewenang antara **Admin (Teknisi / Penanggung Jawab Lab)** dan **User (Aslab / Pengawas Ujian)**, serta disiapkan untuk berjalan pada satu *Virtual Machine* (VM) di server Proxmox Laboratorium TKITI.

### 1.2 Rumusan Masalah
Berdasarkan latar belakang tersebut, rumusan masalah dalam kegiatan magang ini adalah:
1. Bagaimana merancang dan membangun sistem inventaris terpusat yang memetakan seluruh perangkat TI ruang CBT FK Unand berdasarkan ruangan serta posisi meja dan bilik peserta?
2. Bagaimana menyajikan informasi kesiapan ruangan, grafik kondisi perangkat, dan laporan kendala aktif secara ringkas pada halaman dashboard?
3. Bagaimana memisahkan hak akses antara **Admin (Teknisi Lab)** dan **User (Aslab / Pengawas Ujian)** serta menyinkronkan status kondisi dan catatan perangkat secara otomatis dengan log pengecekan dan perbaikan?
4. Bagaimana menyiapkan konfigurasi *deployment* aplikasi dan basis data agar dapat dijalankan pada satu VM Proxmox?

### 1.3 Tujuan
Tujuan dari pelaksanaan magang dan pengembangan sistem ini adalah:
1. Membangun aplikasi web **SIM-CBT FK Unand** menggunakan framework Laravel 10 dan basis data MySQL.
2. Menyediakan dashboard kesiapan ruang ujian yang menampilkan ringkasan KPI, *slide preview* per ruangan, grafik distribusi kondisi dan kesiapan ruangan, serta daftar kendala yang belum selesai ditangani.
3. Mengimplementasikan tiga modul utama (Ruangan CBT beserta denah meja/bilik, Perangkat TI per ruangan, dan Pengecekan & Perbaikan) dengan pembatasan hak akses berbasis peran (*Role-Based Access Control*).
4. Menyusun rancangan dan langkah *deployment* sistem pada satu VM Proxmox berbasis Linux Ubuntu Server.

### 1.4 Batasan Masalah
Agar pengembangan sistem tetap terarah, batasan masalah ditetapkan sebagai berikut:
1. Cakupan inventaris berfokus pada infrastruktur TI Ruang CBT FK Unand yang meliputi **Lab 1** (50 PC klien dan perangkat pendukung), **Lab 2** (50 PC klien dan perangkat pendukung), serta **Server Room** (server lokal, jaringan, UPS, dan CCTV), dengan total 113 aset awal.
2. Sistem memiliki dua tingkat peran pengguna, yaitu **Admin** (Teknisi / Penanggung Jawab Lab) dan **User** (Aslab / Pengawas Ujian).
3. Aplikasi tidak terhubung langsung dengan mesin ujian CBT eksternal maupun *monitoring* SNMP perangkat secara otomatis; perubahan kondisi perangkat digerakkan oleh pencatatan pengecekan/pelaporan dan tindak lanjut teknisi.
4. *Deployment* ditujukan untuk lingkungan server internal menggunakan satu Virtual Machine (VM) pada Proxmox.

### 1.5 Manfaat
1. **Bagi Teknisi / Penanggung Jawab Lab (Admin):** Mempermudah pengelolaan data master ruangan, inventaris perangkat TI, penelusuran riwayat perbaikan, serta penanganan laporan kerusakan secara terstruktur.
2. **Bagi Aslab / Pengawas Ujian (User):** Mempermudah pemantauan kesiapan ruang ujian sebelum sesi dimulai dan mempercepat pelaporan kendala perangkat per bilik saat ujian berlangsung bersama dokter/pengawas.
3. **Bagi Laboratorium TKITI:** Menjadi dokumentasi dan implementasi nyata tata kelola infrastruktur TI serta pemanfaatan virtualisasi Proxmox untuk layanan web internal.

---

## BAB II  
## LANDASAN TEORI

### 2.1 Infrastruktur Teknologi Informasi
Infrastruktur teknologi informasi merupakan sekumpulan komponen perangkat keras, perangkat lunak, jaringan komunikasi, fasilitas fisik, dan layanan pendukung yang menjadi fondasi operasional suatu organisasi. Dalam konteks ruang ujian CBT FK Unand, infrastruktur TI mencakup komputer klien peserta (*workstation*), server lokal aplikasi ujian, perangkat jaringan (*core router*, *managed switch*, *access point*, dan kabel UTP), sistem keamanan (CCTV), serta sistem pendukung daya listrik (UPS dan stabilizer).

### 2.2 Inventaris dan Manajemen Aset TI
Manajemen aset TI (*IT Asset Management*) adalah proses pencatatan, pemantauan, pemeliharaan, dan evaluasi siklus hidup seluruh aset TI dalam organisasi. Pencatatan inventaris yang baik memuat kode aset unik, kategori perangkat, spesifikasi teknis, lokasi penempatan yang presisi (ruangan, nomor meja, nomor bilik), tahun pengadaan, serta status kondisi terkini. Integrasi antara data inventaris dan log pemeliharaan memastikan setiap gangguan tercatat dan riwayat penanganan setiap unit dapat ditelusuri kembali.

### 2.3 Virtualisasi dan Proxmox
Virtualisasi memungkinkan satu perangkat keras server fisik dibagi menjadi beberapa lingkungan terisolasi yang disebut *Virtual Machine* (VM) melalui perangkat lunak *hypervisor*. **Proxmox Virtual Environment (Proxmox VE)** adalah platform virtualisasi sumber terbuka berbasis Debian Linux yang menggabungkan hypervisor **KVM** (*Kernel-based Virtual Machine*) untuk VM penuh dan **LXC** untuk kontainer, lengkap dengan antarmuka web terpusat untuk mengelola CPU, RAM, penyimpanan, dan jaringan virtual.

### 2.4 Teknologi Web dan Database yang Dipakai
Pengembangan aplikasi **SIM-CBT FK Unand** menggunakan tumpukan teknologi berikut:
1. **PHP 8.2 & Laravel 10:** Framework web MVC (*Model-View-Controller*) yang menyediakan sistem *routing*, *middleware* autentikasi dan otorisasi, Eloquent ORM, validasi server-side, proteksi CSRF, serta *hashing* password menggunakan **Bcrypt**.
2. **MySQL 8.0 / MariaDB:** Sistem manajemen basis data relasional (RDBMS) untuk menyimpan tabel `users`, `ruangan`, `perangkat`, dan `pemeliharaan` beserta relasi *foreign key*.
3. **Blade Template Engine & Tailwind CSS:** Digunakan untuk membangun antarmuka web yang responsif, konsisten, dan ringan, dilengkapi grafik SVG interaktif tanpa ketergantungan pada layanan eksternal (*offline-ready*).
4. **PHPUnit:** Framework pengujian otomatis bawaan Laravel untuk memverifikasi alur autentikasi, otorisasi peran, validasi data, serta sinkronisasi kondisi perangkat.

---

## BAB III  
## ANALISIS DAN PERANCANGAN

### 3.1 Analisis Kebutuhan (Kebutuhan Admin dan User)
Sistem membagi pengguna ke dalam **2 peran utama** melalui mekanisme autentikasi (`auth`, `guest`), middleware peran (`EnsureUserHasRole`), dan otorisasi pemilik laporan pada controller:

#### 1. Kebutuhan Admin (Teknisi / Penanggung Jawab Lab CBT)
Admin bertanggung jawab penuh atas tata kelola data master dan penyelesaian kendala teknis:
- Mengelola data **Ruangan CBT** (tambah, ubah, hapus ruangan, serta melihat denah meja dan bilik). Sistem mencegah penghapusan ruangan apabila masih terdapat perangkat terdaftar di dalamnya.
- Mengelola data **Perangkat TI** (tambah, ubah, hapus perangkat pada tiap ruangan) dengan validasi otomatis posisi meja/bilik agar tidak terjadi duplikasi unit pada satu bilik yang sama.
- Menindaklanjuti seluruh laporan pada modul **Pengecekan & Perbaikan** dengan mengisi tindakan penanganan (`Tidak Ada`, `Perbaikan`, `Ganti Komponen`, `Ganti Unit`), status penanganan (`Menunggu`, `Diproses`, `Selesai`), catatan teknisi, dan tanggal selesai.
- Pada tindakan **`Ganti Unit`**, admin dapat memperbarui merk/spesifikasi serta tahun pengadaan secara opsional tanpa perlu mengubah kode aset dan nama perangkat yang melekat pada lokasi meja dan bilik.

#### 2. Kebutuhan User (Aslab / Pengawas Ujian)
User berperan sebagai Asisten Laboratorium yang mendampingi dokter/pengawas di ruang ujian sebelum dan selama ujian berlangsung:
- Memantau **Dashboard Kesiapan** untuk melihat jumlah PC siap pakai di Lab 1, Lab 2, dan kondisi Server Room.
- Melihat daftar **Ruangan CBT** dan **Denah Meja & Bilik** secara *read-only* (klik bilik terisi untuk melihat detail perangkat atau langsung melapor jika ada kendala saat ujian berlangsung).
- Melihat daftar dan detail **Perangkat TI** per ruangan secara *read-only*.
- Membuat laporan **Pengecekan & Perbaikan** (pengecekan rutin kondisi `Baik` yang otomatis berstatus `Selesai`, atau laporan kendala `Rusak Ringan` / `Rusak Berat` yang otomatis berstatus `Menunggu`).
- Mengubah atau menghapus laporan **hanya miliknya sendiri selama masih berstatus `Menunggu`**; laporan yang sudah ditangani teknisi (`Diproses` atau `Selesai`) atau milik pengguna lain tidak dapat diubah/dihapus oleh User.

#### 3. Skema Basis Data Relasional
Sistem menggunakan 4 tabel utama yang saling berelasi:
1. `users`: menyimpan akun pengguna (`id`, `name`, `username` [unik], `email` [unik], `password` [bcrypt], `role` [`admin`/`user`], `unit_kerja`).
2. `ruangan`: menyimpan ruang CBT (`id`, `kode_ruang` [unik], `nama_ruang`, `jumlah_meja`, `kapasitas`, `keterangan`).
3. `perangkat`: menyimpan seluruh aset TI (`id`, `ruangan_id` [FK ke `ruangan.id` dengan `RESTRICT ON DELETE`], `kode_aset` [unik], `nama_perangkat`, `kategori`, `merk_spesifikasi`, `no_meja`, `no_bilik`, `lokasi_detail`, `ip_address`, `tahun_pengadaan`, `jumlah`, `kondisi`, `catatan`).
4. `pemeliharaan`: menyimpan log pengecekan dan perbaikan (`id`, `perangkat_id` [FK ke `perangkat.id` dengan `CASCADE ON DELETE`], `user_id` [FK ke `users.id` dengan `CASCADE ON DELETE`], `tanggal_cek`, `kondisi_temuan`, `keluhan`, `tindakan`, `status_penanganan`, `catatan_teknisi`, `tanggal_selesai`).

```mermaid
erDiagram
    users ||--o{ pemeliharaan : "mencatat"
    ruangan ||--o{ perangkat : "menempatkan"
    perangkat ||--o{ pemeliharaan : "memiliki riwayat"
```

### 3.2 Rancangan Tampilan (Login, Dashboard, dan Modul)
Seluruh antarmuka dirancang dengan konsep minimalis, bersih, dan bernuansa lembut (*soft pink & matcha green*) dengan navigasi atas yang ringkas (`Dashboard`, `Ruangan CBT`, `Perangkat TI`, `Pengecekan & Perbaikan`):
1. **Halaman Login & Registrasi:**
   - Form login minimalis tanpa daftar akun demo terbuka di layar. Mendukung masuk menggunakan **Username atau Email** dan **Password** (`autocomplete="off"`).
   - Bila kredensial salah, sistem menampilkan pesan kesalahan generik dan mengosongkan kedua kolom input untuk mencegah kebocoran informasi di komputer lab bersama, disertai pembatasan percobaan gagal (*rate limiting* maksimal 5 kali).
   - Halaman registrasi mendaftarkan akun baru secara otomatis dengan peran `user` (Aslab / Pengawas).
2. **Halaman Dashboard:**
   - **Baris 1 (5 Kartu KPI):** Total Perangkat, Kondisi Baik, Rusak Ringan, Rusak Berat, dan Sedang Diperbaiki.
   - **Baris 2 (Tata Letak 2 Kolom):**
     - *Kolom Kiri:* **Slide Preview Ruang & Lab** dengan tombol panah kiri/kanan dan indikator titik untuk melihat kesiapan masing-masing ruangan (Lab 1, Lab 2, Server Room) beserta rincian kondisi per ruangan dan tautan ke denah meja.
     - *Kolom Kanan:* **Grafik Kondisi & Kesiapan** berupa *Donut Chart* proporsi kondisi seluruh perangkat dan *Horizontal Bar Chart* perbandingan persentase kesiapan antar ruangan.
   - **Baris 3:** Tabel **Daftar Laporan Kerusakan Belum Selesai Ditangani** (`Menunggu` dan `Diproses`).
3. **Modul 1 — Ruangan CBT:**
   - Daftar ruangan dengan ringkasan kapasitas, jumlah aset, dan kesiapan.
   - Halaman detail ruangan menampilkan **Denah Meja & Bilik Peserta** (25 meja × 2 bilik bersekat per lab). Bilik yang sudah terisi menampilkan status warna kondisi dan dapat diklik untuk membuka detail perangkat; bilik kosong bagi Admin menampilkan tombol `+ Isi`.
4. **Modul 2 — Perangkat TI:**
   - Dikelompokkan berdasarkan ruangan (Lab 1, Lab 2, Server Room) dengan fitur pencarian dan filter kondisi/meja.
   - Daftar perangkat tampil ringkas dalam **kartu 3 kolom horizontal** (nama perangkat, badge kondisi, tombol `Detail`, serta tombol `Hapus` khusus Admin). Tombol `Edit` ditempatkan di dalam halaman Detail Perangkat bersama riwayat pemeliharaan perangkat tersebut.
5. **Modul 3 — Pengecekan & Perbaikan:**
   - Log pengecekan dikelompokkan per ruangan, dilengkapi filter pencarian, status, dan toggle `Semua Laporan` / `Laporan Saya` bagi Aslab/Pengawas.
   - Form pelaporan otomatis menyinkronkan kolom `kondisi` dan `catatan` perangkat (mis. saat `Rusak Berat`, catatan perangkat otomatis berubah menjadi *"Tidak siap untuk ujian — ... "* dan kembali menjadi *"Siap digunakan untuk sesi ujian CBT/UTBK."* ketika seluruh log selesai ditangani).

---

## BAB IV  
## IMPLEMENTASI DAN PEMBAHASAN

### 4.1 Implementasi Website (Login, Dashboard, 3 Modul, disertai Tangkapan Layar)

#### 4.1.1 Implementasi Halaman Login dan Registrasi
Autentikasi dikelola oleh `AuthController` menggunakan `Hash::make()` (Bcrypt) saat pendaftaran dan `Auth::attempt()` saat login. Jika pengguna memasukkan `username` atau `email` yang salah, validasi gagal dan mengosongkan kembali kedua input (`login` dan `password`), sementara `RateLimiter` membatasi maksimal 5 kali percobaan gagal per kombinasi login dan alamat IP.

> `[Tangkapan Layar 4.1: Halaman Login SIM-CBT FK Unand]`

> `[Tangkapan Layar 4.2: Halaman Registrasi Akun Aslab / Pengawas]`

#### 4.1.2 Implementasi Halaman Dashboard
`DashboardController` menghitung jumlah perangkat per kondisi, persentase kesiapan tiap ruangan (`pc_siap / kapasitas`), rincian kondisi per ruangan (`Baik`, `Rusak Ringan`, `Rusak Berat`, `Sedang Diperbaiki`), serta daftar insiden terbuka (`Menunggu` dan `Diproses`). Pada tampilan *view*, ruangan ditampilkan dalam bentuk *carousel/slide* di sebelah kiri dan grafik SVG di sebelah kanan.

> `[Tangkapan Layar 4.3: Halaman Dashboard — KPI, Slide Ruangan, Grafik Kondisi, dan Daftar Kendala Aktif]`

#### 4.1.3 Implementasi Modul 1: Ruangan CBT & Denah Meja/Bilik
`RuanganController` menangani CRUD ruangan (khusus Admin) dan menyusun matriks 25 meja × 2 bilik pada halaman `show`. Setiap kotak bilik memetakan data perangkat berdasarkan `no_meja` dan `no_bilik`, sehingga Aslab/Pengawas dan Teknisi dapat langsung melihat letak komputer yang bermasalah saat ujian berlangsung.

> `[Tangkapan Layar 4.4: Halaman Daftar Ruangan CBT]`

> `[Tangkapan Layar 4.5: Halaman Detail Ruangan & Denah Meja/Bilik Peserta]`

#### 4.1.4 Implementasi Modul 2: Perangkat TI
`PerangkatController` menampilkan perangkat berdasarkan ruangan yang dipilih, lengkap dengan validasi ketat pada `validatePerangkat()`:
- Perangkat kategori `Komputer / PC Klien` pada ruang ujian (`jumlah_meja > 0`) wajib mengisi `no_meja`, `no_bilik`, dan `jumlah = 1`.
- Sistem menolak penambahan atau pemindahan perangkat ke posisi meja/bilik yang sudah ditempati unit lain agar tidak terjadi perhitungan ganda pada kapasitas lab.
- Halaman detail perangkat menampilkan spesifikasi lengkap, posisi lokasi, catatan status kesiapan terkini, serta riwayat pemeliharaan unit tersebut.

> `[Tangkapan Layar 4.6: Halaman Daftar Perangkat TI per Ruangan]`

> `[Tangkapan Layar 4.7: Halaman Detail Perangkat TI dan Riwayat Pengecekan]`

#### 4.1.5 Implementasi Modul 3: Pengecekan & Perbaikan
`PemeliharaanController` dan method `Perangkat::recalculateKondisiFromLogs()` menjaga konsistensi antara laporan dan status perangkat:
- Jika terdapat lebih dari satu laporan aktif pada perangkat yang sama, prioritas kondisi mengikuti urutan: `Diproses` → `Sedang Diperbaiki`, `Rusak Berat`, lalu `Rusak Ringan`.
- Kolom `catatan` perangkat ikut disinkronkan secara otomatis sesuai kondisi aktif sehingga tidak menampilkan keterangan "Siap digunakan" ketika unit sedang rusak.
- Pengujian otomatis menggunakan `php artisan test` terhadap **12 skenario uji (180 assertions)** pada `SimTkitiTest` dan `ExampleTest` berjalan dengan hasil **seluruhnya lulus (100% passed)**.

> `[Tangkapan Layar 4.8: Halaman Log Pengecekan & Perbaikan]`

> `[Tangkapan Layar 4.9: Halaman Penanganan Laporan oleh Admin (Teknisi)]`

---

### 4.2 Deployment di Proxmox (Spesifikasi VM, Langkah Pemasangan, Konfigurasi)

#### 4.2.1 Spesifikasi Virtual Machine (VM)
Untuk menjalankan aplikasi **SIM-CBT FK Unand** beserta basis data MySQL secara stabil dalam satu VM pada Proxmox VE, spesifikasi yang digunakan adalah sebagai berikut:
- **Sistem Operasi:** Ubuntu Server 22.04 LTS / 24.04 LTS (64-bit)
- **vCPU:** 2 Core
- **RAM:** 2 GB – 4 GB
- **Penyimpanan (Disk):** 20 GB – 32 GB (VirtIO SCSI)
- **Jaringan:** Bridge (`vmbr0`) dengan IP Statis pada jaringan lokal Lab/Kampus
- **Layanan Perangkat Lunak:** Nginx (Web Server), PHP 8.2-FPM, MySQL 8.0 / MariaDB, Composer, dan Git.

#### 4.2.2 Langkah Pemasangan di VM
1. **Membuat VM di Proxmox VE:** Unggah ISO Ubuntu Server, buat VM baru dengan spesifikasi di atas, lalu lakukan instalasi sistem operasi dan aktifkan OpenSSH Server.
2. **Instalasi Paket Server (*LEMP Stack*):**
   ```bash
   sudo apt update && sudo apt upgrade -y
   sudo apt install -y nginx mysql-server php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-curl php8.2-zip unzip git composer
   ```
3. **Menyiapkan Basis Data MySQL:**
   ```sql
   CREATE DATABASE tkiti_inventaris CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'tkiti_user'@'localhost' IDENTIFIED BY 'PasswordKuat123!';
   GRANT ALL PRIVILEGES ON tkiti_inventaris.* TO 'tkiti_user'@'localhost';
   FLUSH PRIVILEGES;
   ```
4. **Menempatkan Kode Aplikasi & Instalasi Dependensi:**
   ```bash
   cd /var/www
   sudo git clone <url-repositori-aplikasi> tkiti-inventaris
   cd /var/www/tkiti-inventaris
   composer install --no-dev --optimize-autoloader
   ```

#### 4.2.3 Konfigurasi Aplikasi dan Web Server
1. **Konfigurasi Environment (`.env`):**
   Salin `.env.example` menjadi `.env`, atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=http://<ip-vm-proxmox>`, serta sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`, lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
2. **Pengaturan Hak Akses Direktori:**
   ```bash
   sudo chown -R www-data:www-data /var/www/tkiti-inventaris/storage /var/www/tkiti-inventaris/bootstrap/cache
   sudo chmod -R 775 /var/www/tkiti-inventaris/storage /var/www/tkiti-inventaris/bootstrap/cache
   ```
3. **Konfigurasi Virtual Host Nginx (`/etc/nginx/sites-available/tkiti-inventaris`):**
   Arahkan `root` ke `/var/www/tkiti-inventaris/public`, teruskan permintaan `.php` ke socket `unix:/run/php/php8.2-fpm.sock`, aktifkan konfigurasi pada `sites-enabled`, lalu muat ulang layanan Nginx (`sudo systemctl reload nginx`).

---

## BAB V  
## KESIMPULAN

### 5.1 Kesimpulan
1. Aplikasi **SIM-CBT FK Unand** berhasil dibangun sesuai kebutuhan manajemen inventaris dan pemeliharaan infrastruktur TI Ruang CBT FK Unand dengan tiga modul terintegrasi: **Ruangan CBT**, **Perangkat TI**, dan **Pengecekan & Perbaikan**.
2. Pembagian peran antara **Admin (Teknisi / Penanggung Jawab Lab)** dan **User (Aslab / Pengawas Ujian)** berjalan efektif dalam memisahkan wewenang pengelolaan aset master dengan pemantauan serta pelaporan kendala saat ujian berlangsung bersama dokter/pengawas.
3. Dashboard interaktif dengan kartu KPI, *slide preview* ruangan, grafik kondisi dan kesiapan per ruangan, serta sinkronisasi otomatis status dan catatan perangkat membantu pengawasan kesiapan lab secara cepat dan akurat.
4. Seluruh fungsi utama aplikasi telah terverifikasi melalui pengujian otomatis (`PHPUnit`) dengan hasil **12 skenario uji (180 assertions) lulus seluruhnya**, serta siap dijalankan pada satu VM Proxmox berbasis LEMP Stack.

### 5.2 Saran
1. Menambahkan fitur ekspor laporan inventaris dan rekap pemeliharaan ke format PDF atau Excel untuk kebutuhan pelaporan berkala kepada pimpinan fakultas.
2. Mengintegrasikan notifikasi *real-time* (misalnya melalui Telegram Bot atau email internal) kepada Teknisi Lab setiap kali Aslab/Pengawas mengirimkan laporan `Rusak Berat` saat ujian berlangsung.
3. Menambahkan penjadwalan sesi ujian CBT sehingga catatan pengecekan pra-ujian dapat dikaitkan langsung dengan nama sesi ujian dan dokter pengawas yang bertugas.

---

## DAFTAR PUSTAKA

1. Laravel Documentation. (2024). *Laravel 10.x — The PHP Framework for Web Artisans*. Diakses dari https://laravel.com/docs/10.x
2. Proxmox Server Solutions GmbH. (2024). *Proxmox Virtual Environment Documentation*. Diakses dari https://pve.proxmox.com/pve-docs/
3. MySQL Documentation. (2024). *MySQL 8.0 Reference Manual*. Oracle Corporation. Diakses dari https://dev.mysql.com/doc/refman/8.0/en/
4. Tailwind Labs. (2024). *Tailwind CSS Documentation*. Diakses dari https://tailwindcss.com/docs
5. PHPUnit. (2024). *PHPUnit Manual — The PHP Testing Framework*. Diakses dari https://phpunit.de/documentation.html

---

## LAMPIRAN

### 1. File Mentoring
`[Lampirkan log/catatan bimbingan atau file mentoring bersama asisten laboratorium pembimbing pada bagian ini.]`
