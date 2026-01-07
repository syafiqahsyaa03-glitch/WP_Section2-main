<?php
session_start();
include "db.php";

$user_id = 1;
$order_id = $_GET['order_id'] ?? 1;


$result = mysqli_query($conn,
  "SELECT cart.product_id, cart.quantity, products.product_name, products.price, products.image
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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="checkout.css">
</head>
<body>
  <div class="checkout-wrapper">
    <h2 class="checkout-title">Checkout Summary</h2>

  
    <?php foreach ($items as $item): ?>
      <div class="cart-card">
        <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>" class="product-img">
        <div class="cart-details">
          <p class="product-name"><?php echo $item['product_name']; ?></p>
          <p>Quantity: <?php echo $item['quantity']; ?></p>
          <p>Price: RM<?php echo number_format($item['price'], 2); ?></p>
          <p>Subtotal: RM<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="checkout-summary">
      <p class="total-label">Subtotal: RM<?php echo number_format($total, 2); ?></p>
      <p class="total-label">Shipping: RM<?php echo number_format($shipping, 2); ?></p>
      <p class="total-price">Grand Total: RM<?php echo number_format($grand_total, 2); ?></p>
    </div>

  
   <form action="insert_test.php" method="post" class="checkout-form">

  <h3 class="form-title">Maklumat Penghantaran & Pembayaran</h3>

  <div class="form-group">
    <label for="address">Your Addresses:</label>
    <textarea name="address" placeholder="Example: No 12, Jalan Datu Musa, Samarahan" rows="3" required></textarea>
  </div>

  <div class="form-group">
    <label for="payment">Payment Method:</label>
    <select name="payment" required>
      <option value="">-- Choose --</option>
      <option value="Cash">Cash</option>
      <option value="Card">Card Credit/Debit</option>
      <option value="Online Banking">Online Banking</option>
    </select>
  </div>

  <div class="form-group" style="text-align: right;">
    <button type="submit" class="checkout-btn">Check Out (3)</button>
  </div>
</form>

</body>
</html>