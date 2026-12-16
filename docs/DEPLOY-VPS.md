# Buku Panduan Deploy StikIn ke VPS

Panduan lengkap langkah demi langkah menjalankan **StikIn** (Laravel 13 + Blade + Alpine.js + Vite) di VPS Ubuntu production, lengkap dengan Nginx, PHP-FPM, MySQL, HTTPS, WhatsApp Fonnte, backup, update, dan troubleshooting.

> **Target pembaca:** kamu yang belum pernah deploy Laravel ke VPS. Jalankan perintah secara berurutan. Ganti semua nilai contoh seperti `stikin.nama-domain.com`, `PASSWORD_KUAT`, dan `IP_VPS` dengan milikmu.

---

## Daftar Isi

1. [Gambaran Arsitektur](#1-gambaran-arsitektur)
2. [Persiapan](#2-persiapan)
3. [Keamanan Dasar VPS](#3-keamanan-dasar-vps)
4. [Install PHP, Nginx, MySQL, Node, Composer](#4-install-php-nginx-mysql-node-composer)
5. [Siapkan Database MySQL](#5-siapkan-database-mysql)
6. [Ambil Kode dan Konfigurasi `.env`](#6-ambil-kode-dan-konfigurasi-env)
7. [Install Dependensi dan Build Aset](#7-install-dependensi-dan-build-aset)
8. [Migrasi Database dan Buat Akun Admin](#8-migrasi-database-dan-buat-akun-admin)
9. [Konfigurasi PHP-FPM](#9-konfigurasi-php-fpm)
10. [Konfigurasi Nginx](#10-konfigurasi-nginx)
11. [HTTPS dengan Let's Encrypt](#11-https-dengan-lets-encrypt)
12. [WhatsApp Gateway (Fonnte)](#12-whatsapp-gateway-fonnte)
13. [Optimasi Laravel dan Verifikasi](#13-optimasi-laravel-dan-verifikasi)
14. [Backup dan Restore](#14-backup-dan-restore)
15. [Update dan Rollback](#15-update-dan-rollback)
16. [Monitoring dan Log](#16-monitoring-dan-log)
17. [Troubleshooting](#17-troubleshooting)
18. [Checklist Keamanan dan Go-Live](#18-checklist-keamanan-dan-go-live)
19. [Lampiran: Cheat Sheet](#19-lampiran-cheat-sheet)

---

## 1. Gambaran Arsitektur

```
Internet (HTTPS :443)
        │
        ▼
   Nginx (web server + TLS + static files /build)
        │  fastcgi unix socket
        ▼
   PHP-FPM 8.3 ── menjalankan Laravel dari /opt/stikin/public
        │
        ├──► MySQL 8 (127.0.0.1:3306) — database `stikin`
        └──► HTTP keluar ke api.fonnte.com (notifikasi WhatsApp)
```

- **Tidak ada proses Node.js di production.** Node hanya dipakai saat build aset (`npm run build` → hasil di `public/build/`).
- **Tidak ada queue worker yang wajib jalan** untuk fitur saat ini: pengiriman WhatsApp dieksekusi langsung (synchronous) di `CreateBookingAction`. Jika nanti memakai queued job, baru siapkan Supervisor.
- **Tidak ada cron scheduler wajib** untuk fitur saat ini (belum ada scheduled task di `routes/console.php`).

Biaya: VPS 1 vCPU / 1–2 GB RAM + domain + token Fonnte. MySQL berjalan di VPS yang sama.

---

## 2. Persiapan

### Yang dibutuhkan

- VPS **Ubuntu 24.04 LTS** (disarankan) atau 22.04, RAM minimal **1 GB** (2 GB lebih nyaman; swap membantu).
- Akses SSH (`root` atau user sudo).
- Domain, misalnya `stikin.nama-domain.com`, dengan akses DNS.
- Akun Fonnte + token API (https://fonnte.com) dan nomor WhatsApp admin.
- Repository Git StikIn (bisa diakses dari VPS; kalau privat siapkan deploy key SSH).

### DNS

Buat record di panel DNS:

| Type | Name | Value | TTL |
|---|---|---|---|
| A | `stikin` (atau `@`) | `IP_VPS` | 300 / Auto |

Cek dari komputer lokal:

```bash
dig +short stikin.nama-domain.com
# harus mengembalikan IP_VPS
```

Tunggu propagasi DNS sebelum memasang HTTPS.

---

## 3. Keamanan Dasar VPS

Login ke VPS sebagai root:

```bash
apt update && apt upgrade -y

# Buat user deploy dengan sudo
adduser --gecos "" deploy
usermod -aG sudo deploy
```

### SSH key (dari komputer lokal)

```bash
# Jika belum punya
ssh-keygen -t ed25519 -C "deploy@stikin-vps"

# Salin ke VPS (ganti IP_VPS)
ssh-copy-id deploy@IP_VPS
# Windows tanpa ssh-copy-id: salin isi ~/.ssh/id_ed25519.pub ke ~/.ssh/authorized_keys user deploy di VPS
```

Pastikan `ssh deploy@IP_VPS` berhasil **sebelum** menonaktifkan login password.

Di VPS:

```bash
sudo chmod 700 /home/deploy/.ssh
sudo chmod 600 /home/deploy/.ssh/authorized_keys

sudo tee /etc/ssh/sshd_config.d/99-hardening.conf > /dev/null <<'EOF'
PasswordAuthentication no
PermitRootLogin no
PubkeyAuthentication yes
EOF
sudo systemctl reload ssh
```

> Jangan tutup sesi SSH aktif sebelum mencoba login baru di sesi lain.

Firewall:

```bash
sudo apt install -y ufw
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
sudo ufw status
```

Opsional (disarankan):

```bash
sudo apt install -y fail2ban
sudo systemctl enable --now fail2ban
```

### Swap (jika RAM 1 GB)

```bash
sudo fallocate -l 2G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
free -h
```

---

## 4. Install PHP, Nginx, MySQL, Node, Composer

### Paket sistem (Ubuntu 24.04 — PHP 8.3)

StikIn butuh PHP **8.3+** (composer.json: `^8.3`).

```bash
sudo apt install -y software-properties-common curl git unzip nginx mysql-server \
  php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml \
  php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl
```

> Untuk Ubuntu 22.04, tambahkan PPA PHP dulu:
> `sudo add-apt-repository ppa:ondrej/php -y && sudo apt update`, lalu install paket `php8.3-*` di atas.

Verifikasi:

```bash
php -v                 # PHP 8.3.x
php -m | grep -E 'pdo_mysql|mbstring|xml|curl|zip'
sudo systemctl enable --now nginx php8.3-fpm mysql
```

### Composer

```bash
curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
rm /tmp/composer-setup.php
composer --version
```

### Node.js 24 LTS (untuk build Vite)

Vite 8 butuh Node 22+. Gunakan Node 24 LTS:

```bash
curl -fsSL https://deb.nodesource.com/setup_24.x | sudo -E bash -
sudo apt install -y nodejs
node -v   # v24.x
npm -v
```

### Certbot

```bash
sudo apt install -y certbot python3-certbot-nginx
```

---

## 5. Siapkan Database MySQL

Migration unique slot StikIn memakai **virtual generated column MySQL** (`IF(status IN (...), 'ACTIVE', NULL)`), jadi production wajib **MySQL 8 atau MariaDB 10.2+** (jangan pakai SQLite di production).

Masuk ke MySQL:

```bash
sudo mysql
```

Jalankan (ganti password):

```sql
CREATE DATABASE stikin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'stikin'@'localhost' IDENTIFIED BY 'PASSWORD_DB_KUAT';
GRANT ALL PRIVILEGES ON stikin.* TO 'stikin'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Uji koneksi:

```bash
mysql -u stikin -p -e "SELECT VERSION();" stikin
```

---

## 6. Ambil Kode dan Konfigurasi `.env`

### User aplikasi dan folder

```bash
sudo useradd --create-home --shell /bin/bash stikin
sudo mkdir -p /opt/stikin
sudo chown stikin:stikin /opt/stikin
```

### Clone repository

```bash
sudo -u stikin git clone https://github.com/USERNAME/StikIn.git /opt/stikin
```

Jika repo privat, buat deploy key sebagai user `stikin`:

```bash
sudo -u stikin ssh-keygen -t ed25519 -N "" -f /home/stikin/.ssh/id_ed25519
sudo -u stikin cat /home/stikin/.ssh/id_ed25519.pub
```

Tambahkan kunci publik itu sebagai **Deploy Key (read-only)** di GitHub/GitLab, lalu:

```bash
sudo -u stikin git clone git@github.com:USERNAME/StikIn.git /opt/stikin
sudo -u stikin ssh -T git@github.com   # uji koneksi
```

### Buat `.env` production

```bash
sudo -u stikin tee /opt/stikin/.env > /dev/null <<'EOF'
APP_NAME=StikIn
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://stikin.nama-domain.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stikin
DB_USERNAME=stikin
DB_PASSWORD='PASSWORD_DB_KUAT'

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false

CACHE_STORE=database
QUEUE_CONNECTION=database
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local

MAIL_MAILER=log

FONNTE_TOKEN='TOKEN_FONNTE_KAMU'
FONNTE_ADMIN_PHONE='08XXXXXXXXXX'

VITE_APP_NAME="StikIn"
EOF

sudo chmod 600 /opt/stikin/.env
sudo chown stikin:stikin /opt/stikin/.env
```

Penjelasan variabel penting:

| Variabel | Keterangan |
|---|---|
| `APP_ENV=production`, `APP_DEBUG=false` | Wajib production; `APP_DEBUG=true` membocorkan stack trace & secret |
| `APP_URL` | URL publik HTTPS; dipakai untuk link di email/WhatsApp/aset |
| `APP_KEY` | Dihasilkan di langkah berikut; jangan pernah commit |
| `DB_*` | Kredensial MySQL dari Bagian 5 |
| `FONNTE_TOKEN` | Token API Fonnte (rahasia) |
| `FONNTE_ADMIN_PHONE` | Nomor WA admin penerima notifikasi booking baru (format `08...`) |
| `QUEUE_CONNECTION=database` | Tabel queue tersedia via migration; saat ini WA dikirim sinkron |

Generate `APP_KEY`:

```bash
sudo -u stikin php /opt/stikin/artisan key:generate --force
```

---

## 7. Install Dependensi dan Build Aset

Jalankan sebagai user `stikin`:

```bash
cd /opt/stikin
sudo -u stikin composer install --no-dev --optimize-autoloader --no-interaction
sudo -u stikin npm ci --include=dev
sudo -u stikin npm run build
```

Hasil build ada di `/opt/stikin/public/build/` (manifest + CSS/JS/font). Folder `node_modules` tidak dipakai runtime; boleh dihapus setelah build (`sudo rm -rf /opt/stikin/node_modules`) untuk hemat disk, tapi tidak wajib.

Pastikan permission benar:

```bash
sudo chown -R stikin:stikin /opt/stikin
sudo chmod -R 775 /opt/stikin/storage /opt/stikin/bootstrap/cache
```

---

## 8. Migrasi Database dan Buat Akun Admin

```bash
cd /opt/stikin
sudo -u stikin php artisan migrate --force
```

Jangan jalankan `db:seed` di production: `DatabaseSeeder` membuat booking dummy, unit contoh, setting palsu, dan akun admin dengan password default `password`.

Buat akun admin dengan password kuat:

```bash
sudo -u stikin php artisan tinker --execute="\App\Models\User::create(['name' => 'Admin StikIn', 'email' => 'admin@nama-domain.com', 'password' => bcrypt('PASSWORD_ADMIN_KUAT')]);"
```

Cek akun ada:

```bash
sudo -u stikin php artisan tinker --execute="echo \App\Models\User::count();"
# 1
```

### Data yang masih hardcoded — ganti sebelum live

Beberapa teks masih contoh dan tidak membaca tabel `settings`:

- Info rekening/QRIS: `resources/views/booking/summary.blade.php` dan `app/Actions/Notifications/SendWhatsAppNotificationAction.php`
- Nomor WhatsApp admin di tombol "Hubungi Admin": `resources/views/layouts/app.blade.php`, `resources/views/booking/units.blade.php`, `resources/views/booking/summary.blade.php`

Cari dengan:

```bash
grep -rnE "BCA|wa\.me/62812" /opt/stikin/resources /opt/stikin/app
```

Edit di repo lokal, commit, push, lalu `git pull` di VPS (lihat Bagian 15) agar perubahan tidak hilang saat update.

---

## 9. Konfigurasi PHP-FPM

Agar PHP-FPM menulis ke `storage/` sebagai user `stikin` (bukan `www-data`), ubah pool default:

```bash
sudo sed -i 's/^user = .*/user = stikin/' /etc/php/8.3/fpm/pool.d/www.conf
sudo sed -i 's/^group = .*/group = stikin/' /etc/php/8.3/fpm/pool.d/www.conf
sudo systemctl restart php8.3-fpm
sudo systemctl status php8.3-fpm --no-pager
```

Cek socket FPM:

```bash
ls -l /run/php/php8.3-fpm.sock
```

Catatan: `listen.owner`/`listen.group` socket tetap `www-data` sehingga Nginx bisa terhubung. Jika di VPS-mu socket berbeda (misal `php8.4-fpm.sock`), sesuaikan nama socket di konfigurasi Nginx berikut.

---

## 10. Konfigurasi Nginx

```bash
sudo tee /etc/nginx/sites-available/stikin > /dev/null <<'EOF'
server {
    listen 80;
    listen [::]:80;
    server_name stikin.nama-domain.com;

    root /opt/stikin/public;
    index index.php;
    charset utf-8;
    client_max_body_size 5m;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    location /build/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

sudo ln -sf /etc/nginx/sites-available/stikin /etc/nginx/sites-enabled/stikin
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

Ganti `stikin.nama-domain.com` dengan domainmu.

Uji HTTP:

```bash
curl -I http://stikin.nama-domain.com
# harus 200 OK (halaman daftar unit)
```

Jika 500, lanjut ke HTTPS lalu cek `storage/logs/laravel.log`.

---

## 11. HTTPS dengan Let's Encrypt

Pastikan DNS sudah mengarah ke IP VPS:

```bash
sudo certbot --nginx -d stikin.nama-domain.com
```

Pilih opsi redirect HTTP → HTTPS. Uji renewal:

```bash
sudo systemctl list-timers | grep certbot
sudo certbot renew --dry-run
curl -I https://stikin.nama-domain.com
```

Buka di browser: halaman publik harus tampil dengan CSS/JS normal (cek `https://domain/build/manifest.json` bisa diakses).

---

## 12. WhatsApp Gateway (Fonnte)

1. Login ke dashboard Fonnte, hubungkan perangkat WhatsApp, lalu salin **token** ke `FONNTE_TOKEN` di `.env`.
2. Isi `FONNTE_ADMIN_PHONE` dengan nomor WA admin (format `08...`).
3. Setelah mengubah `.env`:

   ```bash
   cd /opt/stikin
   sudo -u stikin php artisan optimize:clear
   sudo -u stikin php artisan config:cache
   ```

4. Uji dengan membuat booking percobaan dari halaman publik:
   - Booking harus tetap tersimpan meskipun Fonnte gagal.
   - Pesan masuk ke WA admin dan WA pelanggan.
   - Jika gagal, cek:

     ```bash
     sudo tail -n 100 /opt/stikin/storage/logs/laravel.log
     ```

Catatan penting:

- Aplikasi mengirim WA secara **synchronous** dengan timeout 10 detik. Bila Fonnte sedang lambat, submit booking bisa terasa lebih lama, tetapi kegagalan WA tidak membatalkan booking.
- Pesan pelanggan memakai template yang masih hardcoded di `app/Actions/Notifications/SendWhatsAppNotificationAction.php` — sesuaikan nama rental, rekening, dan pesan sebelum live.

---

## 13. Optimasi Laravel dan Verifikasi

Cache konfigurasi, route, view, dan event:

```bash
cd /opt/stikin
sudo -u stikin php artisan optimize
```

Ulangi `php artisan optimize` setiap selesai update yang mengubah kode/.env, setelah `php artisan optimize:clear`.

### Verifikasi menyeluruh

1. **Halaman publik**: buka `https://stikin.nama-domain.com` di HP dan desktop; unit aktif tampil, unit nonaktif tidak tampil.
2. **Jadwal**: pilih unit, cek slot kosong/terisi berubah sesuai data booking.
3. **Anti-double-booking (WAJIB diuji)**:
   - Buka dua tab/browser, pilih unit, tanggal, dan jam yang **sama**.
   - Submit keduanya nyaris bersamaan.
   - Harus **hanya satu** yang berhasil; yang lain mendapat pesan konflik "Slot ini baru saja dibooking orang lain".
   - Coba juga booking berurutan di slot yang sama → ditolak.
4. **Alur booking**: isi form (nama, WA `08...`, tanggal hari ini/besok, durasi) → redirect ke ringkasan/e-tiket dengan total harga benar.
5. **Notifikasi WA**: admin menerima pesan booking baru.
6. **Admin login**: buka `/login`, login dengan akun yang dibuat di Bagian 8 (bukan akun seeder).
7. **Kelola booking**: konfirmasi pembayaran (`PENDING_PAYMENT → CONFIRMED`), tandai selesai (`CONFIRMED → COMPLETED`), batalkan (`PENDING_PAYMENT`/`CONFIRMED → CANCELLED`). Pastikan tombol status yang tidak valid ditolak.
8. **Kelola unit**: tambah unit baru → muncul di halaman publik; nonaktifkan unit → hilang dari publik, tetap ada di admin.
9. **Error exposure**: buka `/tidak-ada` → halaman 404 rapi, bukan stack trace (memastikan `APP_DEBUG=false`).
10. **Akses admin tanpa login**: buka `/admin` di jendela private → diarahkan ke `/login`.
11. **Reboot**: `sudo reboot`, tunggu, pastikan Nginx, PHP-FPM, MySQL, dan situs kembali hidup.

---

## 14. Backup dan Restore

### Yang dibackup

| Item | Cara |
|---|---|
| Database MySQL | `mysqldump` harian via cron |
| `.env` | Simpan salinan terenkripsi di penyimpanan aman / password manager |
| Kode | Repository Git |
| Konfigurasi server | `/etc/nginx/sites-available/stikin`, `/etc/php/8.3/fpm/pool.d/www.conf` |

### Kredensial backup

```bash
sudo tee /root/.my.cnf > /dev/null <<'EOF'
[client]
user=stikin
password=PASSWORD_DB_KUAT
host=127.0.0.1
EOF
sudo chmod 600 /root/.my.cnf
```

### Script backup harian

```bash
sudo mkdir -p /var/backups/stikin
sudo tee /usr/local/sbin/backup-stikin.sh > /dev/null <<'EOF'
#!/usr/bin/env bash
set -euo pipefail

STAMP=$(date +%Y%m%d-%H%M%S)
OUT="/var/backups/stikin/stikin-${STAMP}.sql.gz"

mysqldump --defaults-extra-file=/root/.my.cnf \
  --single-transaction --quick --routines --triggers \
  stikin | gzip -9 > "$OUT"

# Simpan 14 backup terakhir
ls -1t /var/backups/stikin/*.sql.gz | tail -n +15 | xargs -r rm -f
echo "Backup selesai: $OUT"
EOF
sudo chmod 700 /usr/local/sbin/backup-stikin.sh
```

Jadwalkan cron root harian pukul 03.00:

```bash
sudo crontab -e
# tambahkan:
0 3 * * * /usr/local/sbin/backup-stikin.sh >> /var/backups/stikin/backup.log 2>&1
```

Uji sekali:

```bash
sudo /usr/local/sbin/backup-stikin.sh
ls -lh /var/backups/stikin/
```

### Restore

```bash
sudo systemctl stop nginx   # opsional, agar tidak ada traffic saat restore
gunzip -c /var/backups/stikin/stikin-YYYYMMDD-HHMMSS.sql.gz | mysql --defaults-extra-file=/root/.my.cnf stikin
sudo systemctl start nginx
```

Uji restore ke database terpisah secara berkala — backup yang belum pernah dicoba restore belum terjamin.

---

## 15. Update dan Rollback

### Alur update rutin

```bash
# 1. Backup database
sudo /usr/local/sbin/backup-stikin.sh

# 2. Maintenance mode (opsional, downtime singkat)
cd /opt/stikin
sudo -u stikin php artisan down --retry=30

# 3. Ambil kode terbaru
sudo -u stikin git pull --ff-only

# 4. Dependensi & aset
sudo -u stikin composer install --no-dev --optimize-autoloader --no-interaction
sudo -u stikin npm ci --include=dev
sudo -u stikin npm run build

# 5. Migration (jika ada)
sudo -u stikin php artisan migrate --force

# 6. Bersihkan & cache ulang
sudo -u stikin php artisan optimize:clear
sudo -u stikin php artisan optimize

# 7. Ownership & reload PHP-FPM (opsional bila opcache)
sudo chown -R stikin:stikin /opt/stikin/storage /opt/stikin/bootstrap/cache
sudo systemctl reload php8.3-fpm

# 8. Matikan maintenance mode
sudo -u stikin php artisan up
```

Cek aplikasi dan log:

```bash
curl -I https://stikin.nama-domain.com
sudo tail -n 50 /opt/stikin/storage/logs/laravel.log
```

### Rollback

```bash
cd /opt/stikin
sudo -u stikin git log --oneline -5
sudo -u stikin git checkout <commit-sebelumnya>
sudo -u stikin composer install --no-dev --optimize-autoloader --no-interaction
sudo -u stikin npm ci --include=dev && sudo -u stikin npm run build
sudo -u stikin php artisan optimize:clear && sudo -u stikin php artisan optimize
```

Jika update menyertakan migration baru, rollback kode bisa tidak cocok dengan schema. Pulihkan database dari backup bila perlu (`php artisan migrate:rollback --step=1` hanya jika yakin migration reversibel dan data aman).

---

## 16. Monitoring dan Log

```bash
# Log Laravel
sudo tail -f /opt/stikin/storage/logs/laravel.log

# Log Nginx
sudo tail -f /var/log/nginx/access.log
sudo tail -f /var/log/nginx/error.log

# Log PHP-FPM
sudo journalctl -u php8.3-fpm -f

# Status service
sudo systemctl status nginx php8.3-fpm mysql

# Resource VPS
htop    # sudo apt install -y htop
df -h
free -h

# Info aplikasi Laravel
cd /opt/stikin && sudo -u stikin php artisan about
```

Opsional: uptime monitor eksternal (UptimeRobot/Better Stack) ke `https://stikin.nama-domain.com/up` (health endpoint bawaan Laravel, membalas `200 OK`).

---

## 17. Troubleshooting

| Gejala | Kemungkinan penyebab | Solusi |
|---|---|---|
| `502 Bad Gateway` | PHP-FPM mati / socket salah | `sudo systemctl status php8.3-fpm`; cocokkan `fastcgi_pass` dengan `ls /run/php/*.sock` |
| Halaman putih / `500` | Error PHP/Laravel; cek log | `sudo tail -n 100 /opt/stikin/storage/logs/laravel.log`; pastikan `storage/` & `bootstrap/cache/` bisa ditulis user `stikin` |
| `403 Forbidden` | Nginx `root` salah (mengarah ke root project, bukan `public`) | Pastikan `root /opt/stikin/public;` |
| Tampilan tanpa CSS/JS | Aset belum di-build atau `public/build` hilang | Jalankan `npm ci --include=dev && npm run build`; pastikan `public/build/manifest.json` ada |
| `419 Page Expired` saat login/form | Session driver database tapi tabel belum ada / permission storage | Jalankan `php artisan migrate --force`; cek permission `storage` |
| Migration gagal: virtual column / `unique_active_slot` | Database SQLite/versi MySQL terlalu lama | Production wajib MySQL 8 / MariaDB 10.2+ (Bagian 5) |
| `SQLSTATE[HY000] [1045] Access denied` | Kredensial DB di `.env` salah | Uji `mysql -u stikin -p stikin`; perbaiki `.env`; `php artisan config:clear` |
| WhatsApp tidak terkirim | Token/nomor admin kosong, perangkat Fonnte tidak terhubung | Cek `FONNTE_TOKEN`, `FONNTE_ADMIN_PHONE`, `storage/logs/laravel.log`, dashboard Fonnte |
| Submit booking lama (±10 detik) | Fonnte API lambat / timeout | Normal (timeout 10 detik); booking tetap tersimpan. Cek koneksi keluar VPS |
| Login admin gagal / lupa password | Akun belum dibuat atau typo | Reset via `php artisan tinker --execute="\App\Models\User::where('email','...')->update(['password'=>bcrypt('BARU')]);"` |
| Booking ditolak "Slot ini baru saja dibooking orang lain" | Slot memang sudah aktif dibooking (PENDING_PAYMENT/CONFIRMED) | Fitur anti-double-booking bekerja; pilih slot lain. Cek data di admin |
| `The stream or file "storage/logs/laravel.log" could not be opened` | Permission salah | `sudo chown -R stikin:stikin /opt/stikin/storage /opt/stikin/bootstrap/cache && sudo chmod -R 775 ...` |
| Perubahan `.env` tidak berefek | Config ter-cache | `php artisan optimize:clear && php artisan optimize` |

### Debug cepat

```bash
sudo systemctl status nginx php8.3-fpm mysql
sudo nginx -t
ls -l /run/php/php8.3-fpm.sock
curl -I https://stikin.nama-domain.com
curl -I https://stikin.nama-domain.com/up
cd /opt/stikin && sudo -u stikin php artisan about
sudo tail -n 100 /opt/stikin/storage/logs/laravel.log
```

---

## 18. Checklist Keamanan dan Go-Live

- [ ] SSH hanya pakai kunci; password & root login dinonaktifkan.
- [ ] `ufw` aktif; hanya 22, 80, 443 terbuka. MySQL hanya listen `127.0.0.1`.
- [ ] `.env` berizin `600`, milik `stikin`, tidak pernah masuk Git.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` terisi.
- [ ] HTTPS aktif dan HTTP redirect ke HTTPS; renewal Certbot teruji.
- [ ] Akun admin production memakai password kuat (bukan akun/password seeder).
- [ ] `db:seed` tidak dijalankan di production.
- [ ] Data rekening pembayaran dan nomor WA admin sudah diganti dari contoh.
- [ ] `FONNTE_TOKEN` valid dan notifikasi WA teruji masuk.
- [ ] Uji anti-double-booking dua tab pada slot yang sama berhasil (hanya satu tersimpan).
- [ ] Alur status booking admin (pending → confirmed → completed / cancelled) teruji.
- [ ] Unit nonaktif hilang dari halaman publik.
- [ ] Backup database otomatis berjalan dan sudah pernah diuji restore.
- [ ] Salinan aman `.env` dan konfigurasi server disimpan di luar VPS.

---

## 19. Lampiran: Cheat Sheet

### Lokasi penting

| Path | Isi |
|---|---|
| `/opt/stikin` | Kode aplikasi |
| `/opt/stikin/.env` | Environment production |
| `/opt/stikin/public` | Document root Nginx |
| `/opt/stikin/storage/logs/laravel.log` | Log aplikasi |
| `/opt/stikin/public/build/` | Hasil build Vite |
| `/etc/nginx/sites-available/stikin` | Konfigurasi Nginx |
| `/etc/php/8.3/fpm/pool.d/www.conf` | Pool PHP-FPM |
| `/var/backups/stikin/` | Hasil backup database |
| `/usr/local/sbin/backup-stikin.sh` | Script backup |

### Perintah harian

```bash
# Laravel
cd /opt/stikin
sudo -u stikin php artisan optimize:clear
sudo -u stikin php artisan optimize
sudo -u stikin php artisan migrate --force
sudo -u stikin php artisan test          # hanya jika devDependencies terpasang

# Service
sudo systemctl status nginx php8.3-fpm mysql
sudo systemctl restart php8.3-fpm
sudo systemctl reload nginx

# Log
sudo tail -f /opt/stikin/storage/logs/laravel.log
sudo tail -f /var/log/nginx/error.log

# Backup manual
sudo /usr/local/sbin/backup-stikin.sh
```

### Verifikasi cepat setelah deploy/update

```bash
curl -I https://stikin.nama-domain.com
curl -I https://stikin.nama-domain.com/up
curl -I https://stikin.nama-domain.com/build/manifest.json
sudo -u stikin php /opt/stikin/artisan about
```
