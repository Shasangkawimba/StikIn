# TASKS.md — StikIn

## Cara Pakai File Ini
Eksekusi berurutan dari atas ke bawah. **Phase 3 (Anti-Double-Booking) adalah bagian paling kritis di seluruh project** — jangan lanjut ke phase berikutnya sebelum ini benar-benar teruji, karena ini satu-satunya alasan aplikasi ini dibuat (menggantikan sistem WA yang sering bentrok).

---

## Phase 0 — Setup Project

- [ ] Init project Laravel baru
- [ ] Install & setup Tailwind CSS
- [ ] Install Alpine.js (via CDN atau npm, sesuai preferensi build tool)
- [ ] Setup `docker-compose.yml`: Laravel app, MySQL (opsional, bisa juga langsung pakai local MySQL/valet/herd untuk development)
- [ ] Setup layout dasar (`layouts/app.blade.php`) dengan palet warna dari DESIGN.md
- [ ] **Checkpoint:** halaman kosong bisa diakses, Tailwind & Alpine.js terkonfirmasi jalan (test dengan komponen Alpine sederhana)

## Phase 1 — Database & Model Foundation

- [ ] Migration: `ps_units` (name, type, price_per_hour, is_active)
- [ ] Migration: `bookings` (ps_unit_id, customer_name, customer_whatsapp, date, start_time, duration_hours, total_price, status, notes)
- [ ] Migration: `settings` (key, value) — opsional, untuk payment_info & whatsapp_admin_number
- [ ] Enum `BookingStatus` (PENDING_PAYMENT, CONFIRMED, COMPLETED, CANCELLED)
- [ ] Model + relationship Eloquent (`PsUnit`, `Booking`, `Setting`)
- [ ] Seeder: 2-3 unit PS contoh (PS4, PS5) untuk testing
- [ ] **Checkpoint:** `php artisan migrate:fresh --seed` jalan tanpa error, data unit PS bisa dilihat via Tinker

## Phase 2 — Halaman Publik: Lihat Unit & Jadwal (Read-Only Dulu)

- [ ] `BookingController@units` — tampilkan daftar unit PS aktif (card: nama, tipe, harga)
- [ ] `BookingController@schedule` — halaman kalender/jadwal per unit
- [ ] Endpoint API sederhana untuk cek ketersediaan slot per tanggal (dipanggil Alpine.js via fetch)
- [ ] `resources/js/alpine/bookingCalendar.js` — component Alpine untuk render grid slot, load data ketersediaan
- [ ] Styling sesuai DESIGN.md (slot kosong = biru muda solid, terisi = abu-abu, mobile-first)
- [ ] **Checkpoint:** buka halaman jadwal, slot yang sudah ada di seed data (jika ada) terlihat berbeda visual dari slot kosong — belum ada booking beneran, baru tampilan.

## Phase 3 — Anti-Double-Booking (PALING KRITIS — kerjakan hati-hati, uji berulang)

- [ ] `CreateBookingAction` — logic booking baru dengan `DB::transaction()` + `lockForUpdate()`, cek konflik sebelum insert
- [ ] Tambahkan unique constraint di migration `bookings` sesuai `ARCHITECTURE.md` (sesuaikan dengan keterbatasan MySQL soal partial unique index)
- [ ] `StoreBookingRequest` — validasi nama, nomor WA (format Indonesia), tanggal tidak boleh masa lalu, durasi wajar
- [ ] `BookingController@store` — panggil `CreateBookingAction`, tangani exception konflik dengan pesan jelas ke pelanggan
- [ ] `total_price` dihitung ulang di backend, TIDAK percaya nilai dari form
- [ ] **Checkpoint (WAJIB diuji manual, bukan cuma baca kode):** buka 2 tab browser berbeda, coba submit booking di slot & unit yang SAMA secara nyaris bersamaan — pastikan hanya 1 yang berhasil, yang kedua dapat pesan error jelas, BUKAN dua-duanya berhasil tersimpan.

## Phase 4 — Form Booking & Ringkasan

