<?php

namespace Tests\Feature;

use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimTkitiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private User $otherUser;
    private Ruangan $lab1;
    private Perangkat $pc1;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Teknisi Lab Test',
            'username' => 'admin_test',
            'email' => 'admin.test@cbt-fk.unand.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'unit_kerja' => 'Lab CBT FK Unand',
        ]);

        $this->user = User::create([
            'name' => 'Petugas Cek 1',
            'username' => 'petugas1',
            'email' => 'petugas1.test@cbt-fk.unand.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'unit_kerja' => 'Aslab TKITI',
        ]);

        $this->otherUser = User::create([
            'name' => 'Petugas Cek 2',
            'username' => 'petugas2',
            'email' => 'petugas2.test@cbt-fk.unand.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'unit_kerja' => 'Pengawas CBT',
        ]);

        $this->lab1 = Ruangan::create([
            'kode_ruang' => 'L1',
            'nama_ruang' => 'Lab 1 (Ruang Ujian CBT 1)',
            'jumlah_meja' => 25,
            'kapasitas' => 50,
            'keterangan' => 'Ruang CBT Uji Coba',
        ]);

        $this->pc1 = Perangkat::create([
            'ruangan_id' => $this->lab1->id,
            'kode_aset' => 'CBT-L1-M01B1',
            'nama_perangkat' => 'PC Klien L1-M01-B1',
            'kategori' => 'Komputer / PC Klien',
            'merk_spesifikasi' => 'HP ProDesk 400 G9',
            'no_meja' => 1,
            'no_bilik' => 1,
            'lokasi_detail' => 'L1-M01-B1',
            'ip_address' => '192.168.10.11',
            'tahun_pengadaan' => 2024,
            'jumlah' => 1,
            'kondisi' => 'Baik',
        ]);
    }

    public function test_guest_redirected_and_login_supports_username_or_email_with_hashed_password(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $this->assertNotEquals('password123', $this->admin->password);
        $this->assertTrue(Hash::check('password123', $this->admin->password));

        // Login using username
        $this->post('/login', [
            'login' => 'admin_test',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Login using email
        $this->post('/login', [
            'login' => 'petugas1.test@cbt-fk.unand.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->user);
    }

    public function test_failed_login_clears_credentials_and_rate_limits_brute_force(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $response = $this->from('/login')->post('/login', [
                'login' => 'admin_test',
                'password' => 'salah-password',
            ]);

            $response->assertRedirect('/login')
                ->assertSessionHasErrors('login');

            $this->assertNull(session('_old_input.login'));
            $this->assertNull(session('_old_input.password'));
        }

        // Percobaan ke-6 terkena rate limit
        $throttled = $this->from('/login')->post('/login', [
            'login' => 'admin_test',
            'password' => 'password123',
        ]);

        $throttled->assertRedirect('/login')->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_register_hashes_password_and_assigns_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Aslab Baru',
            'username' => 'aslab_baru',
            'email' => 'aslab@cbt-fk.unand.ac.id',
            'unit_kerja' => 'Lab TKITI',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');

        $created = User::where('username', 'aslab_baru')->firstOrFail();
        $this->assertEquals('user', $created->role);
        $this->assertNotEquals('rahasia123', $created->password);
        $this->assertTrue(Hash::check('rahasia123', $created->password));
    }

    public function test_dashboard_shows_cbt_readiness_for_admin_and_user(): void
    {
        $this->actingAs($this->admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Kesiapan Ruang CBT FK Unand')
            ->assertSee('1/50 Komputer Siap Pakai');

        $this->actingAs($this->user)->get('/dashboard')
            ->assertOk()
            ->assertSee('1/50 Komputer Siap Pakai');
    }

    public function test_admin_can_crud_ruangan_and_user_is_read_only(): void
    {
        $this->actingAs($this->user)->get('/ruangan')->assertOk()->assertSee('Lab 1');
        $this->actingAs($this->user)->get("/ruangan/{$this->lab1->id}")->assertOk()->assertSee('Denah Meja');
        $this->actingAs($this->user)->get('/ruangan/create')->assertForbidden();
        $this->actingAs($this->user)->delete("/ruangan/{$this->lab1->id}")->assertForbidden();

        // Ruangan yang masih memiliki perangkat tidak bisa dihapus
        $this->actingAs($this->admin)->delete("/ruangan/{$this->lab1->id}")
            ->assertRedirect('/ruangan')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('ruangan', ['id' => $this->lab1->id]);

        // Admin create, update, delete ruangan kosong
        $this->actingAs($this->admin)->post('/ruangan', [
            'kode_ruang' => 'SRV',
            'nama_ruang' => 'Server Room',
            'jumlah_meja' => 0,
            'kapasitas' => 0,
            'keterangan' => 'Ruang server pusat',
        ])->assertRedirect('/ruangan');

        $srv = Ruangan::where('kode_ruang', 'SRV')->firstOrFail();

        $this->actingAs($this->admin)->put("/ruangan/{$srv->id}", [
            'kode_ruang' => 'SRV',
            'nama_ruang' => 'Server Room CBT',
            'jumlah_meja' => 0,
            'kapasitas' => 0,
            'keterangan' => 'Updated',
        ])->assertRedirect("/ruangan/{$srv->id}");

        $this->assertDatabaseHas('ruangan', ['id' => $srv->id, 'nama_ruang' => 'Server Room CBT']);

        $this->actingAs($this->admin)->delete("/ruangan/{$srv->id}")->assertRedirect('/ruangan');
        $this->assertDatabaseMissing('ruangan', ['id' => $srv->id]);
    }

    public function test_admin_can_crud_perangkat_with_pola_b_and_user_is_read_only(): void
    {
        $this->actingAs($this->user)->get('/perangkat')->assertOk()->assertSee('Lab 1');
        $this->actingAs($this->user)->get("/perangkat?ruangan_id={$this->lab1->id}")->assertOk()->assertSee('L1-M01-B1');
        $this->actingAs($this->user)->get('/perangkat?semua=1')->assertOk()->assertSee('L1-M01-B1');
        $this->actingAs($this->user)->get("/perangkat/{$this->pc1->id}")->assertOk();
        $this->actingAs($this->user)->get('/perangkat/create')->assertForbidden();
        $this->actingAs($this->user)->delete("/perangkat/{$this->pc1->id}")->assertForbidden();

        // Collision on occupied L1-M01-B1 must fail validation
        $this->actingAs($this->admin)->post('/perangkat', [
            'ruangan_id' => $this->lab1->id,
            'kode_aset' => 'CBT-L1-DUP',
            'nama_perangkat' => 'PC Duplikat',
            'kategori' => 'Komputer / PC Klien',
            'no_meja' => 1,
            'no_bilik' => 1,
            'jumlah' => 1,
            'kondisi' => 'Baik',
        ])->assertSessionHasErrors('no_bilik');

        // Create PC on L1-M01-B2 with auto-generated lokasi_detail
        $this->actingAs($this->admin)->post('/perangkat', [
            'ruangan_id' => $this->lab1->id,
            'kode_aset' => 'CBT-L1-M01B2',
            'nama_perangkat' => 'PC Klien L1-M01-B2',
            'kategori' => 'Komputer / PC Klien',
            'merk_spesifikasi' => 'HP ProDesk 400 G9',
            'no_meja' => 1,
            'no_bilik' => 2,
            'ip_address' => '192.168.10.12',
            'tahun_pengadaan' => 2024,
            'jumlah' => 1,
            'kondisi' => 'Baik',
        ])->assertRedirect("/perangkat?ruangan_id={$this->lab1->id}");

        $pc2 = Perangkat::where('kode_aset', 'CBT-L1-M01B2')->firstOrFail();
        $this->assertEquals('L1-M01-B2', $pc2->lokasi_detail);

        // Create non-meja device (CCTV)
        $this->actingAs($this->admin)->post('/perangkat', [
            'ruangan_id' => $this->lab1->id,
            'kode_aset' => 'CBT-L1-CCTV-01',
            'nama_perangkat' => 'CCTV Lab 1',
            'kategori' => 'Keamanan & Monitoring',
            'lokasi_detail' => 'Plafon Depan',
            'jumlah' => 1,
            'kondisi' => 'Baik',
        ])->assertRedirect("/perangkat?ruangan_id={$this->lab1->id}");

        $cctv = Perangkat::where('kode_aset', 'CBT-L1-CCTV-01')->firstOrFail();
        $this->assertNull($cctv->no_meja);
        $this->assertNull($cctv->no_bilik);

        $this->actingAs($this->admin)->put("/perangkat/{$pc2->id}", [
            'ruangan_id' => $this->lab1->id,
            'kode_aset' => 'CBT-L1-M01B2',
            'nama_perangkat' => 'PC Klien L1-M01-B2 Updated',
            'kategori' => 'Komputer / PC Klien',
            'no_meja' => 1,
            'no_bilik' => 2,
            'lokasi_detail' => 'L1-M01-B2',
            'jumlah' => 1,
            'kondisi' => 'Rusak Ringan',
        ])->assertRedirect("/perangkat/{$pc2->id}");

        $this->assertDatabaseHas('perangkat', ['id' => $pc2->id, 'kondisi' => 'Rusak Ringan']);

        $this->actingAs($this->admin)->delete("/perangkat/{$pc2->id}")->assertRedirect("/perangkat?ruangan_id={$this->lab1->id}");
        $this->assertDatabaseMissing('perangkat', ['id' => $pc2->id]);
    }

    public function test_pemeliharaan_workflow_syncs_perangkat_kondisi_and_enforces_roles(): void
    {
        // 1. Pengecekan Normal (Baik) oleh User -> langsung Selesai & perangkat tetap Baik
        $this->actingAs($this->user)->post('/pemeliharaan', [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-08',
            'kondisi_temuan' => 'Baik',
            'keluhan' => '',
        ])->assertRedirect();

        $normalLog = Pemeliharaan::where('perangkat_id', $this->pc1->id)->firstOrFail();
        $this->assertEquals('Selesai', $normalLog->status_penanganan);
        $this->assertEquals('Tidak Ada', $normalLog->tindakan);
        $this->assertEquals('Baik', $this->pc1->fresh()->kondisi);

        // 2. Laporan Kerusakan oleh User -> Menunggu & perangkat berubah jadi Rusak Berat
        $this->actingAs($this->user)->post('/pemeliharaan', [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-09',
            'kondisi_temuan' => 'Rusak Berat',
            'keluhan' => 'PC tidak bisa booting ke OS ujian.',
        ])->assertRedirect();

        $damageLog = Pemeliharaan::where('kondisi_temuan', 'Rusak Berat')->firstOrFail();
        $this->assertEquals('Menunggu', $damageLog->status_penanganan);
        $this->assertEquals('Rusak Berat', $this->pc1->fresh()->kondisi);

        // Other user cannot edit/delete someone else's report
        $this->actingAs($this->otherUser)->get("/pemeliharaan/{$damageLog->id}/edit")->assertForbidden();
        $this->actingAs($this->otherUser)->delete("/pemeliharaan/{$damageLog->id}")->assertForbidden();

        // Owner can edit while Menunggu
        $this->actingAs($this->user)->put("/pemeliharaan/{$damageLog->id}", [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-09',
            'kondisi_temuan' => 'Rusak Ringan',
            'keluhan' => 'Ternyata kabel monitor longgar.',
        ])->assertRedirect("/pemeliharaan/{$damageLog->id}");

        $this->assertEquals('Rusak Ringan', $this->pc1->fresh()->kondisi);

        // 3. Admin memproses laporan -> Diproses & perangkat menjadi Sedang Diperbaiki
        $this->actingAs($this->admin)->put("/pemeliharaan/{$damageLog->id}", [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-09',
            'kondisi_temuan' => 'Rusak Ringan',
            'keluhan' => 'Ternyata kabel monitor longgar.',
            'tindakan' => 'Ganti Komponen',
            'status_penanganan' => 'Diproses',
            'catatan_teknisi' => 'Sedang penggantian kabel VGA/HDMI.',
        ])->assertRedirect("/pemeliharaan/{$damageLog->id}");

        $this->assertEquals('Sedang Diperbaiki', $this->pc1->fresh()->kondisi);

        // User cannot edit/delete once Diproses
        $this->actingAs($this->user)->get("/pemeliharaan/{$damageLog->id}/edit")->assertForbidden();
        $this->actingAs($this->user)->delete("/pemeliharaan/{$damageLog->id}")->assertForbidden();

        // 4. Admin menyelesaikan laporan -> Selesai & perangkat kembali Baik
        $this->actingAs($this->admin)->put("/pemeliharaan/{$damageLog->id}", [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-09',
            'kondisi_temuan' => 'Rusak Ringan',
            'keluhan' => 'Ternyata kabel monitor longgar.',
            'tindakan' => 'Ganti Komponen',
            'status_penanganan' => 'Selesai',
            'catatan_teknisi' => 'Kabel diganti baru dan tampilan normal.',
        ])->assertRedirect("/pemeliharaan/{$damageLog->id}");

        $this->assertEquals('Baik', $this->pc1->fresh()->kondisi);

        // Admin can delete log
        $this->actingAs($this->admin)->delete("/pemeliharaan/{$damageLog->id}")
            ->assertRedirect("/pemeliharaan?ruangan_id={$this->lab1->id}");
        $this->assertDatabaseMissing('pemeliharaan', ['id' => $damageLog->id]);
    }

    public function test_database_seeder_populates_cbt_fk_unand_data(): void
    {
        $this->seed();

        $this->assertDatabaseHas('ruangan', ['kode_ruang' => 'L1', 'kapasitas' => 50]);
        $this->assertDatabaseHas('ruangan', ['kode_ruang' => 'L2', 'kapasitas' => 50]);
        $this->assertDatabaseHas('ruangan', ['kode_ruang' => 'SRV', 'kapasitas' => 0]);
        $this->assertEquals(100, Perangkat::where('kategori', 'Komputer / PC Klien')->count());
        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['username' => 'aslab1', 'role' => 'user']);

        // Pastikan seluruh halaman utama & form merender tanpa error
        $admin = User::where('username', 'admin')->firstOrFail();
        $lab1 = Ruangan::where('kode_ruang', 'L1')->firstOrFail();
        $pc = Perangkat::where('kode_aset', 'CBT-L1-M05B1')->firstOrFail();
        $log = Pemeliharaan::firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('48/50 Komputer Siap Pakai');
        $this->actingAs($admin)->get('/ruangan')->assertOk();
        $this->actingAs($admin)->get('/ruangan/create')->assertOk();
        $this->actingAs($admin)->get("/ruangan/{$lab1->id}")->assertOk()->assertSee('Meja 25');
        $this->actingAs($admin)->get("/ruangan/{$lab1->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/perangkat')->assertOk();
        $this->actingAs($admin)->get('/perangkat/create')->assertOk();
        $this->actingAs($admin)->get("/perangkat/{$pc->id}")->assertOk();
        $this->actingAs($admin)->get("/perangkat/{$pc->id}/edit")->assertOk();
        $this->actingAs($admin)->get('/pemeliharaan')->assertOk();
        $this->actingAs($admin)->get("/pemeliharaan?ruangan_id={$lab1->id}")->assertOk()->assertSee('PC Klien L1-M05-B1');
        $this->actingAs($admin)->get('/pemeliharaan?semua=1')->assertOk();
        $this->actingAs($admin)->get('/pemeliharaan/create')->assertOk();
        $this->actingAs($admin)->get("/pemeliharaan/{$log->id}")->assertOk();
        $this->actingAs($admin)->get("/pemeliharaan/{$log->id}/edit")->assertOk();
    }

    public function test_ganti_unit_keeps_kode_and_nama_perangkat_with_optional_merk_and_tahun_update(): void
    {
        // 1. Ganti Unit & Selesai tanpa mengisi field opsional -> kode_aset, nama_perangkat, merk, tahun tetap sama dan kondisi kembali Baik
        $this->actingAs($this->admin)->post('/pemeliharaan', [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-11',
            'kondisi_temuan' => 'Rusak Berat',
            'keluhan' => 'Motherboard mati total.',
            'tindakan' => 'Ganti Unit',
            'status_penanganan' => 'Selesai',
            'catatan_teknisi' => 'Diganti unit PC cadangan.',
        ])->assertRedirect();

        $log = Pemeliharaan::where('perangkat_id', $this->pc1->id)->latest('id')->firstOrFail();

        $fresh = $this->pc1->fresh();
        $this->assertEquals('CBT-L1-M01B1', $fresh->kode_aset);
        $this->assertEquals('PC Klien L1-M01-B1', $fresh->nama_perangkat);
        $this->assertEquals('HP ProDesk 400 G9', $fresh->merk_spesifikasi);
        $this->assertEquals(2024, $fresh->tahun_pengadaan);
        $this->assertEquals('Baik', $fresh->kondisi);

        // 2. Ganti Unit & Selesai dengan mengisi merk_spesifikasi_baru dan tahun_pengadaan_baru -> hanya merk & tahun yang berubah
        $this->actingAs($this->admin)->put("/pemeliharaan/{$log->id}", [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-11',
            'kondisi_temuan' => 'Rusak Berat',
            'keluhan' => 'Motherboard mati total.',
            'tindakan' => 'Ganti Unit',
            'status_penanganan' => 'Selesai',
            'merk_spesifikasi_baru' => 'Lenovo ThinkCentre M70t Gen 5',
            'tahun_pengadaan_baru' => 2026,
            'catatan_teknisi' => 'Diganti unit baru pengadaan 2026.',
        ])->assertRedirect("/pemeliharaan/{$log->id}");

        $updated = $this->pc1->fresh();
        $this->assertEquals('CBT-L1-M01B1', $updated->kode_aset);
        $this->assertEquals('PC Klien L1-M01-B1', $updated->nama_perangkat);
        $this->assertEquals('Lenovo ThinkCentre M70t Gen 5', $updated->merk_spesifikasi);
        $this->assertEquals(2026, $updated->tahun_pengadaan);
        $this->assertEquals('Baik', $updated->kondisi);
    }

    public function test_multiple_complaints_keep_perangkat_damaged_until_all_open_logs_resolved_or_deleted(): void
    {
        // Dua laporan aktif pada perangkat yang sama
        $this->actingAs($this->user)->post('/pemeliharaan', [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-10',
            'kondisi_temuan' => 'Rusak Ringan',
            'keluhan' => 'Jack audio depan longgar.',
        ])->assertRedirect();

        $log1 = Pemeliharaan::where('keluhan', 'Jack audio depan longgar.')->firstOrFail();

        $this->actingAs($this->otherUser)->post('/pemeliharaan', [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-11',
            'kondisi_temuan' => 'Rusak Berat',
            'keluhan' => 'Port LAN mati total.',
        ])->assertRedirect();

        $log2 = Pemeliharaan::where('keluhan', 'Port LAN mati total.')->firstOrFail();

        $this->assertEquals('Rusak Berat', $this->pc1->fresh()->kondisi);

        // Admin menyelesaikan log2 saja -> kondisi perangkat tidak boleh kembali Baik karena log1 masih Menunggu
        $this->actingAs($this->admin)->put("/pemeliharaan/{$log2->id}", [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-11',
            'kondisi_temuan' => 'Rusak Berat',
            'keluhan' => 'Port LAN mati total.',
            'tindakan' => 'Perbaikan',
            'status_penanganan' => 'Selesai',
        ])->assertRedirect("/pemeliharaan/{$log2->id}");

        $this->assertEquals('Rusak Ringan', $this->pc1->fresh()->kondisi);

        // Admin menyelesaikan log1 -> sekarang semua laporan selesai, kondisi baru kembali Baik
        $this->actingAs($this->admin)->put("/pemeliharaan/{$log1->id}", [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-10',
            'kondisi_temuan' => 'Rusak Ringan',
            'keluhan' => 'Jack audio depan longgar.',
            'tindakan' => 'Perbaikan',
            'status_penanganan' => 'Selesai',
        ])->assertRedirect("/pemeliharaan/{$log1->id}");

        $this->assertEquals('Baik', $this->pc1->fresh()->kondisi);

        // Hapus laporan aktif -> kondisi ikut terhitung ulang ke Baik
        $this->actingAs($this->user)->post('/pemeliharaan', [
            'perangkat_id' => $this->pc1->id,
            'tanggal_cek' => '2026-12-11',
            'kondisi_temuan' => 'Rusak Berat',
            'keluhan' => 'Salah lapor perangkat.',
        ])->assertRedirect();

        $log3 = Pemeliharaan::where('keluhan', 'Salah lapor perangkat.')->firstOrFail();
        $this->assertEquals('Rusak Berat', $this->pc1->fresh()->kondisi);

        $this->actingAs($this->user)->delete("/pemeliharaan/{$log3->id}")->assertRedirect();
        $this->assertEquals('Baik', $this->pc1->fresh()->kondisi);
    }
}
