<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // role check is done by the "role:admin" middleware
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:100'],
            'capacity'  => ['required', 'integer', 'min:1', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
