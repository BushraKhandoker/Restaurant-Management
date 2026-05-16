<?php
/**
 * Setup Script
 * Run this once to create default admin and employee accounts with proper password hashing
 * Access: http://localhost/restaurant/setup.php
 */

require_once 'config/db.php';

// Check if accounts already exist
$check = $conn->query("SELECT COUNT(*) as count FROM users WHERE role IN ('admin', 'employee')");
$result = $check->fetch_assoc();

if ($result['count'] > 0) {
    echo "<h2>Setup Already Completed</h2>";
    echo "<p>Admin and Employee accounts already exist.</p>";
    echo "<p><a href='index.php'>Go to Home</a></p>";
    exit();
}

// Create admin account
$admin_email = 'admin@restaurant.com';
$admin_password = 'admin123';
$admin_name = 'Admin User';
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, 'admin')");
$stmt->bind_param("ssss", $admin_name, $admin_email, $admin_hash, $phone);
$phone = '1234567890';
$stmt->execute();
$stmt->close();

// Create employee account
$employee_email = 'employee@restaurant.com';
$employee_password = 'employee123';
$employee_name = 'Employee User';
$employee_hash = password_hash($employee_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, 'employee')");
$stmt->bind_param("ssss", $employee_name, $employee_email, $employee_hash, $phone);
$phone = '1234567891';
$stmt->execute();
$stmt->close();

echo "<h2>Setup Completed Successfully!</h2>";
echo "<h3>Default Accounts Created:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Role</th><th>Email</th><th>Password</th></tr>";
echo "<tr><td>Admin</td><td>$admin_email</td><td>$admin_password</td></tr>";
echo "<tr><td>Employee</td><td>$employee_email</td><td>$employee_password</td></tr>";
echo "</table>";
echo "<p><strong>Important:</strong> Please delete this setup.php file after running it for security.</p>";
echo "<p><a href='index.php'>Go to Home</a> | <a href='login.html'>Go to Login</a></p>";

$conn->close();
?>

