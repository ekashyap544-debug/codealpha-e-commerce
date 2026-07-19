<?php 
include 'config.php';
$product_id = $_GET['id'];
$user_id = 1; // demo ke liye

mysqli_query($conn, "INSERT INTO cart(user_id, product_id, qty) VALUES($user_id, $product_id, 1)");
header("Location: index.php");
?>
