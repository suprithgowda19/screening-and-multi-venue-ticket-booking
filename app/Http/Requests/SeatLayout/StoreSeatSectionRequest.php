<?php

namespace App\Http\Requests\SeatLayout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSeatSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $layoutId = $this->route('layout')?->id;

        return [
            'row_label' => [
                'required',
                'string',
                'max:2',
                'regex:/^[A-Za-z]+$/',
                Rule::unique('seat_sections')
                    ->where(fn ($q) => $q
                        ->where('seat_layout_id', $layoutId)
                        ->where('section', $this->input('section'))
                    ),
            ],

            'section' => [
                'required',
                Rule::in(['left', 'right']),
            ],

            'seat_count' => [
                'required',
                'integer',
                'min:1',
                'max:50',
            ],

            'order_index' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'row_label.unique' =>
                'This row and section already exist for this layout.',
        ];
    }
}
