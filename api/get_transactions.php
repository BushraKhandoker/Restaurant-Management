<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

$user_id = getUserId();
$user_role = getUserRole();

// Admin and employees can see all transactions, users see only their own
if ($user_role == 'admin' || $user_role == 'employee') {
    $stmt = $conn->prepare("SELECT t.*, u.name as user_name, o.id as order_id FROM transactions t 
        JOIN users u ON t.user_id = u.id 
        JOIN orders o ON t.order_id = o.id 
        ORDER BY t.created_at DESC");
    $stmt->execute();
} else {
    $stmt = $conn->prepare("SELECT t.*, o.id as order_id FROM transactions t 
        JOIN orders o ON t.order_id = o.id 
        WHERE t.user_id = ? 
        ORDER BY t.created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}

$result = $stmt->get_result();
$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

echo json_encode(['success' => true, 'transactions' => $transactions]);

$stmt->close();
$conn->close();
?>

