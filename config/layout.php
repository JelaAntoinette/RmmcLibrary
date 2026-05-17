<?php
/**
 * Shared layout helpers — navbar, head, and footer partials
 * RMMC Library Management System
 */

/**
 * Render the <head> block with shared styles.
 * $title  — page <title>
 * $active — which nav link is active: 'home'|'login'|'register'|'about'|'privacy'|'help'
 */
function renderPublicHead(string $title, string $active = ''): void { ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?> — RMMC Library</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary:   #2c3e50;
      --primary-d: #1a252f;
      --accent:    #3498db;
      --light-bg:  #f0f4f8;
      --white:     #ffffff;
      --text:      #2d3748;
      --text-muted:#6c757d;
      --border:    #dee2e6;
      --success:   #28a745;
      --danger:    #dc3545;
      --warning:   #ffc107;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Open Sans', sans-serif;
      background: var(--light-bg);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ── TOP NAVBAR ── */
    .topnav {
      background: var(--primary);
      position: sticky;
      top: 0;
      z-index: 900;
      box-shadow: 0 2px 8px rgba(0,0,0,.25);
    }
    .topnav-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
      display: flex;
      align-items: center;
      height: 64px;
      gap: 16px;
    }
    .topnav-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: #fff;
      font-weight: 700;
      font-size: 1.1rem;
      flex-shrink: 0;
    }
    .topnav-brand img {
      height: 40px;
      width: 40px;
      object-fit: contain;
      border-radius: 50%;
      background: #fff;
      padding: 2px;
    }
    .topnav-links {
      display: flex;
      align-items: center;
      gap: 4px;
      margin-left: auto;
      list-style: none;
    }
    .topnav-links a {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: 6px;
      color: rgba(255,255,255,.85);
      text-decoration: none;
      font-size: .9rem;
      font-weight: 500;
      transition: background .2s, color .2s;
      white-space: nowrap;
    }
    .topnav-links a:hover,
    .topnav-links a.active {
      background: rgba(255,255,255,.15);
      color: #fff;
    }
    .topnav-links a.active {
      background: var(--accent);
    }
    /* hamburger */
    .nav-toggle {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 1.4rem;
      cursor: pointer;
      margin-left: auto;
      padding: 6px;
    }
    @media (max-width: 768px) {
      .nav-toggle { display: block; }
      .topnav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 64px;
        left: 0; right: 0;
        background: var(--primary-d);
        padding: 12px 0;
        gap: 0;
      }
      .topnav-links.open { display: flex; }
      .topnav-links a { border-radius: 0; padding: 12px 24px; }
    }

    /* ── PAGE WRAPPER ── */
    .page-wrapper {
      flex: 1;
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
      padding: 32px 24px;
    }

    /* ── CARDS ── */
    .card {
      background: var(--white);
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,.08);
      overflow: hidden;
    }
    .card-header {
      background: var(--primary);
      color: #fff;
      padding: 18px 24px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .card-header h2, .card-header h3 { font-size: 1.1rem; font-weight: 600; }
    .card-body { padding: 24px; }

    /* ── ALERTS ── */
    .alert {
      padding: 12px 18px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: .95rem;
    }
    .alert-success { background: #d4edda; color: #155724; border-left: 4px solid var(--success); }
    .alert-danger  { background: #f8d7da; color: #721c24; border-left: 4px solid var(--danger); }

    /* ── FORMS ── */
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; margin-bottom: 6px; font-weight: 600; font-size: .9rem; color: #444; }
    .form-input {
      width: 100%;
      padding: 10px 14px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: 'Open Sans', sans-serif;
      font-size: .95rem;
      transition: border-color .2s, box-shadow .2s;
    }
    .form-input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(52,152,219,.15);
    }

    /* ── BUTTONS ── */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-family: 'Open Sans', sans-serif;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
      transition: opacity .2s, transform .1s;
      text-decoration: none;
    }
    .btn:hover { opacity: .88; transform: translateY(-1px); }
    .btn-primary   { background: var(--primary); color: #fff; }
    .btn-accent    { background: var(--accent);  color: #fff; }
    .btn-success   { background: var(--success); color: #fff; }
    .btn-danger    { background: var(--danger);  color: #fff; }
    .btn-secondary { background: #6c757d;        color: #fff; }
    .btn-full      { width: 100%; justify-content: center; }

    /* ── FOOTER ── */
    .site-footer {
      background: var(--primary);
      color: rgba(255,255,255,.7);
      text-align: center;
      padding: 16px 24px;
      font-size: .85rem;
      margin-top: auto;
    }
    .site-footer a { color: rgba(255,255,255,.9); text-decoration: none; }
  </style>
<?php }

/**
 * Render the public top navbar.
 */
function renderPublicNav(string $active = ''): void {
  $links = [
    ['href'=>'0.0.php',  'icon'=>'fa-home',        'label'=>'Home',            'key'=>'home'],
    ['href'=>'0.1.php',  'icon'=>'fa-sign-in-alt',  'label'=>'Log In',          'key'=>'login'],
    ['href'=>'0.2.php',  'icon'=>'fa-user-plus',    'label'=>'Register',        'key'=>'register'],
    ['href'=>'0.3.php',  'icon'=>'fa-info-circle',  'label'=>'About',           'key'=>'about'],
    ['href'=>'0.4.php',  'icon'=>'fa-shield-alt',   'label'=>'Privacy',         'key'=>'privacy'],
    ['href'=>'0.5.php',  'icon'=>'fa-question-circle','label'=>'Help',          'key'=>'help'],
  ];
  ?>
  <nav class="topnav" role="navigation" aria-label="Main navigation">
    <div class="topnav-inner">
      <a href="0.0.php" class="topnav-brand">
        <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
        <span>RMMC Library</span>
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
      </button>
      <ul class="topnav-links" id="navLinks" role="list">
        <?php foreach ($links as $l): ?>
          <li>
            <a href="<?= $l['href'] ?>" class="<?= $active === $l['key'] ? 'active' : '' ?>">
              <i class="fas <?= $l['icon'] ?>"></i> <?= $l['label'] ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
  <script>
    document.getElementById('navToggle').addEventListener('click', function(){
      document.getElementById('navLinks').classList.toggle('open');
    });
  </script>
<?php }

/**
 * Render the authenticated user top navbar (inside dashboard pages).
 */
function renderDashNav(string $active = '', int $unread = 0): void {
  $links = [
    ['href'=>'1.userdashboard.php','icon'=>'fa-home',        'label'=>'Dashboard',   'key'=>'dashboard'],
    ['href'=>'2.account.php',      'icon'=>'fa-user-circle', 'label'=>'Account',     'key'=>'account'],
    ['href'=>'3.list.php',         'icon'=>'fa-book',        'label'=>'Books',       'key'=>'books'],
    ['href'=>'4.messages.php',     'icon'=>'fa-envelope',    'label'=>'Messages',    'key'=>'messages', 'badge'=>$unread],
    ['href'=>'5.history.php',      'icon'=>'fa-history',     'label'=>'History',     'key'=>'history'],
    ['href'=>'logout.php',         'icon'=>'fa-sign-out-alt','label'=>'Logout',      'key'=>'logout'],
  ];
  $name = htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? 'User');
  ?>
  <nav class="topnav" role="navigation" aria-label="Dashboard navigation">
    <div class="topnav-inner">
      <a href="1.userdashboard.php" class="topnav-brand">
        <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
        <span>RMMC Library</span>
      </a>
      <span style="color:rgba(255,255,255,.6);font-size:.85rem;margin-left:8px;display:none;" id="userGreet">
        Hi, <?= $name ?>
      </span>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
      </button>
      <ul class="topnav-links" id="navLinks" role="list">
        <?php foreach ($links as $l): ?>
          <li>
            <a href="<?= $l['href'] ?>" class="<?= $active === $l['key'] ? 'active' : '' ?>" style="position:relative;">
              <i class="fas <?= $l['icon'] ?>"></i> <?= $l['label'] ?>
              <?php if (!empty($l['badge']) && $l['badge'] > 0): ?>
                <span style="position:absolute;top:2px;right:2px;background:#dc3545;color:#fff;border-radius:50%;width:16px;height:16px;font-size:.65rem;display:flex;align-items:center;justify-content:center;"><?= $l['badge'] ?></span>
              <?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
  <script>
    document.getElementById('navToggle').addEventListener('click', function(){
      document.getElementById('navLinks').classList.toggle('open');
    });
    // show greeting on wider screens
    if(window.innerWidth > 900) document.getElementById('userGreet').style.display='inline';
  </script>
<?php }

/**
 * Render the shared site footer.
 */
function renderFooter(): void { ?>
  <footer class="site-footer">
    &copy; <?= date('Y') ?> Ramon Magsaysay Memorial Colleges — Library Management System &nbsp;|&nbsp;
    <a href="0.3.php">About</a> &nbsp;|&nbsp; <a href="0.4.php">Privacy</a> &nbsp;|&nbsp; <a href="0.5.php">Help</a>
  </footer>
<?php }

/**
 * Shared dashboard page CSS (inner pages).
 */
function dashboardStyles(): void { ?>
<style>
  /* ── DASHBOARD LAYOUT ── */
  .dash-page { padding: 28px 0; }
  .dash-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .dash-title i { color: var(--accent); }

  /* stats row */
  .stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
    margin-bottom: 28px;
  }
  .stat-card {
    background: var(--white);
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,.07);
    text-align: center;
    border-top: 4px solid var(--accent);
  }
  .stat-card.green  { border-top-color: var(--success); }
  .stat-card.red    { border-top-color: var(--danger); }
  .stat-card.yellow { border-top-color: var(--warning); }
  .stat-value { font-size: 2rem; font-weight: 700; color: var(--primary); }
  .stat-label { font-size: .85rem; color: var(--text-muted); margin-top: 4px; }

  /* section card */
  .section-card {
    background: var(--white);
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,.07);
    margin-bottom: 24px;
    overflow: hidden;
  }
  .section-card-header {
    background: var(--primary);
    color: #fff;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
  }
  .section-card-body { padding: 20px; }

  /* table */
  .data-table { width: 100%; border-collapse: collapse; font-size: .9rem; }
  .data-table th, .data-table td { padding: 11px 14px; text-align: left; border-bottom: 1px solid #eee; }
  .data-table th { background: #f8f9fa; color: var(--primary); font-weight: 600; }
  .data-table tr:hover td { background: #f8f9fa; }
  .data-table-wrap { overflow-x: auto; }

  /* badges */
  .badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 600;
  }
  .badge-success  { background: #d4edda; color: #155724; }
  .badge-info     { background: #d1ecf1; color: #0c5460; }
  .badge-warning  { background: #fff3cd; color: #856404; }
  .badge-danger   { background: #f8d7da; color: #721c24; }
  .badge-secondary{ background: #e2e3e5; color: #383d41; }

  /* form inside card */
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  @media(max-width:600px){ .form-row { grid-template-columns: 1fr; } }
</style>
<?php }
