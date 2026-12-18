<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perangkat extends Model
{
    use HasFactory;

    protected $table = 'perangkat';

    public const KATEGORI_OPTIONS = [
        'Komputer / PC Klien' => 'Komputer / PC Klien',
        'Server Lokal CBT' => 'Server Lokal CBT',
        'Perangkat Jaringan' => 'Perangkat Jaringan',
        'Kabel & Infrastruktur Jaringan' => 'Kabel & Infrastruktur Jaringan',
        'Keamanan & Monitoring' => 'Keamanan & Monitoring',
        'Daya & Pendukung' => 'Daya & Pendukung',
    ];

    public const KONDISI_OPTIONS = [
        'Baik' => 'Baik',
        'Rusak Ringan' => 'Rusak Ringan',
        'Rusak Berat' => 'Rusak Berat',
        'Sedang Diperbaiki' => 'Sedang Diperbaiki',
    ];

    protected $fillable = [
        'ruangan_id',
        'kode_aset',
        'nama_perangkat',
        'kategori',
        'merk_spesifikasi',
        'no_meja',
        'no_bilik',
        'lokasi_detail',
        'ip_address',
        'tahun_pengadaan',
        'jumlah',
        'kondisi',
        'catatan',
    ];

    protected $casts = [
        'no_meja' => 'integer',
        'no_bilik' => 'integer',
        'tahun_pengadaan' => 'integer',
        'jumlah' => 'integer',
    ];

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function pemeliharaan(): HasMany
    {
        return $this->hasMany(Pemeliharaan::class, 'perangkat_id')
            ->latest('tanggal_cek')
            ->latest('id');
    }

    public function getKondisiLabelAttribute(): string
    {
        return self::KONDISI_OPTIONS[$this->kondisi] ?? $this->kondisi;
    }

    public function recalculateKondisiFromLogs(
        ?string $tindakan = null,
        ?string $merkSpesifikasiBaru = null,
        ?int $tahunPengadaanBaru = null
    ): void {
        $openLogs = $this->pemeliharaan()
            ->whereIn('status_penanganan', ['Menunggu', 'Diproses'])
            ->get(['kondisi_temuan', 'status_penanganan', 'keluhan']);

        if ($openLogs->isEmpty()) {
            $kondisi = 'Baik';
        } elseif ($openLogs->contains('status_penanganan', 'Diproses')) {
            $kondisi = 'Sedang Diperbaiki';
        } elseif ($openLogs->contains('kondisi_temuan', 'Rusak Berat')) {
            $kondisi = 'Rusak Berat';
        } elseif ($openLogs->contains('kondisi_temuan', 'Rusak Ringan')) {
            $kondisi = 'Rusak Ringan';
        } else {
            $kondisi = 'Baik';
        }

        $updates = ['kondisi' => $kondisi];

        $latestKeluhan = trim((string) ($openLogs->first()?->keluhan ?? ''));
        if ($kondisi === 'Rusak Berat') {
            $updates['catatan'] = $latestKeluhan !== ''
                ? "Tidak siap untuk ujian — {$latestKeluhan}"
                : 'Tidak siap untuk ujian (Rusak Berat).';
        } elseif ($kondisi === 'Sedang Diperbaiki') {
            $updates['catatan'] = $latestKeluhan !== ''
                ? "Sedang dalam penanganan teknisi — {$latestKeluhan}"
                : 'Sedang dalam penanganan teknisi.';
        } elseif ($kondisi === 'Rusak Ringan') {
            $updates['catatan'] = $latestKeluhan !== ''
                ? "Bisa dipakai sementara (perlu pengecekan) — {$latestKeluhan}"
                : 'Bisa dipakai sementara (Rusak Ringan).';
        } else {
            $currentNote = trim((string) $this->catatan);
            $isAutoStatusNote = $currentNote === ''
                || str_starts_with($currentNote, 'Tidak siap untuk ujian')
                || str_starts_with($currentNote, 'Sedang dalam penanganan teknisi')
                || str_starts_with($currentNote, 'Bisa dipakai sementara');

            if ($isAutoStatusNote || $this->kategori === 'Komputer / PC Klien') {
                $updates['catatan'] = 'Siap digunakan untuk sesi ujian CBT/UTBK.';
            }
        }

        if ($tindakan === 'Ganti Unit') {
            $merk = trim((string) $merkSpesifikasiBaru);
            if ($merk !== '') {
                $updates['merk_spesifikasi'] = $merk;
            }
            if ($tahunPengadaanBaru !== null) {
                $updates['tahun_pengadaan'] = $tahunPengadaanBaru;
            }
        }

        $this->update($updates);
    }

    public function getPosisiLabelAttribute(): string
    {
        if ($this->no_meja && $this->no_bilik) {
            $kode = $this->lokasi_detail ?: self::formatKodeLokasi($this->ruangan?->kode_ruang, $this->no_meja, $this->no_bilik);
            return sprintf('%s (Meja %02d • Bilik %d)', $kode, $this->no_meja, $this->no_bilik);
        }

        return $this->lokasi_detail ?: 'Non-Meja';
    }

    public static function formatKodeLokasi(?string $kodeRuang, ?int $noMeja, ?int $noBilik): ?string
    {
        if (! $noMeja || ! $noBilik) {
            return null;
        }

        $prefix = $kodeRuang ? strtoupper($kodeRuang) : 'R';

        return sprintf('%s-M%02d-B%d', $prefix, $noMeja, $noBilik);
    }

    public static function kondisiBadgeClass(string $kondisi): string
    {
        return match ($kondisi) {
            'Baik' => 'bg-[#E6F0DA] text-[#3F5924] border border-[#C7DAA8]',
            'Rusak Ringan' => 'bg-[#FEF0D6] text-[#9A5B13] border border-[#F4D196]',
            'Rusak Berat' => 'bg-[#FCE2EA] text-[#AD244F] border border-[#F3B5C8]',
            'Sedang Diperbaiki' => 'bg-[#EAEAFA] text-[#45428A] border border-[#C9C9EE]',
            default => 'bg-[#EFECE9] text-[#5E5752] border border-[#DCD5CF]',
        };
    }
}
