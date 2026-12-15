# NGADUBOSE

Aplikasi pengaduan (Whistle Blowing System) milik BPS Kabupaten Bantul. Masyarakat dapat mengirim laporan tanpa login, lalu memantau penanganannya dengan kode tiket. Admin BPS mengelola laporan melalui panel admin.

## Fitur

**Halaman publik**
- Form lapor dengan verifikasi reCAPTCHA dan unggah bukti
- Kode tiket dan halaman Lacak Laporan
- Panduan dan FAQ

**Panel admin**
- Dasbor ringkasan laporan
- Kelola laporan: ubah status, beri tanggapan, dan unggah bukti tindak lanjut
- Kelola akun admin
- Status koneksi Google Drive

Setiap laporan baru dikirim sebagai notifikasi WhatsApp ke semua admin yang nomor HP-nya terisi.

## Kebutuhan Sistem

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL
- Akun Google Cloud (Google Drive API), Google reCAPTCHA, dan Fonnte

## Instalasi Lokal

1. Ambil kode dan pasang library:

   ```bash
   git clone https://github.com/salmaarayyan/Ngadubose-App.git
   cd Ngadubose-App
   composer install
   npm ci
   ```

2. Siapkan konfigurasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat basis data MySQL kosong, lalu isi `.env` sesuai tabel di bawah.

4. Buat tabel dan akun admin awal, lalu jalankan aplikasi:

   ```bash
   php artisan migrate --seed
   npm run build
   php artisan serve
   ```

Aplikasi dibuka di `http://localhost:8000`, sedangkan panel admin di `http://localhost:8000/admin/login`.

## Konfigurasi `.env`

| Variabel | Keterangan |
|---|---|
| `APP_URL` | Alamat aplikasi |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Koneksi MySQL |
| `SEED_DEFAULT_PASSWORD` | Password akun admin awal. Wajib diisi sebelum menjalankan seeder |
| `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY` | Kunci Google reCAPTCHA |
| `FONNTE_TOKEN`, `FONNTE_URL` | Token dan alamat API pengiriman pesan Fonnte |
| `GOOGLE_DRIVE_CLIENT_ID`, `GOOGLE_DRIVE_CLIENT_SECRET` | Kredensial OAuth dari Google Cloud |
| `GOOGLE_DRIVE_REDIRECT_URI` | `<APP_URL>/google-drive/callback`, harus sama dengan yang didaftarkan di Google Cloud |
| `GOOGLE_DRIVE_FOLDER_ID` | ID folder Google Drive tempat menyimpan bukti |
| `GOOGLE_DRIVE_REFRESH_TOKEN` | Terisi otomatis setelah akun Google dihubungkan |

File `.env` berisi data rahasia dan tidak boleh diunggah ke repositori.

## Akun Admin Awal

Email akun awal adalah `admin@bpsbantul.com`, dengan password sesuai `SEED_DEFAULT_PASSWORD`. Setelah login pertama, buka menu kelola user untuk mengganti password dan mengisi nomor HP. Nomor HP diperlukan agar notifikasi WhatsApp terkirim.

Jangan menjalankan seeder lagi setelah aplikasi dipakai, karena password akun tersebut akan kembali ke nilai `SEED_DEFAULT_PASSWORD`.

## Menghubungkan Google Drive

Akun Google hanya dapat dihubungkan saat `APP_ENV=local`.

1. Jalankan aplikasi secara lokal dengan kredensial Google Drive yang akan dipakai.
2. Login sebagai admin, lalu buka `/admin/google-drive` dan hubungkan akun Google.
3. Salin nilai `GOOGLE_DRIVE_REFRESH_TOKEN` dari `.env` lokal ke `.env` server.

Pastikan status aplikasi OAuth di Google Cloud bukan *Testing*, karena refresh token pada status tersebut hanya berlaku 7 hari.

## Deployment

1. Arahkan document root server ke folder `public`.
2. Pada `.env` server, atur `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=error`, `SESSION_SECURE_COOKIE=true`, dan `APP_URL` dengan alamat HTTPS.
3. Pastikan folder `storage` dan `bootstrap/cache` dapat ditulis oleh server.
4. Jalankan perintah berikut. Baris `db:seed` hanya untuk pemasangan pertama dan harus dijalankan sebelum `optimize`.

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan optimize
   ```

Untuk pembaruan berikutnya, lewati `key:generate` dan `db:seed`. Setiap kali `.env` diubah, jalankan ulang `php artisan optimize`.

## Pengujian

Pengujian otomatis memakai SQLite di memori, sehingga ekstensi PHP `pdo_sqlite` perlu aktif.

```bash
php artisan test
```

## Teknologi

Laravel 13, Livewire 4, Tailwind CSS, Vite, dan MySQL.

## Pengembang

Tim Capstone Project Teknologi Informasi, Universitas Muhammadiyah Yogyakarta, bekerja sama dengan BPS Kabupaten Bantul.
