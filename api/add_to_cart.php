<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    // Store cart data in session for after login
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $_SESSION['pending_cart'] = [
            'product_id' => intval($_POST['product_id'] ?? 0),
            'quantity' => intval($_POST['quantity'] ?? 1),
            'preferences' => trim($_POST['preferences'] ?? '')
        ];
    }
    echo json_encode([
        'success' => false, 
        'message' => 'Please login to add items to cart',
        'redirect' => true,
        'redirect_url' => 'loginpage.php?return=' . urlencode($_SERVER['HTTP_REFERER'] ?? 'product.php?id=' . intval($_POST['product_id'] ?? 0))
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = getUserId();
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $preferences = trim($_POST['preferences'] ?? '');
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product']);
        exit();
    }
    
    // Check if product exists
    $stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit();
    }
    $stmt->close();
    
    // Check if item already in cart
    $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $cart_item = $result->fetch_assoc();
        $new_quantity = $cart_item['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ?, preferences = ? WHERE id = ?");
        $stmt->bind_param("isi", $new_quantity, $preferences, $cart_item['id']);
        $stmt->execute();
        $stmt->close();
        
        echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, preferences) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $user_id, $product_id, $quantity, $preferences);
        $stmt->execute();
        $stmt->close();
        
        echo json_encode(['success' => true, 'message' => 'Item added to cart successfully']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

