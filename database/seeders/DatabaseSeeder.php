<?php

namespace Database\Seeders;

use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (Password ter-hash menggunakan bcrypt via Hash::make)
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Teknisi Lab CBT FK Unand',
                'email' => 'admin@cbt-fk.unand.ac.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'unit_kerja' => 'Penanggung Jawab Lab CBT FK Unand',
            ]
        );

        $aslab = User::updateOrCreate(
            ['username' => 'aslab1'],
            [
                'name' => 'Aslab Pengawas 1',
                'email' => 'aslab1@cbt-fk.unand.ac.id',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'unit_kerja' => 'Aslab / Pengawas Ujian CBT',
            ]
        );

        $pengawas = User::updateOrCreate(
            ['username' => 'pengawas'],
            [
                'name' => 'Pengawas Ujian CBT',
                'email' => 'pengawas@cbt-fk.unand.ac.id',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'unit_kerja' => 'Tim Pengawas Ujian FK Unand',
            ]
        );

        // 2. Modul 1: Ruangan CBT FK Unand (Lab 1, Lab 2, Server Room)
        $ruanganData = [
            [
                'kode_ruang' => 'L1',
                'nama_ruang' => 'Lab 1 (Ruang Ujian CBT 1)',
                'jumlah_meja' => 25,
                'kapasitas' => 50,
                'keterangan' => 'Ruang Ujian CBT/UTBK 1 FK Unand. Terdiri dari 25 meja x 2 bilik bersekat (kapasitas 50 komputer klien), dilengkapi CCTV, Access Point, dan jalur kabel jaringan.',
            ],
            [
                'kode_ruang' => 'L2',
                'nama_ruang' => 'Lab 2 (Ruang Ujian CBT 2)',
                'jumlah_meja' => 25,
                'kapasitas' => 50,
                'keterangan' => 'Ruang Ujian CBT/UTBK 2 FK Unand. Terdiri dari 25 meja x 2 bilik bersekat (kapasitas 50 komputer klien), dilengkapi CCTV, Access Point, dan jalur kabel jaringan.',
            ],
            [
                'kode_ruang' => 'SRV',
                'nama_ruang' => 'Server Room',
                'jumlah_meja' => 0,
                'kapasitas' => 0,
                'keterangan' => 'Ruang server pusat CBT FK Unand. Menampung Server Lokal CBT, Core Router, Managed Switch, Access Point manajemen, serta perangkat UPS / Stabilizer.',
            ],
        ];

        $ruangan = [];
        foreach ($ruanganData as $item) {
            $ruangan[$item['kode_ruang']] = Ruangan::updateOrCreate(
                ['kode_ruang' => $item['kode_ruang']],
                $item
            );
        }

        // 3. Modul 2: Inventaris Perangkat TI
        // 3A. Komputer / PC Klien Lab 1 (25 meja x 2 bilik = 50 PC)
        for ($meja = 1; $meja <= 25; $meja++) {
            for ($bilik = 1; $bilik <= 2; $bilik++) {
                $kodeLokasi = Perangkat::formatKodeLokasi('L1', $meja, $bilik);
                $kodeAset = sprintf('CBT-L1-M%02dB%d', $meja, $bilik);
                $ipLast = 10 + (($meja - 1) * 2) + $bilik;

                $kondisi = 'Baik';
                $catatan = 'Siap digunakan untuk sesi ujian CBT/UTBK.';
                if ($kodeLokasi === 'L1-M05-B1') {
                    $kondisi = 'Rusak Ringan';
                    $catatan = 'Port audio/headset depan longgar, suara hanya keluar sebelah.';
                } elseif ($kodeLokasi === 'L1-M12-B2') {
                    $kondisi = 'Sedang Diperbaiki';
                    $catatan = 'Koneksi LAN terputus-putus saat uji koneksi server lokal.';
                }

                Perangkat::updateOrCreate(
                    ['kode_aset' => $kodeAset],
                    [
                        'ruangan_id' => $ruangan['L1']->id,
                        'nama_perangkat' => "PC Klien {$kodeLokasi}",
                        'kategori' => 'Komputer / PC Klien',
                        'merk_spesifikasi' => 'HP ProDesk 400 G9 — Intel Core i5-12500, RAM 16GB, SSD 512GB, Monitor 22"',
                        'no_meja' => $meja,
                        'no_bilik' => $bilik,
                        'lokasi_detail' => $kodeLokasi,
                        'ip_address' => "192.168.10.{$ipLast}",
                        'tahun_pengadaan' => 2024,
                        'jumlah' => 1,
                        'kondisi' => $kondisi,
                        'catatan' => $catatan,
                    ]
                );
            }
        }

        // 3B. Komputer / PC Klien Lab 2 (25 meja x 2 bilik = 50 PC)
        for ($meja = 1; $meja <= 25; $meja++) {
            for ($bilik = 1; $bilik <= 2; $bilik++) {
                $kodeLokasi = Perangkat::formatKodeLokasi('L2', $meja, $bilik);
                $kodeAset = sprintf('CBT-L2-M%02dB%d', $meja, $bilik);
                $ipLast = 10 + (($meja - 1) * 2) + $bilik;

                $kondisi = 'Baik';
                $catatan = 'Siap digunakan untuk sesi ujian CBT/UTBK.';
                if ($kodeLokasi === 'L2-M08-B1') {
                    $kondisi = 'Rusak Berat';
                    $catatan = 'PC mati total setelah pemadaman listrik, PSU diduga rusak.';
                }

                Perangkat::updateOrCreate(
                    ['kode_aset' => $kodeAset],
                    [
                        'ruangan_id' => $ruangan['L2']->id,
                        'nama_perangkat' => "PC Klien {$kodeLokasi}",
                        'kategori' => 'Komputer / PC Klien',
                        'merk_spesifikasi' => 'Lenovo ThinkCentre M70t — Intel Core i5-12400, RAM 16GB, SSD 512GB, Monitor 22"',
                        'no_meja' => $meja,
                        'no_bilik' => $bilik,
                        'lokasi_detail' => $kodeLokasi,
                        'ip_address' => "192.168.20.{$ipLast}",
                        'tahun_pengadaan' => 2024,
                        'jumlah' => 1,
                        'kondisi' => $kondisi,
                        'catatan' => $catatan,
                    ]
                );
            }
        }

        // 3C. Perangkat Non-Meja (Lab 1, Lab 2, Server Room)
        $nonMejaData = [
            // Lab 1 Non-Meja
            [
                'kode_aset' => 'CBT-L1-CCTV-01',
                'ruangan_id' => $ruangan['L1']->id,
                'nama_perangkat' => 'CCTV Dome Lab 1 (Depan)',
                'kategori' => 'Keamanan & Monitoring',
                'merk_spesifikasi' => 'Hikvision DS-2CD1143G2-I 4MP IP Camera PoE',
                'lokasi_detail' => 'Plafon Depan Lab 1',
                'ip_address' => '192.168.50.11',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Mengarah ke area peserta meja 01-15.',
            ],
            [
                'kode_aset' => 'CBT-L1-CCTV-02',
                'ruangan_id' => $ruangan['L1']->id,
                'nama_perangkat' => 'CCTV Dome Lab 1 (Belakang)',
                'kategori' => 'Keamanan & Monitoring',
                'merk_spesifikasi' => 'Hikvision DS-2CD1143G2-I 4MP IP Camera PoE',
                'lokasi_detail' => 'Plafon Belakang Lab 1',
                'ip_address' => '192.168.50.12',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Mengarah ke area meja pengawas & meja 16-25.',
            ],
            [
                'kode_aset' => 'CBT-L1-AP-01',
                'ruangan_id' => $ruangan['L1']->id,
                'nama_perangkat' => 'Access Point WiFi Lab 1',
                'kategori' => 'Perangkat Jaringan',
                'merk_spesifikasi' => 'Ubiquiti UniFi U6 Pro Dual-Band Wi-Fi 6 PoE+',
                'lokasi_detail' => 'Plafon Tengah Lab 1',
                'ip_address' => '192.168.50.21',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Digunakan untuk perangkat pengawas dan sinkronisasi.',
            ],
            [
                'kode_aset' => 'CBT-L1-KBL-01',
                'ruangan_id' => $ruangan['L1']->id,
                'nama_perangkat' => 'Jalur Kabel UTP Cat6 Lab 1',
                'kategori' => 'Kabel & Infrastruktur Jaringan',
                'merk_spesifikasi' => 'Belden UTP Cat6 + Trunking PVC Jalur Meja 01-25',
                'lokasi_detail' => 'Jalur Meja 01-25',
                'ip_address' => null,
                'tahun_pengadaan' => 2023,
                'jumlah' => 25,
                'kondisi' => 'Baik',
                'catatan' => 'Terdiri dari 25 jalur drop kabel menuju tiap meja bilik 1 & 2.',
            ],
            // Lab 2 Non-Meja
            [
                'kode_aset' => 'CBT-L2-CCTV-01',
                'ruangan_id' => $ruangan['L2']->id,
                'nama_perangkat' => 'CCTV Dome Lab 2 (Depan)',
                'kategori' => 'Keamanan & Monitoring',
                'merk_spesifikasi' => 'Hikvision DS-2CD1143G2-I 4MP IP Camera PoE',
                'lokasi_detail' => 'Plafon Depan Lab 2',
                'ip_address' => '192.168.50.13',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Rekaman tersimpan di NVR Server Room.',
            ],
            [
                'kode_aset' => 'CBT-L2-AP-01',
                'ruangan_id' => $ruangan['L2']->id,
                'nama_perangkat' => 'Access Point WiFi Lab 2',
                'kategori' => 'Perangkat Jaringan',
                'merk_spesifikasi' => 'Ubiquiti UniFi U6 Pro Dual-Band Wi-Fi 6 PoE+',
                'lokasi_detail' => 'Plafon Tengah Lab 2',
                'ip_address' => '192.168.50.22',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Rusak Ringan',
                'catatan' => 'Sinyal Wi-Fi kadang drop saat banyak klien pengawas terhubung.',
            ],
            [
                'kode_aset' => 'CBT-L2-KBL-01',
                'ruangan_id' => $ruangan['L2']->id,
                'nama_perangkat' => 'Jalur Kabel UTP Cat6 Lab 2',
                'kategori' => 'Kabel & Infrastruktur Jaringan',
                'merk_spesifikasi' => 'Belden UTP Cat6 + Trunking PVC Jalur Meja 01-25',
                'lokasi_detail' => 'Jalur Meja 01-25',
                'ip_address' => null,
                'tahun_pengadaan' => 2023,
                'jumlah' => 25,
                'kondisi' => 'Baik',
                'catatan' => '25 titik distribusi LAN ke meja peserta Lab 2.',
            ],
            // Server Room
            [
                'kode_aset' => 'CBT-SRV-01',
                'ruangan_id' => $ruangan['SRV']->id,
                'nama_perangkat' => 'Server Lokal CBT Utama',
                'kategori' => 'Server Lokal CBT',
                'merk_spesifikasi' => 'Dell PowerEdge R740 — Dual Xeon Silver 4214, 128GB ECC, 4x 1.92TB SSD RAID-10',
                'lokasi_detail' => 'Rack Server U1-U2',
                'ip_address' => '192.168.1.10',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Host aplikasi ujian CBT/UTBK FK Unand.',
            ],
            [
                'kode_aset' => 'CBT-SRV-02',
                'ruangan_id' => $ruangan['SRV']->id,
                'nama_perangkat' => 'Server Lokal CBT Cadangan (Failover)',
                'kategori' => 'Server Lokal CBT',
                'merk_spesifikasi' => 'HPE ProLiant DL380 Gen10 — Xeon Gold 5218, 64GB ECC, 2x 2TB NVMe',
                'lokasi_detail' => 'Rack Server U3-U4',
                'ip_address' => '192.168.1.11',
                'tahun_pengadaan' => 2023,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Siap replikasi database ujian secara real-time.',
            ],
            [
                'kode_aset' => 'CBT-SRV-RTR-01',
                'ruangan_id' => $ruangan['SRV']->id,
                'nama_perangkat' => 'Core Router Ruang CBT',
                'kategori' => 'Perangkat Jaringan',
                'merk_spesifikasi' => 'MikroTik CCR2004-16G-2S+ — 16x GbE, 2x 10G SFP+',
                'lokasi_detail' => 'Rack Server U5',
                'ip_address' => '192.168.1.1',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Mengatur VLAN Lab 1, Lab 2, dan jalur sinkronisasi pusat.',
            ],
            [
                'kode_aset' => 'CBT-SRV-SW-01',
                'ruangan_id' => $ruangan['SRV']->id,
                'nama_perangkat' => 'Managed Switch Distribusi Lab 1 & 2',
                'kategori' => 'Perangkat Jaringan',
                'merk_spesifikasi' => 'Cisco Catalyst 2960-X 48 Port PoE+ (2 Unit Stack)',
                'lokasi_detail' => 'Rack Server U6-U7',
                'ip_address' => '192.168.1.2',
                'tahun_pengadaan' => 2023,
                'jumlah' => 2,
                'kondisi' => 'Baik',
                'catatan' => 'Switch distribusi utama ke 100 unit PC klien Lab 1 dan Lab 2.',
            ],
            [
                'kode_aset' => 'CBT-SRV-UPS-01',
                'ruangan_id' => $ruangan['SRV']->id,
                'nama_perangkat' => 'UPS Rackmount & Stabilizer Server Room',
                'kategori' => 'Daya & Pendukung',
                'merk_spesifikasi' => 'APC Smart-UPS SRT 5000VA + Matsuyama AVR 10kVA',
                'lokasi_detail' => 'Rack Server Bawah',
                'ip_address' => '192.168.1.250',
                'tahun_pengadaan' => 2023,
                'jumlah' => 2,
                'kondisi' => 'Baik',
                'catatan' => 'Backup daya server dan switch hingga 60 menit.',
            ],
            [
                'kode_aset' => 'CBT-SRV-CCTV-01',
                'ruangan_id' => $ruangan['SRV']->id,
                'nama_perangkat' => 'CCTV Monitoring Server Room',
                'kategori' => 'Keamanan & Monitoring',
                'merk_spesifikasi' => 'Hikvision 4MP Indoor IR IP Camera',
                'lokasi_detail' => 'Plafon Pintu Masuk Server Room',
                'ip_address' => '192.168.50.10',
                'tahun_pengadaan' => 2024,
                'jumlah' => 1,
                'kondisi' => 'Baik',
                'catatan' => 'Memantau akses fisik ruang server.',
            ],
        ];

        foreach ($nonMejaData as $item) {
            Perangkat::updateOrCreate(
                ['kode_aset' => $item['kode_aset']],
                array_merge([
                    'no_meja' => null,
                    'no_bilik' => null,
                ], $item)
            );
        }

        // 4. Modul 3: Riwayat Pengecekan & Pemeliharaan
        $pcL1M12B2 = Perangkat::where('kode_aset', 'CBT-L1-M12B2')->first();
        $pcL1M05B1 = Perangkat::where('kode_aset', 'CBT-L1-M05B1')->first();
        $pcL2M08B1 = Perangkat::where('kode_aset', 'CBT-L2-M08B1')->first();
        $apLab2 = Perangkat::where('kode_aset', 'CBT-L2-AP-01')->first();
        $srvUtama = Perangkat::where('kode_aset', 'CBT-SRV-01')->first();
        $upsSrv = Perangkat::where('kode_aset', 'CBT-SRV-UPS-01')->first();
        $pcL1M01B1 = Perangkat::where('kode_aset', 'CBT-L1-M01B1')->first();

        $pemeliharaanData = [
            [
                'perangkat_id' => $pcL1M12B2->id,
                'user_id' => $aslab->id,
                'tanggal_cek' => '2026-12-07',
                'kondisi_temuan' => 'Rusak Berat',
                'keluhan' => 'Koneksi jaringan LAN pada Meja 12 Bilik 2 sering terputus sehingga gagal terhubung ke server CBT.',
                'tindakan' => 'Perbaikan',
                'status_penanganan' => 'Diproses',
                'catatan_teknisi' => 'Sedang dilakukan crimping ulang konektor RJ45 dan pengecekan port patch panel Meja 12.',
                'tanggal_selesai' => null,
            ],
            [
                'perangkat_id' => $pcL1M05B1->id,
                'user_id' => $aslab->id,
                'tanggal_cek' => '2026-12-08',
                'kondisi_temuan' => 'Rusak Ringan',
                'keluhan' => 'Jack audio depan pada PC Meja 05 Bilik 1 longgar, suara uji listening tidak stabil.',
                'tindakan' => 'Tidak Ada',
                'status_penanganan' => 'Menunggu',
                'catatan_teknisi' => null,
                'tanggal_selesai' => null,
            ],
            [
                'perangkat_id' => $pcL2M08B1->id,
                'user_id' => $pengawas->id,
                'tanggal_cek' => '2026-12-08',
                'kondisi_temuan' => 'Rusak Berat',
                'keluhan' => 'PC Meja 08 Bilik 1 mati total setelah pemadaman listrik lokal, tombol power tidak merespons.',
                'tindakan' => 'Tidak Ada',
                'status_penanganan' => 'Menunggu',
                'catatan_teknisi' => null,
                'tanggal_selesai' => null,
            ],
            [
                'perangkat_id' => $apLab2->id,
                'user_id' => $aslab->id,
                'tanggal_cek' => '2026-12-08',
                'kondisi_temuan' => 'Rusak Ringan',
                'keluhan' => 'Access Point Lab 2 mengalami drop sinyal ketika lebih dari 10 perangkat pengawas terhubung.',
                'tindakan' => 'Tidak Ada',
                'status_penanganan' => 'Menunggu',
                'catatan_teknisi' => null,
                'tanggal_selesai' => null,
            ],
            [
                'perangkat_id' => $srvUtama->id,
                'user_id' => $admin->id,
                'tanggal_cek' => '2026-12-04',
                'kondisi_temuan' => 'Baik',
                'keluhan' => 'Pengecekan rutin pra-ujian: kesehatan RAID, kapasitas storage, dan layanan exam browser berjalan normal.',
                'tindakan' => 'Tidak Ada',
                'status_penanganan' => 'Selesai',
                'catatan_teknisi' => 'Semua layanan server lokal CBT normal dan siap dipakai.',
                'tanggal_selesai' => '2026-12-04',
            ],
            [
                'perangkat_id' => $upsSrv->id,
                'user_id' => $admin->id,
                'tanggal_cek' => '2026-11-25',
                'kondisi_temuan' => 'Rusak Ringan',
                'keluhan' => 'Indikator baterai UPS menunjukkan penurunan runtime saat simulasi beban penuh.',
                'tindakan' => 'Ganti Komponen',
                'status_penanganan' => 'Selesai',
                'catatan_teknisi' => 'Baterai pack modul B diganti baru dan kalibrasi runtime selesai (60 menit).',
                'tanggal_selesai' => '2026-11-26',
            ],
            [
                'perangkat_id' => $pcL1M01B1->id,
                'user_id' => $aslab->id,
                'tanggal_cek' => '2026-12-06',
                'kondisi_temuan' => 'Baik',
                'keluhan' => 'Pengecekan rutin Meja 01 Bilik 1 sebelum uji coba CBT: boot, jaringan, mouse, keyboard normal.',
                'tindakan' => 'Tidak Ada',
                'status_penanganan' => 'Selesai',
                'catatan_teknisi' => null,
                'tanggal_selesai' => '2026-12-06',
            ],
        ];

        if (Pemeliharaan::count() === 0) {
            foreach ($pemeliharaanData as $item) {
                Pemeliharaan::create($item);
            }
        }

        // Pastikan kondisi seluruh perangkat yang memiliki riwayat pemeliharaan selalu sinkron dengan laporan aktifnya
        Perangkat::whereHas('pemeliharaan')->get()->each(function (Perangkat $perangkat) {
            $perangkat->recalculateKondisiFromLogs();
        });
    }
}
