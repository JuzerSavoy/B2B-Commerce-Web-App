<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - B2B Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* General Styles */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f4f9;
      color: #333;
      margin: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Navbar */
    .navbar {
      background-color: #002b5c;
      padding: 15px 0;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      font-size: 28px;
      font-weight: 600;
      color: #fff !important;
    }

    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 400;
      margin-left: 15px;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #f0a500 !important;
    }

    /* Hero Section */
    .hero {
      background: linear-gradient(to right, #002b5c, #00509e);
      color: #fff;
      padding: 80px 20px;
      text-align: center;
    }

    .hero h1 {
      font-size: 48px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 18px;
      line-height: 1.8;
      max-width: 800px;
      margin: 0 auto;
    }

    /* About Section */
    .about-section {
      padding: 60px 20px;
      text-align: center;
    }

    .about-section h2 {
      font-size: 36px;
      font-weight: 600;
      margin-bottom: 20px;
      color: #00509e;
    }

    .about-section p {
      font-size: 18px;
      line-height: 1.8;
      max-width: 800px;
      margin: 0 auto;
      color: #555;
    }

    /* Features Section */
    .features-section {
      background-color: #f4f4f9;
      padding: 60px 20px;
      text-align: center;
    }

    .features-section h2 {
      font-size: 36px;
      font-weight: 600;
      margin-bottom: 30px;
      color: #00509e;
    }

    .features-section .feature {
      margin-bottom: 30px;
    }

    .features-section .feature h3 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #333;
    }

    .features-section .feature p {
      font-size: 16px;
      color: #555;
    }

    /* Footer */
    .footer {
      background-color: #002b5c;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 14px;
      margin-top: auto;
    }

    .footer a {
      color: #f0a500;
      text-decoration: none;
      font-weight: 500;
    }

    .footer a:hover {
      color: #fff;
    }
  </style>
</head>
<body>
  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="#">B2B Portal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to B2B Portal</h1>
    <p>Your trusted platform for seamless business connections. Simplify your B2B transactions and take your business to new heights with our innovative solutions.</p>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <h2>Who We Are</h2>
    <p>
      At B2B Portal, we specialize in bridging the gap between buyers and suppliers. Our mission is to create a platform that fosters business growth, builds trust, and streamlines operations.
      Join us and explore the endless possibilities for your business.
    </p>
  </section>

  <!-- Features Section -->
  <section class="features-section">
    <h2>Features</h2>
    <div class="container">
      <div class="row">
        <div class="col-md-4 feature">
          <h3>Easy to Use</h3>
          <p>Our platform is designed with simplicity and efficiency in mind, ensuring an easy user experience for buyers and suppliers alike.</p>
        </div>
        <div class="col-md-4 feature">
          <h3>Secure Transactions</h3>
          <p>Enjoy peace of mind with our secure payment system and trusted verification processes.</p>
        </div>
        <div class="col-md-4 feature">
          <h3>Comprehensive Dashboard</h3>
          <p>Manage your business activities effortlessly with a centralized dashboard tailored to your needs.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <p>&copy; 2025 B2B Portal. All rights reserved. | <a href="#privacy">Privacy Policy</a> | <a href="#terms">Terms of Service</a></p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
