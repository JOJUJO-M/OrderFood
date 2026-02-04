<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php"); exit;
}

$foods = mysqli_query($conn,"SELECT * FROM foods ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Foods</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Food Items</h2>
<p><a href="add_food.php">Add New Food</a> | <a href="dashboard.php">Dashboard</a></p>
<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; background:#fff;">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Available</th>
    <th>Actions</th>
</tr>
<?php while($food = mysqli_fetch_assoc($foods)): ?>
<tr>
    <td><?php echo $food['id']; ?></td>
    <td><?php echo $food['name']; ?></td>
    <td><?php echo $food['category']; ?></td>
    <td>$<?php echo $food['price']; ?></td>
    <td><?php echo $food['available'] ? 'Yes':'No'; ?></td>
    <td>
        <a href="edit_food.php?id=<?php echo $food['id']; ?>">Edit</a> |
        <a href="delete_food.php?id=<?php echo $food['id']; ?>" onclick="return confirm('Delete this food?');">Delete</a>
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