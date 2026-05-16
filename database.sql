-- Complete Restaurant Management System Database
-- Run this file in your MySQL database to set up everything

CREATE DATABASE IF NOT EXISTS resturant;
USE resturant;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin', 'employee') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table for menu items
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    image_path VARCHAR(255),
    ingredients TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table to store user's cart items
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    preferences TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    delivery_method VARCHAR(50),
    status VARCHAR(50) DEFAULT 'pending',
    payment_status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    preferences TEXT,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reservations table
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    persons INT NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    special_requests TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    reminder_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Transactions table for payment tracking
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    transaction_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Inventory table for stock management
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(20) DEFAULT 'piece',
    min_stock_level INT DEFAULT 10,
    supplier VARCHAR(100),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages/Support Tickets table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    type ENUM('contact', 'inventory_request', 'problem_report') DEFAULT 'contact',
    status VARCHAR(50) DEFAULT 'pending',
    admin_response TEXT,
    responded_by INT,
    responded_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (responded_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Order status tracking table for real-time updates
CREATE TABLE IF NOT EXISTS order_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    updated_by INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Default admin and employee accounts
-- NOTE: Run setup.php after importing this database to create accounts with proper password hashing
-- Or manually create accounts through the signup page
-- 
-- Admin: admin@restaurant.com / admin123
-- Employee: employee@restaurant.com / employee123
--
-- To create accounts manually, use the signup page or run setup.php

-- Insert sample inventory items
INSERT INTO inventory (item_name, category, quantity, unit, min_stock_level, supplier) VALUES
('Chicken', 'Meat', 50, 'kg', 10, 'Fresh Meat Supplier'),
('Beef', 'Meat', 30, 'kg', 10, 'Fresh Meat Supplier'),
('Pasta', 'Dry Goods', 100, 'pack', 20, 'Food Distributor'),
('Cheese', 'Dairy', 40, 'kg', 15, 'Dairy Farm'),
('Tomatoes', 'Vegetables', 60, 'kg', 20, 'Local Farm'),
('Lettuce', 'Vegetables', 25, 'kg', 10, 'Local Farm'),
('Cooking Oil', 'Cooking Supplies', 50, 'liter', 10, 'Food Distributor');

-- Insert sample products
INSERT INTO products (name, description, price, category, ingredients) VALUES
('Alfredo Pasta', 'Super smooth, creamy and made with carefully selected ingredients', 300.00, 'pasta', 'Butter, long Pasta, Rocksalt, Paper, Heavy Cream, Garlic, Cheese'),
('Salted Fries', 'Crispy, golden potato strips seasoned simply with rocksalt and hint of paper', 150.00, 'appetizer', 'Oil, Potato, Rocksalt, Paper, Mayonnaise'),
('Oven Baked Pasta', 'Delicious pasta baked to perfection', 350.00, 'pasta', 'Pasta, Cheese, Tomato Sauce, Herbs'),
('Inceptor Chicken Burger', 'Juicy chicken burger with special sauce', 250.00, 'burger', 'Chicken, Bun, Lettuce, Tomato, Sauce'),
('Inceptor Beef Burger', 'Classic beef burger', 280.00, 'burger', 'Beef, Bun, Lettuce, Tomato, Cheese'),
('BBQ Chicken Pizza', 'Pizza with BBQ chicken and vegetables', 450.00, 'pizza', 'Dough, Chicken, BBQ Sauce, Cheese, Vegetables'),
('Cashewnut Salad', 'Fresh salad with cashews', 200.00, 'salad', 'Lettuce, Cashews, Vegetables, Dressing'),
('Stack Lite Burger', 'Light and delicious burger with fresh ingredients', 220.00, 'burger', 'Chicken, Bun, Lettuce, Tomato, Light Sauce'),
('Cheese Burger', 'Classic burger with melted cheese', 260.00, 'burger', 'Beef, Bun, Cheese, Lettuce, Tomato, Pickles, Sauce'),
('The Big Beef Burger', 'Extra large beef burger with all the fixings', 320.00, 'burger', 'Beef Patty, Bun, Cheese, Lettuce, Tomato, Onion, Pickles, Special Sauce'),
('Chicken Whitesauce Pasta', 'Creamy white sauce pasta with tender chicken pieces', 320.00, 'pasta', 'Pasta, Chicken, White Sauce, Cream, Garlic, Cheese, Herbs'),
('Spaghetti', 'Classic Italian spaghetti with rich tomato sauce', 280.00, 'pasta', 'Spaghetti, Tomato Sauce, Garlic, Olive Oil, Basil, Parmesan Cheese'),
('Chicken Penne Pasta', 'Penne pasta with chicken in creamy sauce', 310.00, 'pasta', 'Penne Pasta, Chicken, Cream Sauce, Garlic, Cheese, Herbs'),
('Seafood Pasta', 'Delicious pasta with fresh seafood', 380.00, 'pasta', 'Pasta, Shrimp, Fish, Mussels, White Wine, Garlic, Herbs, Olive Oil'),
('Pasta Basta', 'Special house pasta with unique blend of flavors', 290.00, 'pasta', 'Pasta, Mixed Vegetables, Special Sauce, Cheese, Herbs'),
('Naga Pasta', 'Spicy pasta with naga chili for heat lovers', 300.00, 'pasta', 'Pasta, Naga Chili, Chicken, Cream, Garlic, Cheese, Spices'),
('Greens Salad', 'Fresh mixed greens with seasonal vegetables', 180.00, 'salad', 'Mixed Greens, Lettuce, Cucumber, Tomato, Carrots, Dressing'),
('Wonthos', 'Crispy wontons filled with savory mixture', 180.00, 'appetizer', 'Wonton Wrapper, Chicken/Vegetable Filling, Oil, Spices'),
('Nachos', 'Crispy tortilla chips with cheese and toppings', 200.00, 'appetizer', 'Tortilla Chips, Cheese, Jalapenos, Sour Cream, Salsa'),
('Mexican Nachos', 'Loaded nachos with Mexican flavors', 250.00, 'appetizer', 'Tortilla Chips, Cheese, Ground Beef, Beans, Jalapenos, Sour Cream, Guacamole'),
('Tacos', 'Soft or crispy tacos with your choice of filling', 220.00, 'appetizer', 'Tortilla, Chicken/Beef, Lettuce, Tomato, Cheese, Salsa, Sour Cream'),
('Momo', 'Steamed or fried dumplings with delicious filling', 160.00, 'appetizer', 'Dough, Chicken/Vegetable Filling, Spices, Sauce'),
('Thai Soup', 'Aromatic Thai soup with herbs and spices', 180.00, 'appetizer', 'Chicken/Vegetables, Coconut Milk, Lemongrass, Galangal, Lime, Herbs'),
('Corn Soup', 'Creamy corn soup with vegetables', 150.00, 'appetizer', 'Corn, Vegetables, Cream, Butter, Spices, Herbs'),
('Clear Soup', 'Light and refreshing clear soup', 120.00, 'appetizer', 'Chicken/Vegetable Stock, Vegetables, Herbs, Spices'),
('Mexican Pizza', 'Pizza with Mexican flavors and toppings', 480.00, 'pizza', 'Dough, Ground Beef, Beans, Jalapenos, Cheese, Salsa, Sour Cream'),
('Four Season Pizza', 'Pizza with four different seasonal toppings', 500.00, 'pizza', 'Dough, Ham, Mushrooms, Artichokes, Olives, Cheese, Tomato Sauce'),
('Meat Lover Pizza', 'Pizza loaded with various meats', 520.00, 'pizza', 'Dough, Pepperoni, Sausage, Ham, Bacon, Cheese, Tomato Sauce'),
('Spicy Chicken Pizza', 'Pizza with spicy chicken and peppers', 470.00, 'pizza', 'Dough, Spicy Chicken, Jalapenos, Cheese, Spicy Sauce, Vegetables'),
('Italian Fusion Pizza', 'Fusion of Italian flavors with modern twist', 490.00, 'pizza', 'Dough, Italian Sausage, Mozzarella, Basil, Tomato Sauce, Olive Oil');

