# User Acceptance Test (UAT)
Tanggal: __________  Penguji: __________  Lingkungan: __________

| ID | Langkah | Hasil yang diharapkan | Aktual / Pass-Fail |
|---|---|---|---|
| U01 | Daftar akun valid | Akun pending, redirect cek status | Belum diuji |
| U02 | Daftar email yang sudah digunakan | Alert validasi, tidak ada duplikasi | Belum diuji |
| U03 | Cek status dengan email/password yang benar | Menunggu | Belum diuji |
| U04 | Login akun pending | Login ditolak | Belum diuji |
| U05 | Admin login, terima akun | Status diterima, peserta dapat login | Belum diuji |
| U06 | Admin menolak akun peserta kedua | Status ditolak, login gagal | Belum diuji |
| U07 | Peserta mendaftar satu lomba | Pendaftaran pending | Belum diuji |
| U08 | Kirim pendaftaran lomba sama dua kali | Ditolak, tetap satu record | Belum diuji |
| U09 | Kuota terisi penuh | Pendaftaran baru ditolak | Belum diuji |
| U10 | Admin terima/tolak pendaftaran | Status sesuai aksi | Belum diuji |
| U11 | Peserta kirim bukti sebelum disetujui | Ditolak | Belum diuji |
| U12 | Kirim nominal berbeda / file tidak valid | Alert validasi | Belum diuji |
| U13 | Upload bukti valid setelah diterima | Pembayaran pending | Belum diuji |
| U14 | Admin download bukti dan menolak pembayaran | Peserta melihat ditolak | Belum diuji |
| U15 | Peserta upload ulang; admin terima | Pembayaran diterima | Belum diuji |
| U16 | Admin buat, edit, hapus pengumuman | Peserta melihat perubahan | Belum diuji |
| U17 | Peserta akses endpoint admin atau bukti peserta lain | HTTP 403 | Belum diuji |
| U18 | Hentikan MySQL saat dashboard admin terbuka | Alert merah pada polling; hidupkan kembali | Belum diuji |
| U19 | Buka beranda dan putar video | SVG terlihat, MP4 diputar | Belum diuji |
| U20 | Logout dan akses dashboard | Kembali ke halaman login | Belum diuji |

Catat langkah reproduksi, tangkapan layar, hasil aktual, dan tindak lanjut setiap kegagalan. Tanda tangan pengguna: __________.
