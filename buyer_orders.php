<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    die("Access Denied: You must be logged in as a Buyer.");
}

$buyer_id = $_SESSION['user_id'];

// Fetch Orders
$orders_query = "
    SELECT o.*, p.name AS product_name, s.shop_name AS supplier_name, 
           o.invoice_path, o.payment_proof, o.payment_status
    FROM orders o
    JOIN products p ON o.product_id = p.product_id
   JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE o.buyer_id = ?
    ORDER BY o.created_at DESC";

$stmt = $conn->prepare($orders_query);
$stmt_error = null;
if ($stmt === false) {
    $stmt_error = $conn->error;
}
$orders_rows = [];
if ($stmt) {
    $stmt->bind_param("i", $buyer_id);
    $stmt->execute();
    $orders_result = $stmt->get_result();
    if ($orders_result) {
        // mysqlnd available
        while ($row = $orders_result->fetch_assoc()) {
            $orders_rows[] = $row;
        }
    } else {
        // Fallback when mysqlnd is not installed: fetch via metadata/bind_result
        $meta = $stmt->result_metadata();
        if ($meta) {
            $fields = $meta->fetch_fields();
            $row = [];
            $bind = [];
            foreach ($fields as $field) {
                $row[$field->name] = null;
                $bind[] = &$row[$field->name];
            }
            call_user_func_array([$stmt, 'bind_result'], $bind);
            while ($stmt->fetch()) {
                $orders_rows[] = $row;
                // Re-init row refs for next fetch
                // Commented out to fix syntax error
                // $row = array_map(fn($v) => $v, $row);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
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
<div class="container">
    <h3 class="text-center mb-4">My Orders</h3>
    <?php if (!empty($stmt_error)): ?>
        <div class="alert alert-danger">Error loading orders: <?= htmlspecialchars($stmt_error) ?></div>
    <?php elseif (!empty($orders_rows)): ?>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th>Invoice</th>
                    <th>Payment Status</th>
                    <th>Upload Payment Proof</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders_rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td>₹<?= htmlspecialchars($row['total_price']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>

                        <!-- Invoice Section -->
                        <td class="text-center">
                            <?php if (!empty($row['invoice_path'])): ?>
                                <a href="<?= htmlspecialchars($row['invoice_path']) ?>" target="_blank" class="btn btn-sm btn-info">View Invoice</a>
                            <?php else: ?>
                                <span class="text-muted">Pending</span>
                            <?php endif; ?>
                        </td>

                        <!-- Payment Status Section -->
                        <td class="text-center">
                            <span class="badge bg-<?= 
                                ($row['payment_status'] == 'Paid') ? 'success' : 
                                (($row['payment_status'] == 'Processing') ? 'primary' : 'warning') 
                            ?>">
                                <?= htmlspecialchars($row['payment_status']) ?>
                            </span>
                        </td>

                        <!-- Payment Proof Section -->
                        <td class="text-center">
                            <?php if (!empty($row['payment_proof'])): ?>
                                <!-- View Payment Proof -->
                                <a href="<?= htmlspecialchars($row['payment_proof']) ?>" class="btn btn-info btn-sm" target="_blank">View Proof</a>
                            <?php elseif (!empty($row['invoice_path'])): ?>
                                <!-- Upload Payment Proof -->
                                <form method="POST" action="upload_payment.php" enctype="multipart/form-data" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                                    <input type="file" name="payment_proof" class="form-control form-control-sm mb-2" accept="image/*,application/pdf" required>
                                    <button type="submit" class="btn btn-primary btn-sm">Upload Proof</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">Pending</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">You have no orders placed yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
