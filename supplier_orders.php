<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
    header("Location: login.php");
    exit;
}

$supplier_id = $_SESSION['user_id']; // Get the logged-in supplier's ID

// Fetch orders once and store results
$query = "SELECT o.*, p.name AS product_name, u.name AS buyer_name, 
                 o.invoice_path, o.payment_proof, o.payment_status
          FROM orders o
          JOIN products p ON o.product_id = p.product_id
          JOIN users u ON o.buyer_id = u.user_id
          WHERE p.supplier_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $supplier_id);
$stmt->execute();
$result = $stmt->get_result();

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $update_query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt_update = $conn->prepare($update_query);
    $stmt_update->bind_param("si", $status, $order_id);
    $stmt_update->execute();
    header("Location: supplier_orders.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .table {
            background-color: white;
        }
        .badge {
            padding: 8px;
            font-size: 14px;
        }
    </style>
</head>
<body>
   <!-- Supplier Orders Section -->
<div class="container mt-5">
    <h2 class="text-center">Manage Orders</h2>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Buyer</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th>Upload Invoice</th>
                    <th>Payment Status</th>
                    <th>Payment Proof</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['buyer_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td>₹<?= htmlspecialchars($row['total_price']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>

                        <!-- Upload Invoice -->
                        <td class="text-center">
                            <?php if ($row['invoice_path']): ?>
                                <a href="<?= htmlspecialchars($row['invoice_path']) ?>" target="_blank" class="btn btn-info btn-sm">View Invoice</a>
                            <?php else: ?>
                                <form method="POST" action="upload_invoice.php" enctype="multipart/form-data" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                                    <input type="file" name="invoice" accept="application/pdf" required class="form-control form-control-sm mb-2">
                                    <button type="submit" class="btn btn-primary btn-sm">Upload</button>
                                </form>
                            <?php endif; ?>
                        </td>

                        <!-- Payment Status -->
                        <td class="text-center">
                            <span class="badge bg-<?= $row['payment_status'] == 'Pending' ? 'warning' : 'success' ?>">
                                <?= htmlspecialchars($row['payment_status']) ?>
                            </span>
                        </td>

                        <!-- Payment Proof -->
                        <td class="text-center">
                            <?php if (!empty($row['payment_proof'])): ?>
                                <a href="<?= htmlspecialchars($row['payment_proof']) ?>" class="btn btn-info btn-sm" target="_blank">View Payment Proof</a>
                            <?php else: ?>
                                <span class="text-muted">Not Available</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No orders received yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
