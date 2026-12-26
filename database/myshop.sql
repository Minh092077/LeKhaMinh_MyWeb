-- Cơ sở dữ liệu myshop - Lab 06
-- Import bằng phpMyAdmin (tab Import) hoặc: mysql -u root < database/myshop.sql

CREATE DATABASE IF NOT EXISTS myshop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE myshop;

SET NAMES utf8mb4;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------
-- Bảng categories - Danh mục sản phẩm
-- ---------------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- Bảng brands - Thương hiệu
-- ---------------------------------------------------------
CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- Bảng products - Sản phẩm
-- ---------------------------------------------------------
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
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (brand_id) REFERENCES brands(id)
);

-- ---------------------------------------------------------
-- Bảng users - Nhân viên, tài khoản và quyền truy cập
-- ---------------------------------------------------------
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
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- =========================================================
-- DỮ LIỆU MẪU
-- =========================================================

INSERT INTO categories (id, name, slug, description, status) VALUES
(1, 'Chuột máy tính', 'chuot-may-tinh', 'Chuột văn phòng và gaming', 1),
(2, 'Bàn phím', 'ban-phim', 'Bàn phím cơ và văn phòng', 1),
(3, 'Màn hình', 'man-hinh', 'Màn hình học tập và làm việc', 1),
(4, 'Tai nghe', 'tai-nghe', 'Tai nghe có dây và không dây', 1),
(5, 'Phụ kiện & laptop', 'phu-kien-laptop', 'Thiết bị kết nối và laptop', 1);

INSERT INTO brands (id, name, slug, description, status) VALUES
(1, 'Logitech', 'logitech', 'Thương hiệu thiết bị ngoại vi từ Thụy Sĩ', 1),
(2, 'Razer', 'razer', 'Thương hiệu gaming gear', 1),
(3, 'Dell', 'dell', 'Thương hiệu máy tính và màn hình', 1),
(4, 'Sony', 'sony', 'Thương hiệu âm thanh Nhật Bản', 1),
(5, 'Asus', 'asus', 'Thương hiệu laptop và linh kiện', 1);

