<<<<<<< HEAD
<?php
require_once 'config/layout.php';
renderPublicHead('Home', 'home');
?>
  <style>
    .hero {
      background: linear-gradient(135deg, var(--primary) 0%, #3d5a80 100%);
      color: #fff;
      padding: 80px 24px;
      text-align: center;
    }
    .hero img { width: 120px; height: 120px; object-fit: contain; border-radius: 50%; background: #fff; padding: 8px; margin-bottom: 20px; }
    .hero h1 { font-size: 2.2rem; font-weight: 700; margin-bottom: 8px; }
    .hero p  { font-size: 1.1rem; opacity: .85; margin-bottom: 28px; }
    .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .hero-btns a { padding: 12px 28px; border-radius: 8px; font-weight: 600; font-size: 1rem; text-decoration: none; transition: opacity .2s, transform .15s; }
    .hero-btns a:hover { opacity: .88; transform: translateY(-2px); }
    .btn-white { background: #fff; color: var(--primary); }
    .btn-outline-white { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,.7); }

    .features { max-width: 1100px; margin: 0 auto; padding: 60px 24px; }
    .features h2 { text-align: center; font-size: 1.6rem; color: var(--primary); margin-bottom: 36px; }
    .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; }
    .feature-card {
      background: #fff;
      border-radius: 12px;
      padding: 28px 20px;
      text-align: center;
      box-shadow: 0 4px 16px rgba(0,0,0,.07);
      transition: transform .2s, box-shadow .2s;
    }
    .feature-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
    .feature-icon {
      width: 60px; height: 60px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: #fff;
      font-size: 1.5rem;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px;
    }
    .feature-card h3 { font-size: 1rem; color: var(--primary); margin-bottom: 8px; }
    .feature-card p  { font-size: .88rem; color: var(--text-muted); }

    .cta-section {
      background: var(--primary);
      color: #fff;
      text-align: center;
      padding: 50px 24px;
    }
    .cta-section h2 { font-size: 1.6rem; margin-bottom: 12px; }
    .cta-section p  { opacity: .8; margin-bottom: 24px; }
  </style>
</head>
<body>
<?php renderPublicNav('home'); ?>

<!-- Hero -->
<section class="hero">
  <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
  <h1>Ramon Magsaysay Memorial Colleges</h1>
  <p>General Santos City — Library Management System</p>
  <div class="hero-btns">
    <a href="0.1.php" class="btn-white">Log In</a>
    <a href="0.2.php" class="btn-outline-white">Register</a>
  </div>
</section>

<!-- Features -->
<section class="features">
  <h2>What Our Library Offers</h2>
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon"><i class="fas fa-book"></i></div>
      <h3>Extensive Collection</h3>
      <p>Browse thousands of books, journals, and digital resources available to all members.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fas fa-search"></i></div>
      <h3>Easy Search</h3>
      <p>Find books instantly by title, author, ISBN, or category with our smart search.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fas fa-qrcode"></i></div>
      <h3>QR & Barcode</h3>
      <p>Scan QR codes and barcodes for quick book identification and borrowing.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fas fa-history"></i></div>
      <h3>Activity Tracking</h3>
      <p>Keep track of your borrowing history, due dates, and activity at a glance.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fas fa-envelope"></i></div>
      <h3>Messaging</h3>
      <p>Communicate directly with librarians and fellow members through the system.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fas fa-video"></i></div>
      <h3>Video Calls</h3>
      <p>Connect face-to-face with library staff for assistance and consultations.</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Ready to Get Started?</h2>
  <p>Join the RMMC Library community and access all resources today.</p>
  <a href="0.2.php" class="btn btn-accent" style="font-size:1rem;padding:12px 32px;">Create an Account</a>
</section>

<?php renderFooter(); ?>
</body>
</html>
=======
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Management System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #1a252f;
      --light-bg: #ecf0f1;
      --dark-text: #2d3748;
      --light-text: #f7fafc;
      --available-color: #28a745;
      --borrowed-color: #dc3545;
      --processing-color: #ffc107;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: var(--light-bg);
      color: var(--dark-text);
      line-height: 1.6;
    }

    .container {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar Styles */
    .sidebar {
      width: 250px;
      background-color: var(--primary-color);
      color: var(--light-text);
      padding: 20px 0;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      position: fixed;
      height: 100vh;
    }

    .sidebar-header {
      text-align: center;
      padding: 0 20px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar-header img {
      width: 80%;
      margin-bottom: 10px;
    }

    .sidebar-header h2 {
      color: white;
    }

    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 20px 0;
    }

    .nav-item {
      display: flex;
      align-items: center;
      padding: 12px 20px;
      color: var(--light-text);
      text-decoration: none;
      transition: all 0.3s;
    }

    .nav-item:hover {
      background-color: var(--secondary-color);
    }

    .nav-item i {
      margin-right: 10px;
      font-size: 18px;
    }

    /* Main Content Styles */
    .main-content {
      flex: 1;
      margin-left: 250px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .fitness-title {
      font-size: 35px;
      text-align: center;
      color: var(--primary-color);
    }

    .fitness-subtitle {
      text-align: center;
      color: var(--secondary-color);
    }

    .logos {
      width: 500px;
      margin-bottom: 20px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    /* Responsive Sidebar */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .main-content {
        margin-left: 0;
      }

      .sidebar-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
      }

      .nav-item {
        padding: 10px 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <img src="pictures/high_quality_logo.png" alt="Library Logo" class="logo">
        <h2>RMMC</h2>
      </div>
 <div class="sidebar-nav">
        <a href="0.0.php" class="nav-item active">
          <i class="fas fa-home"></i> Homepage
        </a>
        <a href="0.1.php" class="nav-item">
          <i class="fas fa-user"></i> Log In
        </a>
        <a href="0.2.php" class="nav-item">
          <i class="fas fa-user-plus"></i> Register
        </a>
        <a href="0.3.php" class="nav-item">
          <i class="fas fa-info-circle"></i> About
        </a>
        <a href="0.4.php" class="nav-item">
          <i class="fas fa-user-shield"></i> Privacy & Policy
        </a>
        <a href="0.5.php" class="nav-item">
          <i class="fas fa-question-circle"></i> Help
        </a>
      </div>
      
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <br>
                <br>

                        <br>

                                <br>
        <br>


      <h1 class="fitness-title">Ramon Magsaysay Memorial Colleges</h1>
      <h1 class="fitness-subtitle">General Santos City</h1>
      <img src="pictures/library-logo-design-abstract-vector-50857709-removebg-preview.png" 
           alt="school-logo" class="logos">
    </div>
  </div>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
