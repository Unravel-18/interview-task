<?php

namespace App\Rules;

use App\Models\InvoiceProductLine;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Ramsey\Uuid\Uuid;

class InvoiceFilledProductLinesRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (Uuid::isValid($value)){
            $linesExists = InvoiceProductLine::query()
                ->where('invoice_id', $value)
                ->where('quantity', '>', '0')
                ->where('unit_price', '>', '0')
                ->where('total_unit_price', '>', '0')
                ->exists();
            if (!$linesExists){
                $fail('Invoice must have at least one product fulfilled product line');
            }
        }
    }
}
