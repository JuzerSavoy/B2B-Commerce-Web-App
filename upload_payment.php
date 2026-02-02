<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];

    // Handle file upload
    $target_dir = "uploads/payments/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["payment_proof"]["name"]);
    move_uploaded_file($_FILES["payment_proof"]["tmp_name"], $target_file);

    // Update database - store payment proof & update status to 'Paid'
    $query = "UPDATE orders SET payment_proof = ?, payment_status = 'Paid' WHERE order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $target_file, $order_id);

    if ($stmt->execute()) {
        header("Location: buyer_orders.php");
        exit;
    } else {
        echo "<p class='text-danger'>Error uploading proof.</p>";
    }
}
?>
