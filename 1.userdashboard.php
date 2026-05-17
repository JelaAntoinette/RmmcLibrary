<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'config/layout.php';

requireLogin();

$db     = new Database();
$userId = $_SESSION['user_id'];

// Borrowing stats
$statsSql = "SELECT
    COUNT(*) as total_borrowed,
    SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
    SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as total_returned,
    SUM(CASE WHEN status = 'overdue'  THEN 1 ELSE 0 END) as overdue_books
    FROM borrowing_records WHERE user_id = ?";
$stats = $db->fetchOne($statsSql, [$userId]);

// Unread messages
$unreadSql = "SELECT COUNT(*) as cnt FROM messages WHERE recipient_id = ? AND is_read = 0";
$unread = (int)($db->fetchOne($unreadSql, [$userId])['cnt'] ?? 0);

// Recent borrowed books
$recentSql = "SELECT br.*, b.title, b.author
    FROM borrowing_records br
    JOIN books b ON br.book_id = b.id
    WHERE br.user_id = ?
    ORDER BY br.created_at DESC LIMIT 5";
$recentBooks = $db->fetchAll($recentSql, [$userId]);

$name = htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? 'Member');
$role = ucfirst(htmlspecialchars($_SESSION['role'] ?? 'student'));

renderPublicHead('Dashboard', '');
?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* override body font just in case */
    body { font-family: 'Open Sans', sans-serif; }

    .welcome-hero {
      background: linear-gradient(135deg, var(--primary) 0%, #3d5a80 100%);
      color: #fff;
      padding: 40px 32px;
      border-radius: 14px;
      margin-bottom: 28px;
      display: flex;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
    }
    .welcome-avatar {
      width: 80px; height: 80px;
      border-radius: 50%;
      background: rgba(255,255,255,.2);
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem;
      flex-shrink: 0;
    }
    .welcome-text h1 { font-size: 1.6rem; font-weight: 700; margin-bottom: 4px; }
    .welcome-text p  { opacity: .85; font-size: .95rem; }
    .welcome-text .role-badge {
      display: inline-block;
      background: rgba(255,255,255,.2);
      border-radius: 20px;
      padding: 3px 12px;
      font-size: .8rem;
      margin-top: 8px;
    }
    .welcome-logo {
      margin-left: auto;
      opacity: .25;
    }
    .welcome-logo img { width: 100px; height: 100px; object-fit: contain; }
    @media(max-width:600px){ .welcome-logo { display: none; } }

    .quick-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px; margin-bottom: 28px; }
    .quick-link {
      background: #fff;
      border-radius: 12px;
      padding: 20px 16px;
      text-align: center;
      text-decoration: none;
      color: var(--text);
      box-shadow: 0 3px 12px rgba(0,0,0,.07);
      transition: transform .2s, box-shadow .2s;
      border-top: 3px solid var(--accent);
    }
    .quick-link:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
    .quick-link i { font-size: 1.6rem; color: var(--accent); margin-bottom: 8px; display: block; }
    .quick-link span { font-size: .88rem; font-weight: 600; color: var(--primary); }
    .quick-link.green { border-top-color: var(--success); }
    .quick-link.green i { color: var(--success); }
    .quick-link.red   { border-top-color: var(--danger); }
    .quick-link.red i { color: var(--danger); }
    .quick-link.yellow{ border-top-color: var(--warning); }
    .quick-link.yellow i { color: var(--warning); }
  </style>
</head>
<body>
<?php renderDashNav('dashboard', $unread); ?>

