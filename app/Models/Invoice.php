<?php

namespace App\Models;

use App\Enums\Invoices\InvoiceStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasUuids;

    protected $fillable = [
        'status',
        'customer_name',
        'customer_email',
        'total_price'
    ];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatusEnum::class,
            'total_price' => 'float'
        ];
    }

    public function productLines(): HasMany
    {
        return $this->hasMany(InvoiceProductLine::class);
    }
}
