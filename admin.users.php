<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['username'])) { header('Location: 0.1.php'); exit(); }
if (($_SESSION['role'] ?? '') !== 'admin') { header('Location: 1.userdashboard.php'); exit(); }

$db = new Database();
$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT id, username, email, phone, fullname, role, is_active, created_at FROM users";
if ($q !== '') {
    $sql .= " WHERE username LIKE ? OR email LIKE ? OR phone LIKE ? OR fullname LIKE ? OR role LIKE ?";
    $like = "%{$q}%"; $params = [$like, $like, $like, $like, $like];
}
$sql .= " ORDER BY created_at DESC LIMIT 200";
$rows = $db->fetchAll($sql, $params) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Users</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body{font-family:Arial,sans-serif;background:#ecf0f1;color:#2d3748;margin:0}
    .layout{display:flex;min-height:100vh}
    .sidebar{width:260px;background:#2c3e50;color:#f7fafc;padding:20px 0;position:fixed;height:100vh}
    .nav a{display:block;color:#f7fafc;text-decoration:none;padding:12px 20px}
    .nav a:hover{background:#1a252f}
    .content{margin-left:260px;padding:20px}
    .title{background:#2c3e50;color:#fff;padding:12px;border-radius:6px;margin-bottom:16px}
    .card{background:#fff;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,.08);padding:16px}
    .toolbar{display:flex;gap:8px;align-items:center;margin-bottom:10px}
    .toolbar input{padding:10px;border:1px solid #ccc;border-radius:6px;flex:1}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px 12px;border-bottom:1px solid #e5e7eb;text-align:left}
    th{font-size:12px;text-transform:uppercase;opacity:.7}
    .badge{padding:3px 8px;border-radius:999px;font-size:12px;color:#fff}
    .ok{background:#10b981}.off{background:#ef4444}
  </style>
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <div style="padding:0 20px 12px;font-weight:bold">Admin</div>
      <div class="nav">
        <a href="admin.dashboard.php"><i class="fas fa-gauge"></i> Dashboard</a>
        <a href="admin.users.php"><i class="fas fa-users"></i> Users</a>
        <a href="admin.books.php"><i class="fas fa-book"></i> Books</a>
        <a href="admin.transactions.php"><i class="fas fa-exchange-alt"></i> Transactions</a>
        <a href="admin.messages.php"><i class="fas fa-envelope"></i> Messages</a>
        <a href="admin.reports.php"><i class="fas fa-file-alt"></i> Reports</a>
        <a href="admin.settings.php"><i class="fas fa-gear"></i> Settings</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
    <div class="content">
      <div class="title">Users</div>
      <div class="card">
        <form class="toolbar" method="get">
          <input type="text" name="q" placeholder="Search users (name, username, email, role)" value="<?= htmlspecialchars($q) ?>"/>
          <button type="submit" style="padding:10px 14px;border:0;background:#2c3e50;color:#fff;border-radius:6px"><i class="fas fa-search"></i></button>
        </form>
        <div style="overflow:auto">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Full name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($rows)): ?>
                <tr><td colspan="8" style="opacity:.7">No records</td></tr>
              <?php else: foreach ($rows as $r): ?>
                <tr>
                  <td><?= (int)$r['id'] ?></td>
                  <td><?= htmlspecialchars($r['fullname']) ?></td>
                  <td><?= htmlspecialchars($r['username']) ?></td>
                  <td><?= htmlspecialchars($r['email']) ?></td>
                  <td>
                    <?php if (!empty($r['phone'])): ?>
                      <a href="admin.sms.php?pnum=<?= urlencode($r['phone']) ?>" style="color:#2563eb; text-decoration:underline;">
                        <?= htmlspecialchars($r['phone']) ?>
                      </a>
                    <?php else: ?>
                      <span style="opacity:.6">—</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars(ucfirst($r['role'])) ?></td>
                  <td>
                    <?php $active = (int)($r['is_active'] ?? 1); ?>
                    <span class="badge <?= $active? 'ok':'off' ?>"><?= $active? 'Active':'Disabled' ?></span>
                  </td>
                  <td><?= htmlspecialchars($r['created_at'] ?? '') ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
