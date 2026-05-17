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
