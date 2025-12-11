<?php

namespace App\Observers;

use App\Models\InvoiceProductLine;

class InvoiceProductLineObserver
{
    public function creating(InvoiceProductLine $invoiceProductLine): void
    {
        if (!$invoiceProductLine->total_unit_price){
            $invoiceProductLine->total_unit_price = $invoiceProductLine->unit_price * $invoiceProductLine->quantity;
        }
    }
}
