<?php

namespace App\Http\Controllers;

use App\Models\Perangkat;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerangkatController extends Controller
{
    public function index(Request $request): View
    {
        $ruanganList = Ruangan::withCount([
            'perangkat',
            'perangkat as baik_count' => fn ($q) => $q->where('kondisi', 'Baik'),
            'perangkat as bermasalah_count' => fn ($q) => $q->whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat', 'Sedang Diperbaiki']),
        ])->orderBy('kode_ruang')->get();

        $totalSemuaPerangkat = $ruanganList->sum('perangkat_count');

        $selectedRuanganId = $request->filled('ruangan_id') ? (int) $request->ruangan_id : null;
        $selectedRuangan = $selectedRuanganId ? $ruanganList->firstWhere('id', $selectedRuanganId) : null;
        $showAll = $request->boolean('semua');

        $hasActiveFilter = $showAll
            || $request->filled('ruangan_id')
            || $request->filled('search')
            || $request->filled('no_meja')
            || $request->filled('kategori')
            || $request->filled('kondisi');

        $perangkat = null;

        if ($hasActiveFilter) {
            $query = Perangkat::with('ruangan');

            if ($request->filled('search')) {
                $search = $request->string('search')->trim();
                $query->where(function ($q) use ($search) {
                    $q->where('kode_aset', 'like', "%{$search}%")
                        ->orWhere('nama_perangkat', 'like', "%{$search}%")
                        ->orWhere('merk_spesifikasi', 'like', "%{$search}%")
                        ->orWhere('lokasi_detail', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%");
                });
            }

            if ($selectedRuanganId) {
                $query->where('ruangan_id', $selectedRuanganId);
            }

            if ($request->filled('no_meja')) {
                if ($request->no_meja === 'non_meja') {
                    $query->whereNull('no_meja');
                } else {
                    $query->where('no_meja', (int) $request->no_meja);
                }
            }

            if ($request->filled('kategori')) {
                $query->where('kategori', $request->kategori);
            }

            if ($request->filled('kondisi')) {
                $query->where('kondisi', $request->kondisi);
            }

            $perangkat = $query
                ->orderBy('ruangan_id')
                ->orderByRaw('no_meja IS NULL, no_meja ASC, no_bilik ASC')
                ->orderBy('kode_aset')
                ->paginate(60)
                ->withQueryString();
        }

        return view('perangkat.index', compact(
            'perangkat',
            'ruanganList',
            'totalSemuaPerangkat',
            'selectedRuangan',
            'showAll',
            'hasActiveFilter'
        ));
    }

    public function create(Request $request): View
    {
        $ruanganList = Ruangan::orderBy('kode_ruang')->get();
        $prefillRuanganId = $request->integer('ruangan_id') ?: null;
        $prefillNoMeja = $request->integer('no_meja') ?: null;
        $prefillNoBilik = $request->integer('no_bilik') ?: null;

        return view('perangkat.create', compact(
            'ruanganList',
            'prefillRuanganId',
            'prefillNoMeja',
            'prefillNoBilik'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePerangkat($request);

        $perangkat = Perangkat::create($validated);

        return redirect()->route('perangkat.index', ['ruangan_id' => $perangkat->ruangan_id])
            ->with('success', 'Perangkat TI berhasil ditambahkan ke inventaris Ruang CBT.');
    }

    public function show(Perangkat $perangkat): View
    {
        $perangkat->load(['ruangan', 'pemeliharaan.petugas']);

        return view('perangkat.show', compact('perangkat'));
    }

    public function edit(Perangkat $perangkat): View
    {
        $ruanganList = Ruangan::orderBy('kode_ruang')->get();

        return view('perangkat.edit', compact('perangkat', 'ruanganList'));
    }

    public function update(Request $request, Perangkat $perangkat): RedirectResponse
    {
        $validated = $this->validatePerangkat($request, $perangkat);

        $perangkat->update($validated);

        return redirect()->route('perangkat.show', $perangkat)
            ->with('success', 'Data perangkat TI berhasil diperbarui.');
    }

    public function destroy(Perangkat $perangkat): RedirectResponse
    {
        $nama = $perangkat->nama_perangkat;
        $ruanganId = $perangkat->ruangan_id;
        $perangkat->delete();

        return redirect()->route('perangkat.index', ['ruangan_id' => $ruanganId])
            ->with('success', "Perangkat \"{$nama}\" berhasil dihapus dari inventaris.");
    }

    private function validatePerangkat(Request $request, ?Perangkat $ignore = null): array
    {
        $maxYear = (int) date('Y') + 1;

        $request->merge([
            'kode_aset' => trim((string) $request->input('kode_aset')),
        ]);

        $validated = $request->validate([
            'ruangan_id' => ['required', 'exists:ruangan,id'],
            'kode_aset' => [
                'required',
                'string',
                'max:40',
                $ignore
                    ? Rule::unique('perangkat', 'kode_aset')->ignore($ignore->id)
                    : 'unique:perangkat,kode_aset',
            ],
            'nama_perangkat' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(array_keys(Perangkat::KATEGORI_OPTIONS))],
            'merk_spesifikasi' => ['nullable', 'string'],
            'no_meja' => ['nullable', 'integer', 'min:1', 'max:100', 'required_with:no_bilik'],
            'no_bilik' => ['nullable', 'integer', Rule::in([1, 2]), 'required_with:no_meja'],
            'lokasi_detail' => ['nullable', 'string', 'max:120'],
            'ip_address' => ['nullable', 'ip'],
            'tahun_pengadaan' => ['nullable', 'integer', 'min:1990', "max:{$maxYear}"],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
            'kondisi' => ['required', Rule::in(array_keys(Perangkat::KONDISI_OPTIONS))],
            'catatan' => ['nullable', 'string'],
        ], [
            'ruangan_id.required' => 'Ruangan penempatan wajib dipilih.',
            'kode_aset.unique' => 'Kode aset sudah terdaftar pada perangkat lain.',
            'no_meja.required_with' => 'Nomor meja wajib diisi jika nomor bilik dipilih.',
            'no_bilik.required_with' => 'Nomor bilik (1 atau 2) wajib dipilih jika nomor meja diisi.',
            'ip_address.ip' => 'Format IP Address tidak valid (contoh: 192.168.10.11).',
        ]);

        $noMeja = isset($validated['no_meja']) ? (int) $validated['no_meja'] : null;
        $noBilik = isset($validated['no_bilik']) ? (int) $validated['no_bilik'] : null;
        $ruangan = Ruangan::findOrFail($validated['ruangan_id']);

        if ($noMeja !== null && $ruangan->jumlah_meja === 0) {
            throw ValidationException::withMessages([
                'no_meja' => "Ruangan {$ruangan->nama_ruang} tidak memiliki meja/bilik peserta. Kosongkan nomor meja & bilik untuk perangkat non-meja.",
            ]);
        }

        if ($noMeja !== null && $ruangan->jumlah_meja > 0 && $noMeja > $ruangan->jumlah_meja) {
            throw ValidationException::withMessages([
                'no_meja' => "Nomor meja melebihi jumlah meja pada {$ruangan->nama_ruang} (maks. {$ruangan->jumlah_meja}).",
            ]);
        }

        if ($validated['kategori'] === 'Komputer / PC Klien' && $ruangan->jumlah_meja > 0) {
            if ($noMeja === null || $noBilik === null) {
                throw ValidationException::withMessages([
                    'no_meja' => 'PC Klien di ruang ujian wajib memilih nomor meja dan bilik.',
                ]);
            }

            if ((int) $validated['jumlah'] !== 1) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah PC Klien per bilik harus 1 unit.',
                ]);
            }
        }

        if ($noMeja !== null && $noBilik !== null) {
            $occupied = Perangkat::where('ruangan_id', $ruangan->id)
                ->where('no_meja', $noMeja)
                ->where('no_bilik', $noBilik)
                ->when($ignore, fn ($q) => $q->where('id', '!=', $ignore->id))
                ->exists();

            if ($occupied) {
                $kodeSlot = Perangkat::formatKodeLokasi($ruangan->kode_ruang, $noMeja, $noBilik);
                throw ValidationException::withMessages([
                    'no_bilik' => "Posisi {$kodeSlot} sudah ditempati perangkat lain. Edit perangkat yang ada di posisi tersebut atau pilih meja/bilik kosong.",
                ]);
            }
        }

        $validated['no_meja'] = $noMeja;
        $validated['no_bilik'] = $noBilik;

        if ($noMeja !== null && $noBilik !== null) {
            $oldAutoLokasi = $ignore && $ignore->no_meja && $ignore->no_bilik
                ? Perangkat::formatKodeLokasi($ignore->ruangan?->kode_ruang, $ignore->no_meja, $ignore->no_bilik)
                : null;

            if (empty($validated['lokasi_detail']) || ($oldAutoLokasi !== null && $validated['lokasi_detail'] === $oldAutoLokasi)) {
                $validated['lokasi_detail'] = Perangkat::formatKodeLokasi($ruangan->kode_ruang, $noMeja, $noBilik);
            }
        }

        return $validated;
    }
}
