<?php
include('includes/db.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE students SET status='Active' WHERE id=$id");
}

header("Location: dashboard.php");
exit;
?>
