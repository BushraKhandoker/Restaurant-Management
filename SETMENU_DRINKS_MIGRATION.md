# Set Menu and Drinks Migration Summary

## Overview
All hardcoded set menu and drinks items have been migrated to the database. The add to cart and order functionality now works properly for these items.

## Changes Made

### 1. Database Migration
- Created script: `database/insert_setmenu_drinks.php`
- Inserted 5 Set Menu items (Plater 1-5)
- Inserted 21 Drinks items (Juices, Shakes, Coffee, Lassi)

### 2. Menu.php Updates
- Removed 'drinks' and 'set_menu' categories from Menu.php
- Menu.php now only shows: burger, pasta, salad, appetizer, pizza

### 3. Product IDs Assigned

#### Set Menu Items:
- Plater 1: ID 56
- Plater 2: ID 57
- Plater 3: ID 58
- Plater 4: ID 59
- Plater 5: ID 60

#### Drinks Items:
- Lemon Juice: ID 61
- Mint Lemonade: ID 36
- Orange Juice: ID 32
- Mango Juice: ID 31
- Watermelon Juice: ID 34
- Papaya Juice: ID 33
- Vanilla Shake: ID 40
- Chocolate Milk Shake: ID 62
- Oreo Shake: ID 38
- Mango Milk Shake: ID 63
- Strawberry Shake: ID 39
- Kitkat Shake: ID 41
- Regular Coffee: ID 45
- Latte: ID 43
- Black Coffee: ID 44
- Cappuccino: ID 42
- Regular Lassi: ID 49
- Salted Lassi: ID 50
- Mango Lassi: ID 46
- Banana Lassi: ID 47
- Strawberry Lassi: ID 48

### 4. HTML Files Updated
All plater and drinks HTML files have been updated with correct product IDs:
- plater1.html → ID 56
- plater2.html → ID 57
- plater3.html → ID 58
- plater4.html → ID 59
- plater5.html → ID 60
- All drinks HTML files updated with their respective IDs

## How to Use

### Running the Migration Script
If you need to re-run the migration script:
```bash
php database/insert_setmenu_drinks.php
```

The script will:
- Check if products already exist (by name and category)
- Insert new products if they don't exist
- Return existing product IDs if they already exist
- Save product IDs to `database/setmenu_drinks_ids.txt`

### Accessing Set Menu and Drinks
- Set Menu: Accessible via `setmenu.html` (links to individual plater pages)
- Drinks: Accessible via `driinks.html` (links to individual drink pages)
- Both are accessible from `index.php` homepage

### Add to Cart Functionality
- All set menu and drinks items now work with the add to cart functionality
- Users must be logged in to add items to cart
- Items are stored in the database `cart` table
- Order functionality works properly for these items

## Notes
- Set Menu and Drinks are no longer displayed in Menu.php
- They remain accessible from the homepage (index.php) links
- All product data is now stored in the database `products` table
- The add to cart API (`api/add_to_cart.php`) works with all product IDs
