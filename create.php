<?php
include 'db.php';
if (isset($_POST['submit'])) {
    $roll_number = $conn->real_escape_string($_POST['roll_number']);
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $student_class = $conn->real_escape_string($_POST['student_class']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $sql = "INSERT INTO students (roll_number, student_name, student_class, email, phone) VALUES ('$roll_number', '$student_name', '$student_class', '$email', '$phone')";
    if ($conn->query($sql) === TRUE) { header("Location: index.php"); exit(); }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #0d47a1; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
<div class="form-container">
    <h3>Student Registration Form</h3>
    <form action="create.php" method="POST">
        <label>Roll Number</label><input type="text" name="roll_number" required>
        <label>Student Full Name</label><input type="text" name="student_name" required>
        <label>Class / Semester</label><input type="text" name="student_class" required>
        <label>Email Address</label><input type="email" name="email" required>
        <label>Phone Number</label><input type="text" name="phone" required>
        <input type="submit" name="submit" value="Register Student" class="btn-submit">
    </form>
</div>
</body>
</html>
