<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = intval($_POST['order_id'] ?? 0);
    $payment_type = $_POST['payment_type'] ?? '';
    
    if ($order_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
        exit();
    }
    
    $user_id = getUserId();
    
    // Verify that the order belongs to the user
    $stmt = $conn->prepare("SELECT id, user_id, payment_status FROM orders WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Order not found or unauthorized']);
        exit();
    }
    
    $order = $result->fetch_assoc();
    $stmt->close();
    
    // Update order payment status
    $stmt = $conn->prepare("UPDATE orders SET payment_status = 'completed' WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();
    
    // Update transaction payment status
    $stmt = $conn->prepare("UPDATE transactions SET payment_status = 'completed', payment_method = ? WHERE order_id = ?");
    $payment_method = 'online_' . $payment_type;
    $stmt->bind_param("si", $payment_method, $order_id);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Payment processed successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

