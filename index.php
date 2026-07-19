<?php include 'config.php'; ?>
<h1>CodeAlpha Store</h1>
<a href="cart.php">View Cart</a> | <a href="login.php">Login</a><hr>

<?php
$result = mysqli_query($conn, "SELECT * FROM products");
while($row = mysqli_fetch_assoc($result)){
  echo "<div style='border:1px solid #ccc; padding:10px; margin:10px; width:200px; display:inline-block;'>";
  echo "<h3>".$row['name']."</h3>";
  echo "Rs.".$row['price']."<br>";
  echo "<a href='add_to_cart.php?id=".$row['id']."'>Add to Cart</a>";
  echo "</div>";
}
?>
