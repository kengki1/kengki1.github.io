<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS websaya");
$conn->select_db("websaya");

// Run SQL setup
$sql = "
-- Create users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) DEFAULT 'pelanggan',
  address TEXT,
  profile_photo VARCHAR(255),
  id_card VARCHAR(255)
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) DEFAULT 'default-product.png'
);

-- Add new columns if not exists
ALTER TABLE products ADD COLUMN IF NOT EXISTS rating DECIMAL(2,1) DEFAULT 4.5;
ALTER TABLE products ADD COLUMN IF NOT EXISTS sold INT DEFAULT 120;
ALTER TABLE products ADD COLUMN IF NOT EXISTS location VARCHAR(255) DEFAULT 'Jakarta';

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status VARCHAR(50) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Sample users
INSERT IGNORE INTO users (username, password, role) VALUES
('admin', MD5('admin'), 'admin'),
('pelanggan', MD5('123'), 'pelanggan');

-- Sample products
INSERT IGNORE INTO products (name, description, price, image, rating, sold, location) VALUES
('Produk 1', 'Deskripsi produk pertama', 150000, 'cth1.webp', 4.5, 120, 'Jakarta'),
('Produk 2', 'Deskripsi produk kedua', 250000, '4.png', 4.8, 250, 'Bandung');
";

if ($conn->multi_query($sql)) {
    echo "Database dan tabel berhasil dibuat/inisialisasi.\n";
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
