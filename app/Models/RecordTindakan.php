<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecordTindakan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'record_tindakan';

    protected $fillable = [
        'rekam_medis_id',
        'tindakan_id',
        'harga_saat_ini',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'harga_saat_ini' => 'decimal:2',
        'jumlah' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Get the rekam_medis for this record_tindakan
     */
    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    /**
     * Get the tindakan for this record_tindakan
     */
    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(MasterTindakan::class, 'tindakan_id');
    }
}
