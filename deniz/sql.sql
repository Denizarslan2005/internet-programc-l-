-- 1. Temizlik ve Kurulum
DROP DATABASE IF EXISTS market_flow;
CREATE DATABASE market_flow;
USE market_flow;

-- 2. Kullanıcılar (Müşteriler ve Admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'customer' -- 'admin' veya 'customer'
);

-- 3. Ürünler (Raflar)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) -- Ürün resmi
);

-- 4. Siparişler (Fişler)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL, -- Üye adı veya manuel girilen isim
    product_name VARCHAR(100) NOT NULL,
    quantity INT DEFAULT 1,
    total_price DECIMAL(10, 2) NOT NULL,
    address TEXT, -- İnternet siparişi ise adres, elden ise 'Elden Teslim'
    order_type VARCHAR(20) DEFAULT 'online', -- 'online' veya 'manual'
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Admin ve Örnek Müşteri
-- Admin: admin@market.com / 123
-- Müşteri: musteri@gmail.com / 123
INSERT INTO users (name, email, password, role) VALUES 
('Market Sahibi', 'admin@market.com', '123', 'admin'),
('Sadık Müşteri', 'musteri@gmail.com', '123', 'customer');

-- 6. Raflara Mal Dizelim
INSERT INTO products (name, price, stock, image) VALUES 
('Tam Yağlı Süt', 35.00, 50, 'https://cdn-icons-png.flaticon.com/512/2405/2405451.png'),
('Köy Yumurtası (15li)', 110.00, 20, 'https://cdn-icons-png.flaticon.com/512/837/837560.png'),
('Rize Çayı (1kg)', 180.00, 30, 'https://cdn-icons-png.flaticon.com/512/3054/3054889.png');