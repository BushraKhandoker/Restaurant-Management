<?php
require_once 'config/db.php';

function checkColumn($conn, $table, $column)
{
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result->num_rows > 0;
}

$status = [
    'orders_delivery_address' => checkColumn($conn, 'orders', 'delivery_address'),
    'orders_phone_number' => checkColumn($conn, 'orders', 'phone_number'),
    'products_base_price' => checkColumn($conn, 'products', 'base_price'),
    'drinks_count' => $conn->query("SELECT COUNT(*) as count FROM products WHERE category = 'drinks'")->fetch_assoc()['count'],
    'set_menu_count' => $conn->query("SELECT COUNT(*) as count FROM products WHERE category = 'set_menu'")->fetch_assoc()['count']
];

echo json_encode($status);
$conn->close();
?>