<div class="page-wrapper">

  <!-- Welcome Hero -->
  <div class="welcome-hero">
    <div class="welcome-avatar"><i class="fas fa-user"></i></div>
    <div class="welcome-text">
      <h1>Welcome back, <?= $name ?>!</h1>
      <p>Here's a summary of your library activity.</p>
      <span class="role-badge"><i class="fas fa-id-badge"></i> <?= $role ?></span>
    </div>
    <div class="welcome-logo">
      <img src="pictures/high_quality_logo.png" alt="">
    </div>
  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;margin-bottom:28px;">
    <div class="stat-card" style="background:#fff;border-radius:10px;padding:20px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid var(--accent);">
      <div class="stat-value" style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $stats['total_borrowed'] ?: 0 ?></div>
      <div class="stat-label" style="font-size:.85rem;color:var(--text-muted);margin-top:4px;">Total Borrowed</div>
    </div>
    <div class="stat-card" style="background:#fff;border-radius:10px;padding:20px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid var(--success);">
      <div class="stat-value" style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $stats['currently_borrowed'] ?: 0 ?></div>
      <div class="stat-label" style="font-size:.85rem;color:var(--text-muted);margin-top:4px;">Currently Borrowed</div>
    </div>
    <div class="stat-card" style="background:#fff;border-radius:10px;padding:20px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid #17a2b8;">
      <div class="stat-value" style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $stats['total_returned'] ?: 0 ?></div>
      <div class="stat-label" style="font-size:.85rem;color:var(--text-muted);margin-top:4px;">Books Returned</div>
    </div>
    <div class="stat-card" style="background:#fff;border-radius:10px;padding:20px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid var(--danger);">
      <div class="stat-value" style="font-size:2rem;font-weight:700;color:<?= ($stats['overdue_books'] ?? 0) > 0 ? 'var(--danger)' : 'var(--primary)' ?>;"><?= $stats['overdue_books'] ?: 0 ?></div>
      <div class="stat-label" style="font-size:.85rem;color:var(--text-muted);margin-top:4px;">Overdue Books</div>
    </div>
    <div class="stat-card" style="background:#fff;border-radius:10px;padding:20px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid var(--warning);">
      <div class="stat-value" style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $unread ?></div>
      <div class="stat-label" style="font-size:.85rem;color:var(--text-muted);margin-top:4px;">Unread Messages</div>
    </div>
  </div>

  <!-- Quick Links -->
  <div class="quick-links">
    <a href="3.list.php" class="quick-link">
      <i class="fas fa-book"></i>
      <span>Browse Books</span>
    </a>
    <a href="2.account.php" class="quick-link">
      <i class="fas fa-user-circle"></i>
      <span>My Account</span>
    </a>
    <a href="4.messages.php" class="quick-link <?= $unread > 0 ? 'yellow' : '' ?>">
      <i class="fas fa-envelope"></i>
      <span>Messages<?= $unread > 0 ? " ($unread)" : '' ?></span>
    </a>
    <a href="5.history.php" class="quick-link green">
      <i class="fas fa-history"></i>
      <span>Activity History</span>
    </a>
    <a href="barcode_scanner.php" class="quick-link">
      <i class="fas fa-qrcode"></i>
      <span>Scan Barcode</span>
    </a>
  </div>

  <!-- Recent Borrowing -->
  <?php if (!empty($recentBooks)): ?>
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;display:flex;align-items:center;gap:10px;font-weight:600;">
      <i class="fas fa-book-open"></i> Recent Borrowing Activity
    </div>
    <div style="padding:0;overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:.9rem;">
        <thead>
          <tr style="background:#f8f9fa;">
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Book Title</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Author</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Due Date</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentBooks as $r): ?>
          <tr>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;"><?= htmlspecialchars($r['title']) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;color:var(--text-muted);"><?= htmlspecialchars($r['author']) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;"><?= date('M j, Y', strtotime($r['due_date'])) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;">
              <?php
                $sc = ['borrowed'=>'badge-info','returned'=>'badge-success','overdue'=>'badge-danger','renewed'=>'badge-warning'];
                $cls = $sc[$r['status']] ?? 'badge-secondary';
              ?>
              <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:.78rem;font-weight:600;" class="<?= $cls ?>">
                <?= ucfirst($r['status']) ?>
              </span>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <!-- School info footer card -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);padding:28px;text-align:center;margin-bottom:24px;">
    <img src="pictures/library-logo-design-abstract-vector-50857709-removebg-preview.png"
         alt="Library Logo"
         style="width:120px;height:120px;object-fit:contain;margin-bottom:12px;">
    <h2 style="color:var(--primary);font-size:1.2rem;margin-bottom:4px;">Ramon Magsaysay Memorial Colleges</h2>
    <p style="color:var(--text-muted);font-size:.9rem;">General Santos City — Library Management System</p>
  </div>

</div>

<?php renderFooter(); ?>
<style>
  .badge-info     { background:#d1ecf1;color:#0c5460; }
  .badge-success  { background:#d4edda;color:#155724; }
  .badge-danger   { background:#f8d7da;color:#721c24; }
  .badge-warning  { background:#fff3cd;color:#856404; }
  .badge-secondary{ background:#e2e3e5;color:#383d41; }
</style>
</body>
</html>
