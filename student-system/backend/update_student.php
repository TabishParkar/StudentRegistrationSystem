<?php
require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST["id"];
    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $status = $_POST["status"];

    $stmt = $conn->prepare(
        "UPDATE students 
         SET full_name=?, email=?, course=?, status=? 
         WHERE id=?"
    );

    $stmt->bind_param("ssssi", $full_name, $email, $course, $status, $id);
    $stmt->execute();

    header("Location: profile.php?id=" . $id);
}
?>
