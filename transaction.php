<?php
    require_once 'classes/Product.php';
    $productObj = new Product();
    $allProducts = $productObj->getAllProducts();

    $message = "";
        if (isset($_POST['submit'])) {
            $id = $_POST['product_id'];
            $jumlah = $_POST['jumlah'];
            
            $message = $productObj->reduceStock($id, $jumlah);
        }
    ?>

    <!DOCTYPE html>
    <html>
        <head>
            <title>Input Transaksi - Inventaris</title>
        </head>
        <body>
            <h1>Input Transaksi Keluar</h1>
            <a href="index.php">Kembali ke Dashboard</a>
            <hr>

            <?php if ($message): ?>
                <p><strong>Status: <?= $message; ?></strong></p>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Pilih Produk:</label><br>
                <select name="product_id" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php while($row = $allProducts->fetch_assoc()): ?>
                        <option value="<?= $row['id']; ?>">
                            <?= $row['nama_produk']; ?> (Stok: <?= $row['stok']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
                <br><br>

                <label>Jumlah Keluar:</label><br>
                <input type="number" name="jumlah" required>
                <br><br>

                <button type="submit" name="submit">Simpan Transaksi</button>
            </form>
        </body>
    </html>