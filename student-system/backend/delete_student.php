<?php
require_once "config/db.php";

$id = $_GET["id"];

// Fetching student for logging
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();

// Delete log
$log = fopen("logs/deleted_students.txt", "a");
fwrite($log, json_encode($student) . PHP_EOL);
fclose($log);

// Record deletion
$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../frontend/index.html");
?>
