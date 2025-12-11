<?php

namespace App\Http\Requests\Api\Invoices;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceCreateRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'product_lines' => 'array|nullable',
            'product_lines.*' => 'required|array|min:1',
            'product_lines.*.name' => 'required|string|max:255',
            'product_lines.*.unit_price' => 'required|numeric|gt:0',
            'product_lines.*.quantity' => 'required|numeric|gt:0'
        ];
    }
}
