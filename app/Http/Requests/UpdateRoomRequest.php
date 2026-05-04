<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'max:255'],
            'type'            => ['required', 'in:single,double,suite,deluxe,family'],
            'price_per_night' => ['required', 'numeric', 'min:1'],
            'status'          => ['required', 'in:available,occupied,maintenance'],
            'description'     => ['nullable', 'string', 'max:2000'],
            'capacity'        => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }
}
