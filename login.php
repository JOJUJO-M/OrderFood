<?php
include 'includes/db.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Email and password are required.";
    } else {
        $res = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($res) == 1) {
            $user = mysqli_fetch_assoc($res);
            if (password_verify($password,$user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];

                if ($user['role'] == 'admin') header("Location: admin/dashboard.php");
                else header("Location: index.php");
                exit;
            } else $errors[] = "Incorrect password.";
        } else $errors[] = "Email not registered.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js"></script>
</head>
<body>
<h2>Login</h2>
<?php if($errors) foreach($errors as $e) echo "<p class='error'>$e</p>"; ?>
<form method="post" onsubmit="return validateForm(this)">
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</body>
</html>
