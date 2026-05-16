# The Silver Platter - Project Work Report

## Project Overview
This project involved fixing critical bugs and implementing several key enhancements to a restaurant management system. The focus was on improving the user experience, streamlining admin/employee operations, and enhancing the checkout and reporting systems.

## Key Accomplishments

### 1. Bug Fixes & Stability
- **Reservation System:** Fixed an issue where reservations would show an error to the user despite being successfully saved in the database. Suppressed email warnings to ensure valid JSON responses.
- **Cart & Checkout:** Renamed `cart.html` to `cart.php` to support dynamic session handling. Fixed several JavaScript syntax errors that were breaking the checkout flow.

### 2. New Features
- **Reservation Reminders:** Implemented a one-click manual reminder system for Admins and Employees. Users now see these reminders in their personal dashboard.
- **Dynamic Profile Management:** Created `Yourprofile.php` and `editprofile.php` allowing all roles (User, Admin, Employee) to update their personal information and change passwords securely.
- **Checkout Enhancements:** Added fields for delivery address and phone number during checkout, which are now correctly stored in the `orders` table.
- **Message Separation:** Improved the Admin and Employee dashboards by separating "Problem Reports" and "Inventory Requests" into distinct views for better organization.

### 3. Managerial & Reporting Tools
- **Full Order History:** Implemented an "All Order History" view for Admins and Employees, allowing them to track all transactions, not just pending ones.
- **Revenue & Performance Dashboard:** Created a new report dashboard for Admins that calculates:
  - Total Revenue (Sell Price)
  - Total Cost (Base Price)
  - Net Profit
  - Top Selling Products
- **PDF/Print Support:** Integrated a print-friendly report generation system with options for Daily, Weekly, Monthly, and 6-Month data ranges.

### 4. Database Schema Updates
- Added `base_price` to the `products` table for profit calculation.
- Added `delivery_address` and `phone_number` to the `orders` table.
- Inserted new product categories: **Drinks** and **Set Menu**.

## Technical Details
- **Backend:** PHP (MySQLi)
- **Frontend:** HTML5, Tailwind CSS, JavaScript (Fetch API)
- **Database:** MySQL
- **Session Management:** Secure PHP sessions for multi-role access control.

## How to Run Reports
1. Login as **Admin**.
2. Navigate to **Get Reports** in the sidebar.
3. Select the desired timeframe (Daily, Weekly, Monthly, or 6 Months).
4. Click **Print PDF Report** to save or print the performance metrics.
