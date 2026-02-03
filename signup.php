<?php
include 'db.php'; // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encrypt the password
    $role = $_POST['role'];

    $contact_details = $_POST[$role . '_contact'] ?? null;
    $address = $_POST[$role . '_address'] ?? null;

    // Check if email already exists (Using Prepared Statement)
    $email_check_query = "SELECT email FROM users WHERE email = ?";
    $stmt = $conn->prepare($email_check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo "<p class='text-danger'>Error: Email already registered. Try another email.</p>";
        exit;
    }
    $stmt->close();

    // Insert user data securely (only basic info in users table)
    $query = "INSERT INTO users (name, email, password, role) 
              VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    
    // Check if prepare succeeded
    if ($stmt === false) {
        die("<p class='text-danger'>Error preparing statement: " . $conn->error . "</p>");
    }
    
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;
        $stmt->close();

        if ($role == 'buyer') {
            $buyer_query = "INSERT INTO buyers (buyer_id, contact, address) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($buyer_query);
            
            // Check if prepare succeeded
            if ($stmt === false) {
                die("<p class='text-danger'>Error preparing buyer statement: " . $conn->error . "</p>");
            }
            
            // Fixed: Use $user_id, $contact_details, $address instead of undefined variables
            $stmt->bind_param("iss", $user_id, $contact_details, $address);
            $stmt->execute();
            $stmt->close();
            echo "<p class='text-success'>Buyer account created successfully! <a href='login.php'>Login here</a>.</p>";
            
        } elseif ($role == 'supplier') {
            $shop_name = $_POST['shop_name'];
            $gst_number = $_POST['gst'];
            $products = isset($_POST['products']) ? implode(', ', $_POST['products']) : '';

            $supplier_query = "INSERT INTO suppliers (supplier_id, shop_name, gst_number, contact, address, products) 
                               VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($supplier_query);
            
            // Check if prepare succeeded
            if ($stmt === false) {
                die("<p class='text-danger'>Error preparing supplier statement: " . $conn->error . "</p>");
            }
            
            // Fixed: Use $user_id, $contact_details instead of undefined variables
            $stmt->bind_param("isssss", $user_id, $shop_name, $gst_number, $contact_details, $address, $products);
            $stmt->execute();
            $stmt->close();
            echo "<p class='text-success'>Supplier account created! Awaiting admin approval.</p>";
        }
    } else {
        echo "<p class='text-danger'>Error creating user: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - B2B Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #002b5c, #00509e);
      color: #fff;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      margin: 0;
    }

    nav {
      background-color: rgba(0, 0, 0, 0.7);
      padding: 1rem;
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5);
      width: 100%;
    }

    .navbar-brand, .nav-link {
      color: #f0a500 !important;
      transition: color 0.3s;
    }

    .navbar-brand:hover, .nav-link:hover {
      color: #c08000 !important;
    }

    .card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      padding: 40px;
      border-radius: 25px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.7);
      color: #fff;
      border: none;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
    }

    .form-label {
      color: #fff;
      font-weight: bold;
      font-size: 1.1rem;
    }

    .form-control, .form-select {
      background: rgba(255, 255, 255, 0.85);
      border: none;
      box-shadow: none;
      font-size: 1rem;
      border-radius: 12px;
      padding: 12px;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      background: #fff;
      border: 1px solid #f0a500;
      box-shadow: 0 0 10px #f0a500;
    }

    .btn-success {
      background-color: #f0a500;
      border: none;
      padding: 12px;
      font-size: 1.1rem;
      border-radius: 12px;
      transition: all 0.3s ease;
    }

    .btn-success:hover {
      background-color: #c08000;
      transform: scale(1.05);
    }

    .form-check-label {
      color: #fff;
    }

    .alert-info {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
    }

    a {
      color: #f0a500;
      text-decoration: none;
      transition: color 0.3s;
    }

    a:hover {
      color: #c08000;
      text-decoration: underline;
    }

    .text-center {
      color: #fff;
    }

    h2 {
      color: #fff;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 30px;
    }
  </style>
  <script>
    function toggleRoleFields() {
      const role = document.getElementById('role').value;
      document.getElementById('buyer-fields').style.display = role === 'buyer' ? 'block' : 'none';
      document.getElementById('supplier-fields').style.display = role === 'supplier' ? 'block' : 'none';
    }
  </script>
