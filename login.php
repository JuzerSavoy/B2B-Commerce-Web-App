<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Secure session handling
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'buyer') {
                header("Location: buyer_dashboard.php");
                exit;
            } elseif ($user['role'] == 'supplier') {
                $supplier_stmt = $conn->prepare("SELECT approved FROM suppliers WHERE user_id = ?");
                $supplier_stmt->bind_param("i", $user['user_id']);
                $supplier_stmt->execute();
                $supplier_result = $supplier_stmt->get_result();
                $supplier = $supplier_result->fetch_assoc();

                if ($supplier && $supplier['approved']) {
                    header("Location: supplier_dashboard.php");
                } else {
                    header("Location: waiting_for_approval.php");
                }
                exit;
            } elseif ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
                exit;
            }
        } else {
          echo "<p class='text-danger text-center mt-2 fw-bold fs-4'>Invalid Password</p>";

        }
    } else {
      echo "<p class='text-danger text-center mt-2 fw-bold fs-4'>User not found!</p>";

    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - B2B Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body {
  background: linear-gradient(135deg, #002b5c, #00509e);
  color: #fff;
  font-family: 'Poppins', sans-serif;
  height: 100vh;
  margin: 0;
}

nav {
 
  padding: 1rem;
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5);
  position: absolute;
  right: 0;
  top: 0;
  display: flex;
  justify-content: flex-end;
  width: 100%;
}

nav a {
  color: #f0a500;
  text-decoration: none;
  font-size: 1.2rem;
  margin-left: 20px;
  transition: color 0.3s;
}

nav a:hover {
  color: #c08000;
}

.login-container {
  width: 100%;
  max-width: 700px;
  padding: 60px;
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(15px);
  border-radius: 25px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.7);
  margin: auto;
  margin-top: 5%;
}

.login-container:hover {
  transform: translateY(-5px);
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
}

.form-label {
  font-weight: bold;
  font-size: 1.3rem;
}

.btn-primary {
  background-color: #f0a500;
  border: none;
  padding: 16px;
  font-size: 1.2rem;
  border-radius: 12px;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  background-color: #c08000;
  transform: scale(1.05);
}

a {
  color: #f0a500;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

.form-control {
  background: rgba(255, 255, 255, 0.85);
  border: none;
  box-shadow: none;
  font-size: 1.2rem;
  border-radius: 12px;
  padding: 16px;
  transition: all 0.3s ease;
}

.form-control:focus {
  background: #fff;
  border: 1px solid #f0a500;
  box-shadow: 0 0 10px #f0a500;
}

.form-heading {
  text-align: center;
  margin-bottom: 50px;
}

.form-heading h2 {
  font-size: 3rem;
  font-weight: 700;
}

.form-heading p {
  font-size: 1.5rem;
  color: #ddd;
}
</style>
</head>
<body>
  <nav>
    <a href="index.php">Home</a>
    <a href="aboutus.php">About</a>
    <a href="signup.php">Sign Up</a>
  </nav>
  <div class="login-container">
    <div class="form-heading">
      <h2>Welcome Back!</h2>
      <p>Login to your account and continue</p>
    </div>
    <form method="POST" action="">
      <div class="mb-4">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center mt-4">
      Don't have an account? <a href="signup.php">Sign Up here</a>.
    </p>
  </div>
</body>
</html>
