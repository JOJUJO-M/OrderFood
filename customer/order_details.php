<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../login.php"); exit;
}

$order_id = $_GET['id'];

$items_res = mysqli_query($conn,"
    SELECT oi.*, f.name 
    FROM order_items oi 
    JOIN foods f ON oi.food_id=f.id 
    WHERE order_id='$order_id'
");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Order #<?php echo $order_id; ?> Details</h2>
<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; background:#fff;">
<tr>
    <th>Food</th>
    <th>Quantity</th>
    <th>Price</th>
</tr>
<?php while($item = mysqli_fetch_assoc($items_res)): ?>
<tr>
    <td><?php echo $item['name']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>$<?php echo $item['price']; ?></td>
</tr>
<?php endwhile; ?>
</table>
<p><a href="orders.php">Back to My Orders</a></p>
</body>
</html>
