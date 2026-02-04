<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../login.php"); exit;
}

$user_id = $_SESSION['user_id'];

$orders_res = mysqli_query($conn,"SELECT * FROM orders WHERE user_id='$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>My Orders</h2>
<p><a href="index.php">Back to Menu</a></p>
<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; background:#fff;">
<tr>
    <th>Order ID</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Payment</th>
    <th>Details</th>
</tr>
<?php while($order = mysqli_fetch_assoc($orders_res)): ?>
<tr>
    <td><?php echo $order['id']; ?></td>
    <td>$<?php echo $order['total_price']; ?></td>
    <td><?php echo $order['status']; ?></td>
    <td><?php echo $order['payment_method']; ?></td>
    <td><a href="order_details.php?id=<?php echo $order['id']; ?>">View Items</a></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
