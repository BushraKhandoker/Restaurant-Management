<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = trim($_POST['item_name'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $user_id = getUserId();
    
    if (empty($item_name) || empty($quantity)) {
        echo json_encode(['success' => false, 'message' => 'Item name and quantity are required']);
        exit();
    }
    
    // Get user info
    $user_stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user = $user_result->fetch_assoc();
    $user_stmt->close();
    
    $subject = "Inventory Request: " . $item_name;
    $full_message = "Item: " . $item_name . "\nQuantity Needed: " . $quantity . "\n\n" . $message;
    
    // Insert message
    $stmt = $conn->prepare("INSERT INTO messages (user_id, name, email, subject, message, type, status) VALUES (?, ?, ?, ?, ?, 'inventory_request', 'pending')");
    $stmt->bind_param("issss", $user_id, $user['name'], $user['email'], $subject, $full_message);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Inventory request submitted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting request']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

