<?php
include 'db_connect.php';

// Define your credentials
$username = "admin";               // Login username
$password_plain = "admin123";      // Login password

// Hash the password
$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

// Insert into login_users table
$stmt = $conn->prepare("INSERT INTO login_users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password_hashed);

if ($stmt->execute()) {
    echo "User created successfully!<br>";
    echo "Username: $username<br>";
    echo "Password: $password_plain";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
