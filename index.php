<?php
require "koneksi.php";

$data = mysqli_query($koneksi,
    "SELECT b.nama_barang, k.nama_kategori, b.harga, b.stok
     FROM barang b
     JOIN kategori k ON b.id_kategori = k.id_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Penjualan</title>
</head>
<body>
    <h1>Aplikasi Penjualan</h1>
    <p>Koneksi database berhasil!</p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
        <?php while ($b = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= htmlspecialchars($b['nama_barang']) ?></td>
            <td><?= htmlspecialchars($b['nama_kategori']) ?></td>
            <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
            <td><?= (int) $b['stok'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
