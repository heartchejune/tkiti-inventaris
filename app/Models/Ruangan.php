<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan';

    protected $fillable = [
        'kode_ruang',
        'nama_ruang',
        'jumlah_meja',
        'kapasitas',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_meja' => 'integer',
        'kapasitas' => 'integer',
    ];

    public function perangkat(): HasMany
    {
        return $this->hasMany(Perangkat::class, 'ruangan_id');
    }

    public function hasMejaLayout(): bool
    {
        return $this->jumlah_meja > 0;
    }
}
