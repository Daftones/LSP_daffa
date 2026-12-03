# SportFest — Case 10 Pendaftaran Lomba Olahraga

Proyek latihan sertifikasi Web Developer, berdasarkan FR.IA.04A DIT Case 10. Pelajari dan jalankan sendiri sebelum demonstrasi; data lomba adalah contoh, bukan informasi acara resmi.

## Spesifikasi dan dependensi
- PHP 8.3–8.5, Composer 2, Laravel 13, MySQL 8 (atau MariaDB yang kompatibel).
- Ekstensi PHP: pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, fileinfo, curl, dom, filter, session. Aktifkan juga ekstensi yang diminta Composer.
- Bootstrap 5.3.3 melalui CDN (internet diperlukan untuk CSS Bootstrap), Blade, JavaScript Fetch API, Git/GitHub. Tidak membutuhkan Node.js/npm.
- Penyimpanan bukti pembayaran lokal privat; ilustrasi SVG dan video MP4 lokal.

## Instalasi (Windows / Laragon atau XAMPP)
1. Ekstrak ZIP. Buka folder `sportfest` di VS Code, lalu buka terminal pada folder tersebut. Pastikan `php -v`, `composer -V`, dan `git --version` berjalan. Nyalakan MySQL pada Laragon/XAMPP.
2. Buat database melalui phpMyAdmin atau MySQL CLI:
   ```sql
   CREATE DATABASE sportfest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Jalankan `composer install` (internet diperlukan). Salin `.env.example` menjadi `.env` menggunakan `copy .env.example .env` pada CMD atau `Copy-Item .env.example .env` pada PowerShell (`cp .env.example .env` untuk Linux/macOS).
4. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Isi `ADMIN_PASSWORD` dengan kata sandi unik minimal 12 karakter, dan sesuaikan `ADMIN_EMAIL` bila perlu. Jangan unggah `.env` ke GitHub.
5. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000. Masuk admin menggunakan email dan password yang tadi dibuat di `.env`. Peserta membuat akun sendiri. Seeder tidak mengubah password admin yang sudah ada; gunakan proses reset administratif yang aman jika diperlukan.

## Fitur dan aturan bisnis
**Peserta:** daftar akun, cek status memakai email+password, login setelah disetujui, daftar lomba, lihat status, kirim bukti pembayaran JPG/PNG/PDF (maks 2 MB), lihat status pembayaran dan pengumuman. Jika pembayaran ditolak, peserta dapat mengirim ulang. Pendaftaran lomba ditolak bersifat final pada versi ini.

**Admin:** login, terima/tolak akun peserta, terima/tolak pendaftaran, terima/tolak pembayaran, unduh bukti pembayaran, CRUD pengumuman, dan unggah poster JPG/JPEG/PNG/WEBP (maks 5 MB). Poster disimpan pada public disk dan ditampilkan pada pengumuman publik.

Status `pending` = menunggu, `accepted` = diterima, `rejected` = ditolak. Pendaftaran pending dan accepted memesan kuota; rejected melepas kuota. Satu peserta satu pendaftaran per cabang. Pembayaran hanya jika pendaftaran diterima, nominal harus sama dengan biaya yang dicatat saat mendaftar. Konfirmasi manual oleh admin, bukan payment gateway. Verifikasi akun dan lomba final agar proses konsisten.

## Database
| Tabel | Kolom penting | Relasi |
|---|---|---|
| users | id, name, email, password, role, status | 1:N registrations |
| sports | id, name, description, fee, quota, event_date | 1:N registrations |
| registrations | id, user_id, sport_id, status, fee | N:1 users/sports; 1:0..1 payments |
| payments | id, registration_id, amount, proof, status | N:1 registrations, FK unik |
| announcements | id, title, body, poster_path (nullable) | Independen |

```mermaid
erDiagram
 USERS ||--o{ REGISTRATIONS : membuat
 SPORTS ||--o{ REGISTRATIONS : memiliki
 REGISTRATIONS ||--o| PAYMENTS : dikonfirmasi
 ANNOUNCEMENTS {
  bigint id PK
  string title
  text body
  string poster_path "nullable"
 }
```
Contoh SQL untuk demo:
```sql
SELECT u.name, s.name AS lomba, r.status AS pendaftaran, p.status AS pembayaran
FROM registrations r JOIN users u ON u.id=r.user_id
JOIN sports s ON s.id=r.sport_id LEFT JOIN payments p ON p.registration_id=r.id;
SELECT s.name, COUNT(r.id) AS kuota_terpakai FROM sports s
LEFT JOIN registrations r ON r.sport_id=s.id AND r.status IN ('pending','accepted')
GROUP BY s.id,s.name;
```

## Arsitektur dan keamanan
Routes -> controller -> model Eloquent -> MySQL -> Blade. `auth` middleware dan pemeriksaan role/status di controller membatasi akses; peserta tidak dapat mengirim bukti untuk pendaftaran milik orang lain. Password di-hash, form memakai CSRF, validasi server, parameter binding Eloquent, escaping Blade, rate limit pada form autentikasi, sesi diregenerasi setelah login. Bukti pembayaran disimpan privat dan hanya admin dapat mengunduh. Poster pengumuman divalidasi server, disimpan pada `storage/app/public/announcements/`, dan disajikan melalui `public/storage`; hanya admin terautentikasi yang dapat mengunggahnya. Transaksi dan `lockForUpdate()` pada baris olahraga menjaga kuota ketika permintaan bersamaan. Constraint unik melindungi duplikasi. Endpoint admin `/admin/health` diperiksa setiap 15 detik; koneksi DB, disk bebas dan memori proses ditampilkan. Jika pemeriksaan gagal, alert merah muncul. Halaman 500 generik untuk kegagalan server. Tidak ada alert email eksternal dan bukan sistem monitoring produksi.

## GitHub
Folder berisi source tanpa `vendor`, `.env`, dan data bukti. Riwayat Git lokal disertakan sebagai `sportfest-history.bundle` di ZIP (opsional untuk mengimpor commit lokal). Untuk memulai repo sendiri:
```bash
git init
git add .
git commit -m "Implementasi SportFest Case 10"
git branch -M main
git remote add origin https://github.com/USERNAME/sportfest.git
git push -u origin main
```
Buat repo kosong di akun GitHub sendiri sebelum push. Ganti USERNAME. Jangan menggunakan URL contoh sebagai URL sungguhan. Verifikasi README tampil dan file `.env` tidak ada. Untuk mengimpor histori yang disediakan, sebagai alternatif jalankan `git clone sportfest-history.bundle sportfest-history` dari folder ekstraksi, lalu salin konfigurasi `.env` sesuai instalasi. Bundle tidak mengandung vendor atau kredensial.

## Pengujian dan demonstrasi
- `docs/UAT.md`: skenario uji manual; isi hasil aktual setelah menjalankan.
- `docs/DEMO.md`: alur presentasi 10 menit dan jawaban latihan.
- `docs/PROJECT.md`: scope, kualitas, cutover, dampak perubahan, resource, paralel dan real-time.
- `vendor/bin/phpunit` (Windows: `vendor\bin\phpunit.bat`) menjalankan feature test dengan SQLite memory, memerlukan pdo_sqlite. Gunakan MySQL untuk aplikasi dan UAT akhir.

## Troubleshooting
- `could not find driver`: aktifkan pdo_mysql pada php.ini CLI, restart terminal.
- `Access denied`: periksa password dan user MySQL pada `.env`, lalu `php artisan config:clear`.
- `No application encryption key`: `php artisan key:generate`.
- `419`: refresh form, pastikan cookie diizinkan, APP_URL sesuai, dan sesi bisa ditulis.
- `500`: baca `storage/logs/laravel.log`, periksa DB dan izin storage. Gunakan APP_DEBUG=true hanya untuk debugging lokal sementara.
- Tampilan tidak rapi: cek akses CDN Bootstrap.
- Jangan jalankan `migrate:fresh` di database berisi data penting.

## Verifikasi lokal
- PHP 8.4, Composer 2.8, dan Laravel 13.45 terdeteksi. `composer validate --no-check-publish` menyatakan `composer.json` valid; Composer hanya memberi peringatan bahwa lisensi belum dicantumkan.
- `composer check-platform-reqs` berhasil. Ekstensi `pdo_mysql` dan `pdo_sqlite` tersedia.
- `php vendor\phpunit\phpunit\phpunit` lulus: 8 pengujian dan 90 assertion, menggunakan SQLite in-memory.
- Migrasi dan UAT menggunakan MySQL belum diverifikasi. Jalankan langkah instalasi dan UAT sebelum penilaian. GitHub belum dipush karena memerlukan akses akun pengguna.

Bukti yang diganti saat pengiriman ulang tetap berada di penyimpanan privat untuk retensi manual, tetapi tidak lagi ditautkan ke record pembayaran. Untuk produksi, tetapkan kebijakan retensi, audit, backup, dan pembersihan file yatim.
