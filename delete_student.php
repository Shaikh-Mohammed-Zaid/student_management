<?php
session_start();
include('includes/db.php');
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM students WHERE id=$id");
header("Location: dashboard.php");
?>
