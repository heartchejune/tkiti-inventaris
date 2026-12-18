# Panduan Deployment Docker Compose — SIM-CBT FK Unand

Panduan langkah demi langkah untuk men-deploy aplikasi **SIM-CBT FK Unand** (Laravel 10 + PHP 8.2-FPM + Nginx + MySQL 8.0) menggunakan **Docker Compose** pada Virtual Machine (VM) Proxmox melalui SSH.

## Prasyarat
1. **Docker** dan **Docker Compose** sudah terpasang di VM Ubuntu Server.
2. Anda sudah terhubung ke VM melalui SSH.

---

## Langkah Deployment di VM (Copy-Paste)

### 1. Clone atau update repository dari GitHub
```bash
git clone https://github.com/heartchejune/tkiti-inventaris.git
cd tkiti-inventaris
```
*(Jika folder sudah ada dan ingin mengambil update terbaru, cukup jalankan `cd tkiti-inventaris && git pull`.)*

### 2. Buat file `.env` di root proyek
Sesuaikan `DB_PASSWORD`, `APP_URL`, dan `APP_PORT` sesuai IP VM Proxmox Anda:

```bash
cat << 'EOF' > .env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:CHANGE_OR_GENERATE_WITH_OPENSSL
APP_URL=http://IP_VM_ANDA:8080
APP_PORT=8080
DB_DATABASE=tkiti_inventaris
DB_PASSWORD=tkiti_secret_123
EOF
```

Untuk menghasilkan `APP_KEY` yang valid secara cepat di VM:
```bash
sed -i "s|CHANGE_OR_GENERATE_WITH_OPENSSL|$(openssl rand -base64 32)|" .env
```

### 3. Build dan jalankan seluruh container
Perintah ini otomatis membangun container PHP-FPM Laravel, menyalakan MySQL 8.0, menjalankan `php artisan migrate --force` dan `DatabaseSeeder` (saat database masih kosong), serta menjalankan Nginx:

```bash
docker compose up -d --build
```

### 4. Cek status container dan log aplikasi
Pastikan ketiga container (`tkiti_db`, `tkiti_app`, `tkiti_web`) berstatus `Up` / `healthy`:
```bash
docker compose ps
```

Cek log aplikasi Laravel:
```bash
docker compose logs -n 30 app
```

### 5. Akses aplikasi di browser
Buka browser dan akses:
```text
http://<IP_VM_ANDA>:8080
```

Akun bawaan dari seeder (password seluruh akun demo: `password123`):
- **Admin (Teknisi Lab):** `admin`
- **User (Aslab / Pengawas):** `aslab1`

---

## Perintah Manajemen & Troubleshooting

- **Melihat log semua container secara real-time:**
  ```bash
  docker compose logs -f
  ```
- **Restart seluruh container:**
  ```bash
  docker compose restart
  ```
- **Update setelah ada perubahan kode di GitHub:**
  ```bash
  git pull && docker compose up -d --build
  ```
- **Menghentikan container (data database tetap tersimpan di volume `mysql_data`):**
  ```bash
  docker compose down
  ```
- **Reset total database (misal jika mengubah `DB_PASSWORD` setelah volume `mysql_data` terlanjur dibuat):**
  ```bash
  docker compose down -v
  docker compose up -d --build
  ```
