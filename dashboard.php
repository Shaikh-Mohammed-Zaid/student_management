<?php
session_start();    
include('includes/db.php');
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit; }

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM students"))['c'];
$active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM students WHERE status='Active'"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM students WHERE status='Pending'"))['c'];
$recent = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM students ORDER BY id DESC LIMIT 1"))['name'] ?? 'None';
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="navbar glass">
        <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
        <a class="a_tag" href="logout.php">Logout</a>
    </div>

    <div class="dashboard">
        <div class="card">Total Students<br><b><?php echo $total; ?></b></div>
        <div class="card">Active Students<br><b><?php echo $active; ?></b></div>
        <div class="card">Pending Students<br><b><?php echo $pending; ?></b></div>
        <div class="card">Recent Student<br><b><?php echo $recent; ?></b></div>
    </div>

    <div class="container glass">
        <h2>All Students</h2>
        <a href="add_student.php" class="btn">+ Add Student</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($r = mysqli_fetch_assoc($students)) { ?>
                <tr>
                    <td><?php echo $r['id']; ?></td>
                    <td><?php echo $r['name']; ?></td>
                    <td><?php echo $r['email']; ?></td>
                    <td><?php echo $r['course']; ?></td>
                    <td><?php echo $r['status']; ?></td>
                   <td>
                        <a href="edit_student.php?id=<?php echo $r['id']; ?>" class="btn-edit">Edit</a>
                        <a href="delete_student.php?id=<?php echo $r['id']; ?>" class="btn-delete">Delete</a>
                  <?php if($r['status'] == 'Pending'){ ?>
                       <a href="approve_student.php?id=<?php echo $r['id']; ?>" class="btn-approve">Approve</a>
                   <?php } ?>
                  </td>

                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
