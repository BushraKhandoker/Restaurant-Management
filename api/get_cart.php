<?php
// Suppress error display to output
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Start buffering to catch any whitespace or warnings
ob_start();

require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to view cart', 'items' => []]);
    exit();
}

$user_id = getUserId();

// Get cart items with product details
$query = "
    SELECT c.id, c.quantity, c.preferences, c.product_id, p.name, p.price, p.category, p.image_path
    FROM cart c
    LEFT JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
";

$stmt = $conn->prepare($query);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Execution error: ' . $stmt->error]);
    exit();
}

$result = $stmt->get_result();

$items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $product_name = $row['name'] ?? 'Unknown Item (Approx)';
    $product_price = $row['price'] ?? 0.00;
    
    $item_total = $product_price * $row['quantity'];
    $total += $item_total;
    
    $items[] = [
        'cart_id' => $row['id'],
        'product_id' => $row['product_id'],
        'name' => $product_name,
        'price' => floatval($product_price),
        'quantity' => intval($row['quantity']),
        'preferences' => $row['preferences'],
        'category' => $row['category'] ?? 'Uncategorized',
        'item_total' => $item_total,
        'image_path' => $row['image_path'] ?? ''
    ];
}

$stmt->close();
$conn->close();

// Clean output buffer to remove any prior whitespace or warnings
ob_end_clean();

echo json_encode([
    'success' => true,
    'items' => $items,
    'total' => $total,
    'item_count' => count($items)
]);

