<?php
include 'db.php';
session_start();

// Check if user is logged in and is a buyer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user_query = "SELECT name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($user_query);
$user_name = 'Buyer';
if ($stmt === false) {
    // If schema is still initializing, don't fatal-crash the whole page.
    $user_name = 'Buyer';
} else {
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user_data = $user_result->fetch_assoc();
$user_name = $user_data['name'];
}

// Pagination settings
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch products with pagination
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT p.*, u.name AS supplier_name
          FROM products p 
          JOIN users u ON p.supplier_id = u.user_id";
if (!empty($search)) {
    $query .= " WHERE p.name LIKE '%$search%' OR p.description LIKE '%$search%'";
}
$query .= " LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
if ($result === false) {
    $products_query_error = $conn->error;
    $result = null;
}

// Fallback image (used if image_path is missing/empty)
$fallback_image_path = '';
$uploads_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
if (is_dir($uploads_dir)) {
    $upload_files = glob($uploads_dir . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) ?: [];
    if (!empty($upload_files)) {
        $fallback_image_path = 'uploads/' . basename($upload_files[0]);
    }
}

// Get total number of products for pagination
$count_query = "SELECT COUNT(*) AS total FROM products";
if (!empty($search)) {
    $count_query .= " WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
}
$count_result = $conn->query($count_query);
$total_result = $count_result ? $count_result->fetch_assoc() : ['total' => 0];
$total_products = (int)($total_result['total'] ?? 0);
$total_pages = ceil($total_products / $limit);

// get inquiries
// Fetch buyer's inquiries
$buyer_id = $_SESSION['user_id'];
$inquiries_query = "
    SELECT i.*, p.name AS product_name, s.shop_name AS supplier_name, i.response 
    FROM inquiries i
    JOIN products p ON i.product_id = p.product_id
    JOIN suppliers s ON p.supplier_id = s.user_id
    WHERE i.buyer_id = ?
    ORDER BY i.created_at DESC";

$stmt = $conn->prepare($inquiries_query);
if ($stmt) {
    $stmt->bind_param("i", $buyer_id);
    $stmt->execute();
    $inquiries_result = $stmt->get_result();
} else {
    $inquiries_result = null;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buyer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .product-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
    background: white;
    padding: 15px;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}
    .product-card img {
      max-height: 200px;
      width: 100%;
      object-fit: contain;
    }
    .product-card h5 {
      margin-bottom: 10px;
    }
    .product-card p {
      margin: 5px 0;
    }
    .btn-container {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 10px;
}
    .modal img {
      max-width: 100%;
      height: auto;
    }
    .welcome-message {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .pagination .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}
