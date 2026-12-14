# Checklist Pekerjaan EventKampus

Checklist ini membedakan fitur yang sudah tersedia di kode dari langkah konfigurasi yang harus diverifikasi untuk setiap lingkungan. Untuk aturan implementasi, lihat [rules.md](rules.md); untuk rincian fitur, lihat [requirements.md](requirements.md).

## Fitur aplikasi

- [x] Halaman publik untuk beranda, jelajah acara, kategori, dan detail acara.
- [x] Registrasi mahasiswa, login/logout, peran pengguna, dan pembatasan akses admin/mahasiswa.
- [x] Pengelolaan acara, kategori, jenis tiket, serta peserta oleh admin.
- [x] Dashboard mahasiswa, pembaruan profil, riwayat pendaftaran, dan detail pesanan.
- [x] Pendaftaran tiket gratis dan pesanan tiket berbayar.
- [x] Integrasi alur pembayaran Midtrans melalui webhook terverifikasi.
- [x] Penerbitan, tampilan, dan unduhan tiket PDF.
- [x] Pemindaian QR, validasi check-in, dan riwayat check-in.
- [x] Halaman transaksi, laporan, serta pengelolaan/verifikasi pengguna.
- [x] Tes fitur untuk autentikasi, otorisasi, acara, pesanan, pembayaran, kuota, PDF, dan QR check-in.

## Persiapan lingkungan lokal atau produksi

Tandai selesai setelah memeriksa lingkungan terkait; status konfigurasi tidak dapat dipastikan dari kode saja.

- [ ] Siapkan `.env` dan konfigurasi basis data; jalankan migration yang diperlukan.
- [ ] Siapkan kredensial Midtrans dan URL webhook untuk lingkungan pembayaran.
- [ ] Konfigurasikan mailer Laravel dan lakukan pengiriman email uji.
- [ ] Jalankan `php artisan storage:link` untuk akses poster acara.
- [ ] Bangun aset frontend dengan `npm run build`.
- [ ] Jalankan `php artisan test --compact` sebelum rilis.

## Definisi selesai untuk perubahan berikutnya

- [ ] Kebutuhan perubahan tercermin pada dokumen ini atau [requirements.md](requirements.md) bila relevan.
- [ ] Tes yang relevan lulus; perubahan frontend lolos `npm run build`.
- [ ] Perubahan PHP telah diformat dengan `vendor/bin/pint --dirty --format agent`.
- [ ] Tidak ada kredensial atau data rahasia yang masuk ke source control.
