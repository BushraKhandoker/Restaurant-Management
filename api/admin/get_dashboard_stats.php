<?php
date_default_timezone_set('Asia/Dhaka');
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserRole() != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$date = $_GET['date'] ?? date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week'));

// Daily orders
$stmt = $conn->prepare("SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE DATE(created_at) = ?");
$stmt->bind_param("s", $date);
$stmt->execute();
$daily = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Weekly orders
$stmt = $conn->prepare("SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE DATE(created_at) >= ?");
$stmt->bind_param("s", $week_start);
$stmt->execute();
$weekly = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Pending issues (messages)
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM messages WHERE status = 'pending'");
$stmt->execute();
$pending_issues = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Pending reservations
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'");
$stmt->execute();
$pending_reservations = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Total transactions
$stmt = $conn->prepare("SELECT COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM transactions WHERE payment_status = 'completed'");
$stmt->execute();
$transactions = $stmt->get_result()->fetch_assoc();
$stmt->close();

echo json_encode([
    'success' => true,
    'daily' => $daily,
    'weekly' => $weekly,
    'pending_issues' => $pending_issues['count'],
    'pending_reservations' => $pending_reservations['count'],
    'transactions' => $transactions
]);

$conn->close();
?>

