<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterPemeriksaanPenunjang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_pemeriksaan_penunjang';

    protected $fillable = [
        'nama_pemeriksaan_penunjang',
        'harga_dasar',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'harga_dasar' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all record_pemeriksaan_penunjang for this pemeriksaan_penunjang
     */
    public function recordPemeriksaanPenunjang(): HasMany
    {
        return $this->hasMany(RecordPemeriksaanPenunjang::class, 'pemeriksaan_penunjang_id');
    }
}
