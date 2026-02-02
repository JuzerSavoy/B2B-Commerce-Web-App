<?php
include 'db.php';
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ece9e6, #ffffff);
            font-family: 'Arial', sans-serif;
        }
        .navbar {
            background-color: #343a40;
            padding: 15px;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            transition: transform 0.3s ease-in-out;
            background: #fff;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }
        .card-header {
            font-size: 18px;
            font-weight: bold;
            background-color: #f8f9fa;
            border-bottom: 2px solid #007bff;
        }
        .dashboard-link {
            text-decoration: none;
            color: #333;
        }
        .dashboard-link:hover {
            color: #007bff;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="#">Admin Dashboard</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="logout-btn" href="logout.php">Logout</a>
            </li>
        </ul>
    </div>
</nav>

<!-- Dashboard Container -->
<div class="dashboard-container">
    <h2 class="text-center mb-4">Welcome, Admin</h2>
    <p class="text-center text-muted mb-5">Manage suppliers, buyers, orders, and products efficiently.</p>

    <!-- Overview Cards -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-3">
                <div class="card-header">Total Buyers</div>
                <div class="card-body text-center">
                    <h3 class="fw-bold">
                        <?php 
                        $buyer_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='buyer'")->fetch_assoc();
                        echo $buyer_count['total']; 
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card p-3">
                <div class="card-header">Total Suppliers</div>
                <div class="card-body text-center">
                    <h3 class="fw-bold">
                        <?php 
                        $supplier_count = $conn->query("SELECT COUNT(*) AS total FROM suppliers WHERE approved=1")->fetch_assoc();
                        echo $supplier_count['total']; 
                        ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <div class="card-header">Total Orders</div>
                <div class="card-body text-center">
                    <h3 class="fw-bold">
                        <?php 
                        $total_orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc();
                        echo $total_orders['total']; 
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Sections -->
    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <a href="admin_pending_suppliers.php" class="dashboard-link">
                <div class="card p-3">
                    <h5 class="text-center">Pending Supplier Approvals</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_registered_suppliers.php" class="dashboard-link">
                <div class="card p-3">
                    <h5 class="text-center">Registered Suppliers</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_registered_buyers.php" class="dashboard-link">
                <div class="card p-3">
                    <h5 class="text-center">Registered Buyers</h5>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mt-3">
        <div class="col-md-4">
            <a href="admin_products.php" class="dashboard-link">
                <div class="card p-3">
                    <h5 class="text-center">View All Products</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="admin_orders.php" class="dashboard-link">
                <div class="card p-3">
                    <h5 class="text-center"> Orders</h5>
                </div>
            </a>
        </div>
<div class="col-md-4">
        <a href="admin_inquiries.php" class="dashboard-link">
            <div class="card p-3">
                <h5 class="text-center">View Inquiries</h5>
            </div>
        </a>
    </div>
</div>
    </div>
</div>

</body>
</html>
