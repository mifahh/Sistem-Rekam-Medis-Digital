<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPemeriksaanFisik extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_pemeriksaan_fisik';

    protected $fillable = [
        'nama_pemeriksaan_fisik',
        'deskripsi',
    ];

    /**
     * Get all record_pemeriksaan_fisik for this pemeriksaan_fisik
     */
    public function recordPemeriksaanFisik(): HasMany
    {
        return $this->hasMany(RecordPemeriksaanFisik::class, 'pemeriksaan_fisik_id');
    }
}
