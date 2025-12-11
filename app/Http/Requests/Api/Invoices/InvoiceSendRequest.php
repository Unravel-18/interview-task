<?php

namespace App\Http\Requests\Api\Invoices;

use App\Enums\Invoices\InvoiceStatusEnum;
use App\Rules\InvoiceFilledProductLinesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceSendRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'resource_id' => [
                'required',
                'uuid',
                Rule::exists('invoices','id')->where('status',InvoiceStatusEnum::Draft->value),
                new InvoiceFilledProductLinesRule()
            ],
            'to_email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ];
    }
}
