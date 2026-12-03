<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name_en' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name_en')->ignore($this->category),
            ],
            'name_ar' => 'required|string|max:255',
        ];
    }
}