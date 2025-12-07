-- Pizza Shop Database Setup
CREATE DATABASE IF NOT EXISTS pizza_shop_db;
USE pizza_shop_db;

-- Users Table (Customers)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin Users Table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'manager') DEFAULT 'manager',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    image_url VARCHAR(255),
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10, 2),
    delivery_fee DECIMAL(10, 2),
    address VARCHAR(255),
    payment_method VARCHAR(50),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order Items Table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Riders Table
CREATE TABLE riders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    bike_plate VARCHAR(20),
    status ENUM('available', 'busy', 'offline') DEFAULT 'available',
    current_order_id INT,
    total_deliveries INT DEFAULT 0,
    rating DECIMAL(3, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (current_order_id) REFERENCES orders(id)
);

-- Delivery Tracking Table
CREATE TABLE delivery_tracking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    rider_id INT,
    current_location VARCHAR(255),
    last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    estimated_delivery_time DATETIME,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (rider_id) REFERENCES riders(id)
);

-- Cart Table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Sample Pizza Products
INSERT INTO products (name, description, price, category, quantity) VALUES
('Margherita', 'Classic tomato, mozzarella, and fresh basil', 299.00, 'Vegetarian', 50),
('Pepperoni', 'Pepperoni slices with mozzarella cheese', 349.00, 'Meat', 50),
('Hawaiian', 'Ham, pineapple, and mozzarella', 349.00, 'Meat', 50),
('Meat Lovers', 'Pepperoni, ham, sausage, and beef', 399.00, 'Meat', 50),
('Vegetarian Supreme', 'Bell peppers, mushrooms, olives, onions', 329.00, 'Vegetarian', 50),
('BBQ Chicken', 'Grilled chicken with BBQ sauce', 379.00, 'Meat', 50),
('Quattro Formaggi', 'Mix of four cheeses', 369.00, 'Vegetarian', 50),
('Spinach & Feta', 'Spinach with feta cheese', 319.00, 'Vegetarian', 50);

-- Sample Admin User (username: admin, password: admin123)
INSERT INTO admin_users (username, password, email, role) VALUES
('admin', '$2y$10$NfnxqaErBLkHfKRp9YrScu/K2cCWj.kEk6e/8kL.5x2X.DL2jYzSm', 'admin@pizzashop.com', 'admin');
