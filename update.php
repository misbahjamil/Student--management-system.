<?php
include 'db.php';
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $roll_number = $conn->real_escape_string($_POST['roll_number']);
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $student_class = $conn->real_escape_string($_POST['student_class']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $update_sql = "UPDATE students SET roll_number='$roll_number', student_name='$student_name', student_class='$student_class', email='$email', phone='$phone' WHERE id=$id";
    if ($conn->query($update_sql) === TRUE) { header("Location: index.php"); exit(); }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-update { background-color: #0288d1; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
<div class="form-container">
    <h3>Update Student Details</h3>
    <form action="" method="POST">
        <label>Roll Number</label><input type="text" name="roll_number" value="<?php echo htmlspecialchars($row['roll_number']); ?>" required>
        <label>Student Name</label><input type="text" name="student_name" value="<?php echo htmlspecialchars($row['student_name']); ?>" required>
        <label>Class / Semester</label><input type="text" name="student_class" value="<?php echo htmlspecialchars($row['student_class']); ?>" required>
        <label>Email Address</label><input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
        <label>Phone Number</label><input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
        <input type="submit" name="update" value="Apply Changes" class="btn-update">
    </form>
</div>
</body>
</html>
