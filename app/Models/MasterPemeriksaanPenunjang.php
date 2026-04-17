<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPemeriksaanPenunjang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_pemeriksaan_penunjang';

    protected $fillable = [
        'nama_pemeriksaan_penunjang',
        'harga_dasar',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'harga_dasar' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
