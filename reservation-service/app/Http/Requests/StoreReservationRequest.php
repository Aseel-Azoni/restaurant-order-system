<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Access is restricted by the "role:waiter" middleware.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Exactly one of room_id / table_id.
            'room_id' => [
                'nullable',
                'required_without:table_id',
                'prohibits:table_id',
                Rule::exists('rooms', 'id')->where('is_active', true),
            ],
            'table_id' => ['nullable', 'required_without:room_id', 'integer', 'min:1'],

            'customer_name'    => ['required', 'string', 'max:100'],
            'customer_phone'   => ['required', 'string', 'max:20'],
            'guests'           => ['required', 'integer', 'min:1'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time'       => ['required', 'date_format:H:i'],
            'end_time'         => ['required', 'date_format:H:i', 'after:start_time'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // A blank select arrives as null. Drop it so "prohibits" only sees a real choice.
        $blank = array_filter(
            ['room_id', 'table_id'],
            fn ($key) => in_array($this->input($key), [null, ''], true)
        );

        if ($blank) {
            $this->replace(Arr::except($this->all(), $blank));
        }
    }
}
