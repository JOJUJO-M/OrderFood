<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php"); exit;
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $role=$_POST['role'];
    $city=$_POST['city'];

    mysqli_query($conn,"INSERT INTO users (name,email,password,role,city)
    VALUES ('$name','$email','$password','$role','$city')");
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
<title>Add User</title>
<style>
body{font-family:Arial;background:#f4f6f8}
form{width:400px;margin:40px auto;background:#fff;padding:20px}
input,select,button{width:100%;padding:10px;margin:8px 0}
button{background:#27ae60;color:white;border:none}
</style>
</head>
<body>

<form method="post">
<h3>Add New User</h3>
<input name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role">
    <option value="customer">Customer</option>
    <option value="admin">Admin</option>
</select>
<input name="city" placeholder="City">
<button>Add User</button>
</form>

</body>
</html>
