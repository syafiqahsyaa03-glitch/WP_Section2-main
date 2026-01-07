<?php
session_start();
include "db.php";

$user_id = 1;
$order_id = $_GET['order_id'] ?? 0;

$order_sql = "SELECT * FROM orders WHERE order_id='$order_id' AND user_id='$user_id'";
$order_result = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    echo "<p style='color:red'>Order not found.</p>";
    exit();
}

$item_sql = "SELECT * FROM order_items WHERE order_id='$order_id'";
$item_result = mysqli_query($conn, $item_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="confirmation.css">
</head>
<body>
  <div class="confirmation-wrapper">
    <h2 class="confirmation-title">Order Confirmation</h2>

    <div class="order-info">
      <p><strong>Order ID:</strong> <?= $order['order_id'] ?></p>
      <p><strong>Total:</strong> RM<?= number_format($order['total'], 2) ?></p>
      <p><strong>Shipping Address:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
      <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
    </div>

    <h3 class="items-title">Your Items</h3>

    <?php if (mysqli_num_rows($item_result) == 0): ?>
      <p style="color: red;">No Item.</p>
    <?php else: ?>
      <?php while ($item = mysqli_fetch_assoc($item_result)): ?>
        <div class="cart-card">
          <?php if (!empty($item['image'])): ?>
            <img src="images/<?= htmlspecialchars($item['image']) ?>" 
                 alt="<?= htmlspecialchars($item['product_name']) ?>" 
                 class="product-img">
          <?php endif; ?>
          <div class="cart-details">
            <p class="product-name"><?= htmlspecialchars($item['product_name']) ?></p>
            <p>Quantity: <?= (int)$item['quantity'] ?></p>
            <p>Price: RM<?= number_format((float)$item['price'], 2) ?></p>
            <p>Subtotal: RM<?= number_format((float)$item['price'] * (int)$item['quantity'], 2) ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>

    <div class="confirmation-summary">
      <p class="thank-you">Thank you!</p>
      <a href="order_history.php" class="checkout-btn">View Order History</a>
    </div>
  </div>
</body>
</html>
