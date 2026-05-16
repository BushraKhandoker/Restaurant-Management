<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserRole() != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$report_type = $_GET['type'] ?? 'daily';
$date = $_GET['date'] ?? date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week'));

if ($report_type == 'daily') {
    // Daily report
    $stmt = $conn->prepare("SELECT o.*, u.name as user_name, 
        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE DATE(o.created_at) = ? 
        ORDER BY o.created_at DESC");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    // Calculate totals
    $stmt = $conn->prepare("SELECT COUNT(*) as total_orders, COALESCE(SUM(total_amount), 0) as total_revenue FROM orders WHERE DATE(created_at) = ?");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $totals = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'type' => 'daily',
        'date' => $date,
        'orders' => $orders,
        'totals' => $totals
    ]);
    
} elseif ($report_type == 'weekly') {
    // Weekly report
    $stmt = $conn->prepare("SELECT o.*, u.name as user_name, 
        (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE DATE(o.created_at) >= ? 
        ORDER BY o.created_at DESC");
    $stmt->bind_param("s", $week_start);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    // Calculate totals
    $stmt = $conn->prepare("SELECT COUNT(*) as total_orders, COALESCE(SUM(total_amount), 0) as total_revenue FROM orders WHERE DATE(created_at) >= ?");
    $stmt->bind_param("s", $week_start);
    $stmt->execute();
    $totals = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'type' => 'weekly',
        'week_start' => $week_start,
        'orders' => $orders,
        'totals' => $totals
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid report type']);
}

$conn->close();
?>

