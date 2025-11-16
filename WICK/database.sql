-- Create database
CREATE DATABASE IF NOT EXISTS wick_shop;
USE wick_shop;

-- Drop tables if they exist (in reverse order of dependencies)
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category ENUM('guns', 'bulletproof_vests', 'knives', 'accessories') NOT NULL,
    image VARCHAR(255) DEFAULT 'images/default-product.jpg',
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create cart table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Create favorites table
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
);

-- Create orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create order_items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample users
INSERT INTO users (username, email, password, role, profile_image) VALUES
('admin', 'admin@wickshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL),
('user', 'user@wickshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', NULL);

-- Insert sample products
INSERT INTO products (name, description, price, category, image, stock) VALUES
('Colt M1911A1', 'The iconic pistol. Chambered in .45 ACP with 7-round magazine.', 1299.99, 'guns', 'images/colt-m1911.jpg', 10),
('Heckler & Koch P30L', 'Tactical pistol with excellent ergonomics and reliability. Chambered in 9mm.', 899.99, 'guns', 'images/hk-p30l.jpg', 15),
('Tactical Bulletproof Vest', 'NIJ Level IIIA soft armor vest with trauma plates. Concealable design.', 1499.99, 'bulletproof_vests', 'images/bulletproof-vest.jpg', 8),
('Dragon Skin Bulletproof Vest', 'Advanced ceramic plate armor system. NIJ Level IV protection.', 2999.99, 'bulletproof_vests', 'images/dragon-skin-vest.jpg', 5),
('Boker Kalashnikov Knife', 'Tribute to the AK-47 with authentic styling. Fixed blade with black oxide finish.', 199.99, 'knives', 'images/boker-knife.jpg', 20),
('Chris Reeve Sebenza', 'Handmade premium folder. CPM-S35VN steel blade with titanium handle.', 499.99, 'knives', 'images/chris-reeve.jpg', 12),
('Tactical Holster', 'Adjustable cant holster with retention device. Compatible with most pistols.', 89.99, 'accessories', 'images/tactical-holster.jpg', 25),
('Night Vision Scope', 'Digital night vision scope with 4x magnification. Rechargeable battery.', 1299.99, 'accessories', 'images/night-vision.jpg', 7);