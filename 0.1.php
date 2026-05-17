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
