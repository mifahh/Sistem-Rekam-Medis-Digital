<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecordPemeriksaanPenunjang extends Model
{
    use SoftDeletes;

    protected $table = 'record_pemeriksaan_penunjang';

    protected $fillable = [
        'rekam_medis_id',
        'pemeriksaan_penunjang_id',
        'jumlah',
        'harga_saat_ini',
        'subtotal',
        'keterangan',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_saat_ini' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Relationship to RekamMedis
     */
    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class);
    }

    /**
     * Relationship to MasterPemeriksaanPenunjang
     */
    public function pemeriksaanPenunjang()
    {
        return $this->belongsTo(MasterPemeriksaanPenunjang::class, 'pemeriksaan_penunjang_id');
    }

    /**
     * Relationship to FilesPenunjang
     */
    public function filesPenunjang()
    {
        return $this->hasMany(FilesPenunjang::class, 'record_pemeriksaan_penunjang_id');
    }
}
