<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php"); exit;
}

$id = $_GET['id'];
$order_res = mysqli_query($conn,"SELECT * FROM orders WHERE id='$id'");
$order = mysqli_fetch_assoc($order_res);

if($_SERVER['REQUEST_METHOD']=='POST'){
    $status = $_POST['status'];
    mysqli_query($conn,"UPDATE orders SET status='$status' WHERE id='$id'");
    header("Location: orders.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Order</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Update Order #<?php echo $id; ?></h2>
<form method="post">
    Status: 
    <select name="status">
        <option value="Pending" <?php if($order['status']=='Pending') echo 'selected'; ?>>Pending</option>
        <option value="Completed" <?php if($order['status']=='Completed') echo 'selected'; ?>>Completed</option>
        <option value="Cancelled" <?php if($order['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
    </select><br><br>
    <button type="submit">Update Status</button>
</form>
<p><a href="orders.php">Back to Orders</a></p>
</body>
</html>
