<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Perangkat;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $totalPerangkat = Perangkat::count();
        $totalUnit = (int) Perangkat::where('kondisi', '!=', 'Diganti')->sum('jumlah');

        $conditionCounts = Perangkat::select('kondisi', DB::raw('COUNT(*) as total'))
            ->groupBy('kondisi')
            ->pluck('total', 'kondisi')
            ->toArray();

        $countBaik = (int) ($conditionCounts['Baik'] ?? 0);
        $countRusakRingan = (int) ($conditionCounts['Rusak Ringan'] ?? 0);
        $countRusakBerat = (int) ($conditionCounts['Rusak Berat'] ?? 0);
        $countDiperbaiki = (int) ($conditionCounts['Sedang Diperbaiki'] ?? 0);
        $countDiganti = (int) ($conditionCounts['Diganti'] ?? 0);

        $openReportsCount = Pemeliharaan::whereIn('status_penanganan', ['Menunggu', 'Diproses'])->count();

        // Kesiapan per ruangan CBT (Pola B untuk Lab 1 & Lab 2 + Server Room)
        $ruanganList = Ruangan::orderBy('kode_ruang')->get();
        $ruanganReadiness = $ruanganList->map(function (Ruangan $ruangan) {
            $perangkatRuang = $ruangan->perangkat()->where('kondisi', '!=', 'Diganti')->get();
            $pcList = $perangkatRuang->where('kategori', 'Komputer / PC Klien');
            $pcSiap = (int) $pcList->where('kondisi', 'Baik')->sum('jumlah');
            $pcTerpasang = (int) $pcList->sum('jumlah');
            $pcBermasalah = $pcList->where('kondisi', '!=', 'Baik')->count();

            $totalPerangkatRuang = $perangkatRuang->count();
            $perangkatBaik = $perangkatRuang->where('kondisi', 'Baik')->count();
            $perangkatBermasalah = $perangkatRuang->where('kondisi', '!=', 'Baik')->count();

            $targetKapasitas = $ruangan->kapasitas > 0 ? $ruangan->kapasitas : $totalPerangkatRuang;
            $nilaiSiap = $ruangan->kapasitas > 0 ? $pcSiap : $perangkatBaik;
            $persenSiap = $targetKapasitas > 0 ? min(100, (int) round(($nilaiSiap / $targetKapasitas) * 100)) : 100;

            return [
                'ruangan' => $ruangan,
                'is_lab_cbt' => $ruangan->kapasitas > 0,
                'pc_siap' => $pcSiap,
                'pc_terpasang' => $pcTerpasang,
                'pc_bermasalah' => $pcBermasalah,
                'total_perangkat' => $totalPerangkatRuang,
                'perangkat_baik' => $perangkatBaik,
                'perangkat_bermasalah' => $perangkatBermasalah,
                'baik' => $perangkatRuang->where('kondisi', 'Baik')->count(),
                'rusak_ringan' => $perangkatRuang->where('kondisi', 'Rusak Ringan')->count(),
                'rusak_berat' => $perangkatRuang->where('kondisi', 'Rusak Berat')->count(),
                'diperbaiki' => $perangkatRuang->where('kondisi', 'Sedang Diperbaiki')->count(),
                'persen_siap' => $persenSiap,
            ];
        });

        // Daftar laporan kerusakan terbaru yang belum selesai ditangani
        $activeIncidents = Pemeliharaan::with(['perangkat.ruangan', 'petugas'])
            ->whereIn('status_penanganan', ['Menunggu', 'Diproses'])
            ->latest('tanggal_cek')
            ->latest('id')
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'totalPerangkat',
            'totalUnit',
            'countBaik',
            'countRusakRingan',
            'countRusakBerat',
            'countDiperbaiki',
            'countDiganti',
            'openReportsCount',
            'ruanganReadiness',
            'activeIncidents'
        ));
    }
}
