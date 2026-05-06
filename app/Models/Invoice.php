<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'tagihan';

    protected $fillable = [
        'invoice_number',
        'pemilik_id',
        'nama_penerima',
        'hewan_id',
        'alamat',
        'nomor_telepon',
        'harga_jasa_dokter',
        'rekam_medis_id',
        'jumlah_total',
        'status',
        'metode_pembayaran',
        'tanggal_pembayaran',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'date',
        'jumlah_total' => 'decimal:2',
        'harga_jasa_dokter' => 'decimal:2',
    ];

    /**
     * Get the rekam_medis for this invoice
     */
    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    /**
     * Get the items for this invoice
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    /**
     * Get the pemilik for this invoice
     */
    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'pemilik_id');
    }

    /**
     * Get the hewan for this invoice
     */
    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'hewan_id');
    }
}
