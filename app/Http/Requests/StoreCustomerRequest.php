<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:customers,email'],
            'phone'       => ['nullable', 'string', 'max:30'],
            'preferences' => ['nullable', 'string', 'max:2000'],
            'id_number'   => ['nullable', 'string', 'max:100'],
        ];
    }
}
