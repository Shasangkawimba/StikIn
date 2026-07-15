# PRD — Project Requirements Document

## 1. Overview
**StikIn** ("Masukkan Stik PS") adalah sistem booking online untuk rental PlayStation yang menggantikan proses booking manual via WhatsApp. Aplikasi ini memungkinkan pelanggan melihat jadwal unit PS yang kosong secara real-time dan melakukan booking sendiri, sementara pemilik rental mendapat dashboard untuk mengelola unit, memverifikasi pembayaran, dan memantau seluruh booking dalam satu tempat.

**Masalah yang diselesaikan:**
Saat ini booking rental PS masih dilakukan manual lewat chat WhatsApp — pemilik harus cek satu-satu jadwal yang kosong, sering terjadi bentrok (2 orang booking jam yang sama), dan pelanggan harus menunggu balasan chat untuk tahu unit mana yang tersedia.

**Tujuan Utama:**
Pelanggan bisa langsung lihat unit PS mana yang kosong di jam berapa, booking dalam hitungan menit tanpa perlu chat bolak-balik, dan sistem **menjamin tidak ada bentrok jadwal** (double booking) sama sekali — ini requirement paling kritis di seluruh aplikasi.

## 2. Requirements
- **Booking tanpa akun (guest checkout):** pelanggan cukup isi nama & nomor WhatsApp, tidak perlu daftar/login.
- **Pencegahan Double Booking (WAJIB, prioritas tertinggi):** sistem harus menjamin 1 unit PS tidak bisa dibooking di jam yang sama oleh 2 pelanggan berbeda, bahkan jika keduanya submit booking dalam waktu yang nyaris bersamaan (race condition).
- **Tampilan ketersediaan real-time:** pelanggan melihat kalender/jadwal per unit PS, slot yang sudah terbooking otomatis tidak bisa dipilih lagi.
- **Alur status booking jelas:** `Pending Payment` → `Confirmed` → `Completed` / `Cancelled`.
- **Pembayaran manual:** tampilkan info QRIS/rekening bank pemilik, konfirmasi pembayaran dilakukan manual oleh admin setelah cek mutasi.
- **Notifikasi WhatsApp otomatis:** setiap ada booking baru masuk, sistem mengirim notifikasi ke WhatsApp pemilik (via WhatsApp Gateway API), bukan cuma muncul di dashboard.
- **Dashboard Admin:** kelola unit PS (nama, harga per jam, jam operasional), lihat & konfirmasi booking masuk, tandai booking selesai/dibatalkan.
- **Mobile-friendly:** mayoritas pelanggan akan mengakses dari HP (link dibagikan lewat WhatsApp/Instagram), tampilan harus optimal di layar kecil.

## 3. Core Features
- **Halaman Publik Jadwal & Booking:** pelanggan pilih unit PS, lihat kalender ketersediaan, pilih jam & durasi, isi data, submit booking.
- **Sistem Anti-Bentrok:** validasi ketat di level database (unique constraint + row locking), bukan cuma validasi aplikasi biasa.
- **Dashboard Admin — Kelola Booking:** tabel booking masuk dengan filter status, tombol konfirmasi pembayaran/pembatalan.
- **Dashboard Admin — Kelola Unit PS:** CRUD unit PS (nama, tipe misal PS4/PS5, harga per jam, status aktif/nonaktif).
- **Notifikasi WhatsApp Otomatis:** terintegrasi dengan WhatsApp Gateway (Fonnte/Wablas) untuk kirim notifikasi ke admin saat ada booking baru, dan opsional konfirmasi ke pelanggan saat admin approve.

## 4. User Flow

**a. Alur Pelanggan:**
1. Buka link StikIn (dibagikan admin lewat WA/Instagram/story).
2. Lihat daftar unit PS beserta harga per jam.
3. Pilih unit, lihat kalender jadwal, pilih tanggal & jam yang masih kosong.
4. Isi form: Nama, Nomor WhatsApp, Durasi main.
5. Submit — diarahkan ke halaman ringkasan berisi total biaya dan info pembayaran (QRIS/rekening).
6. Transfer manual, booking berstatus `Pending Payment`.
7. Setelah admin konfirmasi, status berubah `Confirmed` — pelanggan sah memiliki slot itu.

**b. Alur Admin (Pemilik Rental):**
1. Login ke dashboard admin.
2. Menerima notifikasi WhatsApp otomatis saat ada booking baru masuk.
3. Cek mutasi rekening/QRIS, klik "Konfirmasi Pembayaran" di dashboard.
4. Status booking berubah `Confirmed`, slot otomatis terkunci untuk pelanggan lain.
5. Setelah sesi main selesai, admin tandai booking sebagai `Completed`.
6. Kelola unit PS (tambah unit baru, ubah harga, nonaktifkan unit yang rusak) kapan saja dari dashboard.

