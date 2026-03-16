<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterObat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_obat';

    protected $fillable = [
        'nama_obat',
        'satuan',
        'harga_satuan',
        'stok',
        'tanggal_expired',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'stok' => 'integer',
        'tanggal_expired' => 'date:Y-m-d',
    ];

    /**
     * Get all record_resep for this obat
     */
    public function recordResep(): HasMany
    {
        return $this->hasMany(RecordResep::class, 'obat_id');
    }
}
