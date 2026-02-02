<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];

    // Update payment status
    $query = "UPDATE orders SET payment_status = 'Paid' WHERE order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        header("Location: buyer_orders.php");
        exit;
    } else {
        echo "<p class='text-danger'>Error updating payment status.</p>";
    }
}
?>
