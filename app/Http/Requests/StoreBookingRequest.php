<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Public endpoint, no auth required
        return true;
    }

    public function rules(): array
    {
        return [
            'ps_unit_id' => ['required', 'exists:ps_units,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            // Validasi nomor WhatsApp (format Indonesia) - minimal harus angka dan length masuk akal
            'customer_whatsapp' => ['required', 'string', 'regex:/^08[0-9]{8,11}$/'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:12'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (harus dimulai dengan 08 dan panjang 10-13 digit).',
        ];
    }
}
