<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterJenisHewan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_jenis_hewan';

    protected $fillable = [
        'nama_jenis',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all hewan for this jenis_hewan
     */
    public function hewan(): HasMany
    {
        return $this->hasMany(Hewan::class, 'jenis_id');
    }
}
