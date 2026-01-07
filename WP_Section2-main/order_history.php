<?php
session_start();
include "db.php";

$user_id = 1;

// Ambil semua order user
$order_sql = "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY order_id ASC";
$order_result = mysqli_query($conn, $order_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order History</title>
  <link rel="stylesheet" href="history.css">
</head>
<body>
  <div class="history-wrapper">
    <h2 class="history-title">Order History</h2>

     <div class="bottom-nav">
  <a href="index.php" class="home-button">Home</a>
</div>




    <?php if (mysqli_num_rows($order_result) == 0): ?>
      <p class="no-results">No Item.</p>
    <?php else: ?>
      <?php while ($order = mysqli_fetch_assoc($order_result)): ?>
        <div class="order-box">
          <h3 class="order-id">Order #<?= $order['order_id'] ?></h3>
          <p><strong>Total:</strong> RM<?= number_format($order['total'], 2) ?></p>
          <p><strong>Shipping Address:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
          <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
          <p><strong>Date:</strong> <?= $order['created_at'] ?? 'N/A' ?></p>

          <?php
          // Ambil item untuk order ini
          $item_sql = "SELECT * FROM order_items WHERE order_id='{$order['order_id']}'";
          $item_result = mysqli_query($conn, $item_sql);
          ?>

          <?php while ($item = mysqli_fetch_assoc($item_result)): ?>
            <div class="cart-card">
              <img src="images/<?= htmlspecialchars($item['image']) ?>" 
                   alt="<?= htmlspecialchars($item['product_name']) ?>" 
                   class="product-img">
              <div class="cart-details">
                <p class="product-name"><?= htmlspecialchars($item['product_name']) ?></p>
                <p class="quantity">Quantity: <?= (int)$item['quantity'] ?></p>
                <p class="price">Price: RM<?= number_format((float)$item['price'], 2) ?></p>
                <p class="subtotal">Subtotal: RM<?= number_format((float)$item['price'] * (int)$item['quantity'], 2) ?></p>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>

</body>
</html>

