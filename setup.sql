-- EazzyBizzy Multi-Vendor E-Commerce Database Schema
-- MySQL 8.0+ compatible
-- Run: mysql -u root -p < setup.sql

CREATE DATABASE IF NOT EXISTS eazzybizzy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eazzybizzy;

-- Users table (customers, vendors, admins)
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','vendor','admin') DEFAULT 'customer',
    phone VARCHAR(20) DEFAULT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    store_name VARCHAR(100) DEFAULT NULL,
    store_slug VARCHAR(100) DEFAULT NULL UNIQUE,
    store_description TEXT DEFAULT NULL,
    store_logo VARCHAR(255) DEFAULT NULL,
    store_banner VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_store_slug (store_slug)
) ENGINE=InnoDB;

-- Categories
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    icon VARCHAR(50) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- Products
CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description LONGTEXT DEFAULT NULL,
    short_description TEXT DEFAULT NULL,
    price DECIMAL(12,2) NOT NULL,
    sale_price DECIMAL(12,2) DEFAULT NULL,
    stock INT UNSIGNED DEFAULT 0,
    sku VARCHAR(100) DEFAULT NULL,
    weight DECIMAL(8,2) DEFAULT NULL,
    images JSON DEFAULT NULL,
    status ENUM('active','inactive','out_of_stock') DEFAULT 'active',
    featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 0.0,
    review_count INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_vendor (vendor_id),
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_featured (featured),
    INDEX idx_price (price),
    FULLTEXT INDEX idx_search (name, description)
) ENGINE=InnoDB;

-- Product images (optional separate table for flexibility)
CREATE TABLE product_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    is_primary TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_product (product_id)
) ENGINE=InnoDB;

-- Cart (DB-based for persistence across devices)
CREATE TABLE cart (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    session_id VARCHAR(64) DEFAULT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_session (session_id),
    UNIQUE KEY unique_cart_item (user_id, session_id, product_id)
) ENGINE=InnoDB;

-- Orders
CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    tax DECIMAL(12,2) DEFAULT 0.00,
    shipping DECIMAL(12,2) DEFAULT 0.00,
    discount DECIMAL(12,2) DEFAULT 0.00,
    status ENUM('pending','processing','shipped','delivered','cancelled','refunded') DEFAULT 'pending',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'paypal',
    paypal_order_id VARCHAR(100) DEFAULT NULL,
    paypal_capture_id VARCHAR(100) DEFAULT NULL,
    shipping_name VARCHAR(100) NOT NULL,
    shipping_email VARCHAR(150) NOT NULL,
    shipping_phone VARCHAR(20) DEFAULT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_state VARCHAR(100) NOT NULL,
    shipping_zip VARCHAR(20) NOT NULL,
    shipping_country VARCHAR(100) DEFAULT 'US',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_customer (customer_id),
    INDEX idx_order_number (order_number),
    INDEX idx_status (status),
    INDEX idx_payment (payment_status)
) ENGINE=InnoDB;

-- Order items
CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    vendor_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    product_image VARCHAR(255) DEFAULT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id),
    INDEX idx_vendor (vendor_id)
) ENGINE=InnoDB;

-- Reviews
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    customer_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT DEFAULT NULL,
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    INDEX idx_customer (customer_id)
) ENGINE=InnoDB;

-- Banners / Settings
CREATE TABLE banners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    position ENUM('hero','top','bottom','sidebar') DEFAULT 'hero',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_position (position),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- Site settings
CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password resets
CREATE TABLE password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role, is_active) VALUES
('Admin User', 'admin@eazzybizzy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Vendor users (password: vendor123)
INSERT INTO users (name, email, password, role, store_name, store_slug, store_description, is_active) VALUES
('TechWorld Store', 'tech@eazzybizzy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor', 'TechWorld Store', 'techworld', 'Premium electronics and gadgets for modern living', 1),
('FashionHub', 'fashion@eazzybizzy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor', 'FashionHub', 'fashionhub', 'Trendy clothing and accessories for all seasons', 1),
('HomeComfort', 'home@eazzybizzy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor', 'HomeComfort', 'homecomfort', 'Everything you need for a cozy home', 1);

-- Customer (password: customer123)
INSERT INTO users (name, email, password, role, is_active) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 1);

