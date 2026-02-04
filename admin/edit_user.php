<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php"); exit;
}

$id=$_GET['id'];
$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$id'"));

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $role=$_POST['role'];
    $city=$_POST['city'];

    mysqli_query($conn,"UPDATE users SET name='$name',role='$role',city='$city' WHERE id='$id'");
    header("Location: users.php"); exit;
}
?>
<!DOCTYPE html>
<html>
 <style type="text/css">
        @media (max-width: 600px) {
    form {
        width: 90% !important;
    }

    input, select, button {
        font-size: 16px;
    }
}
<head>
<title>Edit User</title>
<style>
body{font-family:Arial;background:#f4f6f8}
form{width:400px;margin:40px auto;background:#fff;padding:20px}
input,select,button{width:100%;padding:10px;margin:8px 0}
button{background:#3498db;color:white;border:none}
</style>
</head>
<body>

<form method="post">
<h3>Edit User</h3>

<input name="name" value="<?= $user['name'] ?>" required>

<input type="email" value="<?= $user['email'] ?>" disabled>

<select name="role">
    <option value="customer" <?= $user['role']=='customer'?'selected':'' ?>>Customer</option>
    <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
</select>

<input name="phone" value="<?= $user['phone'] ?>" placeholder="Phone">

<input name="address" value="<?= $user['address'] ?>" placeholder="Address">

<input name="city" value="<?= $user['city'] ?>" placeholder="City">

<input name="postal_code" value="<?= $user['postal_code'] ?>" placeholder="Postal Code">

<button>Update</button>
</form>


</body>
</html>
