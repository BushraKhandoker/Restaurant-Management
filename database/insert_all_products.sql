-- Insert all menu products into the database
-- This file adds all products from menu.html that are not already in the database
-- Run this after schema.sql has been executed

USE resturant;

-- Note: Products with IDs 1-7 are already inserted in schema.sql:
-- 1. Alfredo Pasta (pasta)
-- 2. Salted Fries (appetizer)
-- 3. Oven Baked Pasta (pasta)
-- 4. Inceptor Chicken Burger (burger)
-- 5. Inceptor Beef Burger (burger)
-- 6. BBQ Chicken Pizza (pizza)
-- 7. Cashewnut Salad (salad)

-- BURGERS (3 more needed)
INSERT INTO products (name, description, price, category, ingredients) VALUES
('Stack Lite Burger', 'Light and delicious burger with fresh ingredients', 220.00, 'burger', 'Chicken, Bun, Lettuce, Tomato, Light Sauce'),
('Cheese Burger', 'Classic burger with melted cheese', 260.00, 'burger', 'Beef, Bun, Cheese, Lettuce, Tomato, Pickles, Sauce'),
('The Big Beef Burger', 'Extra large beef burger with all the fixings', 320.00, 'burger', 'Beef Patty, Bun, Cheese, Lettuce, Tomato, Onion, Pickles, Special Sauce');

-- PASTA (6 more needed)
INSERT INTO products (name, description, price, category, ingredients) VALUES
('Chicken Whitesauce Pasta', 'Creamy white sauce pasta with tender chicken pieces', 320.00, 'pasta', 'Pasta, Chicken, White Sauce, Cream, Garlic, Cheese, Herbs'),
('Spaghetti', 'Classic Italian spaghetti with rich tomato sauce', 280.00, 'pasta', 'Spaghetti, Tomato Sauce, Garlic, Olive Oil, Basil, Parmesan Cheese'),
('Chicken Penne Pasta', 'Penne pasta with chicken in creamy sauce', 310.00, 'pasta', 'Penne Pasta, Chicken, Cream Sauce, Garlic, Cheese, Herbs'),
('Seafood Pasta', 'Delicious pasta with fresh seafood', 380.00, 'pasta', 'Pasta, Shrimp, Fish, Mussels, White Wine, Garlic, Herbs, Olive Oil'),
('Pasta Basta', 'Special house pasta with unique blend of flavors', 290.00, 'pasta', 'Pasta, Mixed Vegetables, Special Sauce, Cheese, Herbs'),
('Naga Pasta', 'Spicy pasta with naga chili for heat lovers', 300.00, 'pasta', 'Pasta, Naga Chili, Chicken, Cream, Garlic, Cheese, Spices');

-- SALAD (1 more needed)
INSERT INTO products (name, description, price, category, ingredients) VALUES
('Greens Salad', 'Fresh mixed greens with seasonal vegetables', 180.00, 'salad', 'Mixed Greens, Lettuce, Cucumber, Tomato, Carrots, Dressing');

-- APPETIZER (8 more needed)
INSERT INTO products (name, description, price, category, ingredients) VALUES
('Wonthos', 'Crispy wontons filled with savory mixture', 180.00, 'appetizer', 'Wonton Wrapper, Chicken/Vegetable Filling, Oil, Spices'),
('Nachos', 'Crispy tortilla chips with cheese and toppings', 200.00, 'appetizer', 'Tortilla Chips, Cheese, Jalapenos, Sour Cream, Salsa'),
('Mexican Nachos', 'Loaded nachos with Mexican flavors', 250.00, 'appetizer', 'Tortilla Chips, Cheese, Ground Beef, Beans, Jalapenos, Sour Cream, Guacamole'),
('Tacos', 'Soft or crispy tacos with your choice of filling', 220.00, 'appetizer', 'Tortilla, Chicken/Beef, Lettuce, Tomato, Cheese, Salsa, Sour Cream'),
('Momo', 'Steamed or fried dumplings with delicious filling', 160.00, 'appetizer', 'Dough, Chicken/Vegetable Filling, Spices, Sauce'),
('Thai Soup', 'Aromatic Thai soup with herbs and spices', 180.00, 'appetizer', 'Chicken/Vegetables, Coconut Milk, Lemongrass, Galangal, Lime, Herbs'),
('Corn Soup', 'Creamy corn soup with vegetables', 150.00, 'appetizer', 'Corn, Vegetables, Cream, Butter, Spices, Herbs'),
('Clear Soup', 'Light and refreshing clear soup', 120.00, 'appetizer', 'Chicken/Vegetable Stock, Vegetables, Herbs, Spices');

-- PIZZA (5 more needed)
INSERT INTO products (name, description, price, category, ingredients) VALUES
('Mexican Pizza', 'Pizza with Mexican flavors and toppings', 480.00, 'pizza', 'Dough, Ground Beef, Beans, Jalapenos, Cheese, Salsa, Sour Cream'),
('Four Season Pizza', 'Pizza with four different seasonal toppings', 500.00, 'pizza', 'Dough, Ham, Mushrooms, Artichokes, Olives, Cheese, Tomato Sauce'),
('Meat Lover Pizza', 'Pizza loaded with various meats', 520.00, 'pizza', 'Dough, Pepperoni, Sausage, Ham, Bacon, Cheese, Tomato Sauce'),
('Spicy Chicken Pizza', 'Pizza with spicy chicken and peppers', 470.00, 'pizza', 'Dough, Spicy Chicken, Jalapenos, Cheese, Spicy Sauce, Vegetables'),
('Italian Fusion Pizza', 'Fusion of Italian flavors with modern twist', 490.00, 'pizza', 'Dough, Italian Sausage, Mozzarella, Basil, Tomato Sauce, Olive Oil');

