<?php
include "db.php";
session_start();

// Tambah kategori
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
}

// Padam kategori
if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Ambil kategori
$result = $conn->query("SELECT id, name FROM categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Categories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f5f6f8; }
    .topbar { background:#2f343a; color:white; padding:12px 24px; display:flex; justify-content:space-between; align-items:center; }
    .page { padding:30px; }
    .form-control { background:#fafafa; }
    .table thead th { font-weight:600; }
    .table tbody tr:nth-child(odd) { background:#f3f3f3; }
    .btn-delete { background:#dc3545; color:white; border:none; padding:5px 12px; border-radius:5px; }
  </style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <h5 class="mb-0">Manage Categories</h5>
  <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
</div>

<div class="page">

<!-- ADD CATEGORY -->
<h5 class="mb-3">Add Category</h5>
<form method="POST" class="mb-4">
  <input class="form-control mb-2" type="text" name="name" placeholder="Category Name" required>
  <button class="btn btn-success" type="submit" name="add">Add Category</button>
</form>

<!-- CATEGORY LIST -->
<h5 class="mb-3">Category List</h5>
<table class="table align-middle">
  <thead>
    <tr><th>Name</th><th style="width:120px;">Actions</th></tr>
  </thead>
  <tbody>
    <?php if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('Delete this category?')" style="display:inline;">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <button type="submit" name="delete" class="btn-delete">Delete</button>
            </form>
          </td>
        </tr>
    <?php } } else { ?>
        <tr><td colspan="2">No categories found</td></tr>
    <?php } ?>
  </tbody>
</table>

</div>
</body>
</html>
