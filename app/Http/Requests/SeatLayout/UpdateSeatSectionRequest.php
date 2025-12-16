<?php

namespace App\Http\Requests\SeatLayout;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeatSectionRequest extends FormRequest
{
    /**
     * Authorization handled elsewhere
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a seat section
     */
    public function rules(): array
    {
        return [
            'row_label'   => ['required', 'string', 'max:5'],
            'section'     => ['required', 'in:left,right'],
            'seat_count'  => ['required', 'integer', 'min:1'],
            'order_index' => ['required', 'integer', 'min:1'],
        ];
    }
}
