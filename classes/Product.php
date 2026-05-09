<?php
require_once 'config/Database.php';

class Product extends Database {

    public function getAllProducts() {
        $sql = "SELECT * FROM products";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function getTransactionHistory() {
        $sql = "SELECT th.*, p.nama_produk 
                FROM transaction_history th 
                JOIN products p ON th.product_id = p.id 
                ORDER BY th.tanggal_transaksi DESC";
        $result = $this->conn->query($sql);
        return $result;
    }

    public function reduceStock($id, $jumlah) {
        if ($jumlah <= 0) {
            return "Error: Jumlah tidak boleh kurang dari atau sama dengan nol.";
        }

        $check = $this->conn->query("SELECT stok FROM products WHERE id = $id");
        $product = $check->fetch_assoc();

        if ($product['stok'] < $jumlah) {
            return "Error: Stok tidak mencukupi untuk melakukan transaksi.";
        }

        $newStock = $product['stok'] - $jumlah;
        
        $updateSql = "UPDATE products SET stok = $newStock WHERE id = $id";
        
        if ($this->conn->query($updateSql)) {
            $logSql = "INSERT INTO transaction_history (product_id, jumlah_keluar) VALUES ($id, $jumlah)";
            $this->conn->query($logSql);
            
            return "Success: Stok berhasil dikurangi dan dicatat.";
        } else {
            return "Error: Gagal memperbarui database.";
        }
    }
}
?>