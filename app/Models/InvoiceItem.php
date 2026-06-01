<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $table = 'invoice_items';

    protected $fillable = [
        'invoice_id',
        'item_name',
        'price_at_that_time',
        'qty',
        'subtotal',
        'item_start_date',
        'item_end_date',
    ];

    protected $casts = [
        'price_at_that_time' => 'decimal:2',
        'qty' => 'integer',
        'subtotal' => 'decimal:2',
        'item_start_date' => 'date',
        'item_end_date' => 'date',
    ];

    /**
     * Get the invoice for this item
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
