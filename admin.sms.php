<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['username'])) { header('Location: 0.1.php'); exit(); }
if (($_SESSION['role'] ?? '') !== 'admin') { header('Location: 1.userdashboard.php'); exit(); }

$prefill = htmlspecialchars($_GET['pnum'] ?? '', ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Send SMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body{font-family:Arial,sans-serif;background:#ecf0f1;color:#2d3748;margin:0}
    html,body{width:100%;height:100%;box-sizing:border-box}
    .layout{display:flex;min-height:100vh}
    .sidebar{width:260px;background:#2c3e50;color:#f7fafc;padding:20px 0;position:fixed;height:100vh}
    .nav a{display:block;color:#f7fafc;text-decoration:none;padding:12px 20px}
    .nav a:hover{background:#1a252f}
    .content{margin-left:260px;padding:28px;display:flex;justify-content:flex-start;align-items:flex-start;width:calc(100vw - 260px)}
    .title{background:#2c3e50;color:#fff;padding:14px;border-radius:8px;margin-bottom:18px}
    .card{background:#fff;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,.08);padding:24px;width:100%;flex:1 1 auto}
    label{display:block;margin:10px 0 6px;font-weight:bold}
    input,textarea{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:16px}
    textarea{height:220px;resize:vertical}
    .row{margin-bottom:12px}
    .actions{display:flex;gap:10px}
    button{padding:12px 16px;border:0;background:#2c3e50;color:#fff;border-radius:8px;cursor:pointer}
    .muted{opacity:.7;font-size:13px}
    @media (max-width: 1024px){ .content{margin-left:260px;padding:20px;width:calc(100vw - 260px)} .card{width:100%;flex:1 1 auto} }
    @media (max-width: 768px){ .content{margin-left:0;width:100%} .sidebar{position:relative;width:100%;height:auto} .card{width:100%} }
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
      <div class="card">
        <div class="title">Send SMS</div>
        <form id="smsForm">
          <div class="row">
            <label for="pnum">Phone Number</label>
            <input type="text" id="pnum" name="pnum" value="<?= $prefill ?>" placeholder="Enter phone number (e.g. 09171234567)" required>
            <div class="muted">Accepts 09XXXXXXXXX or 63XXXXXXXXXX</div>
          </div>
          <div class="row">
            <label for="msg">Message</label>
            <textarea id="msg" name="msg" maxlength="160" placeholder="Enter message (max 160 characters)" required></textarea>
          </div>
          <div class="actions">
            <button type="submit" id="sendBtn"><i class="fas fa-paper-plane"></i> Send</button>
            <a href="admin.users.php" style="padding:10px 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#111827;text-decoration:none">Back to Users</a>
          </div>
          <div id="status" class="muted" style="margin-top:8px"></div>
        </form>
      </div>
    </div>
  </div>

<script>
const form = document.getElementById('smsForm');
const statusDiv = document.getElementById('status');
const sendBtn = document.getElementById('sendBtn');

form.addEventListener('submit', function(e){
  e.preventDefault();
  const phoneInput = document.getElementById('pnum').value.trim();
  const msg = document.getElementById('msg').value.trim();

  if (!/^(09\d{9}|63\d{10})$/.test(phoneInput)) {
    statusDiv.textContent = 'Invalid Philippine number format.';
    return;
  }

  const apiNumber = phoneInput.startsWith('0') ? '63' + phoneInput.slice(1) : phoneInput;

  sendBtn.disabled = true;
  sendBtn.textContent = 'Sending...';
  statusDiv.textContent = 'Please wait...';

  const rid = Date.now() + '-' + Math.random().toString(16).slice(2);
  const body = new URLSearchParams({ pnum: apiNumber, msg: msg, rid: rid });
  fetch('sendsms.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body
  })
    .then(r => r.json())
    .then(d => {
      if (d && d.success) {
        statusDiv.textContent = d.duplicate ? 'Duplicate ignored.' : 'SMS sent successfully!';
        form.reset();
      } else {
        statusDiv.textContent = 'Failed to send SMS. Please try again.';
      }
    })
    .catch(() => statusDiv.textContent = 'Network error.')
    .finally(() => { sendBtn.disabled = false; sendBtn.textContent = 'Send'; });
});
</script>
</body>
</html>
