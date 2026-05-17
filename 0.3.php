<<<<<<< HEAD
<?php
require_once 'config/layout.php';
renderPublicHead('About', 'about');
?>
  <style>
    .content-page { max-width: 820px; margin: 0 auto; padding: 40px 24px; }
    .content-page h1 { font-size: 1.8rem; color: var(--primary); margin-bottom: 6px; }
    .content-page .subtitle { color: var(--text-muted); margin-bottom: 28px; font-size: .95rem; }
    .content-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,.08);
      padding: 32px;
      margin-bottom: 24px;
    }
    .content-card p { margin-bottom: 14px; line-height: 1.75; color: #444; }
    .content-card p:last-child { margin-bottom: 0; }
    .about-banner {
      background: linear-gradient(135deg, var(--primary), #3d5a80);
      color: #fff;
      border-radius: 12px;
      padding: 32px;
      text-align: center;
      margin-bottom: 24px;
    }
    .about-banner img { width: 90px; height: 90px; border-radius: 50%; background: #fff; padding: 6px; margin-bottom: 14px; }
    .about-banner h2 { font-size: 1.4rem; margin-bottom: 6px; }
    .about-banner p  { opacity: .85; font-size: .95rem; }
  </style>
</head>
<body>
<?php renderPublicNav('about'); ?>

<div class="content-page">
  <div class="about-banner">
    <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
    <h2>About RMMC Library</h2>
    <p>Ramon Magsaysay Memorial Colleges — General Santos City</p>
  </div>

  <div class="content-card">
    <p>
      The Ramon Magsaysay Memorial Colleges (RMMC) Library is committed to providing quality resources and services
      that support the academic and research needs of students, faculty, and staff. As a vital part of the institution,
      the library serves as a hub for learning, discovery, and innovation.
    </p>
    <p>
      Our library houses an extensive collection of books, journals, digital resources, and research materials.
      It also provides access to online databases, e-books, and academic references to enhance learning experiences
      and promote independent study.
    </p>
    <p>
      Beyond resources, the RMMC Library offers a conducive environment for studying, group discussions,
      and collaborative projects. It is designed to nurture a culture of reading, critical thinking, and lifelong learning.
    </p>
    <p>
      With dedicated librarians and staff, the library continuously strives to adapt to technological advancements,
      ensuring that every user gains access to reliable information and efficient library services.
    </p>
  </div>

  <div style="text-align:center;">
    <a href="0.1.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Log In to Access Resources</a>
    &nbsp;
    <a href="0.2.php" class="btn btn-accent"><i class="fas fa-user-plus"></i> Register Now</a>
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
  <title>Library Management System - About</title>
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

    /* About Section */
    .about-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 800px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-top: 40px;
    }

    .about-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--primary-color);
    }

    .about-container p {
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
        <a href="0.3.php" class="nav-item active">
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
      <div class="about-container">


        <h2>About RMMC Library</h2>
        <p>
          The Ramon Magsaysay Memorial Colleges (RMMC) Library is committed to providing quality resources and services 
          that support the academic and research needs of students, faculty, and staff. As a vital part of the institution, 
          the library serves as a hub for learning, discovery, and innovation.
        </p>
        <p>
          Our library houses an extensive collection of books, journals, digital resources, and research materials. 
          It also provides access to online databases, e-books, and academic references to enhance learning experiences 
          and promote independent study.
        </p>
        <p>
          Beyond resources, the RMMC Library offers a conducive environment for studying, group discussions, 
          and collaborative projects. It is designed to nurture a culture of reading, critical thinking, and lifelong learning.
        </p>
        <p>
          With dedicated librarians and staff, the library continuously strives to adapt to technological advancements, 
          ensuring that every user gains access to reliable information and efficient library services.
        </p>
      </div>
    </div>
  </div>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
