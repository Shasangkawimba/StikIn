<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PsUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50'],
            'price_per_hour' => ['required', 'numeric', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
