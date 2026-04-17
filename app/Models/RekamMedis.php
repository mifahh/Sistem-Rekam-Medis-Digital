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
        'hewan_id',
        'usia',
        'ciri_fisik',
        'user_id',
        'tanggal',
        'tujuan',
        'anamnesis',
        'suhu',
        'berat_badan',
        'catatan',
        'status',
        'current_step',
        'is_locked',
        'finalized_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'suhu' => 'integer',
        'berat_badan' => 'decimal:2',
        'usia' => 'integer',
        'is_locked' => 'boolean',
        'finalized_at' => 'date',
        'current_step' => 'integer',
    ];


    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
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
     * Get all record_pemeriksaan_penunjang for this rekam_medis
     */
    public function recordPemeriksaanPenunjang(): HasMany
    {
        return $this->hasMany(RecordPemeriksaanPenunjang::class, 'rekam_medis_id');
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
