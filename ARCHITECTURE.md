# ARCHITECTURE.md — StikIn

## Tujuan Dokumen
Menjelaskan struktur teknis Laravel + Blade + Alpine.js untuk StikIn — lebih sederhana dibanding Vendura (tidak ada Inertia/React), tapi tetap disiplin di bagian yang paling kritis: pencegahan double booking.

## Struktur Folder (Laravel + Blade + Alpine.js)

```text
app/
├── Actions/
│   ├── Bookings/
│   │   ├── CreateBookingAction.php       # Business logic booking baru + anti-bentrok
│   │   ├── ConfirmBookingAction.php      # Admin konfirmasi pembayaran
│   │   └── CancelBookingAction.php
│   └── Notifications/
│       └── SendWhatsAppNotificationAction.php   # Wrapper panggil WhatsApp Gateway API
├── Http/
│   ├── Controllers/
│   │   ├── BookingController.php          # Halaman publik: lihat jadwal, submit booking
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── BookingManagementController.php
│   │   │   └── PsUnitController.php
│   └── Requests/
│       ├── StoreBookingRequest.php
│       └── PsUnitRequest.php
├── Models/
│   ├── PsUnit.php
│   ├── Booking.php
│   └── Setting.php
├── Enums/
│   └── BookingStatus.php                  # PENDING_PAYMENT, CONFIRMED, COMPLETED, CANCELLED
└── Services/
    └── WhatsAppGatewayService.php          # Integrasi Fonnte/Wablas, terpisah dari Action

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php                   # Layout utama, load Alpine.js + Tailwind
│   ├── booking/
│   │   ├── units.blade.php                 # Daftar unit PS
│   │   ├── schedule.blade.php              # Kalender jadwal per unit (Alpine component)
│   │   ├── form.blade.php                  # Form isi data pelanggan
│   │   └── summary.blade.php               # Ringkasan + info pembayaran
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── bookings/index.blade.php
│   │   └── units/index.blade.php
│   └── components/
│       ├── status-badge.blade.php          # Blade component, reusable
│       └── ps-unit-card.blade.php
├── js/
│   └── alpine/
│       ├── bookingCalendar.js               # Alpine.data() component untuk kalender
│       └── bookingForm.js                   # Alpine.data() component untuk form step
└── css/
    └── app.css                              # Tailwind entry, design tokens dari DESIGN.md

routes/
└── web.php
```

## Pattern yang Dipakai

**Controller → Action → Model** (pola yang sama seperti Vendura — sudah terbukti bekerja baik, dipertahankan untuk konsistensi).

```php
// Controller: thin
class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, CreateBookingAction $action)
    {
        $booking = $action->execute($request->validated());
        return redirect()->route('booking.summary', $booking);
    }
}
```

**Anti-Double-Booking — Bagian Paling Kritis di Seluruh Aplikasi**

```php
// app/Actions/Bookings/CreateBookingAction.php
class CreateBookingAction
{
    public function execute(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            // Row lock: cegah race condition saat 2 request submit bersamaan
            $conflict = Booking::where('ps_unit_id', $data['ps_unit_id'])
                ->where('date', $data['date'])
                ->where('start_time', $data['start_time'])
                ->whereIn('status', [BookingStatus::PENDING_PAYMENT, BookingStatus::CONFIRMED])
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                throw new BookingConflictException('Slot ini baru saja dibooking orang lain.');
            }

            $booking = Booking::create([...$data, 'status' => BookingStatus::PENDING_PAYMENT]);

            SendWhatsAppNotificationAction::run($booking); // notifikasi ke admin

            return $booking;
        });
    }
}
```

**WAJIB juga ditambahkan unique constraint di level migration** (jaring pengaman kedua, independen dari logic aplikasi):
```php
Schema::table('bookings', function (Blueprint $table) {
    $table->unique(['ps_unit_id', 'date', 'start_time'], 'unique_active_slot')
        ->where('status', '!=', 'CANCELLED'); // partial unique index (jika driver DB mendukung) atau tangani di Action
});
```
Catatan: MySQL tidak mendukung partial unique index secara native seperti PostgreSQL — jika constraint kondisional ini penting, pertimbangkan kolom terpisah/soft-delete pattern, atau cukup andalkan `lockForUpdate()` + unique index sederhana pada kombinasi kolom tanpa syarat status, dan bersihkan/`CANCELLED` booking tidak dihitung di query aplikasi.

**Alpine.js Component Pattern** (bukan React, tapi tetap terstruktur, bukan script bertebaran):
```js
// resources/js/alpine/bookingCalendar.js
export default () => ({
    selectedDate: null,
    bookedSlots: [],
    async loadAvailability(unitId, date) {
        const res = await fetch(`/api/units/${unitId}/availability?date=${date}`);
        this.bookedSlots = await res.json();
    },
    isSlotAvailable(time) {
        return !this.bookedSlots.includes(time);
    },
});
```
```html
<!-- schedule.blade.php -->
<div x-data="bookingCalendar()" x-init="loadAvailability({{ $unit->id }}, selectedDate)">
    ...
</div>
```
Kenapa dipisah ke file `.js` terpisah (bukan inline `x-data="{ ... }"` besar di Blade): lebih mudah dibaca, di-maintain, dan di-test terpisah dari markup.

## Konvensi Penamaan

| Elemen | Konvensi | Contoh |
|---|---|---|
| Model | PascalCase, singular | `Booking`, `PsUnit` |
| Tabel DB | snake_case, plural | `bookings`, `ps_units` |
| Action class | PascalCase + `Action` suffix | `CreateBookingAction` |
| Alpine component file | camelCase | `bookingCalendar.js` |
| Blade component | kebab-case | `status-badge.blade.php` |
| Route name | kebab-case, resource-based | `booking.summary`, `admin.bookings.index` |

## Integrasi WhatsApp Gateway

```php
// app/Services/WhatsAppGatewayService.php
class WhatsAppGatewayService
{
    public function send(string $phoneNumber, string $message): void
    {
        Http::withToken(config('services.fonnte.token'))
            ->post('https://api.fonnte.com/send', [
                'target' => $phoneNumber,
                'message' => $message,
            ]);
    }
}
```
Dipanggil dari `SendWhatsAppNotificationAction`, bukan langsung dari Controller — supaya gampang diganti provider (Fonnte → Wablas) tanpa ubah banyak tempat, dan gampang di-mock saat testing.

## Batasan Eksplisit

- Jangan bangun kalender booking dari nol dengan library JS berat (FullCalendar dkk) di awal — cukup grid slot waktu sederhana dengan Alpine.js, sesuai kompleksitas kebutuhan (per jam, bukan multi-event kompleks).
- Jangan pasang Inertia/React — project ini sengaja pakai Blade + Alpine sesuai keputusan di PRD.md.
- Jangan skip unique constraint di database dengan alasan "sudah ada validasi di Action" — constraint level DB adalah requirement, bukan opsional, karena race condition tetap mungkin terjadi meski sudah pakai `lockForUpdate()` dalam skenario tertentu (multiple app server, dll).
- Jangan integrasikan payment gateway (Midtrans dkk) di fase awal — konfirmasi pembayaran tetap manual oleh admin sesuai PRD.md.