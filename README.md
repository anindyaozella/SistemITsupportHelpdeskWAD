<<<<<<< HEAD
# IT Support Helpdesk - Laravel 12

Project ini mengembangkan contoh Modul Teknisi / Support Staff menggunakan Laravel 12 dan MySQL.

## Menjalankan project
1. Extract folder project.
2. Buka terminal pada folder project.
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`.
5. Atur koneksi database pada `.env`:
   - DB_CONNECTION=mysql
   - DB_HOST=127.0.0.1
   - DB_PORT=3306
   - DB_DATABASE=helpdesk_db
   - DB_USERNAME=root
   - DB_PASSWORD=
6. Buat database `helpdesk_db` melalui phpMyAdmin.
7. Jalankan `php artisan key:generate`.
8. Jalankan `php artisan migrate --seed`.
9. Jalankan `php artisan serve`.
10. Buka http://127.0.0.1:8000

## Login demo
Email: admin@helpdesk.test  
Password: password123

## Fitur
- Login dan logout Laravel.
- Dashboard statistik teknisi.
- Data teknisi: tambah, lihat, cari, edit, dan hapus.
- Master keahlian: Network, Database, Hardware, Software.
- Database MySQL melalui migration dan seeder Laravel.
=======
# SistemITsupportHelpdeskWAD
Kelompok 12
>>>>>>> 42774b74c1ee311129c489a5809a9cf4c79a5240
