# StikIn — Agent Rules

## 🎯 Project Core

- **App:** StikIn — Sistem Booking Rental PlayStation
- **Type:** Public booking system (guest checkout) + Admin dashboard
- **Scope:** Booking flow publik, manajemen unit PS, konfirmasi pembayaran manual, notifikasi WhatsApp otomatis
- **Constraint:** NO fitur baru, NO perubahan alur bisnis, NO perubahan arsitektur tanpa persetujuan eksplisit.

---

## ⚠️ Hard Rules

- **Zero Double Booking (ATURAN PALING KRITIS DI SELURUH APLIKASI):** Sebuah unit PS TIDAK BOLEH memiliki 2 booking aktif (`PENDING_PAYMENT` atau `CONFIRMED`) pada kombinasi `(ps_unit_id, date, start_time)` yang sama — dalam kondisi apapun, termasuk saat 2 request submit dalam waktu nyaris bersamaan (race condition). Ini WAJIB dijamin di 2 level: (1) `lockForUpdate()` + transaction di Action layer, DAN (2) unique constraint di level database migration. Jangan pernah mengandalkan salah satu saja.
- **Booking Immutable Setelah Confirmed:** Booking yang sudah berstatus `CONFIRMED` tidak boleh diubah jam/tanggalnya langsung — jika perlu reschedule, buat booking baru dan batalkan yang lama, jangan edit in-place data booking yang sudah dikonfirmasi.
- **Status Transition Harus Mengikuti Urutan:** `PENDING_PAYMENT → CONFIRMED → COMPLETED`, atau `PENDING_PAYMENT → CANCELLED` / `CONFIRMED → CANCELLED`. Tidak boleh lompat status (misal langsung dari `PENDING_PAYMENT` ke `COMPLETED` tanpa melalui `CONFIRMED`).
- **WhatsApp Notification Wajib Terkirim Saat Booking Baru:** Setiap booking baru (status `PENDING_PAYMENT`) WAJIB memicu notifikasi WhatsApp ke nomor admin. Jika pengiriman WA gagal, booking tetap harus tersimpan (jangan sampai kegagalan notifikasi membatalkan transaksi booking) — catat error secara terpisah, jangan silent fail tanpa log.
- **Guest Checkout, Tidak Ada Akun Pelanggan:** Jangan tambahkan sistem login/registrasi untuk pelanggan — sesuai PRD.md, booking dilakukan tanpa akun, cukup nama & nomor WhatsApp.
- **Data Kontak Pelanggan Sensitif:** Nomor WhatsApp pelanggan hanya boleh diakses lewat dashboard admin (autentikasi wajib), tidak boleh ter-expose di endpoint publik manapun (misal API ketersediaan slot tidak boleh mengembalikan data pelanggan booking lain, cukup status terisi/kosong).

---

## 🏗️ Architecture Rules

### Pemisahan Concern

- **Business logic booking** (termasuk validasi anti-bentrok) HARUS berada di Action class (`app/Actions/Bookings/`), TIDAK boleh ditulis langsung di Controller.
- **Integrasi WhatsApp Gateway** HARUS lewat `WhatsAppGatewayService`, TIDAK boleh panggil HTTP request ke provider langsung dari Controller/Action.
- **Alpine.js component** untuk logic kalender/form HARUS di file `.js` terpisah (`resources/js/alpine/`), bukan inline `x-data` besar langsung di file Blade.

### Halaman Publik vs Admin

- Halaman publik (booking flow) TIDAK memerlukan autentikasi.
- Semua route di bawah `admin.*` WAJIB dilindungi middleware auth — tidak ada pengecualian, termasuk endpoint API yang dipakai dashboard admin.

---

## 🗄️ Database Rules

### `ps_units`
- `price_per_hour` tidak boleh 0 atau negatif — validasi di `PsUnitRequest`.
- Unit dengan `is_active = false` tidak boleh muncul di halaman booking publik, tapi tetap terlihat di dashboard admin (untuk riwayat/reaktivasi).

### `bookings`
- `status` HARUS menggunakan Enum (`BookingStatus`), tidak boleh string bebas.
- `total_price` dihitung di backend (`duration_hours * ps_unit.price_per_hour`) saat booking dibuat, JANGAN percaya nilai `total_price` yang dikirim dari client/form — selalu hitung ulang di server.
- Kombinasi `(ps_unit_id, date, start_time)` untuk status aktif harus unik — lihat Hard Rules di atas.

---

## 🎨 Design Rules (Referensi DESIGN.md — jangan didefinisikan ulang di sini)

- Palet warna biru muda + putih, tipografi, dan motion rules mengikuti DESIGN.md sepenuhnya.
- Dashboard admin tetap menggunakan sistem visual yang sama dengan halaman publik — tidak boleh menjadi tema terpisah (misal dark mode admin sementara publik light mode).

---

## 🔒 Security Rules

Validation requirements:
- `customer_whatsapp` harus divalidasi format nomor Indonesia yang valid.
- `date` booking tidak boleh di masa lalu.
- `duration_hours` harus dalam rentang wajar (misal 1-12 jam, sesuaikan dengan jam operasional rental).

Authorization requirements:
- Endpoint admin (konfirmasi booking, kelola unit) hanya bisa diakses user dengan role admin/pemilik yang sudah login.
- Endpoint publik untuk cek ketersediaan slot tidak boleh membocorkan data booking pelanggan lain (nama/nomor WA) — hanya status terisi/kosong.

Never trust frontend validation. Selalu validasi ulang di backend menggunakan Form Request.

---

## ⚡ Performance Rules

- Query ketersediaan slot per unit per tanggal harus efisien (index pada kolom `ps_unit_id`, `date`) — ini query yang paling sering dipanggil (setiap pelanggan buka halaman jadwal).
- Tidak perlu caching Redis di fase awal — skala traffic aplikasi ini kecil (bisnis rental lokal), query langsung ke database MySQL sudah cukup cepat.

---

## ✅ Expected Output

Generate production-oriented code following:
- Laravel best practices
- Thin Controllers
- Action-based business logic (terutama untuk booking & anti-bentrok)
- Form Request validation
- Blade components untuk elemen UI yang reusable
- Alpine.js component terstruktur (file terpisah, bukan inline besar)

Rules:
- Be concise.
- Output code first.
- Avoid tutorials.
- Avoid speculative features.
- Avoid overengineering — ini aplikasi bisnis kecil-menengah, bukan sistem skala enterprise.
- Do not change architecture or business flow without approval.
- Follow documentation (PRD.md, DESIGN.md, ARCHITECTURE.md) before generating code.
- Prefer correctness (terutama anti-double-booking) di atas kecepatan development.