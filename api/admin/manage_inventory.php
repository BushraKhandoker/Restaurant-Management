<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserRole() != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'create' || $action == 'update') {
    $id = intval($_POST['id'] ?? 0);
    $item_name = trim($_POST['item_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit = trim($_POST['unit'] ?? 'piece');
    $min_stock_level = intval($_POST['min_stock_level'] ?? 10);
    $supplier = trim($_POST['supplier'] ?? '');
    
    if (empty($item_name)) {
        echo json_encode(['success' => false, 'message' => 'Item name is required']);
        exit();
    }
    
    if ($action == 'create') {
        $stmt = $conn->prepare("INSERT INTO inventory (item_name, category, quantity, unit, min_stock_level, supplier) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisss", $item_name, $category, $quantity, $unit, $min_stock_level, $supplier);
    } else {
        $stmt = $conn->prepare("UPDATE inventory SET item_name = ?, category = ?, quantity = ?, unit = ?, min_stock_level = ?, supplier = ? WHERE id = ?");
        $stmt->bind_param("ssisssi", $item_name, $category, $quantity, $unit, $min_stock_level, $supplier, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Inventory item ' . ($action == 'create' ? 'created' : 'updated') . ' successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error saving inventory item']);
    }
    $stmt->close();
    
} elseif ($action == 'delete') {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        exit();
    }
    
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Inventory item deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting inventory item']);
    }
    $stmt->close();
    
} elseif ($action == 'list') {
    $stmt = $conn->prepare("SELECT * FROM inventory ORDER BY category, item_name");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    echo json_encode(['success' => true, 'items' => $items]);
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>

