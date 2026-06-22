CREATE DATABASE IF NOT EXISTS cafe_layali DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafe_layali;

-- 1. جدول المشرفين للدخول الآمن للوحة التحكم
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. جدول تصنيفات المنيو (مشروبات ساخنة، حلويات، إلخ)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- 3. جدول عناصر المنيو (المنتجات)
CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255) DEFAULT 'default-food.jpg',
    is_available TINYINT(1) DEFAULT 1,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 4. جدول الحجوزات المطور
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    res_date DATE NOT NULL,
    res_time TIME NOT NULL,
    guests_count INT NOT NULL,
    table_num INT DEFAULT NULL,
    deposit_reference VARCHAR(100) NOT NULL,
    status ENUM('قيد الانتظار', 'مؤكد', 'ملغي') DEFAULT 'قيد الانتظار',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إدخال بيانات أولية للتجربة
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$mR1YshhR1gR1.p372vK4G.bF7rYFz6OEqAxe9bOnPqfW8w2e0MteG'); -- كلمة المرور الافتراضية: admin123
INSERT INTO categories (name) VALUES ('مشروبات ساخنة'), ('مشروبات باردة'), ('حلويات');
