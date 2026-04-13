<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hewan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hewan';

    protected $fillable = [
        'pemilik_id',
        'jenis_id',
        'nama_hewan',
        'jenis_kelamin',
        'usia',
        'ciri_fisik',
        'is_active',
    ];

    protected $casts = [
        'usia' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the pemilik for this hewan
     */
    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id');
    }

    /**
     * Get the jenis_hewan for this hewan
     */
    public function jenis(): BelongsTo
    {
        return $this->belongsTo(MasterJenisHewan::class, 'jenis_id');
    }

    /**
     * Get all rekam_medis for this hewan
     */
    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class, 'hewan_id');
    }

    /**
     * Get all invoice for this hewan
     */
    public function invoice(): HasMany
    {
        return $this->hasMany(Invoice::class, 'hewan_id');
    }
}
