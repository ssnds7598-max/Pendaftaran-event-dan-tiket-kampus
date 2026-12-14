# Aturan Proyek EventKampus

Dokumen ini menjadi pedoman saat mengembangkan EventKampus. Gambaran struktur ada di [architecture.md](architecture.md), kebutuhan aplikasi di [requirements.md](requirements.md), dan checklist pekerjaan di [tasks.md](tasks.md).

## Struktur dan pembagian kode

- Pertahankan struktur standar Laravel. Jangan memindahkan kode ke folder root `backend/` atau `frontend/`; pemisahan backend dan frontend sudah diwakili oleh folder Laravel yang ada.
- Backend: `app/`, `routes/`, `database/`, `config/`, dan `tests/`.
- Frontend: `resources/views/`, `resources/css/`, `resources/js/`, serta aset publik di `public/`.
- Simpan halaman Blade berdasarkan area di `resources/views/public/`, `resources/views/student/`, `resources/views/admin/`, dan `resources/views/auth/`. Layout dan komponen bersama berada di `resources/views/layouts/` dan `resources/views/components/`.
- Ikuti pola file dan konvensi yang sudah ada sebelum menambahkan struktur baru.

## Backend Laravel

- Gunakan controller untuk menangani request dan mengoordinasikan alur; letakkan proses bisnis yang digunakan kembali di `app/Services/`.
- Validasi input dengan Form Request yang sesuai di `app/Http/Requests/`. Tambahkan tipe parameter dan return type pada method PHP.
- Gunakan middleware dan policy yang sudah ada untuk batas akses peran serta kepemilikan data. Validasi di antarmuka tidak menggantikan otorisasi server.
- Perubahan skema database harus dibuat sebagai migration. Jangan mengubah migration yang sudah dipakai untuk basis data bersama; buat migration baru.
- Jangan menaruh kredensial atau data rahasia di kode maupun dokumentasi. Gunakan konfigurasi environment dan berikan contoh nilai nonrahasia di `.env.example`.
- Perubahan pembayaran harus mempertahankan verifikasi webhook di server, pencocokan jumlah transaksi, dan idempotensi penerbitan tiket.
- Perubahan kuota dan check-in harus menjaga konsistensi transaksi serta mencegah tiket terjual berlebih atau dipakai dua kali.

## Frontend

- UI menggunakan Blade, Tailwind CSS v4, dan Vite. Ikuti pola yang sudah ada di `resources/css/app.css` serta layout dan komponen Blade.
- Gunakan `@theme` untuk token tema Tailwind v4; jangan menambahkan konfigurasi Tailwind v3 atau directive `@tailwind` v3.
- Gunakan named route Laravel untuk tautan internal, dan pertahankan tampilan responsif serta aksesibilitas dasar pada halaman.
- Letakkan perilaku interaktif ringan di pola JavaScript yang sudah digunakan proyek; jangan menambahkan framework frontend baru tanpa kebutuhan dan persetujuan.
- Jangan mengedit hasil build di `public/build/` secara manual. Hasilkan ulang menggunakan perintah build.

## Verifikasi perubahan

- Jalankan pengujian yang relevan dengan perubahan. Tes backend dijalankan dengan `php artisan test --compact`.
- Setelah mengubah file PHP, jalankan `vendor/bin/pint --dirty --format agent`.
- Setelah mengubah CSS, JavaScript, atau Blade yang memakai kelas Tailwind, jalankan `npm run build`.
- Perubahan tampilan saja tidak mengubah alur bisnis; perubahan alur harus menyertakan pengujian regresi yang sesuai.
- Laporkan kegagalan validasi secara jelas; jangan menganggap build atau tes berhasil jika belum dijalankan.
