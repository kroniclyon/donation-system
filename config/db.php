<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "donation_system";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set UTF8 encoding
$conn->set_charset("utf8mb4");
?>
