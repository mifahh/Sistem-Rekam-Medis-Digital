<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecordPemeriksaanFisik extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'record_pemeriksaan_fisik';

    protected $fillable = [
        'rekam_medis_id',
        'pemeriksaan_fisik_id',
        'hasil',
        'keterangan',
    ];

    /**
     * Get the rekam_medis for this record_pemeriksaan_fisik
     */
    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    /**
     * Get the pemeriksaan_fisik for this record_pemeriksaan_fisik
     */
    public function pemeriksaanFisik(): BelongsTo
    {
        return $this->belongsTo(MasterPemeriksaanFisik::class, 'pemeriksaan_fisik_id');
    }
}
