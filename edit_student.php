<?php
session_start();
include('includes/db.php');
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE students SET name='$name', email='$email', course='$course', status='$status' WHERE id=$id");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar glass">
        <h2>Edit Student</h2>
        <a href="dashboard.php">Back</a>
    </div>

    <div class="container glass">
        <form method="POST">
            <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br>
            <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br>
            <select name="status">
                <option <?php if($student['status']=="Active") echo "selected"; ?>>Active</option>
                <option <?php if($student['status']=="Pending") echo "selected"; ?>>Pending</option>
            </select><br>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
