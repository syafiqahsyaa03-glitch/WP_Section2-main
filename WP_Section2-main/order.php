<?php
include "db.php";
session_start();

// Pastikan hanya admin boleh masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// UPDATE STATUS
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    header("Location: orders.php");
    exit();
}

// DELETE ORDER
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM orders WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: orders.php");
    exit();
}

// Query orders + join users
$result = $conn->query("
    SELECT o.id, o.order_date, o.total, o.status, u.username 
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.user_id
    ORDER BY o.order_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">Manage Orders</span>
  <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
</nav>

<div class="container mt-4">
  <h4>Order List</h4>
  <table class="table table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>User</th>
        <th>Date</th>
        <th>Total (RM)</th>
        <th>Status</th>
        <th style="width:180px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><?= $row['order_date'] ?></td>
              <td><?= number_format($row['total'],2) ?></td>
              <td>
                <form method="POST" class="d-flex">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <select name="status" class="form-select form-select-sm me-2">
                    <option <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                    <option <?= $row['status']=='Processing'?'selected':'' ?>>Processing</option>
                    <option <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
                  </select>
                  <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
                </form>
              </td>
              <td>
                <a href="?delete=<?= $row['id'] ?>"
                   class="btn btn-danger btn-sm"