- [ ] `booking/form.blade.php` — form isi nama, nomor WA, konfirmasi durasi (Alpine.js untuk step-based UI jika diperlukan)
- [ ] `booking/summary.blade.php` — tampilkan ringkasan booking + total harga + info pembayaran (QRIS/rekening dari `settings`)
- [ ] **Checkpoint:** alur lengkap dari pilih unit → pilih jam → isi form → submit → lihat ringkasan berjalan mulus di mobile

## Phase 5 — Notifikasi WhatsApp

- [ ] `WhatsAppGatewayService` — integrasi ke Fonnte/Wablas (pilih salah satu, sesuaikan dengan akun yang didaftarkan)
- [ ] `SendWhatsAppNotificationAction` — dipanggil setelah booking baru tersimpan
- [ ] Pastikan kegagalan pengiriman WA TIDAK membatalkan booking yang sudah tersimpan (log error terpisah)
- [ ] **Checkpoint:** submit booking test, cek notifikasi WA benar-benar masuk ke nomor admin yang dikonfigurasi

## Phase 6 — Autentikasi Admin

- [ ] Setup Laravel auth (built-in, cukup 1 akun admin/pemilik, tidak perlu registrasi publik)
- [ ] Middleware auth untuk semua route `admin.*`
- [ ] **Checkpoint:** akses `/admin` tanpa login redirect ke halaman login, dengan login berhasil masuk dashboard

## Phase 7 — Dashboard Admin: Kelola Booking

- [ ] `Admin\BookingManagementController@index` — tabel semua booking dengan filter status
- [ ] Tombol "Konfirmasi Pembayaran" (`ConfirmBookingAction`, status → `CONFIRMED`)
- [ ] Tombol "Batalkan" (`CancelBookingAction`, status → `CANCELLED`)
- [ ] Tombol "Tandai Selesai" (status `CONFIRMED` → `COMPLETED`)
- [ ] Validasi transisi status mengikuti urutan yang benar sesuai `AGENTS.md` (tidak bisa lompat status)
- [ ] **Checkpoint:** admin bisa lihat booking masuk, konfirmasi, dan status berubah benar sesuai alur

## Phase 8 — Dashboard Admin: Kelola Unit PS

- [ ] `Admin\PsUnitController` — CRUD unit PS (tambah, edit harga, nonaktifkan)
- [ ] Unit yang `is_active = false` otomatis hilang dari halaman publik tapi tetap ada di admin
- [ ] **Checkpoint:** tambah unit baru dari admin, langsung muncul di halaman publik; nonaktifkan unit, langsung hilang dari halaman publik

## Phase 9 — Polish & Mobile Testing

- [ ] Test seluruh alur booking dari HP beneran (bukan cuma resize browser desktop)
- [ ] Pastikan input nomor WhatsApp pakai keyboard numerik di mobile (`type="tel"`)
- [ ] Cek kontras warna & keterbacaan status badge sesuai DESIGN.md
- [ ] Review ulang: apakah ada endpoint publik yang tidak sengaja membocorkan data pelanggan lain (nama/nomor WA)

## Phase 10 — Deployment

- [ ] Setup environment production di VPS (Nginx, MySQL, Supervisor jika ada queue)
- [ ] Konfigurasi `WHATSAPP_GATEWAY_TOKEN` dan kredensial lain di `.env` production
- [ ] Uji end-to-end di environment production dengan booking sungguhan (nominal kecil/test)
- [ ] Setup SSL (Certbot)
- [ ] Serah terima ke pemilik rental — sediakan panduan singkat cara pakai dashboard admin

---

## Catatan Prioritas
Kalau waktu terbatas, urutan yang TIDAK BOLEH dikompromikan: **Phase 3 (Anti-Double-Booking)** dan **Phase 6-7 (Auth + Konfirmasi Admin)**. Fitur seperti styling polish (Phase 9) atau bahkan notifikasi WhatsApp (Phase 5) bisa menyusul belakangan jika perlu, tapi sistem yang masih bisa bentrok jadwal artinya aplikasi ini gagal menyelesaikan masalah utamanya.