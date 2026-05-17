<<<<<<< HEAD
<?php
session_start();
require_once 'config/layout.php';
renderPublicHead('Log In', 'login');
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
      max-width: 420px;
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
    .show-pw-row { display: flex; align-items: center; gap: 8px; margin-top: 6px; font-size: .85rem; color: var(--text-muted); }
    .show-pw-row input { cursor: pointer; }
    .auth-footer { text-align: center; margin-top: 18px; font-size: .88rem; color: var(--text-muted); }
    .auth-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
    .auth-footer a:hover { text-decoration: underline; }

    /* modal */
    .modal-overlay {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,.5);
      z-index: 1000;
      align-items: center; justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
      background: #fff; border-radius: 12px;
      width: 100%; max-width: 380px;
      box-shadow: 0 8px 32px rgba(0,0,0,.2);
      overflow: hidden;
    }
    .modal-head {
      background: var(--primary); color: #fff;
      padding: 14px 20px;
      display: flex; justify-content: space-between; align-items: center;
    }
    .modal-head h3 { font-size: 1rem; }
    .modal-close { background: none; border: none; color: #fff; font-size: 1.4rem; cursor: pointer; line-height: 1; }
    .modal-body { padding: 20px; }
  </style>
</head>
<body>
<?php renderPublicNav('login'); ?>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-card-header">
      <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
      <h2>Welcome Back</h2>
      <p>Sign in to your RMMC Library account</p>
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

      <form action="login_process.php" method="POST">
        <div class="form-group">
          <label class="form-label" for="username">Username or Email</label>
          <input class="form-input" type="text" id="username" name="username" required autocomplete="username">
        </div>
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input class="form-input" type="password" id="password" name="password" required autocomplete="current-password">
          <div class="show-pw-row">
            <input type="checkbox" id="showPw">
            <label for="showPw">Show password</label>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full" style="margin-top:4px;">
          <i class="fas fa-sign-in-alt"></i> Log In
        </button>
      </form>

      <div class="auth-footer" style="margin-top:14px;">
        <a href="#" id="forgotLink">Forgot password?</a>
      </div>
      <div class="auth-footer">
        Don't have an account? <a href="0.2.php">Register here</a>
      </div>
    </div>
  </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal-overlay" id="forgotModal" role="dialog" aria-modal="true" aria-labelledby="forgotTitle">
  <div class="modal-box">
    <div class="modal-head">
      <h3 id="forgotTitle"><i class="fas fa-key"></i> Forgot Password</h3>
      <button class="modal-close" id="closeModal" aria-label="Close">&times;</button>
    </div>
    <div class="modal-body">
      <p style="margin-bottom:14px;font-size:.9rem;color:var(--text-muted);">
        Enter your registered email and we'll send a reset link.
      </p>
      <form action="forgot_password_process.php" method="POST">
        <div class="form-group">
          <label class="form-label" for="forgotEmail">Email Address</label>
          <input class="form-input" type="email" id="forgotEmail" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Send Reset Link</button>
      </form>
    </div>
  </div>
</div>

<?php renderFooter(); ?>
<script>
  // show/hide password
  document.getElementById('showPw').addEventListener('change', function(){
    document.getElementById('password').type = this.checked ? 'text' : 'password';
  });
  // modal
  const modal = document.getElementById('forgotModal');
  document.getElementById('forgotLink').addEventListener('click', e => { e.preventDefault(); modal.classList.add('open'); });
  document.getElementById('closeModal').addEventListener('click', () => modal.classList.remove('open'));
  modal.addEventListener('click', e => { if(e.target === modal) modal.classList.remove('open'); });
</script>
</body>
</html>
=======
<?php session_start(); ?>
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

    /* Login Form */
    .login-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-top: 20px;
    }

    .login-container h2 {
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

    .btn-login {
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

    .btn-login:hover {
      background-color: var(--secondary-color);
    }

    .login-footer {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .login-footer a {
      color: var(--primary-color);
      text-decoration: none;
      cursor: pointer;
    }

    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: white;
      padding: 25px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      text-align: center;
      position: relative;
    }

    .modal-content h2 {
      margin-bottom: 20px;
      color: var(--primary-color);
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 20px;
      color: #555;
      cursor: pointer;
    }

    .btn-submit {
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

    .btn-submit:hover {
      background-color: var(--secondary-color);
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
        <a href="0.1.php" class="nav-item active">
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

      <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 20px auto; max-width: 400px; border-radius: 5px; text-align: center;">
          <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; margin: 20px auto; max-width: 400px; border-radius: 5px; text-align: center;">
          <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <!-- Login Form -->
      <div class="login-container">
        <h2>Login</h2>
        <form action="login_process.php" method="POST">
          <div class="form-group">
            <label for="username">Username or Email</label>
            <input type="text" id="username" name="username" required>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
          </div>
          <button type="submit" class="btn-login">Log In</button>
        </form>
        <div class="login-footer">
          <a id="forgotPasswordLink">Forgot Password?</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Forgot Password Modal -->
  <div id="forgotPasswordModal" class="modal">
    <div class="modal-content">
      <span class="close-btn" id="closeModal">&times;</span>
      <h2>Forgot Password</h2>
      <form action="forgot_password_process.php" method="POST">
        <div class="form-group">
          <label for="forgotEmail">Enter your Email</label>
          <input type="email" id="forgotEmail" name="email" required>
        </div>
        <button type="submit" class="btn-submit">Submit</button>
      </form>
    </div>
  </div>

  <script>
    // Get elements
    const forgotLink = document.getElementById('forgotPasswordLink');
    const modal = document.getElementById('forgotPasswordModal');
    const closeBtn = document.getElementById('closeModal');

    // Open modal
    forgotLink.addEventListener('click', () => {
      modal.style.display = 'flex';
    });

    // Close modal
    closeBtn.addEventListener('click', () => {
      modal.style.display = 'none';
    });

    // Close when clicking outside modal
    window.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.style.display = 'none';
      }
    });
  </script>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
