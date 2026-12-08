# Printify – Laravel (Laravel 11/12, PHP 8.2+)

File di folder ini adalah "overlay": salin ke atas proyek Laravel baru.

## 1. Pasang
```bash
composer create-project laravel/laravel printify
cd printify
composer require midtrans/midtrans-php smalot/pdfparser
```
Salin semua isi zip ini ke folder `printify/` (timpa `bootstrap/app.php` dan `routes/web.php`).
Tambahkan isi `.env.additions` ke `.env`, lalu atur koneksi database (MySQL/SQLite) dan kunci Midtrans.

## 2. Database
```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder     # admin@printify.test / admin12345  (GANTI password!)
php artisan serve
```

## 3. Batas upload (php.ini)
`upload_max_filesize=50M` dan `post_max_size=55M`, lalu restart PHP.

## 4. Midtrans
- Daftar di dashboard.midtrans.com, ambil Server Key & Client Key (mode Sandbox dulu).
- Di dashboard: Settings → Payment → Notification URL = `https://DOMAIN-ANDA/midtrans/notification`
- Di localhost status pembayaran tetap ter-update karena halaman pesanan mengecek ke Midtrans tiap 5 detik.
- Produksi: ganti ke key Production dan `MIDTRANS_IS_PRODUCTION=true`.

## 5. Hosting
Wajib HTTPS, `php artisan storage:link` tidak perlu (file upload bersifat privat).
`php artisan config:cache route:cache view:cache` untuk produksi.

## Atur harga
Semua tarif ada di `config/printify.php`.

## Alur
Daftar/Masuk → Upload → Spesifikasi → Ringkasan (Pickup/Delivery) → Bayar (Midtrans Snap: QRIS, VA, e-wallet, kartu)
→ Admin (/admin) mengunduh berkas, mencetak, dan mengubah status Diproses / Siap Diambil / Selesai.
