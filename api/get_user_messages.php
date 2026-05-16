<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

$user_id = getUserId();

// Only get messages that have been responded to by admin (have admin_response)
$stmt = $conn->prepare("SELECT * FROM messages WHERE user_id = ? AND type = 'contact' AND admin_response IS NOT NULL ORDER BY responded_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode(['success' => true, 'messages' => $messages]);

$stmt->close();
$conn->close();
?>

