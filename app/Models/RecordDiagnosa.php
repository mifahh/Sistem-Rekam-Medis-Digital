<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecordDiagnosa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'record_diagnosa';

    protected $fillable = [
        'rekam_medis_id',
        'diagnosa_id',
        'keterangan',
    ];

    /**
     * Get the rekam_medis for this record_diagnosa
     */
    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    /**
     * Get the diagnosa for this record_diagnosa
     */
    public function diagnosa(): BelongsTo
    {
        return $this->belongsTo(MasterDiagnosa::class, 'diagnosa_id');
    }
}
