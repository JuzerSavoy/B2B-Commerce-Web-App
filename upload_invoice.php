<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['invoice'])) {
    $order_id = $_POST['order_id'];
    $supplier_id = $_SESSION['user_id'];

    // Ensure the uploads directory exists
    $upload_dir = "invoices/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Define file path
    $file_name = "invoice_" . time() . "_" . basename($_FILES['invoice']['name']);
    $file_path = $upload_dir . $file_name;

 // Fetch supplier_id from the product related to the order
$supplier_query = "SELECT p.supplier_id 
                   FROM orders o 
                   JOIN products p ON o.product_id = p.product_id 
                   WHERE o.order_id = ?";
$stmt_supplier = $conn->prepare($supplier_query);
$stmt_supplier->bind_param("i", $order_id);
$stmt_supplier->execute();
$result = $stmt_supplier->get_result();
$supplier = $result->fetch_assoc();
$supplier_id = $supplier['supplier_id'];
  
 // Move file
    if (move_uploaded_file($_FILES['invoice']['tmp_name'], $file_path)) {
        // Update order with invoice path
        $query = "UPDATE orders SET invoice_path = ? WHERE order_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("si", $file_path, $order_id);
        if ($stmt->execute()) {
            echo "<script>alert('Invoice uploaded successfully!'); window.location.href='supplier_orders.php';</script>";
        } else {
            echo "<script>alert('Database update failed.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('File upload failed.'); window.history.back();</script>";
    }
}
?>
