<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Current borrows
$currSql = "SELECT br.id as borrow_id, br.book_id, br.borrow_date, br.due_date, br.status, b.title, b.author, b.isbn
            FROM borrowing_records br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ? AND br.status = 'borrowed'
            ORDER BY br.borrow_date DESC";
$current = $db->fetchAll($currSql, [$userId]) ?: [];

// History (recent 20)
$histSql = "SELECT br.id as borrow_id, br.book_id, br.borrow_date, br.due_date, br.return_date, br.status, b.title, b.author
            FROM borrowing_records br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ?
            ORDER BY br.created_at DESC
            LIMIT 20";
$history = $db->fetchAll($histSql, [$userId]) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Transactions</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root { --primary-color:#2c3e50; --secondary-color:#1a252f; --light-bg:#ecf0f1; --dark-text:#2d3748; --light-text:#f7fafc; }
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:Arial,sans-serif;background:var(--light-bg);color:var(--dark-text);line-height:1.6}
    .container{display:flex;min-height:100vh}
    .sidebar{width:250px;background:var(--primary-color);color:var(--light-text);padding:20px 0;box-shadow:2px 0 5px rgba(0,0,0,0.1);display:flex;flex-direction:column;position:fixed;height:100vh}
    .sidebar-header{text-align:center;padding:0 20px 20px;border-bottom:1px solid rgba(255,255,255,0.1)}
    .user-profile{display:flex;flex-direction:column;align-items:center}
    .user-avatar{width:80px;height:80px;border-radius:50%;background:#ecf0f1;display:flex;align-items:center;justify-content:center;margin-bottom:10px;color:var(--primary-color);font-size:30px}
    .user-info{text-align:center}
    .sidebar-nav{flex:1;overflow-y:auto;padding:20px 0}
    .nav-item{display:flex;align-items:center;padding:12px 20px;color:var(--light-text);text-decoration:none;transition:all .3s}
    .nav-item:hover{background:var(--secondary-color)}
    .nav-item i{margin-right:10px;font-size:18px}
    .main{flex:1;margin-left:250px;padding:20px;display:flex;flex-direction:column;align-items:center}
    .page-title{color:#fff;background:var(--primary-color);padding:15px;width:80%;text-align:center;margin:20px 0;border-radius:5px;box-shadow:0 3px 10px rgba(0,0,0,.1)}
    .card{width:80%;background:#fff;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,.1);margin-bottom:20px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px 12px;border-bottom:1px solid #e5e7eb;text-align:left}
    th{font-size:12px;text-transform:uppercase;opacity:.7}
    .btn{padding:8px 12px;border:none;border-radius:6px;cursor:pointer}
    .btn-return{background:#2c3e50;color:#fff}
    .muted{opacity:.7}
    @media(max-width:768px){.sidebar{width:100%;position:relative;height:auto}.main{margin-left:0}.card,.page-title{width:100%}}
  </style>
</head>
<body>
  <div class="container">
    <div class="sidebar">
      <div class="sidebar-header">
        <div class="user-profile">
          <div class="user-avatar"><i class="fas fa-user"></i></div>
          <div class="user-info">
            <div class="user-name"><?= $_SESSION['fullname'] ?? $_SESSION['username'] ?></div>
            <div class="user-role">Library Member</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <a href="1.userdashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="2.account.php" class="nav-item"><i class="fas fa-bookmark"></i> Account</a>
        <a href="3.list.php" class="nav-item"><i class="fas fa-book"></i> Books</a>
        <a href="6.transactions.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Transactions</a>
        <a href="4.messages.php" class="nav-item"><i class="fas fa-envelope"></i> Messages</a>
        <a href="5.history.php" class="nav-item"><i class="fas fa-history"></i> Activity History</a>
        <a href="barcode_scanner.php" class="nav-item"><i class="fas fa-qrcode"></i> Barcode Scanner</a>
        <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </nav>
    </div>

    <div class="main">
      <div class="page-title">My Transactions</div>

      <div class="card">
        <h3 style="margin-bottom:10px">Current Borrows</h3>
        <div style="overflow:auto">
          <table>
            <thead>
              <tr>
                <th>Book</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($current)): ?>
                <tr><td colspan="5" class="muted">No current borrows</td></tr>
              <?php else: foreach ($current as $r): ?>
                <tr data-book-id="<?= (int)$r['book_id'] ?>">
                  <td><?= htmlspecialchars($r['title']) ?> <span class="muted">by <?= htmlspecialchars($r['author']) ?></span></td>
                  <td><?= htmlspecialchars($r['borrow_date']) ?></td>
                  <td><?= htmlspecialchars($r['due_date']) ?></td>
                  <td><?= htmlspecialchars(ucfirst($r['status'])) ?></td>
                  <td>
                    <button class="btn btn-return" data-return="<?= (int)$r['book_id'] ?>"><i class="fas fa-undo"></i> Return</button>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3 style="margin-bottom:10px">History (recent)</h3>
        <div style="overflow:auto">
          <table>
            <thead>
              <tr>
                <th>Book</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Returned</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($history)): ?>
                <tr><td colspan="5" class="muted">No history yet</td></tr>
              <?php else: foreach ($history as $h): ?>
                <tr>
                  <td><?= htmlspecialchars($h['title']) ?> <span class="muted">by <?= htmlspecialchars($h['author']) ?></span></td>
                  <td><?= htmlspecialchars($h['borrow_date']) ?></td>
                  <td><?= htmlspecialchars($h['due_date']) ?></td>
                  <td><?= htmlspecialchars($h['return_date'] ?? '') ?></td>
                  <td><?= htmlspecialchars(ucfirst($h['status'])) ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<script>
// Handle return actions
const btns = document.querySelectorAll('[data-return]');
btns.forEach(btn => {
  btn.addEventListener('click', async () => {
    const bookId = btn.getAttribute('data-return');
    if (!bookId) return;
    if (!confirm('Return this book?')) return;
    btn.disabled = true; btn.textContent = 'Returning...';
    try {
      const res = await fetch('api/borrow.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'return', book_id: bookId })
      });
      const txt = await res.text();
      if (res.ok && /success/i.test(txt)) {
        location.reload();
      } else {
        alert('Failed to return book.');
        btn.disabled = false; btn.textContent = 'Return';
      }
    } catch (e) {
      alert('Network error');
      btn.disabled = false; btn.textContent = 'Return';
    }
  });
});
</script>
</body>
</html>
