<?php

namespace App\Helpers;

use App\Models\Invoice;

class InvoiceHelper{

    /**
     * Generate a unique invoice number.
     * format : YYYYMMDD + urutan 3 digit
     */
    public static function generateInvoiceNumber(): string
    {
        $today = date('Ymd');

        $lastInvoice = Invoice::where('invoice_number', 'like', $today . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return (string) ($today . str_pad($nextNumber, 3, '0', STR_PAD_LEFT));
    }
}
