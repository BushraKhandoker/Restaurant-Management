# How to Import insert_all_products.sql to Database

## Method 1: Using phpMyAdmin (Easiest)

### Steps:
1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Make sure **MySQL** is running (green light)

2. **Open phpMyAdmin**
   - Open your web browser
   - Go to: `http://localhost/phpmyadmin`

3. **Select Database**
   - In the left sidebar, click on **`resturant`** database

4. **Import SQL File**
   - Click on the **"SQL"** tab at the top
   - Click **"Choose File"** or **"Browse"** button
   - Navigate to: `C:\xampp\htdocs\all_html\database\insert_all_products.sql`
   - Select the file and click **"Open"**
   - Click **"Go"** button at the bottom

   **OR** Copy and Paste:
   - Click on the **"SQL"** tab
   - Open `insert_all_products.sql` in Notepad or any text editor
   - Copy ALL the content (Ctrl+A, then Ctrl+C)
   - Paste it into the SQL text area in phpMyAdmin
   - Click **"Go"**

5. **Verify Success**
   - You should see a success message: "23 rows affected" or similar
   - Click on **`products`** table in the left sidebar
   - Click **"Browse"** tab to see all products
   - You should now see **30 products** total (7 original + 23 new)

---

## Method 2: Using MySQL Command Line

### Steps:
1. **Open Command Prompt**
   - Press `Win + R`
   - Type `cmd` and press Enter

2. **Navigate to MySQL**
   - Type: `cd C:\xampp\mysql\bin`
   - Press Enter

3. **Login to MySQL**
   - Type: `mysql -u root -p`
   - Press Enter
   - (If password is empty, just press Enter again)

4. **Select Database**
   - Type: `USE resturant;`
   - Press Enter

5. **Import SQL File**
   - Type: `source C:/xampp/htdocs/all_html/database/insert_all_products.sql;`
   - Press Enter
   - (Note: Use forward slashes `/` in the path)

6. **Verify**
   - Type: `SELECT COUNT(*) FROM products;`
   - Press Enter
   - Should show 30 products

7. **Exit MySQL**
   - Type: `exit;`
   - Press Enter

---

## Troubleshooting

### Error: "Table 'products' doesn't exist"
- Make sure you've run `schema.sql` first to create the tables
- Go back and import `database/schema.sql` first

### Error: "Duplicate entry" or "Product already exists"
- Some products might already be in the database
- This is okay - the script will skip duplicates
- Check the products table to see what was added

### Error: "Access denied"
- Make sure MySQL is running in XAMPP
- Try using username: `root` with no password (default XAMPP setup)

### Can't find phpMyAdmin
- Make sure Apache is running in XAMPP
- Try: `http://localhost/phpmyadmin`
- If it doesn't work, check XAMPP Control Panel

---

## Quick Verification Query

After importing, run this in phpMyAdmin SQL tab to verify:

```sql
SELECT id, name, category, price FROM products ORDER BY id;
```

You should see all 30 products listed!

