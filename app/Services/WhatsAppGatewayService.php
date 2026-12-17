<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppGatewayService
{
    /**
     * Kirim pesan WhatsApp menggunakan Fonnte API.
     *
     * @param  string  $phoneNumber  Nomor tujuan (format: 08xx atau 628xx)
     * @param  string  $message  Isi pesan
     */
    public function send(string $phoneNumber, string $message): void
    {
        $token = config('services.fonnte.token');

        if (empty($token)) {
            Log::warning('Fonnte token is not set. WhatsApp message was not sent.');

            return;
        }

        try {
            $response = Http::withHeaders(['Authorization' => $token])
                ->timeout(10) // Hindari block panjang jika API down
                ->post('https://api.fonnte.com/send', [
                    'target' => $phoneNumber,
                    'message' => $message,
                ]);

            if (! $response->successful()) {
                Log::error('Fonnte API error: '.$response->body());
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp Gateway connection failed: '.$e->getMessage());
            // Sengaja tidak di-throw ulang agar tidak menggagalkan proses booking (Hard Rule)
        }
    }
}
