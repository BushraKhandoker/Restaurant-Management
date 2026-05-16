<?php
/**
 * Get upcoming reservations that need reminders
 * This is used to display reminders in the user dashboard
 */
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit();
}

$user_id = getUserId();
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// Get reservations for tomorrow and today, or those where a reminder was specifically sent
$stmt = $conn->prepare("
    SELECT * FROM reservations 
    WHERE user_id = ? 
    AND (reservation_date IN (?, ?) OR reminder_sent = 1)
    AND status IN ('pending', 'confirmed')
    ORDER BY reservation_date ASC, reservation_time ASC
");
$stmt->bind_param("iss", $user_id, $today, $tomorrow);
$stmt->execute();
$result = $stmt->get_result();

$reminders = [];
while ($row = $result->fetch_assoc()) {
    $reservation_date = strtotime($row['reservation_date']);
    $today_timestamp = strtotime($today);
    $tomorrow_timestamp = strtotime($tomorrow);

    // Determine reminder type
    if ($reservation_date == $tomorrow_timestamp) {
        $row['reminder_type'] = 'tomorrow';
    } elseif ($reservation_date == $today_timestamp) {
        $row['reminder_type'] = 'today';
    }

    $reminders[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'reminders' => $reminders]);
?>