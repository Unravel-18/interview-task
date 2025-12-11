<?php

namespace App\Http\Resources\Api\Invoices;

use App\Models\InvoiceProductLine;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceProductLineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var InvoiceProductLine $resource */
        $resource = $this->resource;
        return [
            'id' => $resource->id,
            'invoice_id' => $resource->invoice_id,
            'name' => $resource->name,
            'unit_price' => $resource->unit_price,
            'quantity' => $resource->quantity,
            'total_unit_price' => $resource->total_unit_price,
            'created_at' => $resource->created_at->toIso8601String(),
            'updated_at' => $resource->updated_at->toIso8601String(),
        ];
    }
}
