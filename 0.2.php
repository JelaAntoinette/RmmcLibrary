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
