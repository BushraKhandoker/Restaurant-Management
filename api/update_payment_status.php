<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

$user_role = getUserRole();

// Only employees and admins can update payment status
if ($user_role != 'employee' && $user_role != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = intval($_POST['order_id'] ?? 0);
    $payment_status = $_POST['payment_status'] ?? 'pending';
    
    if ($order_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
        exit();
    }
    
    // Update order payment status
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
    $stmt->bind_param("si", $payment_status, $order_id);
    $stmt->execute();
    $stmt->close();
    
    // Update transaction payment status
    $stmt = $conn->prepare("UPDATE transactions SET payment_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $payment_status, $order_id);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Payment status updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

