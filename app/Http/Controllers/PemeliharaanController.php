<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PemeliharaanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $scope = $request->get('scope', 'all');
        if (! in_array($scope, ['all', 'mine'], true)) {
            $scope = 'all';
        }

        $ruanganList = Ruangan::orderBy('kode_ruang')->get()->map(function (Ruangan $r) use ($user, $scope) {
            $baseQuery = Pemeliharaan::whereHas('perangkat', fn ($pq) => $pq->where('ruangan_id', $r->id));
            if (! $user->isAdmin() && $scope === 'mine') {
                $baseQuery->where('user_id', $user->id);
            }

            $r->pemeliharaan_count = (clone $baseQuery)->count();
            $r->aktif_count = (clone $baseQuery)->whereIn('status_penanganan', ['Menunggu', 'Diproses'])->count();

            return $r;
        });

        $totalSemuaLog = $ruanganList->sum('pemeliharaan_count');
        $selectedRuanganId = $request->filled('ruangan_id') ? (int) $request->ruangan_id : null;
        $selectedRuangan = $selectedRuanganId ? $ruanganList->firstWhere('id', $selectedRuanganId) : null;
        $showAll = $request->boolean('semua');

        $hasActiveFilter = $showAll
            || $request->filled('ruangan_id')
            || $request->filled('search')
            || $request->filled('perangkat_id')
            || $request->filled('kondisi_temuan')
            || $request->filled('status_penanganan')
            || (! $user->isAdmin() && $scope === 'mine');

        $pemeliharaan = null;

        if ($hasActiveFilter) {
            $query = Pemeliharaan::with(['perangkat.ruangan', 'petugas']);

            if (! $user->isAdmin() && $scope === 'mine') {
                $query->where('user_id', $user->id);
            }

            if ($request->filled('search')) {
                $search = $request->string('search')->trim();
                $query->where(function ($q) use ($search) {
                    $q->where('keluhan', 'like', "%{$search}%")
                        ->orWhere('catatan_teknisi', 'like', "%{$search}%")
                        ->orWhereHas('perangkat', function ($pq) use ($search) {
                            $pq->where('nama_perangkat', 'like', "%{$search}%")
                                ->orWhere('kode_aset', 'like', "%{$search}%")
                                ->orWhere('lokasi_detail', 'like', "%{$search}%");
                        });
                });
            }

            if ($selectedRuanganId) {
                $query->whereHas('perangkat', fn ($pq) => $pq->where('ruangan_id', $selectedRuanganId));
            }

            if ($request->filled('perangkat_id')) {
                $query->where('perangkat_id', (int) $request->perangkat_id);
            }

            if ($request->filled('kondisi_temuan')) {
                $query->where('kondisi_temuan', $request->kondisi_temuan);
            }

            if ($request->filled('status_penanganan')) {
                $query->where('status_penanganan', $request->status_penanganan);
            }

            $pemeliharaan = $query->latest('tanggal_cek')->latest('id')->paginate(30)->withQueryString();
        }

        return view('pemeliharaan.index', compact(
            'pemeliharaan',
            'scope',
            'ruanganList',
            'totalSemuaLog',
            'selectedRuangan',
            'showAll',
            'hasActiveFilter'
        ));
    }

    public function create(Request $request): View
    {
        $perangkatList = Perangkat::with('ruangan')
            ->where('kondisi', '!=', 'Diganti')
            ->orderBy('ruangan_id')
            ->orderByRaw('no_meja IS NULL, no_meja ASC, no_bilik ASC')
            ->orderBy('nama_perangkat')
            ->get();

        $selectedPerangkatId = $request->integer('perangkat_id') ?: null;

        return view('pemeliharaan.create', compact('perangkatList', 'selectedPerangkatId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'perangkat_id' => [
                'required',
                Rule::exists('perangkat', 'id')->where(fn ($q) => $q->where('kondisi', '!=', 'Diganti')),
            ],
            'tanggal_cek' => ['required', 'date'],
            'kondisi_temuan' => ['required', Rule::in(array_keys(Pemeliharaan::KONDISI_TEMUAN_OPTIONS))],
            'keluhan' => [
                Rule::requiredIf(fn () => $request->input('kondisi_temuan') !== 'Baik'),
                'nullable',
                'string',
            ],
        ];

        if ($user->isAdmin()) {
            $maxYear = (int) date('Y') + 1;
            $rules['tindakan'] = ['nullable', Rule::in(array_keys(Pemeliharaan::TINDAKAN_OPTIONS))];
            $rules['status_penanganan'] = ['nullable', Rule::in(array_keys(Pemeliharaan::STATUS_PENANGANAN_OPTIONS))];
            $rules['catatan_teknisi'] = ['nullable', 'string'];
            $rules['tanggal_selesai'] = ['nullable', 'date', 'after_or_equal:tanggal_cek'];
            $rules['merk_spesifikasi_baru'] = ['nullable', 'string'];
            $rules['tahun_pengadaan_baru'] = ['nullable', 'integer', 'min:1990', "max:{$maxYear}"];
        }

        $validated = $request->validate($rules, [
            'perangkat_id.required' => 'Perangkat TI wajib dipilih.',
            'keluhan.required' => 'Deskripsi keluhan / temuan wajib diisi jika perangkat tidak dalam kondisi Baik.',
        ]);

        $temuan = $validated['kondisi_temuan'];
        $keluhan = trim((string) ($validated['keluhan'] ?? ''));
        if ($keluhan === '' && $temuan === 'Baik') {
            $keluhan = 'Pengecekan rutin: perangkat dalam kondisi baik dan siap digunakan.';
        }

        // Alur Flowchart: Jika Kondisi Baik -> otomatis Selesai & Tidak Ada
        if ($temuan === 'Baik') {
            $status = $user->isAdmin() ? ($validated['status_penanganan'] ?? 'Selesai') : 'Selesai';
            $tindakan = $user->isAdmin() ? ($validated['tindakan'] ?? 'Tidak Ada') : 'Tidak Ada';
            $tanggalSelesai = $user->isAdmin()
                ? ($validated['tanggal_selesai'] ?? ($status === 'Selesai' ? $validated['tanggal_cek'] : null))
                : $validated['tanggal_cek'];
        } else {
            $status = $user->isAdmin() ? ($validated['status_penanganan'] ?? 'Menunggu') : 'Menunggu';
            $tindakan = $user->isAdmin() ? ($validated['tindakan'] ?? 'Tidak Ada') : 'Tidak Ada';
            $tanggalSelesai = $user->isAdmin()
                ? ($validated['tanggal_selesai'] ?? ($status === 'Selesai' ? now()->toDateString() : null))
                : null;
        }

        $pemeliharaan = Pemeliharaan::create([
            'perangkat_id' => $validated['perangkat_id'],
            'user_id' => $user->id,
            'tanggal_cek' => $validated['tanggal_cek'],
            'kondisi_temuan' => $temuan,
            'keluhan' => $keluhan,
            'tindakan' => $tindakan,
            'status_penanganan' => $status,
            'catatan_teknisi' => $user->isAdmin() ? ($validated['catatan_teknisi'] ?? null) : null,
            'tanggal_selesai' => $tanggalSelesai,
        ]);

        $pemeliharaan->perangkat->recalculateKondisiFromLogs(
            $tindakan,
            $user->isAdmin() ? ($validated['merk_spesifikasi_baru'] ?? null) : null,
            $user->isAdmin() && ! empty($validated['tahun_pengadaan_baru']) ? (int) $validated['tahun_pengadaan_baru'] : null
        );

        return redirect()->route('pemeliharaan.show', $pemeliharaan)
            ->with('success', "Log pengecekan {$pemeliharaan->kode_log} berhasil disimpan dan kondisi perangkat telah disinkronkan.");
    }

    public function show(Pemeliharaan $pemeliharaan): View
    {
        $pemeliharaan->load(['perangkat.ruangan', 'petugas']);

        return view('pemeliharaan.show', compact('pemeliharaan'));
    }

    public function edit(Request $request, Pemeliharaan $pemeliharaan): View
    {
        $this->authorizeOwnerOrAdmin($request, $pemeliharaan);

        $perangkatList = Perangkat::with('ruangan')
            ->orderBy('ruangan_id')
            ->orderByRaw('no_meja IS NULL, no_meja ASC, no_bilik ASC')
            ->orderBy('nama_perangkat')
            ->get();

        return view('pemeliharaan.edit', compact('pemeliharaan', 'perangkatList'));
    }

    public function update(Request $request, Pemeliharaan $pemeliharaan): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($request, $pemeliharaan);
        $user = $request->user();

        $rules = [
            'perangkat_id' => ['required', 'exists:perangkat,id'],
            'tanggal_cek' => ['required', 'date'],
            'kondisi_temuan' => ['required', Rule::in(array_keys(Pemeliharaan::KONDISI_TEMUAN_OPTIONS))],
            'keluhan' => [
                Rule::requiredIf(fn () => $request->input('kondisi_temuan') !== 'Baik'),
                'nullable',
                'string',
            ],
        ];

        if ($user->isAdmin()) {
            $maxYear = (int) date('Y') + 1;
            $rules['tindakan'] = ['required', Rule::in(array_keys(Pemeliharaan::TINDAKAN_OPTIONS))];
            $rules['status_penanganan'] = ['required', Rule::in(array_keys(Pemeliharaan::STATUS_PENANGANAN_OPTIONS))];
            $rules['catatan_teknisi'] = ['nullable', 'string'];
            $rules['tanggal_selesai'] = ['nullable', 'date', 'after_or_equal:tanggal_cek'];
            $rules['merk_spesifikasi_baru'] = ['nullable', 'string'];
            $rules['tahun_pengadaan_baru'] = ['nullable', 'integer', 'min:1990', "max:{$maxYear}"];
        }

        $validated = $request->validate($rules);

        $temuan = $validated['kondisi_temuan'];
        $keluhan = trim((string) ($validated['keluhan'] ?? ''));
        if ($keluhan === '' && $temuan === 'Baik') {
            $keluhan = 'Pengecekan rutin: perangkat dalam kondisi baik dan siap digunakan.';
        }

        $data = [
            'perangkat_id' => $validated['perangkat_id'],
            'tanggal_cek' => $validated['tanggal_cek'],
            'kondisi_temuan' => $temuan,
            'keluhan' => $keluhan,
        ];

        if ($user->isAdmin()) {
            $status = $validated['status_penanganan'];
            $tindakan = $validated['tindakan'];
            $data['tindakan'] = $tindakan;
            $data['status_penanganan'] = $status;
            $data['catatan_teknisi'] = $validated['catatan_teknisi'] ?? null;
            $data['tanggal_selesai'] = $status === 'Selesai'
                ? ($validated['tanggal_selesai'] ?? now()->toDateString())
                : null;
        } else {
            $status = $temuan === 'Baik' ? 'Selesai' : 'Menunggu';
            $tindakan = 'Tidak Ada';
            $data['status_penanganan'] = $status;
            $data['tindakan'] = $tindakan;
            $data['tanggal_selesai'] = $status === 'Selesai' ? $validated['tanggal_cek'] : null;
        }

        $oldPerangkat = $pemeliharaan->perangkat;

        $pemeliharaan->update($data);
        $pemeliharaan->refresh();

        $pemeliharaan->perangkat->recalculateKondisiFromLogs(
            $pemeliharaan->tindakan,
            $user->isAdmin() ? ($validated['merk_spesifikasi_baru'] ?? null) : null,
            $user->isAdmin() && ! empty($validated['tahun_pengadaan_baru']) ? (int) $validated['tahun_pengadaan_baru'] : null
        );

        if ($oldPerangkat && $oldPerangkat->id !== $pemeliharaan->perangkat_id) {
            $oldPerangkat->recalculateKondisiFromLogs();
        }

        return redirect()->route('pemeliharaan.show', $pemeliharaan)
            ->with('success', "Log {$pemeliharaan->kode_log} berhasil diperbarui.");
    }

    public function destroy(Request $request, Pemeliharaan $pemeliharaan): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($request, $pemeliharaan);

        $kode = $pemeliharaan->kode_log;
        $perangkat = $pemeliharaan->perangkat;
        $ruanganId = $perangkat->ruangan_id;
        $pemeliharaan->delete();

        $perangkat->recalculateKondisiFromLogs();

        return redirect()->route('pemeliharaan.index', ['ruangan_id' => $ruanganId])
            ->with('success', "Log pengecekan {$kode} berhasil dihapus.");
    }

    private function authorizeOwnerOrAdmin(Request $request, Pemeliharaan $pemeliharaan): void
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return;
        }

        if ($pemeliharaan->user_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengubah atau menghapus laporan pengecekan milik Anda sendiri.');
        }

        if ($pemeliharaan->status_penanganan !== 'Menunggu') {
            abort(403, 'Laporan yang sudah diproses atau selesai tidak dapat diubah oleh pengguna. Hubungi Admin / Teknisi Lab.');
        }
    }
}
