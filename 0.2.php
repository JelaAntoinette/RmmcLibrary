<<<<<<< HEAD
<?php
session_start();
require_once 'config/layout.php';
renderPublicHead('Register', 'register');
?>
  <style>
    .auth-wrap {
      min-height: calc(100vh - 64px - 52px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 16px;
    }
    .auth-card {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 6px 24px rgba(0,0,0,.1);
      width: 100%;
      max-width: 480px;
      overflow: hidden;
    }
    .auth-card-header {
      background: var(--primary);
      color: #fff;
      padding: 28px 32px 20px;
      text-align: center;
    }
    .auth-card-header img { width: 64px; height: 64px; border-radius: 50%; background: #fff; padding: 4px; margin-bottom: 10px; }
    .auth-card-header h2 { font-size: 1.3rem; font-weight: 700; }
    .auth-card-header p  { font-size: .85rem; opacity: .8; margin-top: 4px; }
    .auth-card-body { padding: 28px 32px; }
    .auth-footer { text-align: center; margin-top: 18px; font-size: .88rem; color: var(--text-muted); }
    .auth-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
    .auth-footer a:hover { text-decoration: underline; }
  </style>
</head>
<body>
<?php renderPublicNav('register'); ?>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-card-header">
      <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
      <h2>Create an Account</h2>
      <p>Join the RMMC Library community</p>
    </div>
    <div class="auth-card-body">

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>
      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <form action="register_process.php" method="POST">
        <div class="form-group">
          <label class="form-label" for="fullname">Full Name</label>
          <input class="form-input" type="text" id="fullname" name="fullname" required placeholder="e.g. Juan Dela Cruz">
        </div>
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input class="form-input" type="email" id="email" name="email" required placeholder="you@example.com">
        </div>
        <div class="form-group">
          <label class="form-label" for="username">Username</label>
          <input class="form-input" type="text" id="username" name="username" required placeholder="Choose a username">
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input class="form-input" type="password" id="password" name="password" required placeholder="At least 6 characters">
        </div>
        <div class="form-group">
          <label class="form-label" for="confirm_password">Confirm Password</label>
          <input class="form-input" type="password" id="confirm_password" name="confirm_password" required placeholder="Repeat your password">
        </div>
        <button type="submit" class="btn btn-primary btn-full" style="margin-top:4px;">
          <i class="fas fa-user-plus"></i> Register
        </button>
      </form>

      <div class="auth-footer">
        Already have an account? <a href="0.1.php">Log in here</a>
      </div>
    </div>
  </div>
</div>

<?php renderFooter(); ?>
</body>
</html>
=======
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Management System - Register</title>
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

    /* Register Form */
    .register-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-top: 40px;
    }

    .register-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--primary-color);
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .btn-register {
      width: 100%;
      padding: 12px;
      background-color: var(--primary-color);
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }

    .btn-register:hover {
      background-color: var(--secondary-color);
    }

    .register-footer {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .register-footer a {
      color: var(--primary-color);
      text-decoration: none;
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
        <a href="0.2.php" class="nav-item active">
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
      <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 20px auto; max-width: 450px; border-radius: 5px; text-align: center;">
          <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; margin: 20px auto; max-width: 450px; border-radius: 5px; text-align: center;">
          <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <!-- Register Form -->
      <div class="register-container">
        <h2>Create an Account</h2>
        <form action="register_process.php" method="POST">
          <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" required>
          </div>
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
          </div>
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
          </div>
          <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
          </div>
          <button type="submit" class="btn-register">Register</button>
        </form>
        <div class="register-footer">
          <p>Already have an account? <a href="0.1.php">Login here</a></p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
