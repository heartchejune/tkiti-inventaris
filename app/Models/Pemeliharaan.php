<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeliharaan extends Model
{
    use HasFactory;

    protected $table = 'pemeliharaan';

    public const KONDISI_TEMUAN_OPTIONS = [
        'Baik' => 'Baik (Normal / Siap Ujian)',
        'Rusak Ringan' => 'Rusak Ringan',
        'Rusak Berat' => 'Rusak Berat',
    ];

    public const TINDAKAN_OPTIONS = [
        'Tidak Ada' => 'Tidak Ada / Normal',
        'Perbaikan' => 'Perbaikan',
        'Ganti Komponen' => 'Ganti Komponen',
        'Ganti Unit' => 'Ganti Unit',
    ];

    public const STATUS_PENANGANAN_OPTIONS = [
        'Menunggu' => 'Menunggu',
        'Diproses' => 'Diproses',
        'Selesai' => 'Selesai',
    ];

    protected $fillable = [
        'perangkat_id',
        'user_id',
        'tanggal_cek',
        'kondisi_temuan',
        'keluhan',
        'tindakan',
        'status_penanganan',
        'catatan_teknisi',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_cek' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(Perangkat::class, 'perangkat_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getKodeLogAttribute(): string
    {
        $year = $this->tanggal_cek ? $this->tanggal_cek->format('Y') : date('Y');

        return sprintf('LOG-%s-%03d', $year, $this->id);
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'Menunggu' => 'bg-[#FEF0D6] text-[#9A5B13] border border-[#F4D196]',
            'Diproses' => 'bg-[#FCE6EE] text-[#A8325D] border border-[#F2C0D2]',
            'Selesai' => 'bg-[#E6F0DA] text-[#3F5924] border border-[#C7DAA8]',
            default => 'bg-[#EFECE9] text-[#5E5752] border border-[#DCD5CF]',
        };
    }

    public static function temuanBadgeClass(string $temuan): string
    {
        return match ($temuan) {
            'Baik' => 'bg-[#E6F0DA] text-[#3F5924] border border-[#C7DAA8]',
            'Rusak Ringan' => 'bg-[#FEF0D6] text-[#9A5B13] border border-[#F4D196]',
            default => 'bg-[#FCE2EA] text-[#AD244F] border border-[#F3B5C8]',
        };
    }
}
