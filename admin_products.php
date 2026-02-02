<?php
include 'db.php';
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all products
$products = $conn->query("SELECT p.*, u.name AS supplier_name FROM products p JOIN users u ON p.supplier_id = u.user_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</nav>

 <!-- Products List -->
    <div class="card">
      <div class="card-header">All Products</div>
      <div class="card-body">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Product Name</th>
              <th>Description</th>
              <th>Price (₹)</th>
              <th>Stock</th>
              <th>Supplier Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $products->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td>₹<?= htmlspecialchars($row['price']) ?></td>
                <td><?= htmlspecialchars($row['stock']) ?></td>
                <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                <td>
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                    <button type="submit" name="remove_product" class="btn btn-danger btn-sm">Remove</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>


</body>
</html>
