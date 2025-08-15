<?php
// Database configuration
$host = "localhost";        // or 127.0.0.1
$dbname = "portfolio"; // The name of your database
$username = "root";         // Default XAMPP username
$password = "";             // Default XAMPP has no password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
