<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserRole() != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Create uploads directory if it doesn't exist
$uploads_dir = '../../assets/products/';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

function handleImageUpload($file) {
    global $uploads_dir;
    
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => '', 'message' => 'Invalid file upload'];
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'path' => '', 'message' => 'Invalid file type. Only JPG, PNG, GIF allowed'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'path' => '', 'message' => 'File too large. Max 5MB allowed'];
    }
    
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $unique_name = 'product_' . time() . '_' . uniqid() . '.' . $file_ext;
    $upload_path = $uploads_dir . $unique_name;
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        return ['success' => true, 'path' => 'assets/products/' . $unique_name, 'message' => ''];
    } else {
        return ['success' => false, 'path' => '', 'message' => 'Failed to save uploaded file'];
    }
}

if ($action == 'create' || $action == 'update') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $image_path = '';
    
    if (empty($name) || $price <= 0 || empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
        exit();
    }
    
    // Handle image upload
    if ($action == 'create') {
        if (!isset($_FILES['image_file'])) {
            echo json_encode(['success' => false, 'message' => 'Image is required for new items']);
            exit();
        }
        $upload_result = handleImageUpload($_FILES['image_file']);
        if (!$upload_result['success']) {
            echo json_encode(['success' => false, 'message' => $upload_result['message']]);
            exit();
        }
        $image_path = $upload_result['path'];
    } else {
        // For update, get existing image path if no new file uploaded
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $upload_result = handleImageUpload($_FILES['image_file']);
            if (!$upload_result['success']) {
                echo json_encode(['success' => false, 'message' => $upload_result['message']]);
                exit();
            }
            $image_path = $upload_result['path'];
        } else {
            // Keep existing image
            $stmt = $conn->prepare("SELECT image_path FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $image_path = $row['image_path'];
            }
            $stmt->close();
        }
    }
    
    if ($action == 'create') {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, ingredients, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsss", $name, $description, $price, $category, $ingredients, $image_path);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, ingredients = ?, image_path = ? WHERE id = ?");
        $stmt->bind_param("ssdsssi", $name, $description, $price, $category, $ingredients, $image_path, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Menu item ' . ($action == 'create' ? 'created' : 'updated') . ' successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error saving menu item']);
    }
    $stmt->close();
    
} elseif ($action == 'delete') {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        exit();
    }
    
    // Get image path before deleting to remove file
    $stmt = $conn->prepare("SELECT image_path FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $image_file = '../../' . $row['image_path'];
        if (file_exists($image_file)) {
            unlink($image_file);
        }
    }
    $stmt->close();
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Menu item deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting menu item']);
    }
    $stmt->close();
    
} elseif ($action == 'list') {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id ASC");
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

