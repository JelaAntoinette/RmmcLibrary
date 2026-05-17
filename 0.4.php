<<<<<<< HEAD
<?php
require_once 'config/layout.php';
renderPublicHead('Privacy & Policy', 'privacy');
?>
  <style>
    .content-page { max-width: 820px; margin: 0 auto; padding: 40px 24px; }
    .content-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,.08);
      padding: 32px;
      margin-bottom: 24px;
    }
    .content-card h1 { font-size: 1.6rem; color: var(--primary); margin-bottom: 6px; }
    .content-card .lead { color: var(--text-muted); margin-bottom: 24px; font-size: .95rem; }
    .policy-section { margin-bottom: 22px; }
    .policy-section h3 {
      font-size: 1rem;
      color: var(--primary);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .policy-section h3 i { color: var(--accent); }
    .policy-section p { color: #444; line-height: 1.75; }
  </style>
</head>
<body>
<?php renderPublicNav('privacy'); ?>

<div class="content-page">
  <div class="content-card">
    <h1><i class="fas fa-shield-alt" style="color:var(--accent);margin-right:8px;"></i>Privacy &amp; Policy</h1>
    <p class="lead">
      The RMMC Library is committed to protecting your privacy and handling your personal information responsibly.
    </p>

    <div class="policy-section">
      <h3><i class="fas fa-database"></i> 1. Information We Collect</h3>
      <p>We collect basic information such as your name, student ID, email address, contact details, and login credentials to provide you with access to library services.</p>
    </div>
    <div class="policy-section">
      <h3><i class="fas fa-cogs"></i> 2. Use of Information</h3>
      <p>Your information is used solely for managing your library account, tracking borrowed materials, sending notifications, and improving library services.</p>
    </div>
    <div class="policy-section">
      <h3><i class="fas fa-lock"></i> 3. Data Security</h3>
      <p>We implement strict security measures to protect your personal information against unauthorized access, misuse, or disclosure.</p>
    </div>
    <div class="policy-section">
      <h3><i class="fas fa-share-alt"></i> 4. Data Sharing</h3>
      <p>Your data will not be shared with third parties unless required by law or with your explicit consent.</p>
    </div>
    <div class="policy-section">
      <h3><i class="fas fa-user-check"></i> 5. User Responsibilities</h3>
      <p>Users are responsible for keeping their login credentials confidential and reporting any suspicious activity to library staff immediately.</p>
    </div>
    <div class="policy-section">
      <h3><i class="fas fa-sync-alt"></i> 6. Policy Updates</h3>
      <p>This policy may be updated periodically to reflect changes in library practices or legal requirements. Updates will be posted on this page.</p>
    </div>
  </div>
</div>

<?php renderFooter(); ?>
</body>
</html>
=======
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Management System - Privacy & Policy</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #1a252f;
      --light-bg: #ecf0f1;
      --dark-text: #2d3748;
      --light-text: #f7fafc;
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

    /* Sidebar */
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

    /* Main Content */
    .main-content {
      flex: 1;
      margin-left: 250px;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* Policy Section */
    .policy-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 800px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-top: 40px;
    }

    .policy-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--primary-color);
    }

    .policy-container h3 {
      margin-top: 20px;
      color: var(--secondary-color);
    }

    .policy-container p {
      margin-bottom: 15px;
      text-align: justify;
    }

    /* Responsive */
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
         <a href="0.0.php" class="nav-item">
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
        <a href="0.4.php" class="nav-item active">
          <i class="fas fa-user-shield"></i> Privacy & Policy
        </a>
        <a href="0.5.php" class="nav-item">
          <i class="fas fa-question-circle"></i> Help
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="policy-container">
        <h2>Privacy & Policy</h2>
        <p>
          The Ramon Magsaysay Memorial Colleges (RMMC) Library is committed to protecting your privacy and ensuring that your personal information is handled responsibly. This Privacy & Policy outlines how we collect, use, and safeguard your data when you use our Library Management System.
        </p>

        <h3>1. Information We Collect</h3>
        <p>
          We collect basic information such as your name, student ID, email address, contact details, and login credentials to provide you with access to library services.
        </p>

        <h3>2. Use of Information</h3>
        <p>
          Your information is used solely for managing your library account, tracking borrowed materials, sending notifications, and improving library services.
        </p>

        <h3>3. Data Security</h3>
        <p>
          We implement strict security measures to protect your personal information against unauthorized access, misuse, or disclosure.
        </p>

        <h3>4. Data Sharing</h3>
        <p>
          Your data will not be shared with third parties unless required by law or with your explicit consent.
        </p>

        <h3>5. User Responsibilities</h3>
        <p>
          Users are responsible for keeping their login credentials confidential and reporting any suspicious activity to library staff immediately.
        </p>

        <h3>6. Policy Updates</h3>
        <p>
          This policy may be updated periodically to reflect changes in library practices or legal requirements. Updates will be posted on this page.
        </p>
      </div>
    </div>
  </div>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
