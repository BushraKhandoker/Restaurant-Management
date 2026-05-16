<?php
/**
 * Reservation Reminder Cron Job
 * 
 * This script should be run daily (preferably in the morning) to send reminders
 * for reservations scheduled for the next day.
 * 
 * Setup Instructions:
 * 1. On Linux/Mac: Add to crontab: 0 9 * * * /usr/bin/php /path/to/cron/send_reservation_reminders.php
 * 2. On Windows: Use Task Scheduler to run this daily at 9 AM
 * 3. Or call this script via a web request using a cron service like cron-job.org
 * 
 * For testing: Run this script directly via browser or command line
 */

// Set timezone
date_default_timezone_set('Asia/Dhaka'); // Adjust to your timezone

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/email.php';

// Get tomorrow's date
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// Get all confirmed reservations for tomorrow that haven't received a reminder
$stmt = $conn->prepare("
    SELECT * FROM reservations 
    WHERE reservation_date = ? 
    AND status IN ('pending', 'confirmed') 
    AND reminder_sent = FALSE
    ORDER BY reservation_time ASC
");
$stmt->bind_param("s", $tomorrow);
$stmt->execute();
$result = $stmt->get_result();

$reminders_sent = 0;
$reminders_failed = 0;

while ($reservation = $result->fetch_assoc()) {
    // Send reminder email
    $email_sent = sendReservationReminder($reservation);
    
    if ($email_sent) {
        // Mark reminder as sent
        $update_stmt = $conn->prepare("UPDATE reservations SET reminder_sent = TRUE WHERE id = ?");
        $update_stmt->bind_param("i", $reservation['id']);
        $update_stmt->execute();
        $update_stmt->close();
        
        $reminders_sent++;
        echo "Reminder sent to: " . $reservation['email'] . " for reservation #" . $reservation['id'] . "\n";
    } else {
        $reminders_failed++;
        echo "Failed to send reminder to: " . $reservation['email'] . " for reservation #" . $reservation['id'] . "\n";
    }
}

$stmt->close();
$conn->close();

// Summary
echo "\n=== Summary ===\n";
echo "Reminders sent: $reminders_sent\n";
echo "Reminders failed: $reminders_failed\n";
echo "Date checked: $tomorrow\n";
?>

