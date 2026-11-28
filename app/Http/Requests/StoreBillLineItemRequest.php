<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBillLineItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_no' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:200'],
            'unit' => ['nullable', 'string', 'max:10'],
            'rate_per_unit' => ['required', 'numeric', 'min:0'],
            'qty' => ['required', 'integer', 'min:0'],
            'amount' => ['required', 'numeric', 'min:0'],
        ];
    }
}