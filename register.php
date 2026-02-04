<?php
include 'includes/db.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $role = 'customer';

    if (empty($name) || empty($email) || empty($password)) $errors[] = "All required fields must be filled.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) $errors[] = "Email already registered.";

    if (empty($errors)) {
        //$hashed = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn,"INSERT INTO users (name,email,password,role,phone,address,city,postal_code) VALUES ('$name','$email','$password','$role','$phone','$address','$city','$postal_code')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
     <style type="text/css">
        @media (max-width: 600px) {
    form {
        width: 90% !important;
    }

    input, select, button {
        font-size: 16px;
    }
}
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js"></script>
</head>
<body>
<h2>Register</h2>
<?php if($errors) foreach($errors as $e) echo "<p class='error'>$e</p>"; ?>
<form method="post" onsubmit="return validateForm(this)">
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    Phone: <input type="text" name="phone"><br>
    Address: <input type="text" name="address"><br>
    City: <input type="text" name="city"><br>
    Postal Code: <input type="text" name="postal_code"><br>
    <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</body>
</html>
