<link rel="stylesheet" href="style.css">

<?php
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
    $course = filter_input(INPUT_POST, 'course', FILTER_SANITIZE_STRING);

    // Validate
    if (!$name || !$email || !$age || !$course) {
        $message = "All fields are required and must be valid.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, email, age, course) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $email, $age, $course);

        if ($stmt->execute()) {
            $message = "Student added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