-- Categories
INSERT INTO categories (name, slug, description, icon, sort_order) VALUES
('Electronics', 'electronics', 'Latest gadgets, smartphones, laptops, and accessories', 'fa-laptop', 1),
('Clothing', 'clothing', 'Fashion for men, women, and kids', 'fa-tshirt', 2),
('Home & Kitchen', 'home-kitchen', 'Furniture, decor, and kitchen essentials', 'fa-couch', 3),
('Beauty', 'beauty', 'Skincare, makeup, and personal care', 'fa-spa', 4),
('Sports', 'sports', 'Fitness gear, outdoor equipment, and sportswear', 'fa-basketball-ball', 5),
('Books', 'books', 'Fiction, non-fiction, and educational books', 'fa-book', 6),
('Accessories', 'accessories', 'Watches, bags, jewelry, and more', 'fa-gem', 7);

-- Products (15 sample products across vendors)
INSERT INTO products (vendor_id, category_id, name, slug, description, short_description, price, sale_price, stock, sku, images, status, featured) VALUES
(2, 1, 'Wireless Bluetooth Headphones', 'wireless-bluetooth-headphones', 'Premium over-ear headphones with active noise cancellation, 30-hour battery life, and crystal-clear sound quality. Perfect for work, travel, and gaming.', 'Noise-cancelling headphones with 30h battery', 89.99, 69.99, 50, 'TECH-001', '["headphones.jpg"]', 'active', 1),
(2, 1, 'Smart Watch Pro', 'smart-watch-pro', 'Advanced fitness tracking, heart rate monitor, GPS, and 7-day battery life. Water-resistant up to 50 meters.', 'Fitness smartwatch with GPS and heart rate', 199.99, 159.99, 30, 'TECH-002', '["smartwatch.jpg"]', 'active', 1),
(2, 1, 'Portable Power Bank 20000mAh', 'portable-power-bank-20000mah', 'High-capacity power bank with fast charging, dual USB ports, and LED display. Charge your phone up to 5 times.', '20000mAh fast-charging power bank', 39.99, 29.99, 100, 'TECH-003', '["powerbank.jpg"]', 'active', 0),
(3, 2, 'Classic Cotton T-Shirt', 'classic-cotton-t-shirt', '100% organic cotton t-shirt available in multiple colors. Soft, breathable, and perfect for everyday wear.', 'Organic cotton tee in multiple colors', 24.99, 19.99, 200, 'FASH-001', '["tshirt.jpg"]', 'active', 1),
(3, 2, 'Slim Fit Denim Jeans', 'slim-fit-denim-jeans', 'Premium stretch denim jeans with a modern slim fit. Durable, comfortable, and stylish.', 'Stretch denim slim fit jeans', 59.99, 49.99, 80, 'FASH-002', '["jeans.jpg"]', 'active', 1),
(3, 2, 'Summer Floral Dress', 'summer-floral-dress', 'Lightweight, flowy summer dress with beautiful floral patterns. Perfect for beach days and brunches.', 'Flowy floral summer dress', 45.99, 35.99, 60, 'FASH-003', '["dress.jpg"]', 'active', 0),
(3, 7, 'Leather Crossbody Bag', 'leather-crossbody-bag', 'Genuine leather crossbody bag with adjustable strap and multiple compartments. Fits phone, wallet, and essentials.', 'Genuine leather crossbody bag', 79.99, 64.99, 40, 'FASH-004', '["bag.jpg"]', 'active', 1),
(4, 3, 'Ceramic Coffee Mug Set', 'ceramic-coffee-mug-set', 'Set of 4 handcrafted ceramic mugs in earthy tones. Microwave and dishwasher safe.', 'Set of 4 handcrafted ceramic mugs', 34.99, 27.99, 120, 'HOME-001', '["mugs.jpg"]', 'active', 0),
(4, 3, 'Non-Stick Cookware Set', 'non-stick-cookware-set', '10-piece cookware set with premium non-stick coating. Includes frying pans, saucepans, and stockpot.', '10-piece non-stick cookware set', 129.99, 99.99, 25, 'HOME-002', '["cookware.jpg"]', 'active', 1),
(4, 3, 'LED Desk Lamp', 'led-desk-lamp', 'Modern LED desk lamp with adjustable brightness, color temperature, and wireless charging base.', 'LED lamp with wireless charging', 49.99, 39.99, 70, 'HOME-003', '["lamp.jpg"]', 'active', 0),
(2, 4, 'Hydrating Face Serum', 'hydrating-face-serum', 'Hyaluronic acid serum for deep hydration and glowing skin. Suitable for all skin types.', 'Hyaluronic acid hydrating serum', 29.99, 24.99, 150, 'BEAU-001', '["serum.jpg"]', 'active', 0),
(2, 4, 'Organic Lip Balm Set', 'organic-lip-balm-set', 'Set of 3 organic lip balms with natural flavors. Moisturizing and long-lasting protection.', '3-pack organic lip balm set', 12.99, 9.99, 300, 'BEAU-002', '["lipbalm.jpg"]', 'active', 0),
(3, 5, 'Yoga Mat Premium', 'yoga-mat-premium', 'Extra-thick, non-slip yoga mat with alignment lines. Eco-friendly TPE material.', 'Extra-thick non-slip yoga mat', 39.99, 32.99, 90, 'SPORT-001', '["yogamat.jpg"]', 'active', 1),
(3, 5, 'Resistance Bands Set', 'resistance-bands-set', 'Set of 5 resistance bands with different tension levels. Includes door anchor and handles.', '5-level resistance bands set', 19.99, 15.99, 200, 'SPORT-002', '["bands.jpg"]', 'active', 0),
(4, 6, 'The Art of Cooking', 'the-art-of-cooking', 'Bestselling cookbook with 500+ recipes from around the world. Hardcover edition.', '500+ recipe bestselling cookbook', 35.00, 28.00, 45, 'BOOK-001', '["cookbook.jpg"]', 'active', 1);

