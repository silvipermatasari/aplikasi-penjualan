<?php
$host     = "localhost";
$user     = "root";
$password = "";              // default XAMPP: kosong
$database = "db_penjualan";

// supaya error mysqli dilempar sebagai exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($koneksi, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