.pagination .page-link {
    color: #007bff;
    transition: background-color 0.3s ease-in-out;
}
.pagination .page-link:hover {
    background-color: #0056b3;
    color: white;
}

  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">B2B Marketplace</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
       

          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Tabs -->
  <ul class="nav nav-tabs">
      <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#products">Products</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#inquiries">My Inquiries</a>
      </li>
      <li class="nav-item">
                        <a class="nav-link" href="buyer_orders.php">My orders</a>
                    </li>

    </ul>

    <div class="tab-content mt-4">
      <!-- Products Tab -->
      <div id="products" class="tab-pane fade show active">

      <div class="container mt-5">
  <div class="welcome-message">
            <h2>Welcome, <?= htmlspecialchars($user_name) ?>! 👋</h2>
            <p>Browse our marketplace and connect with suppliers.</p>
        </div>

    <!-- Search Bar -->
    <div class="mb-4">
      <form method="GET" action="">
        <div class="input-group">
          <input type="text" name="search" class="form-control" placeholder="Search for products..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
          <button type="submit" class="btn btn-primary">Search</button>
        </div>
      </form>
    </div>

    <!-- Product Listings -->
    <div class="row">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="col-md-4">
            <div class="product-card">
              <img src="<?= htmlspecialchars((($row['image_path'] ?? $fallback_image_path) ?: '')) ?>" alt="Product Image">
              <h5><?= htmlspecialchars($row['name']) ?></h5>
              <p><?= htmlspecialchars($row['description']) ?></p>
              <p><strong>Price:</strong> ₹<?= htmlspecialchars($row['price']) ?></p>
              <p><strong>Stock:</strong> <?= htmlspecialchars($row['stock']) ?></p>
              <p><strong>Supplier:</strong> <?= htmlspecialchars($row['supplier_name']) ?></p>

              <div class="btn-container">
                <!-- Inquiry Button -->
                <button class="btn btn-success btn-sm" onclick="openInquiryModal(<?= $row['product_id'] ?>, '<?= htmlspecialchars($row['name']) ?>', <?= $row['supplier_id'] ?>)">
                    Send Inquiry
                </button>

                <!-- Order Button -->
                <button class="btn btn-primary btn-sm" onclick="openOrderModal(<?= $row['product_id'] ?>, '<?= htmlspecialchars($row['name']) ?>', <?= $row['price'] ?>, <?= $row['stock'] ?>)">
                    Order Now
                </button>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <?php if (!empty($products_query_error)): ?>
          <p class="text-center text-danger">Error loading products: <?= htmlspecialchars($products_query_error) ?></p>
        <?php else: ?>
        <p class="text-center">No products found.</p>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  

  <!-- Inquiry Modal -->
  <div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Send Inquiry</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="inquiryForm" method="POST" action="send_inquiry.php">
            <input type="hidden" id="inquiry_product_id" name="product_id">
            <input type="hidden" id="inquiry_supplier_id" name="supplier_id">

            <div class="mb-3">
              <label for="inquiry_product_name" class="form-label">Product Name</label>
              <input type="text" id="inquiry_product_name" class="form-control" disabled>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea id="message" name="message" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Send Inquiry</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  
  <!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderModalLabel">Place Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="orderForm" method="POST" action="place_order.php">
                    <input type="hidden" id="order_product_id" name="product_id">
                    <input type="hidden" id="order_supplier_id" name="supplier_id">
                    
                    <div class="mb-3">
                        <label for="order_product_name" class="form-label">Product Name</label>
                        <input type="text" id="order_product_name" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="order_price" class="form-label">Price</label>
                        <input type="text" id="order_price" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Confirm Order</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<nav>
          <ul class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
              <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      </div>

      <!-- Inquiries Tab -->
      <div id="inquiries" class="tab-pane fade">
    <h3 class="text-center mb-3">My Inquiries</h3>

    <?php if ($inquiries_result && $inquiries_result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Supplier</th>
                    <th>Inquiry Message</th>
                    <th>Response</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $inquiries_result->fetch_assoc()): ?>
    <tr class="<?= (!empty($row['response']) && isset($row['read_status']) && $row['read_status'] == 'unread') ? 'table-warning' : '' ?>">

                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                        <td><?= htmlspecialchars($row['message']) ?></td>
                        <td>
                            <?= !empty($row['response']) ? htmlspecialchars($row['response']) : '<span class="text-muted">No response yet</span>' ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No inquiries found.</p>
    <?php endif; ?>
</div>

<!-- Orders Tab -->
<div id="orders" class="tab-pane fade">
    <h3 class="text-center">My Orders</h3>
    <?php
    $buyer_id = $_SESSION['user_id'];
    $orders_query = "
        SELECT o.*, p.name AS product_name, s.shop_name AS supplier_name
        FROM orders o
        JOIN products p ON o.product_id = p.product_id
        JOIN suppliers s ON p.supplier_id = s.user_id
        WHERE o.buyer_id = '$buyer_id'
        ORDER BY o.created_at DESC";
    $orders_result = $conn->query($orders_query);

    if ($orders_result->num_rows > 0): ?>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th>Invoice Status</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $orders_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td>₹<?= htmlspecialchars($row['total_price']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        
                        <td>
                            <?php if ($row['invoice_path']): ?>
                                <span class="badge bg-success">Invoiced</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['invoice_path']): ?>
                                <a href="<?= htmlspecialchars($row['invoice_path']) ?>" target="_blank" class="btn btn-sm btn-info">View Invoice</a>
                            <?php else: ?>
                                <span class="text-muted">Not Available</span>
                            <?php endif; ?>
                        </td>
                        
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">You have no orders placed yet.</p>
    <?php endif; ?>
</div>


<script>
    function openInquiryModal(productId, productName, supplierId) {
        document.getElementById("inquiry_product_id").value = productId;
        document.getElementById("inquiry_supplier_id").value = supplierId;
        document.getElementById("inquiry_product_name").value = productName; // Use `.value` instead of `.innerText`

        var inquiryModal = new bootstrap.Modal(document.getElementById("inquiryModal"));
        inquiryModal.show();
    }

    function openOrderModal(productId, productName, price) {
        document.getElementById("order_product_id").value = productId;
        document.getElementById("order_product_name").value = productName; // Use `.value` instead of `.innerText`
        document.getElementById("order_price").value = "₹" + price; // Use `.value` instead of `.innerText`

        var orderModal = new bootstrap.Modal(document.getElementById("orderModal"));
        orderModal.show();
    }
</script>
</body>
</html>
