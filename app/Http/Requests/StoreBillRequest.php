<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_number' => ['required', 'string', 'max:50'],
            'place' => ['required', 'string', 'max:100'],
            'bill_no' => ['nullable', 'string', 'max:50'],
            'date' => ['required', 'date'],
            'completed_date' => ['required', 'date'],
            'issue_no' => ['required', 'string', 'max:50'],
        ];
    }
}