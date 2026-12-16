# StikIn

Sistem booking rental PlayStation: pelanggan melihat jadwal unit secara real-time, memesan tanpa akun, dan membayar manual; pemilik mengelola booking, verifikasi pembayaran, dan unit PS lewat dashboard admin. Notifikasi booking baru dikirim otomatis ke WhatsApp via Fonnte.

Fitur inti adalah **anti-double-booking**: satu unit tidak bisa dibooking ganda pada `(ps_unit_id, date, start_time)` yang sama, dijaga dengan `lockForUpdate()` di transaksi + unique index di database.

## Fitur

- Halaman publik: daftar unit aktif, jadwal slot per jam, form booking guest, ringkasan/e-tiket + info pembayaran
- Notifikasi WhatsApp ke pelanggan dan admin (Fonnte), kegagalan WA tidak membatalkan booking
- Login admin (single admin/pemilik)
- Dashboard admin: ringkasan, kelola booking (konfirmasi, batalkan, selesaikan sesuai urutan status), CRUD unit PS
- Tampilan mobile-first (Blade + Tailwind CSS 4 + Alpine.js)

## Tech Stack

- PHP 8.3+ / Laravel 13
- Blade + Alpine.js + Tailwind CSS 4 + Vite 8
- Database: SQLite untuk lokal, MySQL/MariaDB untuk production (migration unique slot memakai virtual generated column MySQL)
- Fonnte WhatsApp Gateway

## Menjalankan di Lokal

Prasyarat: PHP 8.3+, Composer, Node.js 22+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Buka http://localhost:8000.

Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` (atau `composer dev` untuk server + queue + Vite sekaligus).

### Akun Admin dari Seeder

`php artisan migrate --seed` membuat data contoh (unit PS, booking dummy) dan akun admin:

- Email: `admin@stikin.com`
- Password: `password`

**Ganti password ini** sebelum dipakai sungguhan. Di production jangan jalankan `db:seed`; buat admin dengan password kuat (lihat panduan deploy).

## Environment Penting

| Variabel | Keterangan |
|---|---|
| `APP_ENV`, `APP_DEBUG` | Production: `production`, `false` |
| `APP_URL` | URL publik aplikasi |
| `APP_KEY` | Dihasilkan `php artisan key:generate` |
| `DB_CONNECTION`, `DB_*` | `sqlite` lokal; `mysql` + kredensial MySQL di production |
| `FONNTE_TOKEN` | Token API Fonnte |
| `FONNTE_ADMIN_PHONE` | Nomor WhatsApp admin penerima notifikasi booking baru |
| `QUEUE_CONNECTION`, `SESSION_DRIVER`, `CACHE_STORE` | Default `database`; pastikan tabel tersedia via migration |

## Script

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Jalankan server lokal |
| `npm run dev` | Vite dev server (hot reload) |
| `npm run build` | Build aset production ke `public/build/` |
| `php artisan test` | Jalankan test PHPUnit |
| `./vendor/bin/pint` | Format PHP (Laravel Pint) |
| `php artisan migrate --seed` | Migrasi database + data contoh lokal |

## Struktur Proyek

```
app/
  Actions/Bookings/       Create/Confirm/Cancel/Complete booking (business logic + anti-bentrok)
  Actions/Notifications/  SendWhatsAppNotificationAction
  Http/Controllers/       BookingController (publik), AuthController, Admin/*
  Models/                 Booking, PsUnit, Setting, User
  Services/               WhatsAppGatewayService (Fonnte)
  Enums/BookingStatus.php PENDING_PAYMENT, CONFIRMED, COMPLETED, CANCELLED
database/migrations/      Schema + unique index slot aktif
resources/views/          Blade: booking/*, admin/*, auth/*, components/*
resources/js/alpine/      bookingCalendar.js, bookingForm.js
routes/web.php            Route publik + admin
docs/DEPLOY-VPS.md        Panduan deploy production ke VPS
```

## Panduan & Aturan Proyek

- [docs/DEPLOY-VPS.md](docs/DEPLOY-VPS.md) — deploy lengkap ke VPS (Nginx, PHP-FPM, MySQL, HTTPS, WhatsApp, backup, update, troubleshooting)
- [PRD.md](PRD.md) — kebutuhan produk dan alur pengguna
- [ARCHITECTURE.md](ARCHITECTURE.md) — arsitektur dan pola anti-double-booking
- [DESIGN.md](DESIGN.md) — design system
- [AGENTS.md](AGENTS.md) — aturan keras untuk kontributor/AI agent

## Catatan Sebelum Go-Live

- Ganti data rekening pembayaran dan nomor WhatsApp admin yang masih hardcoded di `resources/views/booking/summary.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/booking/units.blade.php`, dan `app/Actions/Notifications/SendWhatsAppNotificationAction.php`.
- Pastikan `FONNTE_TOKEN` dan `FONNTE_ADMIN_PHONE` terisi dan sudah diuji.
- Jangan commit `.env`; gunakan `.env.example` sebagai templat.
