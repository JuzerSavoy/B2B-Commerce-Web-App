<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buyer_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Fetch supplier_id & price from the products table using product_id
    $supplier_query = "SELECT supplier_id, price, stock FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($supplier_query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo "<p class='text-danger'>Product not found!</p>";
        exit;
    }

    $supplier_id = $product['supplier_id'];
    $price = $product['price'];
    $stock = $product['stock'];
    $total_price = $price * $quantity;

    // Check if enough stock is available
    if ($stock < $quantity) {
        echo "<p class='text-danger'>Not enough stock available!</p>";
        exit;
    }

    // Deduct stock automatically when order is placed
    $update_stock_query = "UPDATE products SET stock = stock - ? WHERE product_id = ?";
    $stmt_stock = $conn->prepare($update_stock_query);
    $stmt_stock->bind_param("ii", $quantity, $product_id);
    $stmt_stock->execute();

    if ($stmt_stock->affected_rows > 0) {
        // Now insert the order using supplier_id fetched from products table
        $query = "INSERT INTO orders (buyer_id, product_id, quantity, total_price) 
                  VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iiid", $buyer_id, $product_id, $quantity, $total_price);

        if ($stmt->execute()) {
            echo "<p class='text-success'>Order placed successfully!</p>";
        } else {
            echo "<p class='text-danger'>Error placing order.</p>";
        }
    } else {
        echo "<p class='text-danger'>Stock update failed!</p>";
    }
}
?>
