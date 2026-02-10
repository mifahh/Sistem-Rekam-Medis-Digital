<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';

    protected $fillable = [
        'nomor_ambulator',
        'pemilik_id',
        'hewan_id',
        'nama_dokter_hewan',
        'tanggal_waktu',
        'tujuan',
        'suhu',
        'berat_badan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
        'suhu' => 'integer',
        'berat_badan' => 'decimal:2',
    ];

    /**
     * Get the hewan for this rekam_medis
     */
    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'hewan_id');
    }

    /**
     * Get the pemilik for this rekam_medis
     */
    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id');
    }

    /**
     * Get all record_pemeriksaan_fisik for this rekam_medis
     */
    public function recordPemeriksaanFisik(): HasMany
    {
        return $this->hasMany(RecordPemeriksaanFisik::class, 'rekam_medis_id');
    }

    /**
     * Get all record_diagnosa for this rekam_medis
     */
    public function recordDiagnosa(): HasMany
    {
        return $this->hasMany(RecordDiagnosa::class, 'rekam_medis_id');
    }

    /**
     * Get all record_tindakan for this rekam_medis
     */
    public function recordTindakan(): HasMany
    {
        return $this->hasMany(RecordTindakan::class, 'rekam_medis_id');
    }

    /**
     * Get all record_resep for this rekam_medis
     */
    public function recordResep(): HasMany
    {
        return $this->hasMany(RecordResep::class, 'rekam_medis_id');
    }

    /**
     * Get the invoice for this rekam_medis
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'rekam_medis_id');
    }
}
