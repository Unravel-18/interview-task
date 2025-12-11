<?php

namespace App\DTO\Api\Invoices;

use Spatie\LaravelData\Data;

class InvoiceCreateDTO extends Data
{
    public function __construct(
        public string $customer_name,
        public string $customer_email,
        public ?array $product_lines = null,
        public ?float $total_price = null
    )
    {}
}
