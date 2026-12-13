<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // role check is done by the "role:admin" middleware
    }

    public function rules(): array
    {
        return [
            'number' => ['required', 'integer', 'min:1'],
            'seats'  => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['sometimes', 'in:free,occupied'],
        ];
    }
}
