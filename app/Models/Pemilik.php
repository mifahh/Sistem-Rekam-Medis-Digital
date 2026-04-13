<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemilik extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pemilik';

    protected $fillable = [
        'nama_lengkap',
        'nomor_telepon',
        'alamat',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all hewan for this pemilik
     */
    public function hewan(): HasMany
    {
        return $this->hasMany(Hewan::class, 'pemilik_id');
    }

    /**
     * Get all rekam_medis for this pemilik
     */
    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class, 'pemilik_id');
    }
}
