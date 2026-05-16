<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "resturant";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset to utf8
// Set charset to utf8
$conn->set_charset("utf8");
