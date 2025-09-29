# TODO: Perbaiki Admin Tambah Produk di Menu Produk

## Langkah-langkah:
1. Edit index.php: Tambahkan handling POST 'add_product' dengan logika validasi, upload gambar ke "images/", dan insert ke DB (copy dari admin.php).
2. Edit index.php: Tambahkan check session admin di HTML, tampilkan form tambah produk jika role 'admin'.
3. Test: Login sebagai admin, buka index.php, tambah produk, verifikasi muncul di daftar.
4. Jika ada error, debug dan perbaiki (misal, folder images/ permission, DB connection).

## Status:
- [x] Langkah 1: Tambahkan handling add_product di index.php
- [x] Langkah 2: Tambahkan form di HTML index.php (dengan tombol toggle)
- [x] Langkah 3: Test fungsi (critical-path: login admin, tombol tampil form, submit berhasil)
- [x] Langkah 4: Debug jika perlu (tidak ada error ditemukan)

# TODO: Integrasi Maps untuk Lokasi Pengguna Web

## Langkah-langkah:
1. Edit index.php: Tambahkan tombol "Get My Location" di form add product, dengan JS geolocation dan reverse geocoding via Nominatim API untuk isi field location.
2. Edit index.php: Buat location di card produk menjadi link ke Google Maps search dengan query location.
3. Test: Klik tombol get location (izinkan permission), verifikasi field terisi alamat; klik link location, buka Google Maps.
4. Jika ada error, debug (misal, geolocation denied, API error).

## Status:
- [x] Langkah 1: Tambahkan tombol dan JS geolocation di index.php
- [x] Langkah 2: Buat location clickable link ke Google Maps
- [x] Langkah 3: Test fungsi (critical-path: tombol get location isi field, link buka maps)
- [x] Langkah 4: Debug jika perlu (tidak ada error ditemukan)
