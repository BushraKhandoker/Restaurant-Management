<?php
require_once '../config/db.php';
require_once '../config/session.php';
require_once '../config/email.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $persons = intval($_POST['persons'] ?? 0);
    $reservation_date = $_POST['reservation_date'] ?? '';
    $reservation_time = $_POST['reservation_time'] ?? '';
    $special_requests = trim($_POST['special_requests'] ?? '');
    $user_id = isLoggedIn() ? getUserId() : null;

    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($reservation_date) || empty($reservation_time) || $persons <= 0) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        exit();
    }

    // Validate date is not in the past
    $reservation_datetime = strtotime($reservation_date . ' ' . $reservation_time);
    if ($reservation_datetime < time()) {
        echo json_encode(['success' => false, 'message' => 'Reservation date and time must be in the future']);
        exit();
    }

    // Insert reservation
    $stmt = $conn->prepare("INSERT INTO reservations (user_id, name, email, phone, persons, reservation_date, reservation_time, special_requests, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isssisss", $user_id, $name, $email, $phone, $persons, $reservation_date, $reservation_time, $special_requests);

    if ($stmt->execute()) {
        $reservation_id = $conn->insert_id;

        // Get the created reservation for email
        $reservation_stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
        $reservation_stmt->bind_param("i", $reservation_id);
        $reservation_stmt->execute();
        $reservation_result = $reservation_stmt->get_result();
        $reservation = $reservation_result->fetch_assoc();
        $reservation_stmt->close();

        // Send confirmation email - suppress errors to prevent breaking JSON response
        try {
            @sendReservationConfirmation($reservation);
        } catch (Exception $e) {
            error_log("Email error: " . $e->getMessage());
        }

        echo json_encode([
            'success' => true,
            'message' => 'Reservation request submitted successfully! Confirmation email will be sent shortly.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error creating reservation: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>