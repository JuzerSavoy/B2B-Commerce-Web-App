<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - B2B Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* General Styles */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #002b5c, #00509e);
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
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px 20px;
      background: linear-gradient(90deg, #00509e, #002b5c);
      color: #fff;
      min-height: 80vh;
    }

    .hero-text {
      max-width: 50%;
    }

    .hero-text h1 {
      font-size: 52px;
      font-weight: 600;
    }

    .hero-text p {
      font-size: 18px;
      line-height: 1.8;
      margin: 20px 0;
    }

    .hero-text .btn {
      font-size: 18px;
      font-weight: 500;
      padding: 10px 30px;
      background-color: #f0a500;
      border: none;
      color: #fff;
      transition: all 0.3s ease;
    }

    .hero-text .btn:hover {
      background-color: #c08000;
    }

    .hero-image img {
      max-width: 90%;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    /* Features Section */
    .features {
      padding: 60px 20px;
      background-color: #f4f4f9;
    }

    .features h2 {
      font-size: 36px;
      font-weight: 600;
      color: #00509e;
      margin-bottom: 30px;
      text-align: center;
    }

    .feature-card {
      background: #fff;
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 30px;
      transition: all 0.3s ease;
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .feature-card h3 {
      font-size: 22px;
      color: #333;
      margin-bottom: 15px;
    }

    .feature-card p {
      font-size: 16px;
      color: #555;
    }

    /* Call-to-Action Section */
    .cta {
      background: linear-gradient(90deg, #002b5c, #00509e);
      color: #fff;
      text-align: center;
      padding: 50px 20px;
    }

    .cta h2 {
      font-size: 32px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .cta .btn {
      font-size: 18px;
      font-weight: 500;
      padding: 10px 30px;
      background-color: #f0a500;
      border: none;
      color: #fff;
      transition: all 0.3s ease;
    }

    .cta .btn:hover {
      background-color: #c08000;
    }

    /* Footer */
    .footer {
      background-color: #002b5c;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 14px;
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
          <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
          
        </ul>
      </div>
    </div>
  </nav>
    
  <!-- Hero Section -->
<section class="hero" style="background: linear-gradient(to right, #0f2027, #203a43, #2c5364); color: #fff; padding: 80px 0;">
  <div class="container d-flex align-items-center justify-content-between flex-wrap">
    <!-- Left Content -->
    <div class="hero-text" style="max-width: 50%;">
      <h1 style="font-size: 3rem; font-weight: 700; line-height: 1.2; margin-bottom: 20px;">
        Empowering <span style="color: #00c6ff;">Businesses</span> Globally
      </h1>
      <p style="font-size: 1.2rem; margin-bottom: 30px; line-height: 1.6;">
        B2B Portal provides the best platform for buyers and suppliers to connect, collaborate, and grow. Experience seamless business solutions with us!
      </p>
      <a href="signup.php" class="btn btn-primary" style="padding: 12px 20px; font-size: 1rem; border-radius: 8px; background: #00c6ff; border: none; transition: transform 0.3s;">Get Started</a>
      
    </div>

    <!-- Right Content -->
    <div class="hero-illustration" style="max-width: 45%; text-align: center;">
      <img src="images/bml9vqf6ilufpxkwvobh.jpg" alt="Business Growth" 
        style="border-radius: 15px; max-width: 100%; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
      <div style="margin-top: 20px; font-size: 1rem;">
        <strong>Empowering businesses worldwide</strong>
      </div>
    </div>
  </div>
</section>




  <!-- Features Section -->
  <section class="features">
    <div class="container">
      <h2>Our Features</h2>
      <div class="row">
        <div class="col-md-4">
          <div class="feature-card">
            <h3>Global Connections</h3>
            <p>Expand your reach with our wide network of suppliers and buyers worldwide.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
          <h3>Easy to Use</h3>
          <p>Our platform is designed with simplicity and efficiency in mind, ensuring an easy user experience for buyers and suppliers alike.</p>
        </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
          <h3>Comprehensive Dashboard</h3>
          <p>Manage your business activities effortlessly with a centralized dashboard tailored to your needs.</p>
        </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Call-to-Action Section -->
  <section class="cta">
    <h2>Ready to Transform Your Business?</h2>
    <a href="signup.php" class="btn">Sign Up Now</a>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy; 2025 B2B Portal. All rights reserved. | <a href="#privacy">Privacy Policy</a> | <a href="#terms">Terms of Service</a></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
