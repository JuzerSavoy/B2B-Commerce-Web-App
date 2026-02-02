<?php
include 'db.php';
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch suppliers waiting for approval
$pending_suppliers = $conn->query("SELECT s.*, u.name, u.email FROM suppliers s JOIN users u ON s.user_id = u.user_id WHERE s.approved = 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Suppliers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="text-center">Pending Supplier Approvals</h2>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Shop Name</th>
                <th>GST Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $pending_suppliers->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['shop_name']) ?></td>
                <td><?= htmlspecialchars($row['gst_number']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="supplier_id" value="<?= $row['supplier_id'] ?>">
                        <button type="submit" name="approve_supplier" class="btn btn-success btn-sm">Approve</button>
                        <button type="submit" name="reject_supplier" class="btn btn-danger btn-sm">Reject</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
