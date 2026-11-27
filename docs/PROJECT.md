# Manajemen proyek dan cakupan kompetensi

## Scope dan rencana 10 jam
| Jam | Deliverable |
|---|---|
| 1 | Analisis use case, database, batas scope |
| 2 | Setup Laravel/MySQL, migrasi, seed |
| 3–4 | Auth, status akun, dashboard dan pendaftaran |
| 5–6 | Pembayaran, verifikasi, CRUD pengumuman |
| 7 | Bootstrap, multimedia, alert |
| 8 | Pengujian fungsional dan keamanan |
| 9 | Perbaikan, dokumentasi dan GitHub |
| 10 | Simulasi cutover dan latihan demo |

Baseline scope adalah use case halaman 2 dan ruang lingkup halaman 3 soal. Di luar scope: gateway pembayaran otomatis, skor pertandingan, sertifikat, sistem notifikasi eksternal, CRUD katalog. Perubahan harus dicatat dengan dampak, prioritas, estimasi, persetujuan, dan pengujian ulang.

## Integrasi dan kualitas
Gunakan commit kecil per fitur dan review perubahan sebelum merge. Definition of done: fitur sesuai use case, validasi server, akses dibatasi, UAT lulus, dokumentasi diperbarui. Jalankan lint, feature test dan UAT MySQL; simpan bukti aktual. Risiko utama: gagal instalasi dependency, kredensial bocor, upload tidak valid, kuota race condition, database down. Mitigasi: cek prerequisite, .gitignore, private storage, transaksi/constraint, health alert. Tidak ada klaim UAT berhasil sebelum diuji.

## Cutover dan rollback (rencana, belum dieksekusi)
1. Backup database dan storage bukti pembayaran; uji restore di staging. Catat versi Git yang sedang berjalan.
2. Siapkan server target, PHP, MySQL, HTTPS, APP_DEBUG=false, document root `public`, kredensial non-root, izin folder storage dan bootstrap/cache.
3. Deploy source, `composer install --no-dev --optimize-autoloader`, konfigurasi `.env` dan APP_KEY (jangan mengganti key sistem lama), `php artisan down` jika ada sistem lama, `php artisan migrate --force`, `php artisan config:cache`.
4. Smoke test dan cek data pada staging; jalankan `php artisan up`, lalu uji login, pendaftaran, upload, dashboard dan `/up`. Pantau log dan disk.
5. Jika gagal, hentikan akses, kembali ke versi sebelumnya dan restore backup bila diperlukan. Rencanakan kehilangan data setelah backup sebelum restore; jangan rollback buta.

## Analisis resource, skalabilitas, paralel, real-time
Saat ini: Eloquent eager loading untuk mengurangi N+1; indeks dan FK; row lock untuk kuota; dashboard memuat semua baris (perlu pagination untuk volume besar); endpoint kesehatan menampilkan penggunaan memori proses PHP, ruang disk, dan koneksi DB. Bukan CPU/RAM host atau histori metrik. Aplikasi web menerima permintaan bersamaan tergantung web server; transaksi menjaga konsistensi. Tidak ada implementasi komputasi paralel khusus; usulan queue worker untuk pekerjaan independen (misal notifikasi), Redis dan shared session/storage saat multi-instance. Polling 15 detik adalah near-real-time, bukan hard real-time; WebSocket dapat digunakan pada pengembangan berikutnya. Jika biaya lomba berubah, biaya pada registration tetap snapshot; jika aturan kuota berubah, lakukan analisis data dan uji race condition. Perubahan skema melalui migration baru, backup, dan regression test.

## Petunjuk teknis pelanggan
Peserta: daftar akun, cek status menggunakan kredensial, login setelah diterima, pilih lomba, tunggu penerimaan, unggah bukti sesuai nominal dan pantau status. Admin: login, buka dashboard, periksa data dan bukti, pilih terima/tolak, buat/edit/hapus pengumuman. Jika muncul alert, cek koneksi server dan hubungi teknisi. Jangan gunakan data pribadi asli untuk demonstrasi.
