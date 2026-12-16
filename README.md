# Aplikasi Penjualan
Modul 1: Skema database dan koneksi PHP - MySQL.

## Relasi tabel
- kategori 1 --- N barang
- users 1 --- N penjualan
- pelanggan 1 --- N penjualan (boleh tanpa pelanggan)
- penjualan 1 --- N detail_penjualan
- barang 1 --- N detail_penjualan

## Cara menjalankan (XAMPP)
1. Salin folder `aplikasi-penjualan` ke `htdocs`.
2. Nyalakan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin, pilih Import, lalu pilih `database.sql`.
4. Buka http://localhost/aplikasi-penjualan
