<?php
include 'includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: login.php"); exit;
}

// Get available foods
$foods_res = mysqli_query($conn,"SELECT * FROM foods WHERE available=1 ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Menu</h2>
<p class="welcome">Welcome, <?php echo $_SESSION['name']; ?>! Choose your food:</p>

<form method="post" action="place_order.php">
<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; background:#fff;">
<tr>
    <th>Food</th>
    <th>Price</th>
    <th>Quantity</th>
</tr>
<?php while($food = mysqli_fetch_assoc($foods_res)): ?>
<tr>
    <td><?php echo $food['name']; ?></td>
    <td>$<?php echo $food['price']; ?></td>
    <td><input type="number" name="quantity[<?php echo $food['id']; ?>]" value="0" min="0"></td>
</tr>
<?php endwhile; ?>
</table><br>
<button type="submit">Place Order</button>
</form>
<p><a href="logout.php">Logout</a></p>
</body>
</html>
