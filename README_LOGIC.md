# Admin Logic & Calculations Explained

This document explains how the data in the Admin Dashboard (`admin.php`) and Reports (`admin_reports.php`) is generated and calculated.

## 1. Admin Dashboard (`admin.php`)

The dashboard displays "Total Transactions" and "Todays Sales". These statistics are fetched from the API endpoint: `api/admin/get_dashboard_stats.php`.

### Logic & Calculations:

*   **Todays Sales (Daily Orders):**
    *   **Logic:** Calculates the total revenue and count of orders placed on the *current date*.
    *   **SQL:** `SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE DATE(created_at) = 'YYYY-MM-DD'`
    *   **Note:** This only includes orders from the current calendar day.

*   **Total Transactions:**
    *   **Logic:** Sums up the amount of all transactions where payment is successfully completed.
    *   **SQL:** `SELECT COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM transactions WHERE payment_status = 'completed'`
    *   **Note:** This represents actual money received/completed, not just order totals (e.g. pending payments are excluded).

*   **Pending Issues:**
    *   **Logic:** Counts messages in the 'messages' table marked as 'pending'.
    *   **SQL:** `SELECT COUNT(*) as count FROM messages WHERE status = 'pending'`

---

## 2. Business Reports (`admin_reports.php`)

The reports page generates detailed revenue, cost, and profit statistics based on a selected time range (Daily, Weekly, Monthly, 6 Months). Data is fetched from `api/admin/get_revenue_stats.php`.

### Time Ranges:
*   **Daily:** `DATE(created_at) = CURDATE()` (Today)
*   **Weekly:** `created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)` (Last 7 days)
*   **Monthly:** `created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)` (Last 30 days)
*   **6 Months:** `created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)`

### Logic & Calculations:

For the selected time range, the system calculates:

1.  **Total Revenue:**
    *   **Formula:** Sum of (Selling Price * Quantity Sold) for all *completed* orders.
    *   **SQL:** `SUM(oi.price * oi.quantity) as total_revenue`
    *   **Source:** `order_items` table.

2.  **Total Cost:**
    *   **Formula:** Sum of (Base Price * Quantity Sold).
    *   **SQL:** `SUM(p.base_price * oi.quantity) as total_cost`
    *   **Note:** This relies on a `base_price` column in the `products` table representing the raw cost of the item.

3.  **Total Profit:**
    *   **Formula:** Revenue - Cost.
    *   **SQL:** `SUM((oi.price - p.base_price) * oi.quantity) as total_profit`

4.  **Top Selling Products:**
    *   **Logic:** Identifies the top 5 products with the highest *quantity sold* in the selected period.
    *   **Sorting:** `ORDER BY sold_count DESC LIMIT 5`
