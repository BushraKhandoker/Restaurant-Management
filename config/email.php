<?php
/**
 * Email Configuration and Helper Functions
 * 
 * Note: This uses PHP's built-in mail() function.
 * For production, consider using PHPMailer with SMTP for better deliverability.
 */

// Restaurant email configuration
define('RESTAURANT_EMAIL', 'admin@restaurant.com');
define('RESTAURANT_NAME', 'The Silver Platter');



// Include Manual PHPMailer replacement
require_once __DIR__ . '/../lib/SimplePHPMailer.php';

use SimplePHPMailer\PHPMailer;
use SimplePHPMailer\Exception;

/**
 * Send email using PHPMailer with fallback to PHP's mail()
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $message Email body (HTML)
 * @param string $from Sender email (optional)
 * @return bool True if email was sent successfully, false otherwise
 */
function sendEmail($to, $subject, $message, $from = null)
{
    if (empty($from)) {
        $from = RESTAURANT_EMAIL;
    }

    // Try using SimplePHPMailer
    if (class_exists('SimplePHPMailer\PHPMailer')) {
        $mail = new PHPMailer();

        try {
            // Server settings
            // $mail->SMTPDebug = 2;                    // Enable verbose debug output (0 = off)
            $mail->isSMTP();                            // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';       // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                   // Enable SMTP authentication
            $mail->Username   = '22103290@iubat.edu'; // SMTP username
            $mail->Password   = 'ppvadlbvkhijzyoi';    // SMTP password
            $mail->SMTPSecure = 'tls';                  // Enable TLS encryption
            $mail->Port       = 587;                    // TCP port to connect to

            // Recipients
            $mail->setFrom($from, RESTAURANT_NAME);
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("PHPMailer Error: {$mail->ErrorInfo}");
            // Fallback to mail() if PHPMailer fails
        }
    }

    // Fallback: Send email using PHP mail() function
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . RESTAURANT_NAME . " <" . $from . ">" . "\r\n";
    $headers .= "Reply-To: " . $from . "\r\n";

    // Send email - Use @ to suppress warnings that can break JSON responses
    $result = @mail($to, $subject, $message, $headers);

    // Log email attempt (for debugging)
    error_log("Email sent via mail(): $to, Subject: $subject, Result: " . ($result ? 'Success' : 'Failed'));

    return $result;
}

/**
 * Send reservation confirmation email
 */
function sendReservationConfirmation($reservation)
{
    $to = $reservation['email'];
    $subject = "Reservation Confirmation - " . RESTAURANT_NAME;

    $reservation_date = date('F j, Y', strtotime($reservation['reservation_date']));
    $reservation_time = date('g:i A', strtotime($reservation['reservation_time']));

    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #baa383; color: white; padding: 20px; text-align: center; }
            .content { background-color: #f9f9f9; padding: 20px; }
            .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #baa383; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>" . RESTAURANT_NAME . "</h1>
                <h2>Reservation Confirmation</h2>
            </div>
            <div class='content'>
                <p>Dear " . htmlspecialchars($reservation['name']) . ",</p>
                <p>Thank you for making a reservation with us! We have received your reservation request.</p>
                
                <div class='details'>
                    <h3>Reservation Details:</h3>
                    <p><strong>Reservation ID:</strong> #" . $reservation['id'] . "</p>
                    <p><strong>Date:</strong> " . $reservation_date . "</p>
                    <p><strong>Time:</strong> " . $reservation_time . "</p>
                    <p><strong>Number of Guests:</strong> " . $reservation['persons'] . "</p>
                    <p><strong>Status:</strong> " . ucfirst($reservation['status']) . "</p>
                    " . (!empty($reservation['special_requests']) ? "<p><strong>Special Requests:</strong> " . htmlspecialchars($reservation['special_requests']) . "</p>" : "") . "
                </div>
                
                <p>We will review your reservation and confirm it shortly. You will receive another email once your reservation is confirmed.</p>
                <p>If you need to make any changes or have questions, please contact us.</p>
            </div>
            <div class='footer'>
                <p>" . RESTAURANT_NAME . "</p>
                <p>Thank you for choosing us!</p>
            </div>
        </div>
    </body>
    </html>";

    return sendEmail($to, $subject, $message);
}

/**
 * Send reservation reminder email
 */
function sendReservationReminder($reservation)
{
    $to = $reservation['email'];
    $subject = "Reminder: Your Reservation Tomorrow - " . RESTAURANT_NAME;

    $reservation_date = date('F j, Y', strtotime($reservation['reservation_date']));
    $reservation_time = date('g:i A', strtotime($reservation['reservation_time']));

    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #baa383; color: white; padding: 20px; text-align: center; }
            .content { background-color: #f9f9f9; padding: 20px; }
            .reminder { background-color: #fff3cd; padding: 15px; margin: 15px 0; border-left: 4px solid #ffc107; }
            .details { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #baa383; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>" . RESTAURANT_NAME . "</h1>
                <h2>Reservation Reminder</h2>
            </div>
            <div class='content'>
                <p>Dear " . htmlspecialchars($reservation['name']) . ",</p>
                
                <div class='reminder'>
                    <h3>⏰ Reminder: Your reservation is tomorrow!</h3>
                </div>
                
                <div class='details'>
                    <h3>Reservation Details:</h3>
                    <p><strong>Reservation ID:</strong> #" . $reservation['id'] . "</p>
                    <p><strong>Date:</strong> " . $reservation_date . "</p>
                    <p><strong>Time:</strong> " . $reservation_time . "</p>
                    <p><strong>Number of Guests:</strong> " . $reservation['persons'] . "</p>
                    <p><strong>Status:</strong> " . ucfirst($reservation['status']) . "</p>
                    " . (!empty($reservation['special_requests']) ? "<p><strong>Special Requests:</strong> " . htmlspecialchars($reservation['special_requests']) . "</p>" : "") . "
                </div>
                
                <p>We look forward to serving you! If you need to make any changes or have questions, please contact us as soon as possible.</p>
                <p>See you tomorrow!</p>
            </div>
            <div class='footer'>
                <p>" . RESTAURANT_NAME . "</p>
                <p>Thank you for choosing us!</p>
            </div>
        </div>
    </body>
    </html>";

    return sendEmail($to, $subject, $message);
}
?>