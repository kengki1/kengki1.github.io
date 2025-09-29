# TokoKu - E-commerce Website

Website toko online sederhana dengan fitur lengkap.

## Setup Database

1. Import file `db_setup.sql` ke database MySQL Anda (misalnya melalui phpMyAdmin).
2. Pastikan database bernama `webku` sudah dibuat.

## Struktur File

- `index.php` - Halaman utama dengan daftar produk
- `cart.php` - Keranjang belanja
- `checkout.php` - Proses checkout
- `login.php` - Login pengguna
- `register.php` - Registrasi pengguna
- `admin.php` - Dashboard admin untuk mengelola produk
- `pelanggan.php` - Dashboard pelanggan
- `logout.php` - Logout
- `config.php` - Konfigurasi database
- `style.css` - Styling website
- `db_setup.sql` - Script setup database

## Fitur

- ✅ Registrasi dan login pengguna
- ✅ Role-based access (admin/pelanggan)
- ✅ Daftar produk dinamis
- ✅ Keranjang belanja dengan session
- ✅ Checkout dan penyimpanan pesanan
- ✅ Manajemen produk oleh admin
- ✅ Riwayat pesanan pelanggan
- ✅ UI responsif dan menarik

## Cara Menggunakan

1. Jalankan server Apache dan MySQL (XAMPP).
2. Import `db_setup.sql` ke database.
3. Akses `index.php` di browser.
4. Daftar akun baru atau login.
5. Admin dapat mengelola produk di `admin.php`.
6. Pelanggan dapat berbelanja di `pelanggan.php` atau `index.php`.

## Catatan

- Folder `images/` akan dibuat otomatis saat admin mengupload gambar produk.
- Password disimpan dengan MD5 (untuk demo saja, gunakan hashing yang lebih aman di production).
- Admin dapat menambah produk dengan upload gambar langsung melalui form di admin.php.
