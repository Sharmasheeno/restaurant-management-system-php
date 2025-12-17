-- init.sql
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- SEED DATA
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); 
-- password is 'password'

INSERT INTO categories (name, image) VALUES 
('Burgers & Fast food', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400'),
('Salads', 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400'),
('Pasta & Casuals', 'https://images.unsplash.com/photo-1551183053-bf91b1dca034?w=400'),
('Pizza', 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400'),
('Breakfast', 'https://images.unsplash.com/photo-1533089862017-541e53bbfe27?w=400'),
('Soups', 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400');

INSERT INTO products (category_id, name, description, price, image) VALUES
(1, 'Royal Cheese Burger', 'Beef patty, Cheddar cheese, pickles, onions, ketchup, mustard', 8.99, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400'),
(1, 'The Classics for 3', '3 classic burgers with fries and drinks', 24.99, 'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?w=400'),
(4, 'Margherita Pizza', 'Tomato sauce, mozzarella cheese, fresh basil', 12.50, 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400'),
(4, 'Pepperoni Feast', 'Double pepperoni, extra cheese', 15.00, 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=400'),
(2, 'Caesar Salad', 'Romaine lettuce, croutons, parmesan, caesar dressing', 9.50, 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?w=400'),
(2, 'Greek Salad', 'Feta cheese, olives, cucumber, tomato', 10.00, 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=400');
