<?php

namespace App\Actions\Notifications;

use App\Models\Booking;
use App\Services\WhatsAppGatewayService;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class SendWhatsAppNotificationAction
{
    protected WhatsAppGatewayService $waGateway;

    public function __construct(WhatsAppGatewayService $waGateway)
    {
        $this->waGateway = $waGateway;
    }

    /**
     * Format and send the notification for a new booking.
     */
    public function execute(Booking $booking): void
    {
        // 1. Notifikasi ke Customer
        $customerMessage = "Halo {$booking->customer_name}!\n\n";
        $customerMessage .= "Booking Anda di *StikIn Rental* telah kami terima.\n\n";
        $customerMessage .= '🆔 Booking ID: *#STK-'.str_pad($booking->id, 5, '0', STR_PAD_LEFT)."*\n";
        $customerMessage .= "🎮 Unit: {$booking->psUnit->name}\n";
        $customerMessage .= '📅 Tanggal: '.Carbon::parse($booking->date)->translatedFormat('d M Y')."\n";
        $customerMessage .= '⏰ Jam: '.Carbon::parse($booking->start_time)->format('H:i')." ({$booking->duration_hours} Jam)\n\n";
        $customerMessage .= '💰 *Total Tagihan: Rp'.number_format($booking->total_price, 0, ',', '.')."*\n\n";
        $customerMessage .= "Silakan lakukan pembayaran ke:\n";
        $customerMessage .= "🏦 BCA 8273645192 a.n. StikIn Playstation\n\n";
        $customerMessage .= '🔗 Lihat e-tiket: '.URL::signedRoute('booking.summary', ['booking' => $booking])."\n\n";
        $customerMessage .= 'Jadwal Anda otomatis terkunci setelah admin memverifikasi pembayaran. Terima kasih!';

        $this->waGateway->send($booking->customer_whatsapp, $customerMessage);

        // 2. Notifikasi ke Admin (optional tapi direkomendasikan PRD)
        $adminPhone = config('services.fonnte.admin_phone');
        if ($adminPhone) {
            $adminMessage = "🚨 *BOOKING BARU PENDING*\n\n";
            $adminMessage .= 'ID: #STK-'.str_pad($booking->id, 5, '0', STR_PAD_LEFT)."\n";
            $adminMessage .= "Nama: {$booking->customer_name}\n";
            $adminMessage .= "Unit: {$booking->psUnit->name}\n";
            $adminMessage .= 'Tagihan: Rp'.number_format($booking->total_price, 0, ',', '.')."\n\n";
            $adminMessage .= 'Tunggu transfer dari user lalu konfirmasi via Dashboard Admin.';

            $this->waGateway->send($adminPhone, $adminMessage);
        }
    }
}
