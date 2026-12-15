# IT Support Helpdesk (Laravel 12)

## Fitur
- Login dan logout menggunakan autentikasi Laravel.
- Dashboard jumlah tiket Menunggu, Diproses, dan Selesai.
- Membuat laporan kendala berdasarkan kategori.
- Memperbarui status dan melihat progress tiket.

## Menjalankan project
1. Jalankan `composer install` jika folder vendor belum tersedia.
2. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
3. Pastikan konfigurasi database di `.env` sesuai. Untuk SQLite, gunakan `DB_CONNECTION=sqlite`.
4. Jalankan `php artisan migrate --seed`.
5. Jalankan `php artisan serve` dan buka alamat yang ditampilkan.

Akun demo: `admin@helpdesk.test` / `password123`.
