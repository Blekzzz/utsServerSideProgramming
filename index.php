<?php
require_once 'classes/Product.php';

    $productObj = new Product();
    $allProducts = $productObj->getAllProducts();
    $transactionHistory = $productObj->getTransactionHistory();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Inventaris Retail</title>
</head>
<body>
    <h1>Dashboard Inventaris</h1>

    <h2>Daftar Produk (Laptop & Smartphone)</h2>
        <button>
            <a href="transaction.php">+ Tambah Transaksi (Jual Barang)</a>
        <br><br>
        </button>
    <hr>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $allProducts->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['nama_produk']; ?></td>
                <td><?= $row['jenis']; ?></td>
                <td><?= $row['stok']; ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td>
                    <?php 
                    // Logika Deteksi Stok Menipis (CPMK102)
                    if ($row['stok'] < 5) {
                        echo "<strong style='color:red;'>Stok Menipis!</strong>";
                    } else {
                        echo "Aman";
                    }
                    ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <hr>

    <h2>Rekap Transaksi</h2>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Jumlah Terjual</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($transactionHistory->num_rows == 0): ?>
                <tr>
                    <td colspan="4" align="center">Belum ada transaksi</td>
                </tr>
            <?php else: ?>
                <?php while ($trans = $transactionHistory->fetch_assoc()): ?>
                    <tr>
                        <td><?= $trans['id']; ?></td>
                        <td><?= $trans['nama_produk']; ?></td>
                        <td><?= $trans['jumlah_keluar']; ?></td> 
                        <td><?= $trans['tanggal_transaksi']; ?></td> </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>