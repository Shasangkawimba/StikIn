<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'duration_hours' => ['required', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $date = Carbon::parse($this->input('date'))->toDateString();
                $start = Carbon::parse($date.' '.$this->input('start_time'));
                $end = $start->copy()->addHours((int) $this->input('duration_hours'));
                $opening = Carbon::parse($date.' 10:00:00');
                $closing = Carbon::parse($date.' 22:00:00');

                if ($start->minute !== 0) {
                    $validator->errors()->add('start_time', 'Slot hanya tersedia per jam penuh.');
                } elseif ($start->lt($opening) || $start->gte($closing)) {
                    $validator->errors()->add('start_time', 'Jam mulai harus antara 10:00 dan 21:00.');
                }

                if ($end->gt($closing)) {
                    $validator->errors()->add('duration_hours', 'Durasi bermain melebihi jam operasional (tutup 22:00).');
                }

                if ($start->lt(now())) {
                    $validator->errors()->add('start_time', 'Waktu bermain tidak boleh di masa lalu.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (harus dimulai dengan 08 dan panjang 10-13 digit).',
        ];
    }
}
