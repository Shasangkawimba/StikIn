# DESIGN.md — StikIn

## Brand Personality
**Simple, Friendly, Trustworthy.** Berbeda dari Vendura (corporate/serius) — StikIn ditujukan untuk pelanggan umum (anak muda, mahasiswa, siapapun yang mau sewa PS), jadi harus terasa **approachable dan gampang dipakai**, tapi tetap rapi dan bisa dipercaya untuk urusan pembayaran. Nama "StikIn" sendiri punya nuansa santai/pun lokal — desainnya boleh hangat, tidak perlu kaku seperti aplikasi enterprise.

**Referensi:** aplikasi booking konsumen yang simpel seperti Traveloka/Tiket.com versi minimalis (bagian pemilihan jadwal & pembayarannya), atau Google Calendar untuk kejelasan visual slot waktu.

## Color Strategy
**Biru muda + putih, simple nan elegan** (sesuai arahan).

- Background utama: putih bersih (`#FFFFFF`) atau off-white sangat terang (`#F8FAFC`).
- Warna primer/aksen: biru muda (`#60A5FA` atau `#3B82F6` untuk elemen yang butuh sedikit lebih kontras seperti tombol utama).
- Warna sekunder untuk background section/card: biru sangat muda (`#EFF6FF` atau `#DBEAFE`) — dipakai untuk membedakan card/section tanpa perlu border tebal.
- Teks utama: abu-abu gelap (`#1E293B`), BUKAN hitam pekat — supaya tetap terasa lembut, konsisten dengan tema biru muda.
- Status warna (untuk booking): `CONFIRMED` → hijau lembut, `PENDING_PAYMENT` → kuning/amber lembut, `CANCELLED` → merah lembut, `COMPLETED` → abu-abu netral. Semua dalam versi "muda"/tidak terlalu saturated, konsisten dengan mood keseluruhan.

**Prinsip:** ini KEBALIKAN dari Vendura (dark, restrained, navy) — di sini terang, lapang, dan ramah dilihat siapapun termasuk pelanggan yang buka dari HP di tempat terang/siang hari.

## Typography
- Sans-serif yang friendly tapi tetap rapi: **Inter** atau **Plus Jakarta Sans** (yang kedua punya kesan sedikit lebih hangat/rounded, cocok untuk audiens konsumen umum).
- Hierarki jelas: harga & waktu (informasi paling penting saat booking) harus besar dan mudah dibaca sekilas — pelanggan sering buka sambil buru-buru.
- Hindari font yang terlalu formal/kaku (jangan pakai serif, jangan pakai monospace sebagai elemen utama — beda dari Vendura/portfolio yang basis developer).

## Motion Energy
- **Ringan dan responsif**, bukan restrained-minimalis seperti Vendura. Transisi antar step booking (pilih unit → pilih jam → isi form → ringkasan) boleh pakai slide/fade yang terasa "hidup", karena target audiensnya konsumen umum yang mengapresiasi micro-interaction ringan.
- Slot kalender yang di-klik memberi feedback visual jelas dan cepat (highlight biru, checkmark) — penting karena ini aksi paling sering dilakukan pelanggan.
- Loading state saat submit booking harus jelas terlihat (spinner/progress), karena ini melibatkan uang & jadwal — pelanggan perlu yakin aksinya "kepencet".
- Hormati `prefers-reduced-motion`, tapi karena aplikasi ini fokus fungsi transaksional, prioritaskan kejelasan feedback di atas estetika animasi.

## Layout & Framing
- Mobile-first — desain dan uji dari layar HP dulu, baru pastikan tetap rapi di desktop (mayoritas akses dari HP, sesuai requirement di PRD.md).
- Kalender booking harus jelas menunjukkan slot kosong vs terisi (misal warna biru muda solid = kosong, abu-abu = terisi/tidak bisa dipilih) — jangan pakai teks kecil yang butuh dibaca teliti, harus scannable sekilas.
- Card unit PS (di halaman pilih unit) tampilkan info penting langsung: nama unit, tipe (PS4/PS5), harga per jam — tanpa perlu klik dulu untuk tahu harga.
- Dashboard admin boleh lebih fungsional/padat (data booking dalam tabel), tapi tetap pakai palet warna yang sama, jangan berubah jadi tema gelap terpisah.

## Anti-references
1. Jangan pakai estetika dark/restrained seperti Vendura atau portfolio — target audiens dan konteks penggunaan beda total.
2. Jangan bikin proses booking berbelit (banyak step tak perlu) — pelanggan booking PS itu impulsif/cepat, alur harus minim friksi.
3. Jangan pakai warna biru yang terlalu tua/korporat (misal navy pekat) — itu bukan "biru muda" yang diminta, kesannya jadi lebih serius dari yang diinginkan.
4. Jangan bikin dashboard admin dengan tema visual berbeda drastis dari halaman publik — tetap 1 sistem visual yang sama, cukup layout-nya yang lebih data-dense.

## Accessibility
- Kontras teks abu-gelap terhadap background putih/biru-muda tetap harus WCAG AA meski temanya "lembut".
- Status booking jangan hanya dibedakan warna — tambahkan label teks jelas (`Confirmed`, `Pending Payment`, dst) untuk pengguna yang kesulitan membedakan warna.
- Form booking harus bisa diisi penuh via keyboard/mobile keyboard tanpa hambatan (tipe input yang sesuai: `tel` untuk nomor WhatsApp, `date`/`time` picker yang jelas).