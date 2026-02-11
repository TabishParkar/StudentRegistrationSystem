<?php
require_once "../backend/config/db.php";

define("ACTIVE", "ACTIVE");
define("INACTIVE", "INACTIVE");

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>Student Profile</h1>

    <p><strong>Name:</strong> <?= $student['full_name'] ?></p>
    <p><strong>Student ID:</strong> <?= $student['student_id'] ?></p>
    <p><strong>Email:</strong> <?= $student['email'] ?></p>
    <p><strong>Course:</strong> <?= $student['course'] ?></p>
    <p><strong>Status:</strong> <?= $student['status'] == ACTIVE ? ACTIVE : INACTIVE ?></p>

    <a href="../backend/reports/profile_report.php?id=<?= $student['id'] ?>">View Profile Report</a>
    <br><br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
