CREATE DATABASE IF NOT EXISTS db_victory_garden;
USE db_victory_garden;

-- Tabel Kategori Tanaman
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL
);

-- Tabel Produk Tanaman
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    nama_tanaman VARCHAR(150) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    status_stok ENUM('Tersedia', 'Pre-Order (Made by Order)') DEFAULT 'Tersedia',
    deskripsi TEXT,
    perawatan TEXT,
    ukuran_pot VARCHAR(50),
    gambar VARCHAR(255) DEFAULT 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?w=600',
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Tabel Pesan / Pertanyaan dari Halaman Kontak
CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengirim VARCHAR(100) NOT NULL,
    no_whatsapp VARCHAR(20) NOT NULL,
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data Awal Kategori
INSERT INTO categories (nama_kategori, slug) VALUES
('Tanaman Hias Daun', 'tanaman-hias-daun'),
('Sukulen & Kaktus', 'sukulen-kaktus'),
('Tanaman Gantung', 'tanaman-gantung'),
('Paket Hampers & Souvenir', 'hampers-souvenir');

-- Data Awal Produk Victory Garden
INSERT INTO products (category_id, nama_tanaman, harga, status_stok, deskripsi, perawatan, ukuran_pot, gambar, is_featured) VALUES
(1, 'Monstera Deliciosa', 85000, 'Tersedia', 'Tanaman hias daun berlubang estetik yang cocok untuk mempercantik sudut ruang tamu atau teras rumah.', 'Siram 2-3 kali seminggu. Letakkan di area terang tidak langsung (indirect sunlight).', 'Pot 20 cm', 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?w=600', 1),
(2, 'Paket Mini Sukulen Terakota', 35000, 'Pre-Order (Made by Order)', 'Rangkaian sukulen pilihan dalam pot terakota mini, dirangkai khusus sesuai pesanan untuk hadiah atau meja kerja.', 'Siram seminggu sekali saat media tanam benar-benar kering. Butuh cahaya matahari cukup.', 'Pot 10 cm', 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?w=600', 1),
(1, 'Calathea Orbifolia', 65000, 'Tersedia', 'Tanaman dengan corak garis perak hijau yang elegan dan ramah hewan peliharaan.', 'Jaga kelembapan tanah, hindari sinar matahari langsung agar daun tidak menggulung.', 'Pot 18 cm', 'https://images.unsplash.com/photo-1600411833196-7c1f6b1a8b90?w=600', 1),
(3,