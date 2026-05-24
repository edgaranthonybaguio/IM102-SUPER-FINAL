-- =====================================
-- LAUNDRY SYSTEM DATABASE SCHEMA
-- =====================================

CREATE DATABASE IF NOT EXISTS laundry_system;
USE laundry_system;

-- =====================================
-- USERS TABLE (Authentication & Roles)
-- =====================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- CUSTOMERS TABLE
-- =====================================
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    contact VARCHAR(50),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- PRICING TABLE
-- =====================================
CREATE TABLE pricing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    price_per_kg DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- ORDERS TABLE
-- =====================================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    pricing_id INT,
    weight DECIMAL(5,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending','washing','drying','ready','claimed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    FOREIGN KEY (pricing_id) REFERENCES pricing(id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- =====================================
-- PAYMENTS TABLE
-- =====================================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL DEFAULT 'GCash',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- =====================================
-- INDEXES (for performance)
-- =====================================
CREATE INDEX idx_orders_customer ON orders(customer_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_payments_order ON payments(order_id);

-- =====================================
-- SAMPLE DATA (for demo)
-- =====================================

-- USERS
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@gmail.com', '$2y$10$p.qAYFzteTikA.6UUIl7A.7r61uCBkang/M9/PFKYTgvni5r9HCOu', 'admin'),
('Staff User', 'staff@gmail.com', '$2y$10$u8EHuuJOTmTqiIRqCPTg2eXM6EHxS9HIu12ue.vt5agjVg3/b4Jz6', 'staff');

-- CUSTOMERS
INSERT INTO customers (name, contact, address) VALUES
('Juan Dela Cruz', '09123456789', 'Davao City'),
('Maria Santos', '09987654321', 'Obrero');

-- PRICING
INSERT INTO pricing (service_name, price_per_kg) VALUES
('Wash & Dry', 50.00),
('Wash, Dry & Fold', 70.00);

-- ORDERS
INSERT INTO orders (customer_id, pricing_id, weight, total_price, status) VALUES
(1, 1, 5.0, 250.00, 'pending'),
(2, 2, 3.0, 210.00, 'washing');

-- PAYMENTS
INSERT INTO payments (order_id, amount) VALUES
(1, 250.00),
(2, 210.00);