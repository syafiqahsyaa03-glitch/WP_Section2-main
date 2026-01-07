<?php
session_start();
include "db.php";

$user_id = 1;

$result = mysqli_query($conn,
  "SELECT cart.product_id, cart.quantity, products.product_name, products.price
   FROM cart
   JOIN products ON cart.product_id = products.product_id
   WHERE cart.user_id = '$user_id'");

$total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = $row;
}

$shipping = 10.00;
$grand_total = $total + $shipping;
?>
<!DOCTYPE html>
<html>
<head><title>Checkout</title></head>
<body>
  <h2>Checkout Summary</h2>
  <ul>
    <?php foreach ($items as $item): ?>
      <li><?php echo $item['product_name']; ?> (x<?php echo $item['quantity']; ?>)</li>
    <?php endforeach; ?>
  </ul>
  <p>Subtotal: RM<?php echo number_format($total,2); ?></p>
  <p>Shipping: RM<?php echo number_format($shipping,2); ?></p>
  <p><strong>Grand Total: RM<?php echo number_format($grand_total,2); ?></strong></p>

  <form action="payment.php" method="post">
    <label>Addresses:</label><br>
    <textarea name="address" required></textarea><br>
    <label>Payment Method:</label><br>
    <select name="payment" required>
      <option value="Cash">Cash</option>
      <option value="Card">Card</option>
    </select><br><br>
    <button type="submit">Check Out (3)</button>
  </form>
</body>
</html>
