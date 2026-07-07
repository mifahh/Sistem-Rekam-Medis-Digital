<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterDiagnosa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_diagnosa';

    protected $fillable = [
        'nama_diagnosa',
        'deskripsi',
    ];

    /**
     * Get all record_diagnosa for this diagnosa
     */
    public function recordDiagnosa(): HasMany
    {
        return $this->hasMany(RecordDiagnosa::class, 'diagnosa_id');
    }
}