INSERT INTO products
(category_id, brand_id, sku, name, slug, price, sale_price, quantity, description, is_featured, status) VALUES
(1, 1, 'MOU-LG-001', 'Chuột Logitech M331 Silent', 'chuot-logitech-m331-silent', 350000, 299000, 50, 'Chuột không dây click êm', 1, 1),
(1, 1, 'MOU-LG-002', 'Chuột Logitech MX Master 3S', 'chuot-logitech-mx-master-3s', 2500000, 2290000, 20, 'Chuột cao cấp cho dân văn phòng', 1, 1),
(1, 2, 'MOU-RZ-001', 'Chuột Razer DeathAdder Essential', 'chuot-razer-deathadder-essential', 700000, NULL, 35, 'Chuột gaming cảm biến 6400 DPI', 0, 1),
(1, 5, 'MOU-AS-001', 'Chuột Asus ROG Gladius III', 'chuot-asus-rog-gladius-iii', 1800000, 1590000, 15, 'Chuột gaming ROG', 1, 1),
(2, 1, 'KEY-LG-001', 'Bàn phím Logitech K380', 'ban-phim-logitech-k380', 790000, 690000, 40, 'Bàn phím Bluetooth đa thiết bị', 0, 1),
(2, 1, 'KEY-LG-002', 'Bàn phím cơ Logitech G Pro X', 'ban-phim-co-logitech-g-pro-x', 2800000, NULL, 12, 'Bàn phím cơ switch thay được', 1, 1),
(2, 2, 'KEY-RZ-001', 'Bàn phím Razer BlackWidow V3', 'ban-phim-razer-blackwidow-v3', 3200000, 2890000, 10, 'Bàn phím cơ RGB', 1, 1),
(2, 5, 'KEY-AS-001', 'Bàn phím Asus ROG Strix Scope', 'ban-phim-asus-rog-strix-scope', 2600000, NULL, 8, 'Bàn phím cơ gaming', 0, 1),
(3, 3, 'MON-DL-001', 'Màn hình Dell P2422H 24 inch', 'man-hinh-dell-p2422h-24-inch', 5200000, 4790000, 18, 'Màn hình IPS Full HD', 1, 1),
(3, 3, 'MON-DL-002', 'Màn hình Dell U2723QE 27 inch 4K', 'man-hinh-dell-u2723qe-27-inch-4k', 12500000, NULL, 6, 'Màn hình UltraSharp 4K', 0, 1),
(3, 5, 'MON-AS-001', 'Màn hình Asus TUF VG249Q 24 inch', 'man-hinh-asus-tuf-vg249q-24-inch', 4500000, 4190000, 14, 'Màn hình gaming 144Hz', 1, 1),
(3, 5, 'MON-AS-002', 'Màn hình Asus ProArt PA278QV', 'man-hinh-asus-proart-pa278qv', 8900000, NULL, 5, 'Màn hình đồ họa 27 inch', 0, 1),
(4, 4, 'HEA-SN-001', 'Tai nghe Sony WH-1000XM5', 'tai-nghe-sony-wh-1000xm5', 8500000, 7990000, 22, 'Tai nghe chống ồn cao cấp', 1, 1),
(4, 4, 'HEA-SN-002', 'Tai nghe Sony WF-C700N', 'tai-nghe-sony-wf-c700n', 3000000, 2690000, 30, 'Tai nghe true wireless', 0, 1),
(4, 2, 'HEA-RZ-001', 'Tai nghe Razer Kraken X', 'tai-nghe-razer-kraken-x', 1200000, NULL, 25, 'Tai nghe gaming 7.1', 0, 1),
(4, 1, 'HEA-LG-001', 'Tai nghe Logitech H390', 'tai-nghe-logitech-h390', 750000, 650000, 45, 'Tai nghe USB có micro', 0, 1),
(5, 5, 'LAP-AS-001', 'Laptop Asus Vivobook 15', 'laptop-asus-vivobook-15', 14500000, 13490000, 9, 'Laptop văn phòng mỏng nhẹ', 1, 1),
(5, 3, 'LAP-DL-001', 'Laptop Dell Inspiron 15 3520', 'laptop-dell-inspiron-15-3520', 13900000, NULL, 7, 'Laptop học tập phổ thông', 0, 1),
(5, 1, 'ACC-LG-001', 'Webcam Logitech C920', 'webcam-logitech-c920', 1900000, 1690000, 28, 'Webcam Full HD 1080p', 0, 1),
(5, 2, 'ACC-RZ-001', 'Lót chuột Razer Goliathus Medium', 'lot-chuot-razer-goliathus-medium', 450000, NULL, 60, 'Lót chuột tốc độ cao', 0, 1);

-- Mật khẩu mẫu của cả 3 tài khoản: 123456 (đã băm bằng password_hash)
INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status) VALUES
('Quản trị viên', 'admin', 'admin@myshop.local', '$2y$10$YrGeQf7DyAv6wM1FzGn.DOk.2EcqyQy2/C4jpT4JS4REU3ItCjNrm', '0900000001', 'TP. Hồ Chí Minh', 'admin', 1),
('Nhân viên bán hàng', 'staff', 'staff@myshop.local', '$2y$10$YrGeQf7DyAv6wM1FzGn.DOk.2EcqyQy2/C4jpT4JS4REU3ItCjNrm', '0900000002', 'TP. Hồ Chí Minh', 'staff', 1),
('Khách hàng mẫu', 'customer', 'customer@myshop.local', '$2y$10$YrGeQf7DyAv6wM1FzGn.DOk.2EcqyQy2/C4jpT4JS4REU3ItCjNrm', '0900000003', 'Hà Nội', 'customer', 1);
