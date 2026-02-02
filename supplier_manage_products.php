<?php
include 'db.php';
session_start();

// Check if user is logged in and is a supplier
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
    header("Location: login.php");
    exit;
}

// Fetch supplier's products
$supplier_id = $_SESSION['user_id'];
$products_query = "SELECT * FROM products WHERE supplier_id = '$supplier_id'";
$products_result = $conn->query($products_query);

// Handle product deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];
    $delete_query = "DELETE FROM products WHERE product_id = '$product_id'";
    if ($conn->query($delete_query) === TRUE) {
        $success_message = "Product deleted successfully!";
    } else {
        $error_message = "Error deleting product: " . $conn->error;
    }
}

// Handle product updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_product'])) {
    $product_id = $_POST['product_id'];
    $new_price = $_POST['price'];
    $new_stock = $_POST['stock'];
    $new_description = $_POST['description'];

    $update_query = "UPDATE products 
                     SET price = '$new_price', stock = '$new_stock', description = '$new_description' 
                     WHERE product_id = '$product_id' AND supplier_id = '$supplier_id'";
    if ($conn->query($update_query) === TRUE) {
        $success_message = "Product updated successfully!";
    } else {
        $error_message = "Error updating product: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Dashboard - Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #4CAF50;
            border: none;
        }
        .btn-primary:hover {
            background-color: #45a049;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Supplier Dashboard - Manage Products</h2>
        <div class="mt-4">
            <!-- Success and Error Messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?= $success_message ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?= $error_message ?></div>
            <?php endif; ?>

            <!-- Products Table -->
            <?php if ($products_result->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Price (₹)</th>
                            <th>Stock</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $products_result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td>₹<?= htmlspecialchars($row['price']) ?></td>
                                <td><?= htmlspecialchars($row['stock']) ?></td>
                                <td>
                                    <?php if ($row['image_path']): ?>
                                        <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="Product Image" style="max-width: 100px; max-height: 100px;">
                                    <?php else: ?>
                                        <p>No Image</p>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Update Product Form -->
                                    <form method="POST" class="mb-2">
                                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                        <div class="mb-2">
                                            <label for="price" class="form-label">Price (₹)</label>
                                            <input type="number" name="price" value="<?= $row['price'] ?>" class="form-control" required>
                                        </div>
                                        <div class="mb-2">
                                            <label for="stock" class="form-label">Stock</label>
                                            <input type="number" name="stock" value="<?= $row['stock'] ?>" class="form-control" required>
                                        </div>
                                        <div class="mb-2">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea name="description" class="form-control" rows="2" required><?= $row['description'] ?></textarea>
                                        </div>
                                        <button type="submit" name="update_product" class="btn btn-primary btn-sm">Update</button>
                                    </form>

                                    <!-- Delete Product Form -->
                                    <form method="POST">
                                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                        <button type="submit" name="delete_product" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center">You have not added any products yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
