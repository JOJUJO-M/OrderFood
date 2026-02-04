<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php"); exit;
}

$users = mysqli_query($conn,"SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<style>
body{font-family:Arial;background:#f4f6f8}
table{width:90%;margin:30px auto;background:#fff;border-collapse:collapse}
th,td{padding:12px;border:1px solid #ccc;text-align:center}
th{background:#2c3e50;color:white}
a.btn{padding:6px 10px;text-decoration:none;border-radius:4px;color:white}
.edit{background:#3498db}
.delete{background:#e74c3c}
.top{width:90%;margin:20px auto}
</style>
</head>
<body>

<div class="top">
    <a href="dashboard.php">⬅ Back</a> |
    <a href="add_user.php">➕ Add User</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Phone</th>
    <th>Address</th>
    <th>City</th>
    <th>Postal Code</th>
    <th>Actions</th>
</tr>

<?php while($u=mysqli_fetch_assoc($users)): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['role'] ?></td>
    <td><?= $u['phone'] ?></td>
    <td><?= $u['address'] ?></td>
    <td><?= $u['city'] ?></td>
    <td><?= $u['postal_code'] ?></td>
    <td>
        <a class="btn edit" href="edit_user.php?id=<?= $u['id'] ?>">Edit</a>
        <?php if($u['role']!='admin'): ?>
        <a class="btn delete" href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
        <?php endif; ?>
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
