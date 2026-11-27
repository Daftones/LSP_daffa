# Demonstrasi 10 menit
Persiapan: jalankan MySQL dan Laravel, siapkan dua browser (admin dan peserta/incognito), satu gambar bukti dummy tanpa data pribadi, phpMyAdmin, dan GitHub yang sudah dipush.

| Waktu | Demonstrasi |
|---|---|
| 00:00–01:00 | Tujuan, dua aktor, Laravel/Bootstrap/MySQL, beranda dan video |
| 01:00–02:00 | Tabel database, FK, constraint unik dan query join |
| 02:00–04:00 | Daftar akun, cek pending, admin menerima, peserta login |
| 04:00–06:00 | Pilih lomba, admin verifikasi, peserta lihat status |
| 06:00–07:30 | Upload bukti dummy, admin unduh dan terima, status diterima |
| 07:30–08:30 | CRUD pengumuman, peserta membaca perubahan |
| 08:30–09:15 | Alert kesehatan, validasi, otorisasi, log (tanpa mengganggu demo utama) |
| 09:15–10:00 | Git log/GitHub, README, UAT yang telah dilakukan |

## Latihan tanya-jawab
1. **Mengapa Laravel?** Menyediakan routing, Blade, Eloquent, migration, auth, CSRF dan validasi; mempercepat pembuatan dan pemeliharaan.
2. **Autentikasi vs otorisasi?** Autentikasi memastikan identitas pengguna; otorisasi memastikan role, status dan kepemilikan resource.
3. **Bagaimana mencegah SQL injection?** Eloquent menggunakan parameter binding; input tidak dirangkai sebagai SQL mentah.
4. **Mengapa lima tabel?** Memisahkan identitas, katalog, pendaftaran, pembayaran dan pengumuman; FK menjaga referensi.
5. **Bagaimana mencegah pendaftaran ganda dan kuota penuh?** Constraint unik user_id/sport_id, cek kuota dan transaksi dengan row lock. Permintaan bersamaan untuk cabang sama diserialisasi.
6. **Bagaimana CRUD dilakukan?** Pengumuman dibuat dengan create, dibaca via query, diubah dengan update, dihapus dengan delete; admin saja yang dapat menulis.
7. **Bagaimana debugging?** Reproduksi masalah, baca log, cek request/validasi, periksa SQL dan konfigurasi, perbaiki, lalu uji ulang.
8. **Bagaimana notifikasi gangguan?** JavaScript polling endpoint kesehatan 15 detik; HTTP error/hasil tidak sehat mengaktifkan alert. Ini near-real-time, bukan hard real-time.
9. **Bagaimana melindungi bukti pembayaran?** Validasi jenis/ukuran, simpan di disk privat, admin-only download, bukan URL publik.
10. **Bagaimana scaling?** Pagination, indeks, shared session/storage, queue, load balancer dan monitoring terpusat untuk pengembangan lanjutan.
11. **Apa itu cutover?** Pemindahan sistem ke lingkungan target dengan backup, konfigurasi, migration, smoke test dan rollback terencana.
12. **Mengapa GitHub?** Versioning, histori perubahan, kolaborasi, review dan dokumentasi. Jangan simpan rahasia.
13. **Apa batas sistem?** Pembayaran manual, katalog dari seed, monitoring dasar, belum ada komputasi paralel khusus atau hard real-time.
