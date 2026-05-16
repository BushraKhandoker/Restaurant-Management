<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.phone as user_phone,
    (SELECT GROUP_CONCAT(CONCAT(p.name, ' (x', oi.quantity, ')') SEPARATOR ', ') 
     FROM order_items oi 
     JOIN products p ON oi.product_id = p.id 
     WHERE oi.order_id = o.id) as items
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.status IN ('pending', 'accepted', 'preparing')
    ORDER BY o.created_at ASC");
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    // Get order items with preferences
    $items_stmt = $conn->prepare("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $items_stmt->bind_param("i", $row['id']);
    $items_stmt->execute();
    $items_result = $items_stmt->get_result();
    $items = [];
    while ($item = $items_result->fetch_assoc()) {
        $items[] = $item;
    }
    $items_stmt->close();
    $row['order_items'] = $items;
    $orders[] = $row;
}

echo json_encode(['success' => true, 'orders' => $orders]);

$stmt->close();
$conn->close();
?>

