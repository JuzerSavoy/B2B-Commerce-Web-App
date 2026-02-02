<?php
include 'db.php';
session_start();

// Check if user is logged in and is a supplier
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'supplier') {
    header("Location: login.php");
    exit;
}

// Fetch supplier's inquiries
$supplier_id = $_SESSION['user_id'];
$inquiries_query = "
    SELECT i.*, b.name AS buyer_name, p.name AS product_name 
    FROM inquiries i
    JOIN users b ON i.buyer_id = b.user_id
    JOIN products p ON i.product_id = p.product_id
    WHERE p.supplier_id = '$supplier_id'
    ORDER BY i.created_at DESC
";
$inquiries_result = $conn->query($inquiries_query);

// Handle inquiry response
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['respond_inquiry'])) {
    $inquiry_id = $_POST['inquiry_id'];
    $response = $_POST['response'];
    
    $update_query = "UPDATE inquiries SET response = ? WHERE inquiry_id = ?";
    $stmt = $conn->prepare($update_query);
    if ($stmt) {
        $stmt->bind_param("si", $response, $inquiry_id);
        if ($stmt->execute()) {
            $success_message = "Response sent successfully!";
        } else {
            $error_message = "Error sending response: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_message = "Error preparing query: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Inquiries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Inquiries</h1>
        <p class="text-center">View and respond to buyer inquiries.</p>

        <!-- Success and Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?= $success_message ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?= $error_message ?></div>
        <?php endif; ?>

        <!-- Inquiries List -->
        <?php if ($inquiries_result->num_rows > 0): ?>
            <?php while ($row = $inquiries_result->fetch_assoc()): ?>
                <div class="card p-3 mb-3">
                    <h5>Product: <?= htmlspecialchars($row['product_name']) ?></h5>
                    <p><strong>Buyer:</strong> <?= htmlspecialchars($row['buyer_name']) ?></p>
                    <p><strong>Message:</strong> <?= htmlspecialchars($row['message']) ?></p>
                    <p><strong>Response:</strong> <?= htmlspecialchars($row['response'] ?? 'No response yet') ?></p>

                    <!-- Response Form -->
                    <?php if (!$row['response']): ?>
                        <form method="POST" class="mt-3">
                            <input type="hidden" name="inquiry_id" value="<?= $row['inquiry_id'] ?>">
                            <textarea name="response" class="form-control mb-2" placeholder="Write your response here..." required></textarea>
                            <button type="submit" name="respond_inquiry" class="btn btn-primary">Send Response</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No inquiries found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
