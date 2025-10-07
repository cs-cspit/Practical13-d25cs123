<?php
session_start();
include 'db_connect.php';


// Optional: fetch some stats
$total_students = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    $total_students = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .dashboard button {
            width: 200px;
            margin: 10px;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            transition: background-color 0.3s;
        }
        .dashboard button:hover {
            background-color: #45a049;
        }
        .stats {
            margin: 20px 0;
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h2>

        <div class="stats">
            Total Students: <?= $total_students ?>
        </div>

        <div class="buttons">
            <a href="store_student.php"><button>Add Student</button></a>
            <a href="list_students.php"><button>View Students</button></a>
            <a href="logout.php"><button>Logout</button></a>
        </div>
    </div>
</body>
</html>