-- Banners
INSERT INTO banners (title, subtitle, image, link, position, sort_order, is_active) VALUES
('Summer Collection 2026', 'Up to 50% off on trendy fashion and accessories', 'banner1.jpg', '?page=category&slug=clothing', 'hero', 1, 1),
('New Tech Arrivals', 'Discover the latest gadgets and electronics', 'banner2.jpg', '?page=category&slug=electronics', 'hero', 2, 1),
('Cozy Home Essentials', 'Transform your space with our home collection', 'banner3.jpg', '?page=category&slug=home-kitchen', 'hero', 3, 1);

-- Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'EazzyBizzy'),
('site_tagline', 'Your One-Stop Multi-Vendor Marketplace'),
('currency', 'USD'),
('currency_symbol', '$'),
('tax_rate', '0.08'),
('shipping_flat_rate', '5.99'),
('free_shipping_threshold', '50.00'),
('paypal_client_id', 'YOUR_PAYPAL_SANDBOX_CLIENT_ID'),
('paypal_secret', 'YOUR_PAYPAL_SANDBOX_SECRET'),
('paypal_mode', 'sandbox'),
('items_per_page', '12'),
('contact_email', 'support@eazzybizzy.com'),
('contact_phone', '+1-800-EAZZYBIZ');

-- Update product review counts and ratings
UPDATE products SET rating = 4.5, review_count = 12 WHERE id = 1;
UPDATE products SET rating = 4.8, review_count = 8 WHERE id = 2;
UPDATE products SET rating = 4.2, review_count = 5 WHERE id = 4;
UPDATE products SET rating = 4.6, review_count = 15 WHERE id = 5;
UPDATE products SET rating = 4.0, review_count = 3 WHERE id = 9;
UPDATE products SET rating = 4.7, review_count = 20 WHERE id = 13;
UPDATE products SET rating = 4.3, review_count = 7 WHERE id = 15;

SELECT 'EazzyBizzy database setup complete!' AS status;
