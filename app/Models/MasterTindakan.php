<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterTindakan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_tindakan';

    protected $fillable = [
        'nama_tindakan',
        'deskripsi',
        'harga_dasar',
        'is_active',
    ];

    protected $casts = [
        'harga_dasar' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all record_tindakan for this tindakan
     */
    public function recordTindakan(): HasMany
    {
        return $this->hasMany(RecordTindakan::class, 'tindakan_id');
    }
}
