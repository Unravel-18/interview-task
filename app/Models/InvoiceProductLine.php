<?php

namespace App\Models;

use App\Observers\InvoiceProductLineObserver;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([InvoiceProductLineObserver::class])]
class InvoiceProductLine extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'unit_price',
        'quantity',
        'total_unit_price'
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'float',
            'total_unit_price' => 'float'
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

}
