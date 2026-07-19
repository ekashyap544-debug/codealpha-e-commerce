<?php include 'config.php'; ?>
<h1>Your Cart</h1><a href="index.php">Back to Shop</a><hr>

<?php
$query = "SELECT c.id, p.name, p.price FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = 1";
$result = mysqli_query($conn, $query);
$total = 0;

while($row = mysqli_fetch_assoc($result)){
  echo $row['name']." - Rs.".$row['price']."<br>";
  $total += $row['price'];
}
echo "<hr><h3>Total: Rs.$total</h3>";
?>
