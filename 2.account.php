<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'config/layout.php';

requireLogin();

$db     = new Database();
$userId = $_SESSION['user_id'];

$sql  = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($sql, [$userId]);
if (!$user) { setMessage('error', 'User not found'); redirect('0.1.php'); }

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
    $fullname = sanitizeInput($_POST['fullname'] ?? '');
    $email    = sanitizeInput($_POST['email']    ?? '');
    $phone    = sanitizeInput($_POST['phone']    ?? '');
    if (empty($fullname) || empty($email)) {
        setMessage('error', 'Full name and email are required');
    } elseif (!validateEmail($email)) {
        setMessage('error', 'Please enter a valid email address');
    } else {
        $existing = $db->fetchOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $userId]);
        if ($existing) {
            setMessage('error', 'Email already exists');
        } else {
            $db->update('users', ['fullname'=>$fullname,'email'=>$email,'phone'=>$phone], 'id = ?', [$userId]);
            $_SESSION['fullname'] = $fullname;
            $_SESSION['email']    = $email;
            $user = $db->fetchOne($sql, [$userId]);
            setMessage('success', 'Profile updated successfully!');
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
    $cur  = $_POST['current_password'] ?? '';
    $new  = $_POST['new_password']     ?? '';
    $conf = $_POST['confirm_password'] ?? '';
    if (empty($cur) || empty($new) || empty($conf)) {
        setMessage('error', 'All password fields are required');
    } elseif ($new !== $conf) {
        setMessage('error', 'New passwords do not match');
    } elseif (strlen($new) < 6) {
        setMessage('error', 'New password must be at least 6 characters');
    } elseif (!verifyPassword($cur, $user['password'])) {
        setMessage('error', 'Current password is incorrect');
    } else {
        $db->update('users', ['password' => hashPassword($new)], 'id = ?', [$userId]);
        setMessage('success', 'Password changed successfully!');
    }
}

// Stats
$stats = $db->fetchOne("SELECT
    COUNT(*) as total_borrowed,
    SUM(CASE WHEN status='borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
    SUM(CASE WHEN status='returned' THEN 1 ELSE 0 END) as total_returned,
    SUM(CASE WHEN status='overdue'  THEN 1 ELSE 0 END) as overdue_books
    FROM borrowing_records WHERE user_id = ?", [$userId]);

$recentHistory = $db->fetchAll("SELECT br.*, b.title, b.author
    FROM borrowing_records br JOIN books b ON br.book_id = b.id
    WHERE br.user_id = ? ORDER BY br.created_at DESC LIMIT 5", [$userId]);

$unread = (int)($db->fetchOne("SELECT COUNT(*) as cnt FROM messages WHERE recipient_id=? AND is_read=0", [$userId])['cnt'] ?? 0);

renderPublicHead('My Account', '');
?>
  <style>body{font-family:'Open Sans',sans-serif;}</style>
</head>
<body>
<?php renderDashNav('account', $unread); ?>

<div class="page-wrapper">

  <?php if ($err = getMessage('error')): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>
  <?php if ($suc = getMessage('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($suc) ?></div>
  <?php endif; ?>

  <h1 style="font-size:1.5rem;font-weight:700;color:var(--primary);margin-bottom:24px;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-user-circle" style="color:var(--accent);"></i> My Account
  </h1>

  <!-- Profile Info -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;display:flex;align-items:center;gap:10px;font-weight:600;">
      <i class="fas fa-id-card"></i> Profile Information
    </div>
    <div style="padding:24px;">
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;">
        <?php
        $fields = [
          'Full Name'        => htmlspecialchars($user['fullname']),
          'Member ID'        => 'LIB'.str_pad($user['id'],6,'0',STR_PAD_LEFT),
          'Username'         => htmlspecialchars($user['username']),
          'Email'            => htmlspecialchars($user['email']),
          'Phone'            => htmlspecialchars($user['phone'] ?: 'Not provided'),
          'Role'             => ucfirst(htmlspecialchars($user['role'])),
          'Membership'       => ucfirst(htmlspecialchars($user['membership_type'])).' Member',
          'Expiry'           => $user['membership_expiry'] ? formatDate($user['membership_expiry'],'F j, Y') : 'Not set',
          'Member Since'     => formatDate($user['created_at'],'F j, Y'),
        ];
        foreach ($fields as $label => $val): ?>
          <div>
            <div style="font-size:.8rem;font-weight:600;color:var(--text-muted);margin-bottom:4px;"><?= $label ?></div>
            <div style="font-size:1rem;color:var(--text);"><?= $val ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;margin-bottom:24px;">
    <?php
    $sc = [
      ['Total Borrowed',     $stats['total_borrowed']     ?: 0, 'var(--accent)'],
      ['Currently Borrowed', $stats['currently_borrowed'] ?: 0, 'var(--success)'],
      ['Books Returned',     $stats['total_returned']     ?: 0, '#17a2b8'],
      ['Overdue',            $stats['overdue_books']      ?: 0, 'var(--danger)'],
    ];
    foreach ($sc as [$lbl,$val,$clr]): ?>
      <div style="background:#fff;border-radius:10px;padding:20px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid <?= $clr ?>;">
        <div style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $val ?></div>
        <div style="font-size:.82rem;color:var(--text-muted);margin-top:4px;"><?= $lbl ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Update Profile -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;display:flex;align-items:center;gap:10px;font-weight:600;">
      <i class="fas fa-edit"></i> Update Profile
    </div>
    <div style="padding:24px;">
      <form method="POST">
        <input type="hidden" name="action" value="update_profile">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input class="form-input" type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input class="form-input" type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input class="form-input" type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?: '') ?>" placeholder="Enter phone number">
          </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
      </form>
    </div>
  </div>

  <!-- Change Password -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;display:flex;align-items:center;gap:10px;font-weight:600;">
      <i class="fas fa-lock"></i> Change Password
    </div>
    <div style="padding:24px;">
      <form method="POST">
        <input type="hidden" name="action" value="change_password">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
          <div class="form-group">
            <label class="form-label">Current Password</label>
            <input class="form-input" type="password" name="current_password" required>
          </div>
          <div class="form-group">
            <label class="form-label">New Password</label>
            <input class="form-input" type="password" name="new_password" required>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input class="form-input" type="password" name="confirm_password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Change Password</button>
      </form>
    </div>
  </div>

  <!-- Recent History -->
  <?php if (!empty($recentHistory)): ?>
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;display:flex;align-items:center;gap:10px;font-weight:600;">
      <i class="fas fa-book-open"></i> Recent Borrowing History
    </div>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:.9rem;">
        <thead>
          <tr style="background:#f8f9fa;">
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Book Title</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Author</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Borrow Date</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Due Date</th>
            <th style="padding:11px 16px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentHistory as $r):
            $sc = ['borrowed'=>'#d1ecf1;color:#0c5460','returned'=>'#d4edda;color:#155724','overdue'=>'#f8d7da;color:#721c24','renewed'=>'#fff3cd;color:#856404'];
            $style = $sc[$r['status']] ?? '#e2e3e5;color:#383d41';
          ?>
          <tr>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;"><?= htmlspecialchars($r['title']) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;color:var(--text-muted);"><?= htmlspecialchars($r['author']) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;"><?= formatDate($r['borrow_date']) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;"><?= formatDate($r['due_date']) ?></td>
            <td style="padding:11px 16px;border-bottom:1px solid #eee;">
              <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:.78rem;font-weight:600;background:<?= $style ?>;">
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

</div>
<?php renderFooter(); ?>
</body>
</html>
