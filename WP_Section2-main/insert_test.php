<?php
session_start();
include "db.php";

$user_id = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $payment = $_POST['payment'];

    $result = mysqli_query($conn,
      "SELECT cart.product_id, cart.quantity, products.product_name, products.price, products.image
       FROM cart
       JOIN products ON cart.product_id = products.product_id
       WHERE cart.user_id = '$user_id'");

    $items = [];
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
        $items[] = $row;
    }

    $shipping = 10.00;
    $grand_total = $total + $shipping;

    $order_sql = "INSERT INTO orders (user_id, total, shipping_address, payment_method)
                  VALUES ('$user_id','$grand_total','$address','$payment')";
    mysqli_query($conn, $order_sql);
    $order_id = mysqli_insert_id($conn);

   foreach ($items as $item) {
    $item_sql = "INSERT INTO order_items (order_id, product_name, quantity, price, image)
                 VALUES ('$order_id','{$item['product_name']}','{$item['quantity']}','{$item['price']}','{$item['image']}')";
    mysqli_query($conn, $item_sql);
}

    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

    header("Location: confirmation.php?order_id=$order_id");
    exit();
}
?>

