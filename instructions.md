# Restaurant Management System - Complete Setup Instructions

## Table of Contents
1. [Overview](#overview)
2. [Prerequisites](#prerequisites)
3. [Database Setup](#database-setup)
4. [Project Structure](#project-structure)
5. [How Everything Works](#how-everything-works)
6. [Step-by-Step Setup Guide](#step-by-step-setup-guide)
7. [Testing the System](#testing-the-system)
8. [Troubleshooting](#troubleshooting)

---

## Overview

This is a **Restaurant Management System** built with:
- **Frontend**: HTML, CSS (Tailwind), JavaScript
- **Backend**: PHP (Pure PHP, no frameworks)
- **Database**: MySQL

### Key Features Implemented:
1. ✅ User Authentication (Sign Up, Login, Logout)
2. ✅ Session Management (Tracks logged-in users)
3. ✅ Dynamic Navbar (Shows username when logged in)
4. ✅ Shopping Cart System (Add items, View cart, Remove items)
5. ✅ User-specific Cart (Each user sees only their own cart items)

---

## Prerequisites

Before starting, make sure you have:

1. **XAMPP** (or WAMP/MAMP) installed
   - This includes Apache web server, MySQL database, and PHP
   - Download from: https://www.apachefriends.org/
   
2. **A code editor** (VS Code, Notepad++, etc.)

3. **Basic understanding** of:
   - How to start/stop XAMPP services
   - How to access phpMyAdmin (usually at http://localhost/phpmyadmin)

---

## Database Setup

### Step 1: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Start **Apache** (click "Start" button)
3. Start **MySQL** (click "Start" button)
   - Both should show green "Running" status

### Step 2: Create the Database

1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on **"New"** in the left sidebar (or "Databases" tab)
4. Database name: `resturant`
5. Collation: `utf8_general_ci` (or leave default)
6. Click **"Create"**

### Step 3: Import Database Schema

**Option A: Using phpMyAdmin (Recommended for beginners)**

1. In phpMyAdmin, select the `resturant` database (click on it in left sidebar)
2. Click on **"Import"** tab at the top
3. Click **"Choose File"** button
4. Navigate to your project folder: `database/schema.sql`
5. Click **"Go"** button at the bottom
6. You should see "Import has been successfully finished"

**Option B: Using SQL Tab**

1. In phpMyAdmin, select the `resturant` database
2. Click on **"SQL"** tab
3. Open the file `database/schema.sql` in a text editor
4. Copy all the content
5. Paste it into the SQL text area
6. Click **"Go"**

### Step 4: Verify Database Setup

After importing, you should see these tables in the `resturant` database:
- ✅ `users` - Stores user accounts
- ✅ `products` - Stores menu items
- ✅ `cart` - Stores cart items
- ✅ `orders` - Stores orders (for future use)
- ✅ `order_items` - Stores order details (for future use)
- ✅ `reservations` - Stores table reservations (for future use)

You should also see **7 sample products** already inserted (Alfredo Pasta, Fries, etc.)

---

## Project Structure

Here's how your project is organized:

```
all_html/
├── index.html              # Homepage (with dynamic navbar)
├── login.html              # Login selection page
├── loginpage.html          # Login form (updated with PHP)
├── singuppage.html         # Sign up form (updated with PHP)
├── menu.html               # Menu page
├── cart.html               # Shopping cart (dynamic)
├── Alfredo.html            # Food item page (with Add to Cart)
├── fries.html              # Food item page (with Add to Cart)
├── ovenbaked.html          # Food item page (with Add to Cart)
├── style.css               # Custom styles
│
├── config/
│   ├── db.php              # Database connection
│   └── session.php         # Session management functions
│
├── auth/
│   ├── login.php           # Handles login form submission
│   ├── signup.php          # Handles signup form submission
│   └── logout.php          # Handles logout
│
├── api/
│   ├── add_to_cart.php     # Adds item to cart
│   ├── get_cart.php        # Gets user's cart items
│   └── remove_from_cart.php # Removes item from cart
│
└── database/
    └── schema.sql          # Database structure and sample data
```

---

## How Everything Works

### 1. Authentication Flow

#### **Sign Up Process:**
1. User visits `singuppage.html`
2. Fills form: Name, Email, Password (min 8 chars), Phone
3. Form submits to `auth/signup.php`
4. PHP validates data and checks if email exists
5. Password is hashed (encrypted) using `password_hash()`
6. New user is inserted into `users` table
7. Session is created automatically (user is logged in)
8. User is redirected to homepage

#### **Login Process:**
1. User visits `loginpage.html`
2. Enters Email and Password
3. Form submits to `auth/login.php`
4. PHP finds user by email in database
5. Password is verified using `password_verify()`
6. If correct, session variables are set:
   - `$_SESSION['user_id']` - User's ID
   - `$_SESSION['user_name']` - User's name
   - `$_SESSION['user_email']` - User's email
   - `$_SESSION['user_role']` - User's role (user/admin/employee)
7. User is redirected to homepage or employee dashboard

#### **Logout Process:**
1. User clicks "Logout" button
2. Goes to `auth/logout.php`
3. All session data is destroyed
4. User is redirected to homepage

### 2. Session Management

**What is a Session?**
- A session is like a temporary "memory" that remembers who is logged in
- It lasts until the user closes the browser or logs out
- Stored on the server, not in the browser

**How it works:**
- `config/session.php` contains helper functions:
  - `isLoggedIn()` - Checks if user is logged in
  - `getUserId()` - Gets current user's ID
  - `getUserName()` - Gets current user's name
  - `getUserRole()` - Gets current user's role

**Every page that needs to check login status includes:**
```php
<?php require_once 'config/session.php'; ?>
```

### 3. Dynamic Navbar

**How the navbar changes:**

**When NOT logged in:**
- Shows "Login" button
- Shows "View cart" button

**When logged in:**
- Shows "Welcome, [Username]!" message
- Shows "View Cart" button
- Shows "Logout" button

**Implementation:**
- `index.html` includes PHP code at the top
- Uses `if (isLoggedIn())` to check login status
- Displays different HTML based on login state

### 4. Shopping Cart System

#### **Add to Cart Process:**
1. User browses menu and clicks on a food item (e.g., `Alfredo.html`)
2. User can add customization preferences (optional)
3. User clicks "Add to cart" button
4. JavaScript function `addToCart(productId)` is called
5. JavaScript sends AJAX request to `api/add_to_cart.php`
6. PHP checks if user is logged in (if not, redirects to login)
7. PHP inserts/updates item in `cart` table:
   - Links item to user's ID
   - Stores product ID, quantity, preferences
8. Success message is shown to user

#### **View Cart Process:**
1. User clicks "View Cart" in navbar
2. Goes to `cart.html`
3. Page checks if user is logged in
4. If logged in, JavaScript calls `api/get_cart.php`
5. PHP queries database:
   - Gets all cart items for current user
   - Joins with `products` table to get product details
   - Calculates totals
6. Returns JSON data with all cart items
7. JavaScript displays items in a table
8. Shows: Item name, price, quantity, preferences, total

#### **Remove from Cart:**
1. User clicks "Remove" button next to an item
2. JavaScript calls `api/remove_from_cart.php` with cart item ID
3. PHP deletes the item from `cart` table
4. Cart is reloaded automatically

### 5. Database Relationships

**Users Table:**
- Stores all user accounts
- Primary key: `id`

**Products Table:**
- Stores all menu items
- Primary key: `id`

**Cart Table:**
- Links users to products
- Foreign keys:
  - `user_id` → references `users.id`
  - `product_id` → references `products.id`
- Unique constraint: One user can only have one entry per product (quantity can increase)

---

## Step-by-Step Setup Guide

### Step 1: Place Project Files

1. Copy your entire `all_html` folder to:
   - **Windows**: `C:\xampp\htdocs\all_html`
   - **Mac**: `/Applications/XAMPP/htdocs/all_html`
   - **Linux**: `/opt/lampp/htdocs/all_html`

   OR keep it anywhere and configure Apache to point to it.

### Step 2: Configure Database Connection

1. Open `config/db.php` in a text editor
2. Check these settings match your XAMPP setup:
   ```php
   $host = "localhost";        // Usually "localhost"
   $username = "root";          // Usually "root"
   $password = "";              // Usually empty for XAMPP
   $database = "resturant";    // Your database name
   ```
3. Save the file

### Step 3: Set Up Database (as explained in Database Setup section above)

### Step 4: Access Your Website

1. Make sure Apache and MySQL are running in XAMPP
2. Open web browser
3. Go to: `http://localhost/all_html/index.html`
4. You should see the homepage!

### Step 5: Test Sign Up

1. Click "Login" button
2. Click "SIGN UP" tab (or go to `singuppage.html`)
3. Fill the form:
   - Name: Your name
   - Email: your.email@example.com
   - Password: at least 8 characters
   - Phone: your phone number
4. Check the "I agree" checkbox
5. Click "Sign up"
6. You should be automatically logged in and redirected to homepage
7. Check the navbar - it should show "Welcome, [Your Name]!"

### Step 6: Test Logout

1. Click "Logout" button
2. You should be redirected to homepage
3. Navbar should now show "Login" button again

### Step 7: Test Login

1. Click "Login" button
2. Enter the email and password you used for signup
3. Click "Login"
4. You should be logged in again

### Step 8: Test Add to Cart

1. Make sure you're logged in
2. Go to Menu page (`menu.html`)
3. Click on "Alfredo" (or any food item)
4. Optionally add preferences (e.g., "Extra cheese")
5. Click "Add to cart"
6. You should see a success message

### Step 9: Test View Cart

1. Click "View Cart" in navbar
2. You should see:
   - Your name at the top
   - A table with the item you added
   - Item details: name, price, quantity, preferences, total
   - Grand total at the bottom

### Step 10: Test Remove from Cart

1. In the cart page, click "Remove" button next to an item
2. Confirm the deletion
3. Item should disappear from cart

---

## Testing the System

### Test Checklist:

- [ ] Database created and schema imported
- [ ] Can access homepage at `http://localhost/all_html/index.html`
- [ ] Can sign up a new account
- [ ] Navbar shows username after login
- [ ] Can logout successfully
- [ ] Can login with existing account
- [ ] Can add items to cart (when logged in)
- [ ] Cart shows correct items with user name
- [ ] Can remove items from cart
- [ ] Cannot add to cart when not logged in (should redirect to login)

### Test Accounts:

After setup, you can create test accounts:
- Regular user account
- Try adding multiple items to cart
- Try logging out and logging back in (cart should persist)

---

## Troubleshooting

### Problem: "Database connection failed"

**Solution:**
1. Check if MySQL is running in XAMPP
2. Check `config/db.php` settings
3. Make sure database `resturant` exists
4. Try accessing phpMyAdmin: `http://localhost/phpmyadmin`

### Problem: "Page shows blank/white screen"

**Solution:**
1. Check PHP error logs (usually in `C:\xampp\php\logs\php_error_log`)
2. Make sure file paths are correct (especially `require_once` paths)
3. Check if Apache is running
4. Try accessing a simple PHP file first: `http://localhost/all_html/config/db.php` (should show blank or connection message)

### Problem: "Cannot add to cart - redirects to login"

**Solution:**
- This is correct behavior! You must be logged in to add items to cart
- Make sure you're logged in before trying to add items

### Problem: "Cart is empty even after adding items"

**Solution:**
1. Check browser console for JavaScript errors (F12 → Console tab)
2. Make sure you're logged in
3. Check if `api/get_cart.php` is accessible: `http://localhost/all_html/api/get_cart.php`
4. Check database - look in `cart` table to see if items are being inserted

### Problem: "Sign up/Login form doesn't work"

**Solution:**
1. Check if form action points to correct PHP file
2. Check browser console for errors
3. Make sure PHP files are in correct folders (`auth/login.php`, `auth/signup.php`)
4. Check Apache error logs

### Problem: "Session not working - keeps asking to login"

**Solution:**
1. Make sure `session_start()` is called (it's in `config/session.php`)
2. Check if cookies are enabled in browser
3. Try clearing browser cache and cookies
4. Make sure all pages include `require_once 'config/session.php'`

### Problem: "Product IDs don't match"

**Solution:**
- Product IDs in JavaScript (Alfredo.html, fries.html, etc.) must match product IDs in database
- Check `products` table in database to see actual IDs
- Update JavaScript `addToCart()` calls with correct IDs:
  - Alfredo Pasta: Usually ID 1
  - Salted Fries: Usually ID 2
  - Oven Baked Pasta: Usually ID 3

---

## File Paths Reference

When accessing files, use these paths:

**From HTML files in root:**
- PHP config: `config/session.php`
- Auth files: `auth/login.php`, `auth/signup.php`, `auth/logout.php`
- API files: `api/add_to_cart.php`, `api/get_cart.php`

**From PHP files in subfolders:**
- Config: `../config/db.php` (one level up)
- Other files: Use relative paths or absolute paths

---

## Security Notes

**What's implemented:**
- ✅ Passwords are hashed (encrypted) - never stored in plain text
- ✅ SQL injection protection using prepared statements
- ✅ XSS protection using `htmlspecialchars()`
- ✅ Session-based authentication
- ✅ User-specific cart (users can only see their own items)

**What you should know:**
- This is a basic implementation suitable for learning
- For production use, consider additional security measures
- Always validate and sanitize user input
- Use HTTPS in production

---

## Next Steps (Future Enhancements)

The following features are set up in database but not yet implemented:
- Order processing (checkout functionality)
- Order history
- Reservation system backend
- Admin panel
- Employee dashboard functionality
- Payment integration

---

## Quick Reference: How to Use

### For End Users:

1. **Sign Up:**
   - Go to homepage → Click "Login" → Click "SIGN UP"
   - Fill form and submit

2. **Login:**
   - Go to homepage → Click "Login"
   - Enter email and password

3. **Browse Menu:**
   - Click "Menu" in navigation
   - Click on any food item

4. **Add to Cart:**
   - On food item page, add preferences (optional)
   - Click "Add to cart"
   - See success message

5. **View Cart:**
   - Click "View Cart" in navbar
   - See all items with your name
   - Remove items if needed

6. **Logout:**
   - Click "Logout" in navbar

---

## Support

If you encounter issues:
1. Check the Troubleshooting section above
2. Check XAMPP error logs
3. Check browser console (F12) for JavaScript errors
4. Verify database connection and table structure
5. Make sure all file paths are correct

---

## Summary

You now have a fully functional restaurant management system with:
- ✅ User authentication
- ✅ Session management
- ✅ Dynamic navigation
- ✅ Shopping cart system
- ✅ User-specific cart items

The system is ready to use! Just follow the setup steps above, and you'll have a working restaurant website with cart functionality.

**Remember:** Always start Apache and MySQL in XAMPP before using the website!

