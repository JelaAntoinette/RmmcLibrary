<?php
session_start();
require_once 'config/layout.php';
renderPublicHead('Forgot Password', 'login');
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
    .auth-card-header h2 { font-size: 1.3rem; font-weight: 700; }
    .auth-card-header p  { font-size: .85rem; opacity: .8; margin-top: 4px; }
    .auth-card-body { padding: 28px 32px; }
    .auth-footer { text-align: center; margin-top: 18px; font-size: .88rem; color: var(--text-muted); }
    .auth-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
  </style>
</head>
<body>
<?php renderPublicNav('login'); ?>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-card-header">
      <h2><i class="fas fa-key"></i> Forgot Password</h2>
      <p>Enter your email to receive a reset link</p>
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

      <form action="forgot_password_process.php" method="POST">
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input class="form-input" type="email" id="email" name="email" required placeholder="you@example.com">
        </div>
        <button type="submit" class="btn btn-primary btn-full">
          <i class="fas fa-paper-plane"></i> Send Reset Link
        </button>
      </form>

      <div class="auth-footer">
        <a href="0.1.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
      </div>
    </div>
  </div>
</div>

<?php renderFooter(); ?>
</body>
</html>
