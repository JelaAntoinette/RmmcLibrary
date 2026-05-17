<<<<<<< HEAD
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
=======
<?php 
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
requireLogin();

$db = new Database();

// Get user information
$userId = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($sql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $fullname = sanitizeInput($_POST['fullname'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    
    if (empty($fullname) || empty($email)) {
        setMessage('error', 'Full name and email are required');
    } elseif (!validateEmail($email)) {
        setMessage('error', 'Please enter a valid email address');
    } else {
        // Check if email is already taken by another user
        $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $existing = $db->fetchOne($sql, [$email, $userId]);
        
        if ($existing) {
            setMessage('error', 'Email already exists');
        } else {
            // Update user profile
            $updateData = [
                'fullname' => $fullname,
                'email' => $email,
                'phone' => $phone
            ];
            
            if ($db->update('users', $updateData, 'id = ?', [$userId])) {
                // Update session data
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                
                // Refresh user data
                $user = $db->fetchOne($sql, [$userId]);
                setMessage('success', 'Profile updated successfully!');
            } else {
                setMessage('error', 'Failed to update profile');
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'change_password') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        setMessage('error', 'All password fields are required');
    } elseif ($newPassword !== $confirmPassword) {
        setMessage('error', 'New passwords do not match');
    } elseif (strlen($newPassword) < 6) {
        setMessage('error', 'New password must be at least 6 characters long');
    } elseif (!verifyPassword($currentPassword, $user['password'])) {
        setMessage('error', 'Current password is incorrect');
    } else {
        // Update password
        $hashedPassword = hashPassword($newPassword);
        if ($db->update('users', ['password' => $hashedPassword], 'id = ?', [$userId])) {
            setMessage('success', 'Password changed successfully!');
        } else {
            setMessage('error', 'Failed to change password');
        }
    }
}

// Get user's borrowing statistics
$statsSql = "SELECT 
    COUNT(*) as total_borrowed,
    SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
    SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as total_returned,
    SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_books
    FROM borrowing_records WHERE user_id = ?";
$stats = $db->fetchOne($statsSql, [$userId]);

// Get recent borrowing history
$historySql = "SELECT br.*, b.title, b.author 
    FROM borrowing_records br 
    JOIN books b ON br.book_id = b.id 
    WHERE br.user_id = ? 
    ORDER BY br.created_at DESC 
    LIMIT 5";
$recentHistory = $db->fetchAll($historySql, [$userId]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library User Account</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #1a252f;
            --light-bg: #ecf0f1;
            --dark-text: #2d3748;
            --light-text: #f7fafc;
            --available-color: #28a745;
            --borrowed-color: #dc3545;
            --processing-color: #ffc107;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: var(--light-text);
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }
        
        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-profile {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            color: var(--primary-color);
            font-size: 30px;
        }
        
        .user-info {
            text-align: center;
        }
        
        .user-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .user-role {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--light-text);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: var(--secondary-color);
        }
        
        .nav-item i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-title {
            color: white;
            background-color: var(--primary-color);
            padding: 15px;
            width: 80%;
            text-align: center;
            margin: 20px 0;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        /* Account Container */
        .account-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .account-header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
        }

        .account-header i {
            font-size: 24px;
            margin-right: 15px;
        }

        .account-body {
            padding: 20px;
        }

        .account-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        /* Profile Info */
        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-group {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 1.1rem;
        }

        /* Borrowing History */
        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th, .history-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .history-table th {
            background-color: #f8f9fa;
            color: var(--primary-color);
            font-weight: 600;
        }

        .history-table tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-active {
            background-color: #d4edda;
            color: var(--available-color);
        }
        
        .status-returned {
            background-color: #e8f4fd;
            color: #17a2b8;
        }
        
        .status-overdue {
            background-color: #f8d7da;
            color: var(--borrowed-color);
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .form-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.2);
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .account-container {
                width: 90%;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 10px 0;
            }
            
            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                padding: 10px 0;
            }
            
            .nav-item {
                padding: 10px 15px;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .account-container {
                width: 100%;
            }
            
            .profile-info {
                grid-template-columns: 1fr;
            }
            
            .history-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= $_SESSION['fullname'] ?? $_SESSION['username'] ?></div>
                        <div class="user-role">Library Member</div>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="1.userdashboard.php" class="nav-item">
                    <i class="fas fa-home"></i> Dashboard
                </a>

                <a href="2.account.php" class="nav-item">
                    <i class="fas fa-bookmark"></i> Account
                </a> 


                <a href="3.list.php" class="nav-item">
                    <i class="fas fa-book"></i> Books
                </a>
            
                <a href="4.messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>

                 <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">ACCOUNT</h2>

            <!-- Display Messages -->
            <?php if ($error = getMessage('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 20px auto; max-width: 80%; border-radius: 5px; text-align: center;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if ($success = getMessage('success')): ?>
                <div style="background-color: #d4edda; color: #155724; padding: 15px; margin: 20px auto; max-width: 80%; border-radius: 5px; text-align: center;">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <!-- Account Container -->
            <div class="account-container">
                <div class="account-header">
                    <i class="fas fa-user-circle"></i>
                    <h2>Profile Information</h2>
                </div>
                <div class="account-body">
                    <div class="account-section">
                        <h3 class="section-title">Personal Details</h3>
                        <div class="profile-info">
                            <div class="info-group">
                                <div class="info-label">Full Name</div>
                                <div class="info-value"><?= htmlspecialchars($user['fullname']) ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Member ID</div>
                                <div class="info-value">LIB<?= str_pad($user['id'], 6, '0', STR_PAD_LEFT) ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Username</div>
                                <div class="info-value"><?= htmlspecialchars($user['username']) ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Email Address</div>
                                <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Phone Number</div>
                                <div class="info-value"><?= htmlspecialchars($user['phone'] ?: 'Not provided') ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Role</div>
                                <div class="info-value"><?= ucfirst(htmlspecialchars($user['role'])) ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Membership Type</div>
                                <div class="info-value"><?= ucfirst(htmlspecialchars($user['membership_type'])) ?> Member</div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Membership Expiry</div>
                                <div class="info-value"><?= $user['membership_expiry'] ? formatDate($user['membership_expiry'], 'F j, Y') : 'Not set' ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Member Since</div>
                                <div class="info-value"><?= formatDate($user['created_at'], 'F j, Y') ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Borrowing Statistics -->
                    <div class="account-section">
                        <h3 class="section-title">Borrowing Statistics</h3>
                        <div class="profile-info">
                            <div class="info-group">
                                <div class="info-label">Total Books Borrowed</div>
                                <div class="info-value"><?= $stats['total_borrowed'] ?: 0 ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Currently Borrowed</div>
                                <div class="info-value"><?= $stats['currently_borrowed'] ?: 0 ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Books Returned</div>
                                <div class="info-value"><?= $stats['total_returned'] ?: 0 ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Overdue Books</div>
                                <div class="info-value" style="color: <?= $stats['overdue_books'] > 0 ? '#dc3545' : '#28a745' ?>">
                                    <?= $stats['overdue_books'] ?: 0 ?>
                                </div>
                            </div>
                        </div>
                    </div>

                
                    <!-- Profile Update Form -->
                    <div class="account-section">
                        <h3 class="section-title">Update Profile</h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="update_profile">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="fullname" class="form-input" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($user['phone'] ?: '') ?>" placeholder="Enter phone number">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>

                    <!-- Password Change Form -->
                    <div class="account-section">
                        <h3 class="section-title">Change Password</h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="change_password">
                            <div class="form-group">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-input" placeholder="Enter current password" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-input" placeholder="Enter new password" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-input" placeholder="Confirm new password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Change Password</button>
                        </form>
                    </div>

                    <!-- Recent Borrowing History -->
                    <?php if (!empty($recentHistory)): ?>
                    <div class="account-section">
                        <h3 class="section-title">Recent Borrowing History</h3>
                        <div class="history-table">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: #f8f9fa;">
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #eee;">Book Title</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #eee;">Author</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #eee;">Borrow Date</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #eee;">Due Date</th>
                                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #eee;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentHistory as $record): ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px;"><?= htmlspecialchars($record['title']) ?></td>
                                        <td style="padding: 12px;"><?= htmlspecialchars($record['author']) ?></td>
                                        <td style="padding: 12px;"><?= formatDate($record['borrow_date']) ?></td>
                                        <td style="padding: 12px;"><?= formatDate($record['due_date']) ?></td>
                                        <td style="padding: 12px;">
                                            <span class="status-badge status-<?= $record['status'] ?>" style="padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; background-color: <?= $record['status'] === 'borrowed' ? '#e8f4fd' : ($record['status'] === 'returned' ? '#d4edda' : '#f8d7da') ?>; color: <?= $record['status'] === 'borrowed' ? '#17a2b8' : ($record['status'] === 'returned' ? '#28a745' : '#dc3545') ?>;">
                                                <?= ucfirst($record['status']) ?>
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
            </div>
        </div>
    </div>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
