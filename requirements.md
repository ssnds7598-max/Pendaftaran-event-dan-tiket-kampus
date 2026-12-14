# Kebutuhan EventKampus

Dokumen ini merangkum kebutuhan fungsional dan operasional yang tercermin dalam aplikasi saat ini. Status fitur dapat dilihat di [tasks.md](tasks.md); struktur kode dijelaskan di [architecture.md](architecture.md).

## Peran pengguna

- **Pengunjung:** melihat dan mencari acara serta kategori; perlu masuk untuk memesan tiket.
- **Mahasiswa:** membuat akun dengan NIM dan informasi akademik, masuk, mengelola profil, mendaftar acara, dan mengakses tiket serta riwayat pesanan miliknya.
- **Administrator:** mengelola acara dan operasional tiket, transaksi, check-in, laporan, kategori, serta pengguna.

## Kebutuhan fungsional

### Penemuan acara

- Beranda menampilkan ringkasan dan pilihan acara.
- Pengunjung dapat menelusuri dan memfilter acara serta kategori, kemudian membuka detail acara.
- Halaman detail menampilkan informasi dan pilihan jenis tiket yang tersedia.

### Akun dan akses

- Mahasiswa dapat registrasi dengan NIM unik dan data akademik, login, logout, dan memperbarui profil.
- Halaman mahasiswa hanya dapat diakses akun mahasiswa yang terautentikasi.
- Halaman administrator hanya dapat diakses akun berperan admin.
- Data pesanan dan tiket mahasiswa hanya dapat diakses oleh pemilik yang berwenang.

### Pendaftaran, pembayaran, dan tiket

- Mahasiswa dapat memesan tiket acara dan sistem harus memberlakukan kuota tiket.
- Pendaftaran gratis menerbitkan tiket setelah pesanan berhasil.
- Pesanan berbayar menggunakan Midtrans dan menunggu konfirmasi pembayaran.
- Webhook pembayaran harus diverifikasi, dicocokkan dengan jumlah pesanan, dan aman terhadap notifikasi berulang.
- Mahasiswa dapat melihat tiket digital dan mengunduh tiket sebagai PDF.
- Email pendaftaran atau tiket dikirim sesuai status dan konfigurasi transport email.

### Operasional administrator

- Admin dapat membuat, mengubah, dan menghapus acara; mengelola jenis tiket, kategori, dan peserta.
- Admin dapat melihat transaksi serta detail pesanan.
- Admin dapat memindai tiket QR, menolak tiket tidak valid atau sudah digunakan, dan melihat riwayat check-in.
- Admin dapat melihat laporan serta mengelola/verifikasi pengguna.

## Kebutuhan nonfungsional

- Validasi dan otorisasi wajib dilakukan di server.
- Kuota tiket dan check-in harus konsisten pada request yang bersamaan; satu tiket tidak boleh dipakai untuk check-in lebih dari sekali.
- Antarmuka harus dapat digunakan pada layar desktop dan mobile.
- Perubahan alur penting harus memiliki pengujian fitur yang sesuai.
- Kredensial Midtrans, email, dan layanan lain harus berasal dari environment/config Laravel, bukan hard-coded.

## Persyaratan operasional

- PHP `^8.3`, Composer, Node.js/npm, dan dependency proyek harus tersedia.
- Basis data dikonfigurasi untuk lingkungan yang digunakan; skema diterapkan melalui migration.
- Konfigurasi Midtrans dibutuhkan untuk mengaktifkan pembayaran berbayar.
- Transport email perlu dikonfigurasi untuk pengiriman email keluar; tanpa konfigurasi yang sesuai, perilakunya mengikuti mailer Laravel yang dipilih.
- Jalankan `php artisan storage:link` agar unggahan poster acara dapat diakses dari web.
- Jalankan `npm run build` untuk membangun aset frontend produksi.

