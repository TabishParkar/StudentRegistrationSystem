<?php
require_once "../backend/config/db.php";

$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js"></script>
</head>
<body>

<div class="container">
    <h1>Student Dashboard</h1>

    <input type="text" id="searchInput" placeholder="Search students..." onkeyup="searchTable()">

    <table id="studentTable">
        <tr>
            <th>Name</th>
            <th>Student ID</th>
            <th>Course</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['full_name'] ?></td>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['course'] ?></td>
            <td><?= $row['status'] ?></td>
            <td class="actions">
                <a href="profile.php?id=<?= $row['id'] ?>">View</a>
                <a href="../backend/delete_student.php?id=<?= $row['id'] ?>" 
                   onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
