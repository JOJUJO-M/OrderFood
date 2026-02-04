<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php"); exit;
}

// Get all orders
$orders_res = mysqli_query($conn,"
    SELECT o.id, o.user_id, o.total_price, o.status, o.payment_method, u.name AS customer_name 
    FROM orders o 
    JOIN users u ON o.user_id=u.id 
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>All Orders</h2>
<p><a href="dashboard.php">Dashboard</a></p>
<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; background:#fff;">
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Payment</th>
    <th>Actions</th>
</tr>
<?php while($order = mysqli_fetch_assoc($orders_res)): ?>
<tr>
    <td><?php echo $order['id']; ?></td>
    <td><?php echo $order['customer_name']; ?></td>
    <td>$<?php echo $order['total_price']; ?></td>
    <td><?php echo $order['status']; ?></td>
    <td><?php echo $order['payment_method']; ?></td>
    <td>
        <a href="update_order.php?id=<?php echo $order['id']; ?>">Update Status</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
<style type="text/css">
    @media (max-width: 700px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }

    th {
        display: none;
    }

    td {
        padding: 10px;
        border: none;
        border-bottom: 1px solid #ddd;
    }

    tr {
        margin-bottom: 15px;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
}

</style>
