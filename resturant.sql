-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 23, 2026 at 09:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `resturant`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `preferences` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `preferences`, `created_at`) VALUES
(10, 1, 3, 1, '', '2026-01-09 13:26:39'),
(11, 1, 45, 1, '', '2026-01-23 13:22:58');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(20) DEFAULT 'piece',
  `min_stock_level` int(11) DEFAULT 10,
  `supplier` varchar(100) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `category`, `quantity`, `unit`, `min_stock_level`, `supplier`, `last_updated`, `created_at`) VALUES
(1, 'Chicken', 'Meat', 50, 'kg', 10, 'Fresh Meat Supplier', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(2, 'Beef', 'Meat', 30, 'kg', 10, 'Fresh Meat Supplier', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(3, 'Pasta', 'Dry Goods', 100, 'pack', 20, 'Food Distributor', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(4, 'Cheese', 'Dairy', 40, 'kg', 15, 'Dairy Farm', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(5, 'Tomatoes', 'Vegetables', 60, 'kg', 20, 'Local Farm', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(6, 'Lettuce', 'Vegetables', 25, 'kg', 10, 'Local Farm', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(7, 'Cooking Oil', 'Cooking Supplies', 50, 'liter', 10, 'Food Distributor', '2025-12-20 19:27:43', '2025-12-20 19:27:43'),
(8, 'Soya Sauce', 'Sauce', 1, 'piece', 10, 'Pran', '2025-12-20 19:43:13', '2025-12-20 19:43:13'),
(9, 'Rice', 'Dry goods', 20, 'kg', 10, 'Fresh', '2026-01-23 15:30:46', '2026-01-23 15:30:46'),
(10, 'Sunflower Oil', 'Liquid', 20, 'litre', 10, 'Fresh', '2026-01-23 15:31:40', '2026-01-23 15:31:40'),
(11, 'Flour', 'Dry goods', 10, 'kg', 10, 'Fresh', '2026-01-23 15:32:05', '2026-01-23 15:32:05'),
(12, 'Mutton', 'Meat', 25, 'kg', 12, 'Kazi Farms', '2026-01-23 15:32:56', '2026-01-23 15:32:56');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `type` enum('contact','inventory_request','problem_report') DEFAULT 'contact',
  `status` varchar(50) DEFAULT 'pending',
  `admin_response` text DEFAULT NULL,
  `responded_by` int(11) DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `name`, `email`, `subject`, `message`, `type`, `status`, `admin_response`, `responded_by`, `responded_at`, `created_at`) VALUES
(1, 2, 'Employee User', 'employee@restaurant.com', 'Inventory Request: Soya Sauce', 'Item: Soya Sauce\nQuantity Needed: 5\n\nJoldi pathan', 'inventory_request', 'responded', 'Pathaisi check kor', 1, '2025-12-20 19:54:31', '2025-12-20 19:53:51'),
(2, 2, 'Employee User', 'employee@restaurant.com', 'Food Salt Issue', 'Khabare lobon kom hoy', 'problem_report', 'responded', 'No worries, ekhon theke khali lobon e khayen', 1, '2025-12-20 19:56:24', '2025-12-20 19:55:37'),
(3, 3, 'user2', 'user2@gmail.com', 'Khabare lobon beshi', 'Please look into it', 'contact', 'responded', 'Dekha hocche', 1, '2025-12-21 17:17:36', '2025-12-21 17:17:06'),
(4, 2, 'Employee User', 'employee@restaurant.com', 'mmm', 'mmmm', 'problem_report', 'responded', ',,,', 1, '2026-01-23 20:06:46', '2026-01-23 20:05:50');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_method` varchar(50) DEFAULT NULL,
  `delivery_address` text DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `payment_status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `delivery_method`, `delivery_address`, `phone_number`, `status`, `payment_status`, `created_at`) VALUES
(1, 3, 180.00, 'pickup', NULL, NULL, 'completed', 'pending', '2025-12-20 19:59:49'),
(2, 3, 280.00, 'home_delivery', NULL, NULL, 'accepted', 'completed', '2025-12-21 16:29:16'),
(3, 3, 200.00, 'home_delivery', NULL, NULL, 'pending', 'pending', '2025-12-21 16:30:03'),
(4, 3, 200.00, 'pickup', NULL, NULL, 'pending', 'pending', '2025-12-21 16:57:52'),
(5, 3, 200.00, 'home_delivery', NULL, NULL, 'pending', 'completed', '2025-12-21 17:14:01'),
(6, 3, 160.00, 'pickup', NULL, NULL, 'completed', 'completed', '2025-12-21 17:15:19'),
(7, 4, 180.00, 'home_delivery', NULL, NULL, 'pending', 'completed', '2026-01-08 17:34:52'),
(8, 4, 8960.00, 'pickup', 'Prem Bagan', '01234567894', 'pending', 'pending', '2026-01-09 12:59:12'),
(9, 5, 4176.00, 'pickup', 'H-23, Road-12, Sector-12, Uttara, Dhaka', '123', 'completed', 'completed', '2026-01-23 18:29:41'),
(10, 5, 2094.00, 'pickup', 'H-23, Road-12, Sector-12, Uttara, Dhaka', '12343456566', 'completed', 'completed', '2026-01-23 19:52:14'),
(11, 5, 200.00, 'pickup', 'H-23, Road-12, Sector-12, Uttara, Dhaka', '12343456566', 'completed', 'completed', '2026-01-23 20:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `preferences` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `preferences`) VALUES
(1, 1, 18, 1, 180.00, 'Soup ta free diyen'),
(2, 2, 5, 1, 280.00, 'ok'),
(3, 3, 7, 1, 200.00, 'okaa'),
(4, 4, 7, 1, 200.00, 'ok'),
(5, 5, 7, 1, 200.00, 'ghhh'),
(6, 6, 22, 1, 160.00, 'sasfsdaf'),
(7, 7, 17, 1, 180.00, 'No'),
(8, 8, 1, 29, 300.00, ''),
(9, 8, 9, 1, 260.00, 'no'),
(10, 9, 37, 1, 180.00, ''),
(11, 9, 56, 4, 999.00, ''),
(12, 10, 56, 1, 350.00, ''),
(13, 10, 59, 2, 500.00, 'qqq'),
(14, 10, 1, 1, 300.00, ''),
(15, 10, 63, 1, 444.00, ''),
(16, 11, 7, 1, 200.00, '');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_history`
--

CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_history`
--

INSERT INTO `order_status_history` (`id`, `order_id`, `status`, `updated_by`, `notes`, `created_at`) VALUES
(1, 1, 'pending', NULL, 'Order placed', '2025-12-20 19:59:49'),
(2, 1, 'completed', 2, '', '2025-12-20 20:00:44'),
(3, 2, 'pending', NULL, 'Order placed', '2025-12-21 16:29:16'),
(4, 3, 'pending', NULL, 'Order placed', '2025-12-21 16:30:03'),
(5, 4, 'pending', NULL, 'Order placed', '2025-12-21 16:57:52'),
(6, 5, 'pending', NULL, 'Order placed', '2025-12-21 17:14:01'),
(7, 6, 'pending', NULL, 'Order placed', '2025-12-21 17:15:19'),
(8, 6, 'completed', 2, '', '2025-12-21 17:15:47'),
(9, 7, 'pending', NULL, 'Order placed', '2026-01-08 17:34:52'),
(10, 8, 'pending', NULL, 'Order placed', '2026-01-09 12:59:12'),
(11, 2, 'accepted', 1, '', '2026-01-09 13:07:24'),
(12, 9, 'pending', NULL, 'Order placed', '2026-01-23 18:29:41'),
(13, 9, 'completed', 2, '', '2026-01-23 18:32:08'),
(14, 10, 'pending', NULL, 'Order placed', '2026-01-23 19:52:14'),
(15, 11, 'pending', NULL, 'Order placed', '2026-01-23 20:00:24'),
(16, 10, 'completed', 2, '', '2026-01-23 20:05:34'),
(17, 11, 'completed', 2, '', '2026-01-23 20:08:42');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `base_price` decimal(10,2) DEFAULT 0.00,
  `category` varchar(50) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `base_price`, `category`, `image_path`, `ingredients`, `created_at`) VALUES
(1, 'Alfredo Pasta', 'Super smooth, creamy and made with carefully selected ingredients', 300.00, 195.00, 'pasta', NULL, 'Butter, long Pasta, Rocksalt, Paper, Heavy Cream, Garlic, Cheese', '2025-12-20 19:27:43'),
(2, 'Salted Fries', 'Crispy, golden potato strips seasoned simply with rocksalt and hint of paper', 150.00, 97.50, 'appetizer', NULL, 'Oil, Potato, Rocksalt, Paper, Mayonnaise', '2025-12-20 19:27:43'),
(3, 'Oven Baked Pasta', 'Delicious pasta baked to perfection', 350.00, 227.50, 'pasta', NULL, 'Pasta, Cheese, Tomato Sauce, Herbs', '2025-12-20 19:27:43'),
(4, 'Inceptor Chicken Burger', 'Juicy chicken burger with special sauce', 250.00, 162.50, 'burger', NULL, 'Chicken, Bun, Lettuce, Tomato, Sauce', '2025-12-20 19:27:43'),
(5, 'Inceptor Beef Burger', 'Classic beef burger', 280.00, 182.00, 'burger', NULL, 'Beef, Bun, Lettuce, Tomato, Cheese', '2025-12-20 19:27:43'),
(6, 'BBQ Chicken Pizza', 'Pizza with BBQ chicken and vegetables', 450.00, 292.50, 'pizza', NULL, 'Dough, Chicken, BBQ Sauce, Cheese, Vegetables', '2025-12-20 19:27:43'),
(7, 'Cashewnut Salad', 'Fresh salad with cashews', 200.00, 130.00, 'salad', NULL, 'Lettuce, Cashews, Vegetables, Dressing', '2025-12-20 19:27:43'),
(8, 'Stack Lite Burger', 'Light and delicious burger with fresh ingredients', 220.00, 143.00, 'burger', NULL, 'Chicken, Bun, Lettuce, Tomato, Light Sauce', '2025-12-20 19:27:43'),
(9, 'Cheese Burger', 'Classic burger with melted cheese', 260.00, 169.00, 'burger', NULL, 'Beef, Bun, Cheese, Lettuce, Tomato, Pickles, Sauce', '2025-12-20 19:27:43'),
(10, 'The Big Beef Burger', 'Extra large beef burger with all the fixings', 320.00, 208.00, 'burger', NULL, 'Beef Patty, Bun, Cheese, Lettuce, Tomato, Onion, Pickles, Special Sauce', '2025-12-20 19:27:43'),
(11, 'Chicken Whitesauce Pasta', 'Creamy white sauce pasta with tender chicken pieces', 320.00, 208.00, 'pasta', NULL, 'Pasta, Chicken, White Sauce, Cream, Garlic, Cheese, Herbs', '2025-12-20 19:27:43'),
(12, 'Spaghetti', 'Classic Italian spaghetti with rich tomato sauce', 280.00, 182.00, 'pasta', NULL, 'Spaghetti, Tomato Sauce, Garlic, Olive Oil, Basil, Parmesan Cheese', '2025-12-20 19:27:43'),
(13, 'Chicken Penne Pasta', 'Penne pasta with chicken in creamy sauce', 310.00, 201.50, 'pasta', NULL, 'Penne Pasta, Chicken, Cream Sauce, Garlic, Cheese, Herbs', '2025-12-20 19:27:43'),
(14, 'Seafood Pasta', 'Delicious pasta with fresh seafood', 380.00, 247.00, 'pasta', NULL, 'Pasta, Shrimp, Fish, Mussels, White Wine, Garlic, Herbs, Olive Oil', '2025-12-20 19:27:43'),
(15, 'Pasta Basta', 'Special house pasta with unique blend of flavors', 290.00, 188.50, 'pasta', NULL, 'Pasta, Mixed Vegetables, Special Sauce, Cheese, Herbs', '2025-12-20 19:27:43'),
(16, 'Naga Pasta', 'Spicy pasta with naga chili for heat lovers', 300.00, 195.00, 'pasta', NULL, 'Pasta, Naga Chili, Chicken, Cream, Garlic, Cheese, Spices', '2025-12-20 19:27:43'),
(17, 'Greens Salad', 'Fresh mixed greens with seasonal vegetables', 180.00, 117.00, 'salad', NULL, 'Mixed Greens, Lettuce, Cucumber, Tomato, Carrots, Dressing', '2025-12-20 19:27:43'),
(18, 'Wonthos', 'Crispy wontons filled with savory mixture', 180.00, 117.00, 'appetizer', NULL, 'Wonton Wrapper, Chicken/Vegetable Filling, Oil, Spices', '2025-12-20 19:27:43'),
(19, 'Nachos', 'Crispy tortilla chips with cheese and toppings', 200.00, 130.00, 'appetizer', NULL, 'Tortilla Chips, Cheese, Jalapenos, Sour Cream, Salsa', '2025-12-20 19:27:43'),
(20, 'Mexican Nachos', 'Loaded nachos with Mexican flavors', 250.00, 162.50, 'appetizer', NULL, 'Tortilla Chips, Cheese, Ground Beef, Beans, Jalapenos, Sour Cream, Guacamole', '2025-12-20 19:27:43'),
(21, 'Tacos', 'Soft or crispy tacos with your choice of filling', 220.00, 143.00, 'appetizer', NULL, 'Tortilla, Chicken/Beef, Lettuce, Tomato, Cheese, Salsa, Sour Cream', '2025-12-20 19:27:43'),
(22, 'Momo', 'Steamed or fried dumplings with delicious filling', 160.00, 104.00, 'appetizer', NULL, 'Dough, Chicken/Vegetable Filling, Spices, Sauce', '2025-12-20 19:27:43'),
(23, 'Thai Soup', 'Aromatic Thai soup with herbs and spices', 180.00, 117.00, 'appetizer', NULL, 'Chicken/Vegetables, Coconut Milk, Lemongrass, Galangal, Lime, Herbs', '2025-12-20 19:27:43'),
(24, 'Corn Soup', 'Creamy corn soup with vegetables', 150.00, 97.50, 'appetizer', NULL, 'Corn, Vegetables, Cream, Butter, Spices, Herbs', '2025-12-20 19:27:43'),
(25, 'Clear Soup', 'Light and refreshing clear soup', 120.00, 78.00, 'appetizer', NULL, 'Chicken/Vegetable Stock, Vegetables, Herbs, Spices', '2025-12-20 19:27:43'),
(26, 'Mexican Pizza', 'Pizza with Mexican flavors and toppings', 480.00, 312.00, 'pizza', NULL, 'Dough, Ground Beef, Beans, Jalapenos, Cheese, Salsa, Sour Cream', '2025-12-20 19:27:43'),
(27, 'Four Season Pizza', 'Pizza with four different seasonal toppings', 500.00, 325.00, 'pizza', NULL, 'Dough, Ham, Mushrooms, Artichokes, Olives, Cheese, Tomato Sauce', '2025-12-20 19:27:43'),
(28, 'Meat Lover Pizza', 'Pizza loaded with various meats', 520.00, 338.00, 'pizza', NULL, 'Dough, Pepperoni, Sausage, Ham, Bacon, Cheese, Tomato Sauce', '2025-12-20 19:27:43'),
(29, 'Spicy Chicken Pizza', 'Pizza with spicy chicken and peppers', 470.00, 305.50, 'pizza', NULL, 'Dough, Spicy Chicken, Jalapenos, Cheese, Spicy Sauce, Vegetables', '2025-12-20 19:27:43'),
(30, 'Italian Fusion Pizza', 'Fusion of Italian flavors with modern twist', 490.00, 318.50, 'pizza', NULL, 'Dough, Italian Sausage, Mozzarella, Basil, Tomato Sauce, Olive Oil', '2025-12-20 19:27:43'),
(32, 'Orange Juice', 'Freshly squeezed orange juice', 120.00, 70.00, 'drinks', 'assets/products/orengejuice.jpg', NULL, '2026-01-09 12:58:28'),
(33, 'Papaya Juice', 'Freshly squeezed papaya juice', 110.00, 60.00, 'drinks', 'assets/products/papayajuice.jpg', NULL, '2026-01-09 12:58:28'),
(34, 'Watermelon Juice', 'Refreshing watermelon juice', 100.00, 50.00, 'drinks', 'assets/products/watermelon.jpg', NULL, '2026-01-09 12:58:28'),
(35, 'Lemonade', 'Classic refreshing lemonade', 80.00, 30.00, 'drinks', 'assets/products/lemon.jpg', NULL, '2026-01-09 12:58:28'),
(36, 'Mint Lemonade', 'Refreshing mint flavored lemonade', 90.00, 35.00, 'drinks', 'assets/products/mintlamonade.jpg', NULL, '2026-01-09 12:58:28'),
(37, 'Chocolate Shake', 'Rich and creamy chocolate milkshake', 180.00, 100.00, 'drinks', 'assets/products/chocholateshake.jpg', NULL, '2026-01-09 12:58:28'),
(38, 'Oreo Shake', 'Delicious Oreo cookie milkshake', 200.00, 110.00, 'drinks', 'assets/products/oreoshake.jpg', NULL, '2026-01-09 12:58:28'),
(39, 'Strawberry Shake', 'Creamy strawberry milkshake', 180.00, 100.00, 'drinks', 'assets/products/strewberryshake.jpg', NULL, '2026-01-09 12:58:28'),
(40, 'Vanilla Shake', 'Classic vanilla milkshake', 160.00, 90.00, 'drinks', 'assets/products/valinashake.jpg', NULL, '2026-01-09 12:58:28'),
(41, 'KitKat Shake', 'Shake made with KitKat chocolate', 210.00, 120.00, 'drinks', 'assets/products/kitkatshake.jpg', NULL, '2026-01-09 12:58:28'),
(42, 'Cappuccino', 'Rich espresso with steamed milk foam', 150.00, 60.00, 'drinks', 'assets/products/cappacinno.jpg', NULL, '2026-01-09 12:58:28'),
(43, 'Latte', 'Smooth espresso with plenty of steamed milk', 140.00, 55.00, 'drinks', 'assets/products/latte.jpg', NULL, '2026-01-09 12:58:28'),
(44, 'Black Coffee', 'Classic bold black coffee', 100.00, 30.00, 'drinks', 'assets/products/blackcoffe.jpg', NULL, '2026-01-09 12:58:28'),
(45, 'Regular Coffee', 'Standard coffee with milk and sugar', 110.00, 40.00, 'drinks', 'assets/products/regularcoffe.jpg', NULL, '2026-01-09 12:58:28'),
(46, 'Mango Lassi', 'Traditional Indian yogurt-based drink with mango', 160.00, 80.00, 'drinks', 'assets/products/mangolassi.jpg', NULL, '2026-01-09 12:58:28'),
(47, 'Banana Lassi', 'Yogurt-based drink with banana', 140.00, 70.00, 'drinks', 'assets/products/bananalassi.jpg', NULL, '2026-01-09 12:58:28'),
(48, 'Strawberry Lassi', 'Yogurt-based drink with strawberry', 160.00, 80.00, 'drinks', 'assets/products/strebarrylassi.jpg', NULL, '2026-01-09 12:58:28'),
(49, 'Regular Lassi', 'Traditional yogurt-based drink', 120.00, 60.00, 'drinks', 'assets/products/regularlassi.jpg', NULL, '2026-01-09 12:58:28'),
(50, 'Salted Lassi', 'Savory yogurt-based drink', 110.00, 55.00, 'drinks', 'assets/products/sattedlassi.jpg', NULL, '2026-01-09 12:58:28'),
(51, 'Set Menu 1', 'Chicken Fry, Egg Fried Rice, Mixed Vegetables, Drink', 350.00, 210.00, 'set_menu', 'assets/products/plater1.jpg', NULL, '2026-01-09 12:58:28'),
(52, 'Set Menu 2', 'Beef Curry, Pulao, Salad, Drink', 450.00, 280.00, 'set_menu', 'assets/products/plater2.jpg', NULL, '2026-01-09 12:58:28'),
(53, 'Set Menu 3', 'Grilled Chicken, Garlic Rice, Sautéed Vegetables, Drink', 400.00, 240.00, 'set_menu', 'assets/products/plater3.jpg', NULL, '2026-01-09 12:58:28'),
(54, 'Set Menu 4', 'Pasta Alfredo, Garlic Bread, Salad, Drink', 380.00, 230.00, 'set_menu', 'assets/products/plater4.jpg', NULL, '2026-01-09 12:58:28'),
(55, 'Set Menu 5', 'Spicy Prawns, Streamed Rice, Stir-fried Vegetables, Drink', 550.00, 350.00, 'set_menu', 'assets/products/plater5.jpg', NULL, '2026-01-09 12:58:28'),
(56, 'Setmenu-1', 'Mild spicy rice with red-chili chicken, chicken shish kabab, sausage vegetable curry and salad.', 350.00, 0.00, 'set menu', 'uploads/products/product_1769178792_697386a8e5ef5.jpg', 'Guava', '2026-01-23 14:00:20'),
(57, 'Setmenu-2', 'Mild spicy rice with crispy chicken, chilli chicken curry, sausage vegetable curry and salad.', 300.00, 0.00, 'set menu', NULL, NULL, '2026-01-23 19:07:03'),
(58, 'Setmenu-3', 'Mild spicy rice with creamy chicken steak, chilli chicken curry, sausage vegetable curry, extra sauce and salad.', 450.00, 0.00, 'set menu', 'uploads/products/product_1769178332_697384dcace0b.jpg', 'Chocobeans!', '2026-01-23 14:25:32'),
(59, 'Setmenu-4', 'Mild spicy rice with garlic pepper chicken, BBQ chicken, sausage vegetable curry, spring roll and salad.', 500.00, 0.00, 'set menu', 'uploads/products/product_1769183481_697398f9b5c9b.webp', 'Coffee', '2026-01-23 15:51:21'),
(60, 'Setmenu-5', 'Mild spicy rice with cheese BBQ chicken, sausage vegetable curry, potato wedges, mushroom stir fry and salad.', 550.00, 0.00, 'set menu', '', '11', '2026-01-23 17:58:13'),
(61, 'Guava Milkshake 2', 'aaa', 1212.00, 0.00, 'milk shakes', 'assets/products/product_1769191946_6973ba0a4ebca.jpg', 'qq', '2026-01-23 18:12:26'),
(63, 'Papaya Milkshake', 'It has papaya!!', 444.00, 0.00, 'milk shakes', 'assets/products/product_1769196487_6973cbc7349ef.jpg', 'papaya', '2026-01-23 19:28:07');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `persons` int(11) NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `special_requests` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `reminder_sent` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `name`, `email`, `phone`, `persons`, `reservation_date`, `reservation_time`, `special_requests`, `status`, `reminder_sent`, `created_at`) VALUES
(1, 3, 'user2', 'user2@gmail.com', '01745305137', 2, '2025-12-25', '19:02:00', 'Privacy chai', 'confirmed', 0, '2025-12-20 20:02:58'),
(2, 3, 'user2', 'user2@gmail.com', '01745305137', 4, '2025-12-24', '15:04:00', 'asdasdasd', 'confirmed', 1, '2025-12-21 17:00:50'),
(3, 4, 'user420', 'user420@gmail.com', '01234567891', 14, '2026-04-08', '14:03:00', 'joss', 'pending', 1, '2026-01-08 17:17:03'),
(4, 4, 'user420', 'test1@gmail.com', '2125551234', 485, '2027-04-08', '02:00:00', 'no', 'pending', 1, '2026-01-09 12:46:17'),
(5, 5, 'Nasir Uddin', 'xaivierniloy@gmail.com', '01600123866', 3, '2026-01-30', '19:01:00', 'nnnn', 'confirmed', 1, '2026-01-23 20:01:57');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'pending',
  `transaction_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `order_id`, `user_id`, `amount`, `payment_method`, `payment_status`, `transaction_id`, `created_at`) VALUES
(1, 1, 3, 180.00, 'onsite', 'pending', NULL, '2025-12-20 19:59:49'),
(2, 2, 3, 280.00, 'onsite', 'completed', NULL, '2025-12-21 16:29:16'),
(3, 3, 3, 200.00, 'online', 'pending', NULL, '2025-12-21 16:30:03'),
(4, 4, 3, 200.00, 'onsite', 'pending', NULL, '2025-12-21 16:57:52'),
(5, 5, 3, 200.00, 'online_bkash', 'completed', NULL, '2025-12-21 17:14:01'),
(6, 6, 3, 160.00, 'onsite', 'completed', NULL, '2025-12-21 17:15:19'),
(7, 7, 4, 180.00, 'online_bkash', 'completed', NULL, '2026-01-08 17:34:52'),
(8, 8, 4, 8960.00, 'onsite', 'pending', NULL, '2026-01-09 12:59:12'),
(9, 9, 5, 4176.00, 'online_bkash', 'completed', NULL, '2026-01-23 18:29:41'),
(10, 10, 5, 2094.00, 'onsite', 'completed', NULL, '2026-01-23 19:52:14'),
(11, 11, 5, 200.00, 'online_nagad', 'completed', NULL, '2026-01-23 20:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('user','admin','employee') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'System Administrator', 'admin@restaurant.com', '$2y$10$ZDhZK62Cv51cflCltRok4O6M/RPJCx8EhDGXgsgaKsR0AiU2EcMbm', '1234567890', 'Uttara, Dhaka', 'admin', '2025-12-20 19:28:25'),
(2, 'Employee User', 'employee@restaurant.com', '$2y$10$P4tMqGN5i9XzcT4VnhukzeVC4ElzokqdZvtoNYVxvOVu7vWC5istS', '1234567891', NULL, 'employee', '2025-12-20 19:28:25'),
(3, 'user2', 'user2@gmail.com', '$2y$10$gndp/MTQ3kHCgd/Nti1I..O3YSJW29Aw0jvOVukck9LAbUekjiIBW', '01745305137', NULL, 'user', '2025-12-20 19:32:21'),
(4, 'user420', 'user420@gmail.com', '$2y$10$DfNbSlbZlyuB1Y4yPAar/.WTavo2URtq2liZF9XKKOgVSN1v1VXsy', '01234567891', '', 'user', '2026-01-08 17:15:51'),
(5, 'Nasir Uddin', 'xaivierniloy@gmail.com', '$2y$10$76WaFebFPjSQufS/6l/2..XvYDis0qubOCTxl1HWrLIHtdw/0e.0C', '01899234656', NULL, 'user', '2026-01-23 14:05:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `responded_by` (`responded_by`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_status_history`
--
ALTER TABLE `order_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`responded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_status_history`
--
ALTER TABLE `order_status_history`
  ADD CONSTRAINT `order_status_history_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_status_history_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
