<?php
include '../includes/db.php';
if($_SESSION['role']!=='admin'){ header("Location: ../login.php"); exit; }

$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
header("Location: users.php");
exit;
