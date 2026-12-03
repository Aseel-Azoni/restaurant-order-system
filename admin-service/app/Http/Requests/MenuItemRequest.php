<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'  => 'required|exists:categories,id',
            'name_en'      => 'required|string|max:255',
            'name_ar'      => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
        ];
    }
}