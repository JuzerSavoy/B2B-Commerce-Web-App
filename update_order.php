<?php
include 'db.php';
session_start();

// Ensure user is supplier
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['order_id']) && isset($_GET['status'])) {
    $order_id = $_GET['order_id'];
    $new_status = $_GET['status'];

    $update_query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $new_status, $order_id);

    if ($stmt->execute()) {
        header("Location: supplier_orders.php?success=Order updated");
    } else {
        header("Location: supplier_orders.php?error=Failed to update");
    }
} else {
    header("Location: supplier_orders.php");
}
?>
