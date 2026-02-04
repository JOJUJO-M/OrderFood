<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php"); exit;
}

$errors = [];
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category = trim($_POST['category']);
    $available = isset($_POST['available']) ? 1 : 0;

    if(empty($name) || empty($price)) $errors[] = "Name and price are required.";

    if(empty($errors)){
        mysqli_query($conn,"INSERT INTO foods (name, description, price, category, available) VALUES ('$name','$description','$price','$category','$available')");
        header("Location: foods.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Food</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Add New Food</h2>
<?php if($errors) foreach($errors as $e) echo "<p class='error'>$e</p>"; ?>
<form method="post">
    Name: <input type="text" name="name"><br>
    Description: <input type="text" name="description"><br>
    Price: <input type="text" name="price"><br>
    Category: <input type="text" name="category"><br>
    Available: <input type="checkbox" name="available" checked><br><br>
    <button type="submit">Add Food</button>
</form>
<p><a href="foods.php">Back to Food List</a></p>
</body>
</html>
