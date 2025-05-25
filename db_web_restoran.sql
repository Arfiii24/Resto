-- 1. Buat database baru
CREATE DATABASE IF NOT EXISTS resto_magrib
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE resto_magrib;

-- 2. Tabel menu (makanan dan minuman)
CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori ENUM('Makanan', 'Minuman') NOT NULL,
  harga INT NOT NULL,
  gambar VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel customer (pelanggan)
CREATE TABLE customer (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat VARCHAR(255),
  telepon VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabel orders (pesanan)
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  tanggal_order DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Pending', 'Diproses', 'Selesai', 'Batal') DEFAULT 'Pending',
  FOREIGN KEY (customer_id) REFERENCES customer(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tabel order_items (detail pesanan)
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_id INT NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  harga_satuan INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tabel supplier (pemasok bahan)
CREATE TABLE supplier (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kota VARCHAR(100),
  telepon VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Tabel ingredient (bahan makanan)
CREATE TABLE ingredient (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  supplier_id INT,
  FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Tabel meal_ingredient (relasi many-to-many antara menu dan ingredient)
CREATE TABLE meal_ingredient (
  id INT AUTO_INCREMENT PRIMARY KEY,
  menu_id INT NOT NULL,
  ingredient_id INT NOT NULL,
  jumlah VARCHAR(50), -- misal: "200 gram", "3 buah"
  FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE,
  FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh data menu
INSERT INTO menu (nama, kategori, harga, gambar) VALUES
('Nasi Goreng', 'Makanan', 15000, 'nasi_goreng.jpg'),
('Mie Ayam', 'Makanan', 12000, 'mie_ayam.jpg'),
('Es Teh', 'Minuman', 5000, 'es_teh.jpg'),
('Es Jeruk', 'Minuman', 9000, 'es_jeruk.jpg'),
('Susu Coklat', 'Minuman', 12000, 'susu_coklat.jpg');

-- Contoh data customer
INSERT INTO customer (nama, alamat, telepon) VALUES
('Budi Santoso', 'Jl. Merdeka No. 10', '08123456789'),
('Siti Aminah', 'Jl. Sudirman No. 5', '08987654321');

-- Contoh data supplier
INSERT INTO supplier (nama, kota, telepon) VALUES
('PT. Sumber Bahan', 'Jakarta', '0211234567'),
('CV. Bahan Segar', 'Bandung', '0227654321');

-- Contoh data ingredient
INSERT INTO ingredient (nama, deskripsi, supplier_id) VALUES
('Beras', 'Beras kualitas premium', 1),
('Telur Ayam', 'Telur ayam kampung', 2),
('Teh', 'Daun teh pilihan', 1);

-- Contoh relasi meal_ingredient
INSERT INTO meal_ingredient (menu_id, ingredient_id, jumlah) VALUES
(1, 1, '200 gram'),  -- Nasi Goreng pakai Beras
(1, 2, '2 butir'),   -- Nasi Goreng pakai Telur Ayam
(3, 3, '10 gram');   -- Es Teh pakai Teh

-- Contoh data orders dan order_items
INSERT INTO orders (customer_id, tanggal_order, status) VALUES
(1, NOW(), 'Pending');

INSERT INTO order_items (order_id, menu_id, jumlah, harga_satuan) VALUES
(1, 1, 2, 15000),  -- 2 porsi Nasi Goreng
(1, 3, 1, 5000);   -- 1 Es Teh
