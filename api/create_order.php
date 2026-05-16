<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = getUserId();
    $delivery_method = $_POST['delivery_method'] ?? 'pickup';
    $delivery_address = $_POST['delivery_address'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'onsite';

    // Get cart items
    $stmt = $conn->prepare("SELECT c.id, c.product_id, c.quantity, c.preferences, p.price, p.name FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Your cart is empty']);
        $stmt->close();
        exit();
    }

    // Calculate total
    $total_amount = 0;
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $item_total = $row['price'] * $row['quantity'];
        $total_amount += $item_total;
        $items[] = $row;
    }
    $stmt->close();

    // Start transaction
    $conn->begin_transaction();

    try {
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, delivery_method, delivery_address, phone_number, status, payment_status) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
        $payment_status = ($payment_method == 'online') ? 'pending' : 'pending';
        $stmt->bind_param("idssss", $user_id, $total_amount, $delivery_method, $delivery_address, $phone_number, $payment_status);
        $stmt->execute();
        $order_id = $conn->insert_id;
        $stmt->close();

        // Create order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, preferences) VALUES (?, ?, ?, ?, ?)");
        foreach ($items as $item) {
            $stmt->bind_param("iiids", $order_id, $item['product_id'], $item['quantity'], $item['price'], $item['preferences']);
            $stmt->execute();
        }
        $stmt->close();

        // Create transaction record
        $stmt = $conn->prepare("INSERT INTO transactions (order_id, user_id, amount, payment_method, payment_status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iidss", $order_id, $user_id, $total_amount, $payment_method, $payment_status);
        $stmt->execute();
        $transaction_id = $conn->insert_id;
        $stmt->close();

        // Create initial status history
        $stmt = $conn->prepare("INSERT INTO order_status_history (order_id, status, notes) VALUES (?, 'pending', 'Order placed')");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();

        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order_id' => $order_id,
            'transaction_id' => $transaction_id
        ]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Error creating order: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>