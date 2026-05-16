<?php
require_once '../../config/db.php';
require_once '../../config/session.php';
require_once '../../config/email.php';

header('Content-Type: application/json');

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reservation_id = $_POST['reservation_id'] ?? 0;

    if ($reservation_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
        exit();
    }

    // Get reservation details
    $stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservation = $result->fetch_assoc();
    $stmt->close();

    if (!$reservation) {
        echo json_encode(['success' => false, 'message' => 'Reservation not found']);
        exit();
    }

    // Update reminder_sent status
    $stmt = $conn->prepare("UPDATE reservations SET reminder_sent = 1 WHERE id = ?");
    $stmt->bind_param("i", $reservation_id);

    if ($stmt->execute()) {
        // Send email reminder
        @sendReservationReminder($reservation);

        // Also add a message to messages table so user sees it in dashboard
        $subject = "Reminder: Your Reservation #" . $reservation_id;
        $message = "This is a reminder for your reservation on " . $reservation['reservation_date'] . " at " . $reservation['reservation_time'] . ". We look forward to seeing you!";

        $msg_stmt = $conn->prepare("INSERT INTO messages (user_id, name, email, subject, message, type, status, admin_response, responded_by, responded_at) VALUES (?, ?, ?, ?, ?, 'contact', 'responded', ?, ?, CURRENT_TIMESTAMP)");
        $admin_id = getUserId();
        $msg_stmt->bind_param("issssssi", $reservation['user_id'], $reservation['name'], $reservation['email'], $subject, $message, $message, $admin_id);
        $msg_stmt->execute();
        $msg_stmt->close();

        echo json_encode(['success' => true, 'message' => 'Reminder sent successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating reminder status']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>