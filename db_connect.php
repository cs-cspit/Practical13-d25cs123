<?php
// Database credentials
$servername = "localhost";   // Usually 'localhost'
$username = "root";          // MySQL username
$password = "";              // MySQL password
$database = "college"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set character set to utf8
$conn->set_charset("utf8");
?>
