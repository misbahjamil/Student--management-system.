<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 40px; }
        .container { max-width: 1100px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        h2 { color: #0d47a1; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #0d47a1; color: white; }
        .btn { padding: 8px 14px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; }
        .btn-add { background-color: #0d47a1; color: white; margin-bottom: 20px; }
        .btn-edit { background-color: #0288d1; color: white; }
        .btn-delete { background-color: #d32f2f; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h2>GIU Student Management System - Student Records</h2>
    <a href="create.php" class="btn btn-add">+ Register New Student</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Roll Number</th>
                <th>Name</th>
                <th>Class / Semester</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM students ORDER BY id DESC";
            $result = $conn->query($sql);
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . htmlspecialchars($row["roll_number"]) . "</td>
                            <td>" . htmlspecialchars($row["student_name"]) . "</td>
                            <td>" . htmlspecialchars($row["student_class"]) . "</td>
                            <td>" . htmlspecialchars($row["email"]) . "</td>
                            <td>" . htmlspecialchars($row["phone"]) . "</td>
                            <td>
                                <a href='update.php?id=" . $row["id"] . "' class='btn btn-edit'>Edit</a>
                                <a href='delete.php?id=" . $row["id"] . "' class='btn btn-delete' onclick='return confirm(\"Are you sure you want to delete this student?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No student records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