</head>
<body>
  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.php">B2B Portal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="aboutus.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Signup Form -->
  <div class="container mt-4 d-flex justify-content-center">
    <div class="card col-md-6">
      <h2 class="text-center mb-4">Sign Up</h2>
      <form method="POST" action="">
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="role" class="form-label">Role</label>
          <select id="role" name="role" class="form-select" onchange="toggleRoleFields()" required>
            <option value="" disabled selected>Select Role</option>
            <option value="buyer">Buyer</option>
            <option value="supplier">Supplier</option>
          </select>
        </div>

        <!-- Buyer Fields -->
        <div id="buyer-fields" style="display: none;">
          <div class="mb-3">
            <label for="buyer_contact" class="form-label">Contact Number</label>
            <input type="text" id="buyer_contact" name="buyer_contact" class="form-control">
          </div>
          <div class="mb-3">
            <label for="buyer_address" class="form-label">Address</label>
            <textarea id="buyer_address" name="buyer_address" class="form-control" rows="2"></textarea>
          </div>
        </div>

        <!-- Supplier Fields -->
        <div id="supplier-fields" style="display: none;">
          <div class="mb-3">
            <label for="supplier_contact" class="form-label">Contact Number</label>
            <input type="text" id="supplier_contact" name="supplier_contact" class="form-control">
          </div>
          <div class="mb-3">
            <label for="shop_name" class="form-label">Shop Name</label>
            <input type="text" id="shop_name" name="shop_name" class="form-control">
          </div>
          <div class="mb-3">
            <label for="supplier_address" class="form-label">Shop Address</label>
            <textarea id="supplier_address" name="supplier_address" class="form-control" rows="3"></textarea>
          </div>
          
          <div class="mb-3">
            <label for="products" class="form-label">Products Offered</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Hydraulics and Pneumatics" id="product1">
              <label class="form-check-label" for="product1">Hydraulics and Pneumatics</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Couplings and Connectors" id="product2">
              <label class="form-check-label" for="product2">Couplings and Connectors</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Power Tools (Saws, Drills, etc.)" id="product3">
              <label class="form-check-label" for="product3">Power Tools (Saws, Drills, etc.)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Industrial Pipes (Steel, PVC, etc.)" id="product4">
              <label class="form-check-label" for="product4">Industrial Pipes (Steel, PVC, etc.)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Fasteners" id="product5">
              <label class="form-check-label" for="product5">Fasteners</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Pipe Fittings" id="product6">
              <label class="form-check-label" for="product6">Pipe Fittings</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Valves" id="product7">
              <label class="form-check-label" for="product7">Valves</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Filters" id="product8">
              <label class="form-check-label" for="product8">Filters</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Bearings" id="product9">
              <label class="form-check-label" for="product9">Bearings</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Adhesives and Sealants" id="product10">
              <label class="form-check-label" for="product10">Adhesives and Sealants</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="products[]" value="Safety and Maintenance" id="product11">
              <label class="form-check-label" for="product11">Safety and Maintenance</label>
            </div>
          </div>
          <div class="mb-3">
            <label for="gst" class="form-label">GST Number</label>
            <input type="text" id="gst" name="gst" class="form-control">
          </div>
          <div class="alert alert-info">
            <strong>Admin Contact:</strong>
            <p>Phone: 8939994952</p>
            <p>Email: juzersavoy10@gmail.com</p>
          </div>
        </div>

        <button type="submit" class="btn btn-success w-100">Sign Up</button>
      </form>
      <p class="text-center mt-3">
        Already have an account? <a href="login.php">Login here</a>.
      </p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
