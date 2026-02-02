<?php
include 'db.php'; // Database connection
session_start();

// Check if user is logged in and is a buyer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.php");
    exit;
}

// Capture POST data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buyer_id = $_SESSION['user_id']; // Get the logged-in buyer's ID
    $product_id = $_POST['product_id']; // Product ID from the form
    $message = $_POST['message']; // Inquiry message from the form

    // Validate that the product exists
    $product_query = "SELECT product_id FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($product_query);

    if (!$stmt) {
        die("Product Query Failed: " . $conn->error);
    }

    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product_result = $stmt->get_result();

    if ($product_result->num_rows == 0) {
        echo "<p class='text-danger'>Error: Product not found.</p>";
        exit;
    }

    // Insert inquiry into the database
    $query = "INSERT INTO inquiries (product_id, buyer_id, message) 
              VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("Insert Query Failed: " . $conn->error);
    }

    $stmt->bind_param("iis", $product_id, $buyer_id, $message);

    if ($stmt->execute()) {
        echo "<p class='text-success'>Inquiry sent successfully!</p>";
    } else {
        echo "<p class='text-danger'>Error: " . $stmt->error . "</p>";
    }
}
?>
