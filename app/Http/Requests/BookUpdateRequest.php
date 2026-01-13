<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'created_date' => ['nullable', 'date'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ];
    }
}

