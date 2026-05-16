-- Database updates for Restaurant Management System
USE resturant;

-- Task 9: Implement Base Price, Sell Price
-- Add base_price to products table
ALTER TABLE products ADD COLUMN base_price DECIMAL(10, 2) DEFAULT 0.00 AFTER price;

-- Task 4: Fix checkout to pass user address/information
-- Add delivery information to orders table
ALTER TABLE orders ADD COLUMN delivery_address TEXT AFTER delivery_method;
ALTER TABLE orders ADD COLUMN phone_number VARCHAR(20) AFTER delivery_address;

-- Update sample products with base prices (estimated at 60-70% of sell price)
UPDATE products SET base_price = price * 0.65;

-- Task 5: Add Drinks and Set Menu to the database
-- Insert Drinks
INSERT INTO products (name, description, price, base_price, category, image_path) VALUES
('Mango Juice', 'Freshly squeezed mango juice', 120.00, 70.00, 'drinks', 'assets/products/mangojuice.jpg'),
('Orange Juice', 'Freshly squeezed orange juice', 120.00, 70.00, 'drinks', 'assets/products/orengejuice.jpg'),
('Papaya Juice', 'Freshly squeezed papaya juice', 110.00, 60.00, 'drinks', 'assets/products/papayajuice.jpg'),
('Watermelon Juice', 'Refreshing watermelon juice', 100.00, 50.00, 'drinks', 'assets/products/watermelon.jpg'),
('Lemonade', 'Classic refreshing lemonade', 80.00, 30.00, 'drinks', 'assets/products/lemon.jpg'),
('Mint Lemonade', 'Refreshing mint flavored lemonade', 90.00, 35.00, 'drinks', 'assets/products/mintlamonade.jpg'),
('Chocolate Shake', 'Rich and creamy chocolate milkshake', 180.00, 100.00, 'drinks', 'assets/products/chocholateshake.jpg'),
('Oreo Shake', 'Delicious Oreo cookie milkshake', 200.00, 110.00, 'drinks', 'assets/products/oreoshake.jpg'),
('Strawberry Shake', 'Creamy strawberry milkshake', 180.00, 100.00, 'drinks', 'assets/products/strewberryshake.jpg'),
('Vanilla Shake', 'Classic vanilla milkshake', 160.00, 90.00, 'drinks', 'assets/products/valinashake.jpg'),
('KitKat Shake', 'Shake made with KitKat chocolate', 210.00, 120.00, 'drinks', 'assets/products/kitkatshake.jpg'),
('Cappuccino', 'Rich espresso with steamed milk foam', 150.00, 60.00, 'drinks', 'assets/products/cappacinno.jpg'),
('Latte', 'Smooth espresso with plenty of steamed milk', 140.00, 55.00, 'drinks', 'assets/products/latte.jpg'),
('Black Coffee', 'Classic bold black coffee', 100.00, 30.00, 'drinks', 'assets/products/blackcoffe.jpg'),
('Regular Coffee', 'Standard coffee with milk and sugar', 110.00, 40.00, 'drinks', 'assets/products/regularcoffe.jpg'),
('Mango Lassi', 'Traditional Indian yogurt-based drink with mango', 160.00, 80.00, 'drinks', 'assets/products/mangolassi.jpg'),
('Banana Lassi', 'Yogurt-based drink with banana', 140.00, 70.00, 'drinks', 'assets/products/bananalassi.jpg'),
('Strawberry Lassi', 'Yogurt-based drink with strawberry', 160.00, 80.00, 'drinks', 'assets/products/strebarrylassi.jpg'),
('Regular Lassi', 'Traditional yogurt-based drink', 120.00, 60.00, 'drinks', 'assets/products/regularlassi.jpg'),
('Salted Lassi', 'Savory yogurt-based drink', 110.00, 55.00, 'drinks', 'assets/products/sattedlassi.jpg');

-- Insert Set Menus
INSERT INTO products (name, description, price, base_price, category, image_path) VALUES
('Set Menu 1', 'Chicken Fry, Egg Fried Rice, Mixed Vegetables, Drink', 350.00, 210.00, 'setmenu', 'assets/products/plater1.jpg'),
('Set Menu 2', 'Beef Curry, Pulao, Salad, Drink', 450.00, 280.00, 'setmenu', 'assets/products/plater2.jpg'),
('Set Menu 3', 'Grilled Chicken, Garlic Rice, Sautéed Vegetables, Drink', 400.00, 240.00, 'setmenu', 'assets/products/plater3.jpg'),
('Set Menu 4', 'Pasta Alfredo, Garlic Bread, Salad, Drink', 380.00, 230.00, 'setmenu', 'assets/products/plater4.jpg'),
('Set Menu 5', 'Spicy Prawns, Streamed Rice, Stir-fried Vegetables, Drink', 550.00, 350.00, 'setmenu', 'assets/products/plater5.jpg');
