<?php
require_once 'config/layout.php';
renderPublicHead('Help & Support', 'help');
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
    .help-section { margin-bottom: 24px; }
    .help-section h3 {
      font-size: 1rem;
      color: var(--primary);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      padding-bottom: 6px;
      border-bottom: 1px solid #eee;
    }
    .help-section ul { list-style: none; padding: 0; }
    .help-section ul li {
      padding: 7px 0;
      border-bottom: 1px solid #f5f5f5;
      color: #444;
      display: flex;
      align-items: flex-start;
      gap: 8px;
      font-size: .93rem;
    }
    .help-section ul li i { color: var(--accent); margin-top: 3px; flex-shrink: 0; }
    .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 12px; }
    .contact-item {
      background: var(--light-bg);
      border-radius: 8px;
      padding: 16px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .contact-item i { font-size: 1.3rem; color: var(--accent); }
    .contact-item span { font-size: .9rem; color: #444; }
  </style>
</head>
<body>
<?php renderPublicNav('help'); ?>

<div class="content-page">
  <div class="content-card">
    <h1><i class="fas fa-question-circle" style="color:var(--accent);margin-right:8px;"></i>Help &amp; Support</h1>
    <p class="lead">
      Welcome to the RMMC Library Management System Help page. Find guidance on how to use the system effectively.
    </p>

    <div class="help-section">
      <h3><i class="fas fa-user-graduate"></i> For Students</h3>
      <ul>
        <li><i class="fas fa-check-circle"></i> Register or log in to your account to access the library system.</li>
        <li><i class="fas fa-check-circle"></i> Search for books using the catalog search bar.</li>
        <li><i class="fas fa-check-circle"></i> Borrow, reserve, or renew books online.</li>
        <li><i class="fas fa-check-circle"></i> Check your borrowing history and due dates in your account dashboard.</li>
      </ul>
    </div>

    <div class="help-section">
      <h3><i class="fas fa-chalkboard-teacher"></i> For Faculty</h3>
      <ul>
        <li><i class="fas fa-check-circle"></i> Log in with your faculty account to manage course-related references.</li>
        <li><i class="fas fa-check-circle"></i> Request new books or resources for your classes.</li>
        <li><i class="fas fa-check-circle"></i> Access e-books and journals available to faculty members.</li>
      </ul>
    </div>

    <div class="help-section">
      <h3><i class="fas fa-tools"></i> For Staff</h3>
      <ul>
        <li><i class="fas fa-check-circle"></i> Manage student and faculty accounts through the admin dashboard.</li>
        <li><i class="fas fa-check-circle"></i> Update book inventory, track borrowing activities, and handle overdue items.</li>
        <li><i class="fas fa-check-circle"></i> Assist students and faculty with technical issues or account recovery.</li>
      </ul>
    </div>

    <div class="help-section">
      <h3><i class="fas fa-headset"></i> Contact Support</h3>
      <div class="contact-grid">
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <span>support@rmmclibrary.edu</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <span>(083) 123-4567</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>RMMC Library Help Desk</span>
        </div>
      </div>
    </div>
  </div>
</div>

<?php renderFooter(); ?>
</body>
</html>
