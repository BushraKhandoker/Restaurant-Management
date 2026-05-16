<?php
date_default_timezone_set('Asia/Dhaka');
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserRole() != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$range = $_GET['range'] ?? 'daily'; // daily, weekly, monthly, 6month

$where = "";
if ($range == 'daily') {
    $where = "DATE(o.created_at) = CURDATE()";
} elseif ($range == 'weekly') {
    $where = "o.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif ($range == 'monthly') {
    $where = "o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
} elseif ($range == '6month') {
    $where = "o.created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)";
}

// Calculate Revenue, Cost, and Profit (includes all orders)
$query = "
    SELECT 
        SUM(oi.price * oi.quantity) as total_revenue,
        SUM(p.base_price * oi.quantity) as total_cost,
        SUM((oi.price - p.base_price) * oi.quantity) as total_profit,
        SUM(oi.quantity) as total_items_sold,
        COUNT(DISTINCT o.id) as total_orders
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
";


if ($where) {
    $query .= " WHERE " . $where;
}

$result = $conn->query($query);
$stats = $result->fetch_assoc();

// Get top 5 sold products
$top_products_query = "
    SELECT p.id, p.name, SUM(oi.quantity) as sold_count, SUM(oi.price * oi.quantity) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
";
if ($where) {
    $top_products_query .= " WHERE " . $where;
}
$top_products_query .= " GROUP BY p.id ORDER BY sold_count DESC LIMIT 5";

$top_result = $conn->query($top_products_query);
$top_products = [];
while ($row = $top_result->fetch_assoc()) {
    $top_products[] = $row;
}

// Get least 5 sold products (from products that were sold at least once)
$least_products_query = "
    SELECT p.id, p.name, SUM(oi.quantity) as sold_count, SUM(oi.price * oi.quantity) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
";
if ($where) {
    $least_products_query .= " WHERE " . $where;
}
$least_products_query .= " GROUP BY p.id ORDER BY sold_count ASC LIMIT 5";

$least_result = $conn->query($least_products_query);
$least_products = [];
while ($row = $least_result->fetch_assoc()) {
    $least_products[] = $row;
}

// Get overall sales data for table
$overall_sales_query = "
    SELECT p.id, p.name, SUM(oi.quantity) as sold_count
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
";
if ($where) {
    $overall_sales_query .= " WHERE " . $where;
}
$overall_sales_query .= " GROUP BY p.id ORDER BY sold_count DESC";

$overall_result = $conn->query($overall_sales_query);
$overall_sales = [];
while ($row = $overall_result->fetch_assoc()) {
    $overall_sales[] = $row;
}

echo json_encode([
    'success' => true,
    'range' => $range,
    'stats' => $stats,
    'top_products' => $top_products,
    'least_products' => $least_products,
    'overall_sales' => $overall_sales
]);

$conn->close();
?>