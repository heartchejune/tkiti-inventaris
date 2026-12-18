<?php

namespace App\Http\Controllers;

use App\Models\Perangkat;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RuanganController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ruangan::withCount([
            'perangkat',
            'perangkat as pc_baik_count' => function ($q) {
                $q->where('kategori', 'Komputer / PC Klien')->where('kondisi', 'Baik');
            },
            'perangkat as bermasalah_count' => function ($q) {
                $q->whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat', 'Sedang Diperbaiki']);
            },
        ]);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('kode_ruang', 'like', "%{$search}%")
                    ->orWhere('nama_ruang', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $ruangan = $query->orderBy('kode_ruang')->paginate(10)->withQueryString();

        return view('ruangan.index', compact('ruangan'));
    }

    public function create(): View
    {
        return view('ruangan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_ruang' => strtoupper(trim((string) $request->input('kode_ruang'))),
        ]);

        $validated = $request->validate([
            'kode_ruang' => ['required', 'string', 'max:20', 'unique:ruangan,kode_ruang'],
            'nama_ruang' => ['required', 'string', 'max:120'],
            'jumlah_meja' => ['required', 'integer', 'min:0', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:0', 'max:500'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'kode_ruang.unique' => 'Kode ruangan sudah digunakan.',
        ]);

        $validated['kode_ruang'] = strtoupper($validated['kode_ruang']);

        Ruangan::create($validated);

        return redirect()->route('ruangan.index')
            ->with('success', 'Ruangan CBT baru berhasil ditambahkan.');
    }

    public function show(Ruangan $ruangan): View
    {
        $perangkatList = $ruangan->perangkat()
            ->orderByRaw('no_meja IS NULL, no_meja ASC, no_bilik ASC')
            ->orderBy('nama_perangkat')
            ->get();

        $mejaGrid = [];
        if ($ruangan->hasMejaLayout()) {
            $mejaPerangkat = $perangkatList
                ->whereNotNull('no_meja')
                ->whereNotNull('no_bilik')
                ->where('kondisi', '!=', 'Diganti');

            for ($meja = 1; $meja <= $ruangan->jumlah_meja; $meja++) {
                $bilik1 = $mejaPerangkat->first(fn (Perangkat $p) => $p->no_meja === $meja && $p->no_bilik === 1);
                $bilik2 = $mejaPerangkat->first(fn (Perangkat $p) => $p->no_meja === $meja && $p->no_bilik === 2);

                $hasIssue = ($bilik1 && $bilik1->kondisi !== 'Baik') || ($bilik2 && $bilik2->kondisi !== 'Baik');

                $mejaGrid[$meja] = [
                    1 => $bilik1,
                    2 => $bilik2,
                    'has_issue' => $hasIssue,
                ];
            }
        }

        $nonMejaPerangkat = $perangkatList->filter(fn (Perangkat $p) => $p->no_meja === null || $p->no_bilik === null);

        return view('ruangan.show', compact('ruangan', 'perangkatList', 'mejaGrid', 'nonMejaPerangkat'));
    }

    public function edit(Ruangan $ruangan): View
    {
        return view('ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $request->merge([
            'kode_ruang' => strtoupper(trim((string) $request->input('kode_ruang'))),
        ]);

        $validated = $request->validate([
            'kode_ruang' => ['required', 'string', 'max:20', Rule::unique('ruangan', 'kode_ruang')->ignore($ruangan->id)],
            'nama_ruang' => ['required', 'string', 'max:120'],
            'jumlah_meja' => ['required', 'integer', 'min:0', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:0', 'max:500'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'kode_ruang.unique' => 'Kode ruangan sudah digunakan ruangan lain.',
        ]);

        $maxMejaTerisi = (int) ($ruangan->perangkat()->max('no_meja') ?? 0);
        if ($validated['jumlah_meja'] < $maxMejaTerisi) {
            throw ValidationException::withMessages([
                'jumlah_meja' => "Jumlah meja tidak boleh lebih kecil dari nomor meja tertinggi yang sudah terisi (Meja {$maxMejaTerisi}).",
            ]);
        }

        $ruangan->update($validated);

        return redirect()->route('ruangan.show', $ruangan)
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        if ($ruangan->perangkat()->exists()) {
            return redirect()->route('ruangan.index')
                ->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki perangkat TI terdaftar. Pindahkan atau hapus perangkat terlebih dahulu.');
        }

        $nama = $ruangan->nama_ruang;
        $ruangan->delete();

        return redirect()->route('ruangan.index')
            ->with('success', "Ruangan \"{$nama}\" berhasil dihapus.");
    }
}
