CREATE DATABASE IF NOT EXISTS myshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myshop;
SET NAMES utf8mb4;

CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 slug VARCHAR(150) UNIQUE,
 description TEXT,
 image VARCHAR(255),
 status TINYINT NOT NULL DEFAULT 1,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE brands (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 slug VARCHAR(150) UNIQUE,
 description TEXT,
 image VARCHAR(255),
 status TINYINT NOT NULL DEFAULT 1,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NOT NULL,
 brand_id INT,
 sku VARCHAR(50) UNIQUE,
 name VARCHAR(200) NOT NULL,
 slug VARCHAR(250) UNIQUE,
 price DECIMAL(12,2) NOT NULL DEFAULT 0,
 sale_price DECIMAL(12,2),
 quantity INT NOT NULL DEFAULT 0,
 image VARCHAR(255),
 description TEXT,
 is_featured TINYINT NOT NULL DEFAULT 0,
 status TINYINT NOT NULL DEFAULT 1,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (category_id) REFERENCES categories(id),
 FOREIGN KEY (brand_id) REFERENCES brands(id)
);

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 fullname VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 phone VARCHAR(20),
 address VARCHAR(255),
 avatar VARCHAR(255),
 role VARCHAR(20) NOT NULL DEFAULT 'customer',
 status TINYINT NOT NULL DEFAULT 1,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug) VALUES
('Laptop Gaming', 'laptop-gaming'),
('Laptop Văn phòng', 'laptop-van-phong'),
('Laptop Đồ họa', 'laptop-do-hoa'),
('Ultrabook', 'ultrabook'),
('Laptop Sinh viên', 'laptop-sinh-vien');

INSERT INTO brands (name, slug) VALUES
('Dell', 'dell'),
('ASUS', 'asus'),
('HP', 'hp'),
('Lenovo', 'lenovo'),
('Acer', 'acer');

INSERT INTO products
(category_id, brand_id, sku, name, slug, price, quantity, description)
VALUES
(1, 1, 'LT001', 'Dell G15 5530', 'dell-g15-5530', 25900000, 6, 'Hiệu năng mạnh cho chơi game.'),
(1, 2, 'LT002', 'ASUS TUF Gaming A15', 'asus-tuf-gaming-a15', 22500000, 7, 'Hiệu năng mạnh cho chơi game.'),
(1, 3, 'LT003', 'HP Victus 16', 'hp-victus-16', 23900000, 8, 'Hiệu năng mạnh cho chơi game.'),
(1, 4, 'LT004', 'Lenovo LOQ 15', 'lenovo-loq-15', 21900000, 9, 'Hiệu năng mạnh cho chơi game.'),
(1, 5, 'LT005', 'Acer Nitro V 15', 'acer-nitro-v-15', 20500000, 10, 'Hiệu năng mạnh cho chơi game.'),
(2, 1, 'LT006', 'Dell Vostro 3530', 'dell-vostro-3530', 15900000, 11, 'Gọn gàng, ổn định cho công việc.'),
(2, 2, 'LT007', 'ASUS ExpertBook B1', 'asus-expertbook-b1', 14500000, 5, 'Gọn gàng, ổn định cho công việc.'),
(2, 3, 'LT008', 'HP ProBook 450', 'hp-probook-450', 17900000, 6, 'Gọn gàng, ổn định cho công việc.'),
(2, 4, 'LT009', 'Lenovo ThinkBook 14', 'lenovo-thinkbook-14', 16900000, 7, 'Gọn gàng, ổn định cho công việc.'),
(3, 1, 'LT010', 'Dell Precision 3590', 'dell-precision-3590', 38900000, 8, 'Màn hình đẹp, cấu hình cao cho thiết kế.'),
(3, 2, 'LT011', 'ASUS ProArt P16', 'asus-proart-p16', 52900000, 9, 'Màn hình đẹp, cấu hình cao cho thiết kế.'),
(3, 3, 'LT012', 'HP ZBook Firefly 14', 'hp-zbook-firefly-14', 36500000, 10, 'Màn hình đẹp, cấu hình cao cho thiết kế.'),
(4, 1, 'LT013', 'Dell XPS 13', 'dell-xps-13', 35900000, 11, 'Mỏng nhẹ, pin tốt.'),
(4, 2, 'LT014', 'ASUS Zenbook 14 OLED', 'asus-zenbook-14-oled', 27900000, 5, 'Mỏng nhẹ, pin tốt.'),
(4, 4, 'LT015', 'Lenovo Yoga Slim 7', 'lenovo-yoga-slim-7', 26500000, 6, 'Mỏng nhẹ, pin tốt.'),
(4, 5, 'LT016', 'Acer Swift Go 14', 'acer-swift-go-14', 19900000, 7, 'Mỏng nhẹ, pin tốt.'),
(5, 1, 'LT017', 'Dell Inspiron 15', 'dell-inspiron-15', 13900000, 8, 'Giá hợp lý cho học tập.'),
(5, 2, 'LT018', 'ASUS Vivobook 15', 'asus-vivobook-15', 12900000, 9, 'Giá hợp lý cho học tập.'),
(5, 4, 'LT019', 'Lenovo IdeaPad Slim 3', 'lenovo-ideapad-slim-3', 11900000, 10, 'Giá hợp lý cho học tập.'),
(5, 5, 'LT020', 'Acer Aspire 5', 'acer-aspire-5', 12500000, 11, 'Giá hợp lý cho học tập.');

INSERT INTO users
(fullname, username, email, password_hash, role)
VALUES
('Quản trị viên', 'admin', 'admin@laptopshop.test',
 '$2y$12$OvakHqvYQTMPTzKoDcAykuOEoHb982oKCDoExCVH/TKoPkSZwMISO', 'admin'),

('Nhân viên', 'staff', 'staff@laptopshop.test',
 '$2y$12$PSLMnfw3pS7rDjHb28sZoeDPs97LQOc/56Xl.OYzwSYhO6fRczBEm', 'staff'),

('Khách hàng', 'customer', 'customer@laptopshop.test',
 '$2y$12$BH1X8V1Sc32MBsN.bi//y.xQXWKOgBMz9l3.SLexhxaBkErPSVxI.', 'customer');