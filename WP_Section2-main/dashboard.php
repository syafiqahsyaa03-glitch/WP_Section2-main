<?php
include "db.php";
session_start();

// Check hanya sekali, guna session yang konsisten
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Statistik
$totalProducts = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$totalOrders   = $conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'];
$totalUsers    = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='customer'")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT IFNULL(SUM(total),0) AS s FROM orders")->fetch_assoc()['s'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
    .sidebar {
      height: 100vh;
      background: linear-gradient(180deg, #343a40, #212529);
      padding-top: 30px;
      position: fixed;
      width: 170px;
    }
    .sidebar a {
      color: #adb5bd;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background-color: #495057;
      color: #fff;
      border-radius: 6px;
    }
    .stat-card {
      border-radius: 15px;
      color: white;
      padding: 25px;
      text-align: center;
      font-weight: bold;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .stat-card h2 { font-size: 32px; margin: 0; }
    .main-content {
      margin-left: 220px;
      padding: 30px;
    }
    .navbar-custom {
      background: #212529;
      color: white;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="col-md-2 sidebar">
    <h4 class="text-white text-center mb-4">Admin Panel</h4>
    <a href="dashboard.php"> Dashboard</a>
    <a href="products.php">Products</a>
    <a href="categories.php"> Categories</a>
    <a href="logout.php"> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="navbar-custom d-flex justify-content-between align-items-center">
      <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
      <span class="badge bg-secondary">Role: <?= $_SESSION['role'] ?></span>
    </div>

    <!-- Stats -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#007bff,#00c6ff);">
          <h2><?= $totalProducts ?></h2>
          <p>Total Products</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#28a745,#85dcb0);">
          <h2><?= $totalOrders ?></h2>
          <p>Total Orders</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#17a2b8,#6dd5ed);">
          <h2><?= $totalUsers ?></h2>
          <p>Total Users</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg,#ffc107,#ff9a00); color:#212529;">
          <h2>RM<?= number_format($totalRevenue, 2) ?></h2>
          <p>Total Revenue</p>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
<div class="row mt-5 justify-content-center text-center">
  <div class="col-md-3 mb-3">
    <a class="btn btn-outline-primary w-100 p-3" href="products.php">Manage Products</a>
  </div>
  <div class="col-md-3 mb-3">
    <a class="btn btn-outline-success w-100 p-3" href="categories.php">Manage Categories</a>
  </div>
</div>

  </div>
</body>
</html>
