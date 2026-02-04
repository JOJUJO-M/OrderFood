<?php
include 'includes/db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: login.php"); exit;
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $quantities = $_POST['quantity'];
    $total = 0;
    foreach($quantities as $food_id => $qty){
        if($qty>0){
            $res = mysqli_query($conn,"SELECT price FROM foods WHERE id='$food_id'");
            $price = mysqli_fetch_assoc($res)['price'];
            $total += $price * $qty;
        }
    }

    if($total>0){
        mysqli_query($conn,"INSERT INTO orders (user_id,total_price,delivery_address) VALUES ('{$_SESSION['user_id']}','$total','')");
        $order_id = mysqli_insert_id($conn);
        foreach($quantities as $food_id => $qty){
            if($qty>0){
                $price = mysqli_fetch_assoc(mysqli_query($conn,"SELECT price FROM foods WHERE id='$food_id'"))['price'];
                mysqli_query($conn,"INSERT INTO order_items (order_id,food_id,quantity,price) VALUES ('$order_id','$food_id','$qty','$price')");
            }
        }
    }
    header("Location: index.php");
    exit;
}
?>
