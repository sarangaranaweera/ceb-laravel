<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemDescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return [
                'description' => ['required', 'string', 'max:200'],
                'unit' => ['nullable', 'string', 'max:10'],
                'rate_per_unit' => ['required', 'numeric', 'min:0'],
            ];
        }

        return [
            'item_no' => ['required', 'string', 'max:50', Rule::unique('item_descriptions', 'item_no')],
            'description' => ['required', 'string', 'max:200'],
            'unit' => ['nullable', 'string', 'max:10'],
            'rate_per_unit' => ['required', 'numeric', 'min:0'],
        ];
    }
}