## 5. Architecture
Aplikasi **Laravel monolith** dengan **Blade** sebagai templating engine dan **Alpine.js** untuk interaktivitas di sisi client (kalender booking, form dinamis) — tanpa build step JavaScript framework terpisah (bukan Inertia/React), sesuai kebutuhan proyek yang lebih sederhana dibanding Vendura.

```mermaid
sequenceDiagram
    actor Pelanggan
    participant Blade View (Alpine.js)
    participant Laravel Backend
    participant Database
    participant WhatsApp Gateway
    actor Admin

    Pelanggan->>Blade View (Alpine.js): Buka halaman jadwal unit PS
    Blade View (Alpine.js)->>Laravel Backend: Request data ketersediaan (AJAX/fetch)
    Laravel Backend->>Database: Query slot terbooking
    Database-->>Laravel Backend: Return data slot
    Laravel Backend-->>Blade View (Alpine.js): Render kalender ketersediaan

    Pelanggan->>Blade View (Alpine.js): Pilih slot & submit form booking
    Blade View (Alpine.js)->>Laravel Backend: POST booking request
    Laravel Backend->>Database: Transaction + row lock, cek bentrok, simpan (status: Pending)
    Database-->>Laravel Backend: Konfirmasi simpan
    Laravel Backend->>WhatsApp Gateway: Kirim notifikasi booking baru ke Admin
    Laravel Backend-->>Blade View (Alpine.js): Redirect ke halaman ringkasan + info pembayaran

    Admin->>Laravel Backend: Buka dashboard, klik "Konfirmasi Pembayaran"
    Laravel Backend->>Database: Update status booking → Confirmed
    Database-->>Laravel Backend: OK
```

## 6. Database Schema

**Daftar Tabel dan Kolom:**

1. **`ps_units` — Unit PlayStation**
   - `id` (Integer): *Primary Key*.
   - `name` (String): Nama unit (misal "PS5 - Unit 1").
   - `type` (String): Tipe konsol (PS4/PS5).
   - `price_per_hour` (Integer): Harga sewa per jam.
   - `is_active` (Boolean): Status aktif/nonaktif unit.

2. **`bookings` — Transaksi Booking**
   - `id` (Integer): *Primary Key*.
   - `ps_unit_id` (Integer): *Foreign Key* ke `ps_units`.
   - `customer_name` (String): Nama pemesan.
   - `customer_whatsapp` (String): Nomor WhatsApp pemesan.
   - `date` (Date): Tanggal booking.
   - `start_time` (Time): Jam mulai.
   - `duration_hours` (Integer): Durasi bermain (jam).
   - `total_price` (Integer): Total tagihan.
   - `status` (String): Enum (`PENDING_PAYMENT`, `CONFIRMED`, `COMPLETED`, `CANCELLED`).
   - `notes` (Text, nullable): Catatan tambahan dari pelanggan.
   - `created_at`, `updated_at` (Timestamp).

3. **`settings` — Pengaturan Umum (opsional, bisa juga di-hardcode/env di awal)**
   - `key` (String): misal `payment_info`, `whatsapp_admin_number`.
   - `value` (Text).

**Constraint kritis:** kombinasi `(ps_unit_id, date, start_time)` pada `bookings` yang berstatus aktif (`PENDING_PAYMENT`/`CONFIRMED`) harus unik — dijamin lewat unique index di database, bukan hanya validasi aplikasi.

```mermaid
erDiagram
    PS_UNITS ||--o{ BOOKINGS : "menerima booking"

    PS_UNITS {
        int id PK
        string name
        string type
        int price_per_hour
        boolean is_active
    }
    BOOKINGS {
        int id PK
        int ps_unit_id FK
        string customer_name
        string customer_whatsapp
        date date
        time start_time
        int duration_hours
        int total_price
        string status
        text notes
    }
```

## 7. Tech Stack
- **Framework:** **Laravel** — backend, routing, business logic.
- **Templating:** **Blade** — server-rendered views, tanpa build step JS framework terpisah.
- **Interaktivitas Client-side:** **Alpine.js** — untuk kalender booking interaktif, form dinamis, tanpa perlu React/Inertia.
- **Styling:** **Tailwind CSS** — utility-first, cocok dipadu Blade + Alpine.
- **Database:** **MySQL** — dipilih karena kompatibilitas luas dengan hosting terjangkau di Indonesia (relevan karena ini aplikasi bisnis nyata yang perlu deployment murah & mudah, bukan project pembelajaran skala besar seperti Vendura).
- **WhatsApp Notification:** **Fonnte** atau **Wablas** (WhatsApp Gateway API populer & terjangkau di Indonesia) — untuk notifikasi otomatis ke admin saat ada booking baru.
- **Autentikasi Admin:** Laravel built-in auth (session-based), cukup untuk 1 akun admin/pemilik.
- **Deployment:** VPS (misal IDCloudHost) dengan Nginx — karena ini aplikasi bisnis nyata yang akan dipakai terus-menerus, bukan sekadar portfolio demo.