<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecordResep extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'record_resep';

    protected $fillable = [
        'rekam_medis_id',
        'obat_id',
        'jumlah',
        'harga_saat_ini',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_saat_ini' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Get the rekam_medis for this record_resep
     */
    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    /**
     * Get the obat for this record_resep
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(MasterObat::class, 'obat_id');
    }
}
