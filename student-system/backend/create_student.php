<?php
require_once "config/db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $student_id = trim($_POST["student_id"]);
    $email = trim($_POST["email"]);
    $dob = $_POST["dob"];
    $course = trim($_POST["course"]);
    $enrollment_date = $_POST["enrollment_date"];

    // Validation
    if (strlen($full_name) < 3) {
        $errors[] = "Full name must be at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO students 
            (full_name, student_id, email, dob, course, enrollment_date) 
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $full_name,
            $student_id,
            $email,
            $dob,
            $course,
            $enrollment_date
        );

        if ($stmt->execute()) {
            header("Location: ../frontend/index.html?success=1");
            exit;
        } else {
            $errors[] = "Database error occurred.";
        }
    }
}
?>
