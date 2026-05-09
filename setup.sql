DROP DATABASE IF EXISTS uts_server_side_programming;
CREATE DATABASE uts_server_side_programming;
USE uts_server_side_programming;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    jenis ENUM('Laptop', 'Smartphone') NOT NULL,
    stok INT NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transaction_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    jumlah_keluar INT NOT NULL,
    tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);


INSERT INTO products (nama_produk, jenis, stok, harga) VALUES
('MacBook Air M2', 'Laptop', 10, 15000000),
('iPhone 15', 'Smartphone', 4, 12000000),
('MacBook Pro M3', 'Laptop', 7, 28000000),
('ASUS ROG Zephyrus G14', 'Laptop', 5, 23000000),
('Acer Swift 3', 'Laptop', 12, 9500000),
('Lenovo ThinkPad X1 Carbon', 'Laptop', 6, 27000000),
('HP Pavilion 14', 'Laptop', 9, 8500000),
('Dell XPS 13', 'Laptop', 8, 21000000),
('Samsung Galaxy S24', 'Smartphone', 15, 14000000),
('Xiaomi 14 Pro', 'Smartphone', 20, 13000000),
('OPPO Reno 11', 'Smartphone', 18, 7500000),
('Vivo X100', 'Smartphone', 10, 9000000),
('Realme GT 5', 'Smartphone', 16, 8200000),
('Google Pixel 8', 'Smartphone', 7, 11000000);