<?php
include '../includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php"); exit;
}

$id = $_GET['id'];
$food_res = mysqli_query($conn,"SELECT * FROM foods WHERE id='$id'");
$food = mysqli_fetch_assoc($food_res);
$errors = [];

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category = trim($_POST['category']);
    $available = isset($_POST['available']) ? 1 : 0;

    if(empty($name) || empty($price)) $errors[] = "Name and price required.";

    if(empty($errors)){
        mysqli_query($conn,"UPDATE foods SET name='$name', description='$description', price='$price', category='$category', available='$available' WHERE id='$id'");
        header("Location: foods.php");
        exit;
    }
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
    <title>Edit Food</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Edit Food</h2>
<?php if($errors) foreach($errors as $e) echo "<p class='error'>$e</p>"; ?>
<form method="post">
    Name: <input type="text" name="name" value="<?php echo $food['name']; ?>"><br>
    Description: <input type="text" name="description" value="<?php echo $food['description']; ?>"><br>
    Price: <input type="text" name="price" value="<?php echo $food['price']; ?>"><br>
    Category: <input type="text" name="category" value="<?php echo $food['category']; ?>"><br>
    Available: <input type="checkbox" name="available" <?php echo $food['available'] ? 'checked':''; ?>><br><br>
    <button type="submit">Update Food</button>
</form>
<p><a href="foods.php">Back to Food List</a></p>
</body>
</html>
