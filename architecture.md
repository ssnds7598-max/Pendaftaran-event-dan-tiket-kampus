# Arsitektur EventKampus

## Ringkasan

EventKampus adalah aplikasi monolitik Laravel untuk penemuan acara kampus, pendaftaran, pembayaran tiket, dan check-in QR. Laravel merender halaman Blade di server; Vite membangun CSS dan JavaScript frontend. Backend dan frontend dipisahkan berdasarkan tanggung jawab di dalam struktur standar Laravel, bukan dengan memindahkan kode ke folder root baru.

## Pembagian backend dan frontend

### Backend

| Lokasi | Tanggung jawab |
| --- | --- |
| `routes/web.php` | Rute publik, autentikasi, mahasiswa, administrator, dan webhook pembayaran. |
| `app/Http/Controllers/` | Menangani request untuk halaman publik, autentikasi, dan pembayaran. |
| `app/Http/Controllers/Student/` | Dashboard mahasiswa, profil, pendaftaran, pesanan, tiket, dan unduhan PDF. |
| `app/Http/Controllers/Admin/` | Dashboard admin, event, kategori, tiket, transaksi, check-in, laporan, dan pengguna. |
| `app/Http/Requests/` | Validasi request seperti login, pendaftaran, event, dan pemesanan. |
| `app/Http/Middleware/` | Pembatasan akses admin dan mahasiswa. |
| `app/Services/` | Proses bisnis pemesanan, tiket, check-in, Midtrans, dan notifikasi pesanan. |
| `app/Models/` | Model Eloquent dan relasi data. |
| `app/Policies/` | Otorisasi untuk event, pesanan, dan tiket. |
| `app/Mail/` | Email pendaftaran pesanan dan penerbitan tiket. |
| `database/migrations/`, `database/factories/`, `database/seeders/` | Skema dan data basis data. |
| `tests/` | Tes fitur dan unit. |

### Frontend

| Lokasi | Tanggung jawab |
| --- | --- |
| `resources/views/public/` | Beranda, penjelajahan event, kategori, dan detail event. |
| `resources/views/student/` | Dashboard, tiket, riwayat pendaftaran, profil, dan detail pesanan mahasiswa. |
| `resources/views/admin/` | Halaman dashboard dan pengelolaan untuk administrator. |
| `resources/views/auth/` | Halaman login dan registrasi. |
| `resources/views/layouts/` | Layout bersama untuk situs dan dashboard admin. |
| `resources/views/components/` | Komponen Blade bersama seperti navbar, footer, alert, dan sampul event. |
| `resources/views/payment/`, `resources/views/emails/` | Tampilan alur pembayaran dan email. |
| `resources/css/app.css`, `resources/js/app.js` | Sumber style dan JavaScript frontend. |
| `public/` | Berkas publik dan aset hasil build Vite di `public/build/`. |

## Alur request utama

1. Rute pada `routes/web.php` memilih controller dan menerapkan middleware.
2. Controller memvalidasi input melalui Form Request atau validasi Laravel, memeriksa akses, lalu memanggil service untuk proses bisnis.
3. Model Eloquent membaca atau memperbarui basis data.
4. Controller mengembalikan view Blade, redirect, atau respons JSON sesuai endpoint.
5. Vite memproses CSS dan JavaScript yang dimuat oleh layout Blade.

## Modul dan alur bisnis

- **Publik:** `PublicEventController` menyajikan beranda, daftar dan filter event, kategori, serta detail acara.
- **Autentikasi dan peran:** `AuthController` menangani login, registrasi, dan logout. Middleware memisahkan akses mahasiswa dan admin.
- **Pemesanan:** mahasiswa mendaftar ke acara. `OrderService` dan `TicketService` menangani pesanan serta penerbitan tiket; notifikasi pesanan dikelola oleh `OrderNotificationService`.
- **Pembayaran:** `MidtransService` menghubungkan aplikasi ke Midtrans. `PaymentController` menerima webhook; tiket berbayar diterbitkan setelah status pembayaran dikonfirmasi.
- **Check-in:** admin memindai tiket melalui `AdminCheckInController`; `CheckInService` memvalidasi tiket dan mencatat check-in.
- **Administrasi:** controller admin mengelola event, kategori, jenis tiket, transaksi, peserta, pengguna, laporan, dan riwayat check-in.
- **Portal mahasiswa:** `StudentDashboardController` menyajikan ringkasan akun, tiket digital, pesanan, profil, dan unduhan tiket PDF.

## Model domain utama

- `User` memiliki pesanan dan tiket, serta membawa peran dan data akademik mahasiswa.
- `Event` dikelompokkan ke `Category` dan memiliki satu atau lebih `TicketType`.
- `Order` berisi `OrderItem` dan terkait dengan pembayaran serta tiket yang diterbitkan.
- `Ticket` terkait dengan pemilik dan event; `CheckIn` mencatat penggunaan tiket.
- `ActivityLog` menyimpan catatan aktivitas aplikasi.

## Teknologi dan integrasi

- Laravel 13, PHP 8.3 atau lebih baru, dan Livewire 4.
- Blade, Tailwind CSS 4, serta Vite untuk frontend.
- Midtrans untuk pembayaran, DomPDF untuk berkas tiket PDF, dan Simple QrCode untuk QR tiket.
- Konfigurasi kredensial pembayaran, email, penyimpanan publik, dan koneksi basis data disediakan melalui konfigurasi Laravel/environment; nilai rahasia tidak disimpan dalam dokumen ini.

## Tes terkait

- `tests/Feature/AuthenticationTest.php`
- `tests/Feature/RoleAuthorizationTest.php`
- `tests/Feature/EventManagementTest.php`
- `tests/Feature/TicketAndOrderTest.php`
- `tests/Feature/QrCheckInValidationTest.php`

