<?php
include "db.php";
session_start();

// ADD PRODUCT
if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO products (product_name, price, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $_POST['product_name'], $_POST['price'], $_POST['image']);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// DELETE PRODUCT
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// GET PRODUCTS
$result = $conn->query("SELECT product_id, product_name, price, image FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f5f6f8; }
    .topbar { background:#2f343a; color:white; padding:12px 24px; display:flex; justify-content:space-between; align-items:center; }
    .page { padding:30px; }
    .form-control { background:#fafafa; }
    .table thead th { font-weight:600; }
    .table tbody tr:nth-child(odd) { background:#f3f3f3; }
    .product-img { width:60px; height:auto; border-radius:4px; }
    .btn-delete { background:#dc3545; color:white; border:none; padding:5px 12px; border-radius:5px; }
  </style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <h5 class="mb-0">Product List</h5>
  <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
</div>

<div class="page">

<!-- ADD PRODUCT FORM -->
<h5 class="mb-3">Add Product</h5>
<form method="POST" class="mb-4">
  <input class="form-control mb-3" name="product_name" placeholder="Product Name" required>
  <input class="form-control mb-3" type="number" step="0.01" name="price" placeholder="Price" required>
  <input class="form-control mb-3" name="image" placeholder="Image Path (e.g. images/men_tshirt.jpeg)">
  <button class="btn btn-primary" name="add">Add Product</button>
</form>

<!-- PRODUCT LIST -->
<h5 class="mb-3">All Products</h5>
<table class="table align-middle">
  <thead>
    <tr>
      <th>Image</th>
      <th>Name</th>
      <th>Price</th>
      <th style="width:120px;">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($result && $result->num_rows > 0) { ?>
      <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td>
            <?php if (!empty($row['image'])) { ?>
              <img src="images/<?= htmlspecialchars($row['image']) ?>" class="product-img" onerror="this.src='images/default.jpg'">
            <?php } else { ?>
              <span class="text-muted">No image</span>
            <?php } ?>
          </td>
          <td><?= htmlspecialchars($row['product_name']) ?></td>
          <td>RM<?= number_format((float)$row['price'], 2) ?></td>
          <td>
            <a href="?delete=<?= (int)$row['product_id'] ?>"
               class="btn-delete"
               onclick="return confirm('Delete this product?')">
               Delete
            </a>
          </td>
        </tr>
      <?php } ?>
    <?php } else { ?>
      <tr><td colspan="4">No products found</td></tr>
    <?php } ?>
  </tbody>
</table>

</div>
</body>
</html>
