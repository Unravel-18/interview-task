<?php

namespace App\Http\Resources\Api\Invoices;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        /** @var Invoice $resource */
        $resource = $this->resource;

        return [
            'id'                => $resource->id,
            'status'            => $resource->status,
            'customer_name'     => $resource->customer_name,
            'customer_email'    => $resource->customer_email,
            'product_lines'     => $this->whenLoaded('productLines',function () use ($resource){
                return InvoiceProductLineResource::collection($resource->productLines);
            }),
            'total_price'       => $resource->total_price,
            'created_at' => $resource->created_at->toIso8601String(),
            'updated_at' => $resource->updated_at->toIso8601String(),
        ];
    }
}
