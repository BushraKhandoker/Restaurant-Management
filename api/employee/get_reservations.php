<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$status = $_GET['status'] ?? 'all';

if ($status == 'all') {
    $stmt = $conn->prepare("SELECT r.*, u.name as user_name FROM reservations r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.reservation_date DESC, r.reservation_time DESC");
} else {
    $stmt = $conn->prepare("SELECT r.*, u.name as user_name FROM reservations r LEFT JOIN users u ON r.user_id = u.id WHERE r.status = ? ORDER BY r.reservation_date DESC, r.reservation_time DESC");
    $stmt->bind_param("s", $status);
}

$stmt->execute();
$result = $stmt->get_result();

$reservations = [];
while ($row = $result->fetch_assoc()) {
    $reservations[] = $row;
}

echo json_encode(['success' => true, 'reservations' => $reservations]);

$stmt->close();
$conn->close();
?>

