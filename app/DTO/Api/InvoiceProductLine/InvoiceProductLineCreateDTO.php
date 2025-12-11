<?php

namespace App\DTO\Api\InvoiceProductLine;

use Spatie\LaravelData\Data;

class InvoiceProductLineCreateDTO extends Data
{
    public function __construct(
        public string $name,
        public float $unit_price,
        public int $quantity,
        public ?string $invoice_id = null,
        public ?float $total_unit_price = null
    )
    {}
}
