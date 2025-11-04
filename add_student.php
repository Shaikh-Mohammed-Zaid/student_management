<?php
session_start();
include('includes/db.php');
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $status = $_POST['status'];
    $query = "INSERT INTO students (name, email, course, status) VALUES ('$name','$email','$course','$status')";
    mysqli_query($conn, $query);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar glass">
        <h2>Add Student</h2>
        <a href="dashboard.php">Back</a>
    </div>

    <div class="container glass">
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="text" name="course" placeholder="Course" required><br>
            <select name="status">
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
            </select><br>
            <button type="submit">Add Student</button>
        </form>
    </div>
</body>
</html>
