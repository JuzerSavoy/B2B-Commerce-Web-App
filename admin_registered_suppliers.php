<?php
include 'db.php';
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all approved suppliers
$approved_suppliers = $conn->query("SELECT s.*, u.name, u.email FROM suppliers s JOIN users u ON s.user_id = u.user_id WHERE s.approved = 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Suppliers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</nav>

 <!-- Registered Suppliers -->
    <div class="card">
      <div class="card-header">Registered Suppliers</div>
      <div class="card-body">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Shop Name</th>
              <th>GST Number</th>
              <th>Contact Details</th>
              <th>Address</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $approved_suppliers->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['shop_name']) ?></td>
                <td><?= htmlspecialchars($row['gst_number']) ?></td>
                <td><?= htmlspecialchars($row['contact_details']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

</body>
</html>
