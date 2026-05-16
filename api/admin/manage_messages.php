<?php
require_once '../../config/db.php';
require_once '../../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserRole() != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'list') {
    $status = $_GET['status'] ?? 'all';
    $type = $_GET['type'] ?? 'all';
    
    $query = "SELECT m.*, u.name as user_name FROM messages m LEFT JOIN users u ON m.user_id = u.id WHERE 1=1";
    $params = [];
    $types = [];
    
    if ($status != 'all') {
        $query .= " AND m.status = ?";
        $params[] = $status;
        $types[] = "s";
    }
    
    if ($type != 'all') {
        if (strpos($type, ',') !== false) {
            $typeArray = explode(',', $type);
            $placeholders = implode(',', array_fill(0, count($typeArray), '?'));
            $query .= " AND m.type IN ($placeholders)";
            foreach ($typeArray as $t) {
                $params[] = trim($t);
                $types[] = "s";
            }
        } else {
            $query .= " AND m.type = ?";
            $params[] = $type;
            $types[] = "s";
        }
    }
    
    $query .= " ORDER BY m.created_at DESC";
    
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param(implode('', $types), ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    
    echo json_encode(['success' => true, 'messages' => $messages]);
    $stmt->close();
    
} elseif ($action == 'respond') {
    $message_id = intval($_POST['message_id'] ?? 0);
    $response = trim($_POST['response'] ?? '');
    $admin_id = getUserId();
    
    if ($message_id <= 0 || empty($response)) {
        echo json_encode(['success' => false, 'message' => 'Message ID and response are required']);
        exit();
    }
    
    $stmt = $conn->prepare("UPDATE messages SET admin_response = ?, responded_by = ?, responded_at = NOW(), status = 'responded' WHERE id = ?");
    $stmt->bind_param("sii", $response, $admin_id, $message_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Response sent successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error sending response']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>

