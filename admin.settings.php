<?php
session_start();
require_once 'config/database.php';
if (!isset($_SESSION['username'])) { header('Location: 0.1.php'); exit(); }
if (($_SESSION['role'] ?? '') !== 'admin') { header('Location: 1.userdashboard.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Settings</title>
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
    .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
    @media(max-width:800px){.grid{grid-template-columns:1fr}}
    label{display:block;margin-bottom:6px;font-weight:bold}
    input,select{padding:10px;border:1px solid #ccc;border-radius:6px;width:100%}
    .row{margin-bottom:12px}
    button{padding:10px 14px;border:0;background:#2c3e50;color:#fff;border-radius:6px}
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
      <div class="title">Settings</div>
      <div class="card">
        <p>Settings page coming soon. We can configure borrowing limits, due days, and role permissions here.</p>
        <div class="grid">
          <div>
            <div class="row"><label>Borrowing Limit</label><input type="number" value="5" disabled></div>
            <div class="row"><label>Loan Period (days)</label><input type="number" value="14" disabled></div>
          </div>
          <div>
            <div class="row"><label>Default Role</label><select disabled><option>student</option><option>librarian</option><option>admin</option></select></div>
            <div class="row"><label>Overdue Fine/Day</label><input type="number" step="0.01" value="0.00" disabled></div>
          </div>
        </div>
        <button disabled>Save</button>
      </div>
    </div>
  </div>
</body>
</html>
