<?php
require_once "../config/db.php";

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
    <title>Confirmation of Registration</title>
    <style>
        body { font-family: Arial; padding: 30px; }
        h1 { border-bottom: 1px solid #000; }
    </style>
</head>
<body>

<h1>Registration Confirmation Slip</h1>

<p>This document verifies that the following student is officialy registered:</p>

<p><strong>Name:</strong> <?= $student['full_name']; ?></p>
<p><strong>Student ID:</strong> <?= $student['student_id']; ?></p>
<p><strong>Course:</strong> <?= $student['course']; ?></p>
<p><strong>Status:</strong> <?= $student['status']; ?></p>
<p><strong>Registration Date:</strong> <?= date("Y-m-d"); ?></p>

<br>
<button onclick="window.print()">Print / Save as PDF</button>

</body>
</html>
