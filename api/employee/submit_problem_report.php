<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $user_id = getUserId();
    
    if (empty($subject) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Subject and message are required']);
        exit();
    }
    
    // Get user info
    $user_stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user = $user_result->fetch_assoc();
    $user_stmt->close();
    
    // Insert message
    $stmt = $conn->prepare("INSERT INTO messages (user_id, name, email, subject, message, type, status) VALUES (?, ?, ?, ?, ?, 'problem_report', 'pending')");
    $stmt->bind_param("issss", $user_id, $user['name'], $user['email'], $subject, $message);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Problem report submitted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting report']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

