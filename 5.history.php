<<<<<<< HEAD
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'config/layout.php';

requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Get user information
$userSql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}

// Get borrowing statistics
$statsSql = "SELECT 
    COUNT(*) as total_borrowed,
    SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
    SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as total_returned,
    SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_books,
    SUM(CASE WHEN status = 'renewed' THEN 1 ELSE 0 END) as total_renewed
    FROM borrowing_records WHERE user_id = ?";
$stats = $db->fetchOne($statsSql, [$userId]);

// Get recent borrowing history
$historySql = "SELECT br.*, b.title, b.author 
    FROM borrowing_records br 
    JOIN books b ON br.book_id = b.id 
    WHERE br.user_id = ? 
    ORDER BY br.created_at DESC 
    LIMIT 10";
$recentHistory = $db->fetchAll($historySql, [$userId]);

// Get message statistics
$messageStatsSql = "SELECT 
    COUNT(*) as total_messages_sent,
    SUM(CASE WHEN sender_id = ? THEN 1 ELSE 0 END) as messages_sent,
    SUM(CASE WHEN recipient_id = ? THEN 1 ELSE 0 END) as messages_received
    FROM messages WHERE sender_id = ? OR recipient_id = ?";
$messageStats = $db->fetchOne($messageStatsSql, [$userId, $userId, $userId, $userId]);

// Get call statistics
$callStatsSql = "SELECT 
    COUNT(*) as total_calls,
    SUM(CASE WHEN caller_id = ? THEN 1 ELSE 0 END) as calls_made,
    SUM(CASE WHEN receiver_id = ? THEN 1 ELSE 0 END) as calls_received,
    SUM(CASE WHEN call_status = 'answered' THEN 1 ELSE 0 END) as calls_answered,
    SUM(duration_seconds) as total_call_duration
    FROM video_calls WHERE caller_id = ? OR receiver_id = ?";
$callStats = $db->fetchOne($callStatsSql, [$userId, $userId, $userId, $userId]);

// Get recent messages
$recentMessagesSql = "SELECT m.*, 
    sender.fullname as sender_name,
    receiver.fullname as recipient_name
    FROM messages m
    JOIN users sender ON m.sender_id = sender.id
    JOIN users receiver ON m.recipient_id = receiver.id
    WHERE m.sender_id = ? OR m.recipient_id = ?
    ORDER BY m.created_at DESC
    LIMIT 10";
$recentMessages = $db->fetchAll($recentMessagesSql, [$userId, $userId]);

// Get recent video calls
$recentCallsSql = "SELECT vc.*, 
    caller.fullname as caller_name,
    receiver.fullname as receiver_name
    FROM video_calls vc
    JOIN users caller ON vc.caller_id = caller.id
    JOIN users receiver ON vc.receiver_id = receiver.id
    WHERE vc.caller_id = ? OR vc.receiver_id = ?
    ORDER BY vc.call_started_at DESC
    LIMIT 10";
$recentCalls = $db->fetchAll($recentCallsSql, [$userId, $userId]);
?>
$unread = getUnreadMessageCount($userId, $db);

renderPublicHead('Activity History', '');
?>
  <style>
    body { font-family: 'Open Sans', sans-serif; }
    .timeline { position: relative; padding-left: 28px; margin: 16px 0; }
    .timeline::before { content:''; position:absolute; left:7px; top:0; height:100%; width:2px; background:#ddd; }
    .tl-item { position: relative; margin-bottom: 18px; }
    .tl-dot { position:absolute; left:-28px; top:2px; width:14px; height:14px; border-radius:50%; background:var(--accent); border:3px solid #fff; box-shadow:0 0 0 2px var(--accent); }
    .tl-dot.books    { background:#17a2b8; box-shadow:0 0 0 2px #17a2b8; }
    .tl-dot.messages { background:var(--success); box-shadow:0 0 0 2px var(--success); }
    .tl-dot.calls    { background:var(--warning); box-shadow:0 0 0 2px var(--warning); }
    .tl-content { background:#f8f9fa; border-radius:8px; padding:12px 16px; }
    .tl-date  { font-size:.78rem; color:var(--text-muted); margin-bottom:3px; }
    .tl-title { font-weight:600; color:var(--primary); margin-bottom:4px; }
    .tl-desc  { font-size:.88rem; color:#555; }
    .filter-bar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
    .filter-bar select { padding:8px 12px; border:1px solid var(--border); border-radius:8px; font-family:'Open Sans',sans-serif; font-size:.88rem; }
  </style>
</head>
<body>
<?php renderDashNav('history', $unread); ?>

<div class="page-wrapper">
  <h1 style="font-size:1.5rem;font-weight:700;color:var(--primary);margin-bottom:20px;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-history" style="color:var(--accent);"></i> Activity History
  </h1>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:14px;margin-bottom:24px;">
    <?php
    $sc = [
      ['Books Borrowed',     $stats['total_borrowed']     ?: 0, '#17a2b8'],
      ['Books Returned',     $stats['total_returned']     ?: 0, 'var(--success)'],
      ['Currently Borrowed', $stats['currently_borrowed'] ?: 0, 'var(--accent)'],
      ['Messages Sent',      $messageStats['messages_sent']     ?: 0, 'var(--success)'],
      ['Messages Received',  $messageStats['messages_received'] ?: 0, 'var(--success)'],
      ['Calls Made',         $callStats['calls_made']     ?: 0, 'var(--warning)'],
      ['Calls Received',     $callStats['calls_received'] ?: 0, 'var(--warning)'],
      ['Calls Answered',     $callStats['calls_answered'] ?: 0, 'var(--warning)'],
    ];
    foreach ($sc as [$lbl,$val,$clr]): ?>
      <div style="background:#fff;border-radius:10px;padding:16px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.07);border-top:4px solid <?= $clr ?>;">
        <div style="font-size:1.8rem;font-weight:700;color:var(--primary);"><?= $val ?></div>
        <div style="font-size:.78rem;color:var(--text-muted);margin-top:3px;"><?= $lbl ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Filters -->
  <div class="filter-bar">
    <select id="activityFilter">
      <option value="all">All Activities</option>
      <option value="books">Books Only</option>
      <option value="messages">Messages Only</option>
      <option value="calls">Calls Only</option>
    </select>
    <select id="timeFilter">
      <option value="30">Last 30 Days</option>
      <option value="90">Last 3 Months</option>
      <option value="180">Last 6 Months</option>
      <option value="365">Last Year</option>
      <option value="all">All Time</option>
    </select>
  </div>

  <!-- Timeline -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;font-weight:600;display:flex;align-items:center;gap:10px;">
      <i class="fas fa-list-alt"></i> Recent Activity Timeline
    </div>
    <div style="padding:20px;">
      <div class="timeline" id="activityTimeline">
        <?php
        $all = [];
        foreach ($recentHistory as $r) {
            $all[] = ['type'=>'books','date'=>$r['created_at'],'title'=>'Book '.ucfirst($r['status']),'desc'=>$r['title'].' by '.$r['author'],'status'=>$r['status']];
        }
        foreach ($recentMessages as $m) {
            $sent = $m['sender_id'] == $userId;
            $all[] = ['type'=>'messages','date'=>$m['created_at'],'title'=>$sent?'Message Sent':'Message Received','desc'=>($sent?'To ':'From ').($sent?$m['recipient_name']:$m['sender_name']).': '.mb_substr($m['message'],0,60).'…','status'=>'sent'];
        }
        foreach ($recentCalls as $c) {
            $caller = $c['caller_id'] == $userId;
            $all[] = ['type'=>'calls','date'=>$c['call_started_at'],'title'=>$caller?'Video Call Made':'Video Call Received','desc'=>($caller?'To ':'From ').($caller?$c['receiver_name']:$c['caller_name']).' — '.ucfirst($c['call_status']),'status'=>$c['call_status']];
        }
        usort($all, fn($a,$b) => strtotime($b['date']) - strtotime($a['date']));
        $all = array_slice($all, 0, 15);
        foreach ($all as $a): ?>
          <div class="tl-item" data-type="<?= $a['type'] ?>">
            <div class="tl-dot <?= $a['type'] ?>"></div>
            <div class="tl-content">
              <div class="tl-date"><?= date('M j, Y g:i A', strtotime($a['date'])) ?></div>
              <div class="tl-title"><?= htmlspecialchars($a['title']) ?></div>
              <div class="tl-desc"><?= htmlspecialchars($a['desc']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Borrowing Table -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;font-weight:600;display:flex;align-items:center;gap:10px;">
      <i class="fas fa-book"></i> Borrowing History
    </div>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:.88rem;">
        <thead><tr style="background:#f8f9fa;">
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Book Title</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Borrow Date</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Due Date</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Return Date</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Status</th>
        </tr></thead>
        <tbody>
          <?php foreach ($recentHistory as $r):
            $sc = ['borrowed'=>'#d1ecf1;color:#0c5460','returned'=>'#d4edda;color:#155724','overdue'=>'#f8d7da;color:#721c24','renewed'=>'#fff3cd;color:#856404'];
            $s = $sc[$r['status']] ?? '#e2e3e5;color:#383d41';
          ?>
          <tr>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= htmlspecialchars($r['title']) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= date('M j, Y', strtotime($r['borrow_date'])) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= date('M j, Y', strtotime($r['due_date'])) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= $r['return_date'] ? date('M j, Y', strtotime($r['return_date'])) : '—' ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:600;background:<?= $s ?>;"><?= ucfirst($r['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Messages Table -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;font-weight:600;display:flex;align-items:center;gap:10px;">
      <i class="fas fa-envelope"></i> Messages History
    </div>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:.88rem;">
        <thead><tr style="background:#f8f9fa;">
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Type</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">With</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Message</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Date</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Status</th>
        </tr></thead>
        <tbody>
          <?php foreach ($recentMessages as $m): ?>
          <tr>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= $m['sender_id']==$userId?'Sent':'Received' ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= htmlspecialchars($m['sender_id']==$userId?$m['recipient_name']:$m['sender_name']) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($m['message']) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= date('M j, Y g:i A', strtotime($m['created_at'])) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:600;background:<?= $m['is_read']?'#d4edda;color:#155724':'#fff3cd;color:#856404' ?>;"><?= $m['is_read']?'Read':'Unread' ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Calls Table -->
  <div style="background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.07);overflow:hidden;margin-bottom:24px;">
    <div style="background:var(--primary);color:#fff;padding:14px 20px;font-weight:600;display:flex;align-items:center;gap:10px;">
      <i class="fas fa-video"></i> Video Calls History
    </div>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:.88rem;">
        <thead><tr style="background:#f8f9fa;">
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Type</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">With</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Duration</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Date</th>
          <th style="padding:11px 14px;text-align:left;border-bottom:1px solid #eee;color:var(--primary);font-weight:600;">Status</th>
        </tr></thead>
        <tbody>
          <?php foreach ($recentCalls as $c):
            $caller = $c['caller_id'] == $userId;
            $sc = ['answered'=>'#d4edda;color:#155724','missed'=>'#f8d7da;color:#721c24','ended'=>'#e2e3e5;color:#383d41','initiated'=>'#d1ecf1;color:#0c5460'];
            $s = $sc[$c['call_status']] ?? '#e2e3e5;color:#383d41';
          ?>
          <tr>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= $caller?'Outgoing':'Incoming' ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= htmlspecialchars($caller?$c['receiver_name']:$c['caller_name']) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= $c['duration_seconds']>0 ? gmdate('H:i:s',$c['duration_seconds']) : '—' ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><?= date('M j, Y g:i A', strtotime($c['call_started_at'])) ?></td>
            <td style="padding:11px 14px;border-bottom:1px solid #eee;"><span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:600;background:<?= $s ?>;"><?= ucfirst($c['call_status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php renderFooter(); ?>
<script>
  const actFilter = document.getElementById('activityFilter');
  const tmFilter  = document.getElementById('timeFilter');
  function applyFilters() {
    const type = actFilter.value;
    const days = tmFilter.value;
    document.querySelectorAll('.tl-item').forEach(el => {
      const t = el.dataset.type;
      const d = el.querySelector('.tl-date').textContent;
      const diff = Math.floor((Date.now() - new Date(d)) / 86400000);
      const typeOk = type === 'all' || t === type;
      const timeOk = days === 'all' || diff <= parseInt(days);
      el.style.display = (typeOk && timeOk) ? '' : 'none';
    });
  }
  actFilter.addEventListener('change', applyFilters);
  tmFilter.addEventListener('change', applyFilters);
</script>
</body>
=======
<?php 
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Get user information
$userSql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}

// Get borrowing statistics
$statsSql = "SELECT 
    COUNT(*) as total_borrowed,
    SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as currently_borrowed,
    SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as total_returned,
    SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_books,
    SUM(CASE WHEN status = 'renewed' THEN 1 ELSE 0 END) as total_renewed
    FROM borrowing_records WHERE user_id = ?";
$stats = $db->fetchOne($statsSql, [$userId]);

// Get recent borrowing history
$historySql = "SELECT br.*, b.title, b.author 
    FROM borrowing_records br 
    JOIN books b ON br.book_id = b.id 
    WHERE br.user_id = ? 
    ORDER BY br.created_at DESC 
    LIMIT 10";
$recentHistory = $db->fetchAll($historySql, [$userId]);

// Get message statistics
$messageStatsSql = "SELECT 
    COUNT(*) as total_messages_sent,
    SUM(CASE WHEN sender_id = ? THEN 1 ELSE 0 END) as messages_sent,
    SUM(CASE WHEN recipient_id = ? THEN 1 ELSE 0 END) as messages_received
    FROM messages WHERE sender_id = ? OR recipient_id = ?";
$messageStats = $db->fetchOne($messageStatsSql, [$userId, $userId, $userId, $userId]);

// Get call statistics
$callStatsSql = "SELECT 
    COUNT(*) as total_calls,
    SUM(CASE WHEN caller_id = ? THEN 1 ELSE 0 END) as calls_made,
    SUM(CASE WHEN receiver_id = ? THEN 1 ELSE 0 END) as calls_received,
    SUM(CASE WHEN call_status = 'answered' THEN 1 ELSE 0 END) as calls_answered,
    SUM(duration_seconds) as total_call_duration
    FROM video_calls WHERE caller_id = ? OR receiver_id = ?";
$callStats = $db->fetchOne($callStatsSql, [$userId, $userId, $userId, $userId]);

// Get recent messages
$recentMessagesSql = "SELECT m.*, 
    sender.fullname as sender_name,
    receiver.fullname as recipient_name
    FROM messages m
    JOIN users sender ON m.sender_id = sender.id
    JOIN users receiver ON m.recipient_id = receiver.id
    WHERE m.sender_id = ? OR m.recipient_id = ?
    ORDER BY m.created_at DESC
    LIMIT 10";
$recentMessages = $db->fetchAll($recentMessagesSql, [$userId, $userId]);

// Get recent video calls
$recentCallsSql = "SELECT vc.*, 
    caller.fullname as caller_name,
    receiver.fullname as receiver_name
    FROM video_calls vc
    JOIN users caller ON vc.caller_id = caller.id
    JOIN users receiver ON vc.receiver_id = receiver.id
    WHERE vc.caller_id = ? OR vc.receiver_id = ?
    ORDER BY vc.call_started_at DESC
    LIMIT 10";
$recentCalls = $db->fetchAll($recentCallsSql, [$userId, $userId]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Activity History</title>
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
            --info-color: #17a2b8;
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

        /* History Container */
        .history-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .history-header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .history-header h2 {
            display: flex;
            align-items: center;
        }

        .history-header i {
            font-size: 24px;
            margin-right: 15px;
        }

        .filter-options {
            display: flex;
            gap: 10px;
        }

        .filter-select {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .filter-select option {
            color: var(--dark-text);
        }

        .history-body {
            padding: 20px;
        }

        .history-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            text-align: center;
            border-left: 4px solid var(--primary-color);
        }

        .stat-card.books {
            border-left-color: var(--info-color);
        }

        .stat-card.messages {
            border-left-color: var(--available-color);
        }

        .stat-card.calls {
            border-left-color: var(--processing-color);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Timeline Styles */
        .timeline {
            position: relative;
            margin: 20px 0;
            padding-left: 30px;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            height: 100%;
            width: 2px;
            background-color: #ddd;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -30px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background-color: var(--primary-color);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--primary-color);
        }

        .timeline-marker.books {
            background-color: var(--info-color);
            box-shadow: 0 0 0 2px var(--info-color);
        }

        .timeline-marker.messages {
            background-color: var(--available-color);
            box-shadow: 0 0 0 2px var(--available-color);
        }

        .timeline-marker.calls {
            background-color: var(--processing-color);
            box-shadow: 0 0 0 2px var(--processing-color);
        }

        .timeline-content {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .timeline-date {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .timeline-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: var(--primary-color);
        }

        .timeline-desc {
            font-size: 0.95rem;
            color: #495057;
        }

        /* Table Styles */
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
        
        .status-borrowed {
            background-color: #e8f4fd;
            color: #17a2b8;
        }
        
        .status-returned {
            background-color: #d4edda;
            color: var(--available-color);
        }
        
        .status-overdue {
            background-color: #f8d7da;
            color: var(--borrowed-color);
        }

        .status-renewed {
            background-color: #fff3cd;
            color: var(--processing-color);
        }

        .status-answered {
            background-color: #d4edda;
            color: var(--available-color);
        }

        .status-missed {
            background-color: #f8d7da;
            color: var(--borrowed-color);
        }

        .status-ended {
            background-color: #e2e3e5;
            color: #6c757d;
        }

        .message-preview {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .call-duration {
            font-family: monospace;
            background-color: #f8f9fa;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .history-container {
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
            
            .history-container {
                width: 100%;
            }
            
            .history-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .filter-options {
                width: 100%;
                flex-wrap: wrap;
            }
            
            .filter-select {
                flex: 1;
                min-width: 120px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .history-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-options {
                flex-direction: column;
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
                        <div class="user-name"><?= htmlspecialchars($user['fullname']) ?></div>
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
                <a href="5.history.php" class="nav-item active">
                    <i class="fas fa-history"></i> Activity History
                </a>

                 <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">ACTIVITY HISTORY</h2>

            <!-- History Container -->
            <div class="history-container">
                <div class="history-header">
                    <h2>
                        <i class="fas fa-history"></i>
                        Your Library Activity
                    </h2>
                    <div class="filter-options">
                        <select class="filter-select" id="activityFilter">
                            <option value="all">All Activities</option>
                            <option value="books">Books Only</option>
                            <option value="messages">Messages Only</option>
                            <option value="calls">Video Calls Only</option>
                        </select>
                        <select class="filter-select" id="timeFilter">
                            <option value="30">Last 30 Days</option>
                            <option value="90">Last 3 Months</option>
                            <option value="180">Last 6 Months</option>
                            <option value="365">Last Year</option>
                            <option value="all">All Time</option>
                        </select>
                    </div>
                </div>
                <div class="history-body">
                    <!-- Statistics Section -->
                    <div class="stats-grid">
                        <div class="stat-card books">
                            <div class="stat-value"><?= $stats['total_borrowed'] ?: 0 ?></div>
                            <div class="stat-label">Books Borrowed</div>
                        </div>
                        <div class="stat-card books">
                            <div class="stat-value"><?= $stats['total_returned'] ?: 0 ?></div>
                            <div class="stat-label">Books Returned</div>
                        </div>
                        <div class="stat-card books">
                            <div class="stat-value"><?= $stats['currently_borrowed'] ?: 0 ?></div>
                            <div class="stat-label">Currently Borrowed</div>
                        </div>
                        <div class="stat-card messages">
                            <div class="stat-value"><?= $messageStats['messages_sent'] ?: 0 ?></div>
                            <div class="stat-label">Messages Sent</div>
                        </div>
                        <div class="stat-card messages">
                            <div class="stat-value"><?= $messageStats['messages_received'] ?: 0 ?></div>
                            <div class="stat-label">Messages Received</div>
                        </div>
                        <div class="stat-card calls">
                            <div class="stat-value"><?= $callStats['calls_made'] ?: 0 ?></div>
                            <div class="stat-label">Calls Made</div>
                        </div>
                        <div class="stat-card calls">
                            <div class="stat-value"><?= $callStats['calls_received'] ?: 0 ?></div>
                            <div class="stat-label">Calls Received</div>
                        </div>
                        <div class="stat-card calls">
                            <div class="stat-value"><?= $callStats['calls_answered'] ?: 0 ?></div>
                            <div class="stat-label">Calls Answered</div>
                        </div>
                    </div>

                    <!-- Recent Activity Timeline -->
                    <div class="history-section">
                        <h3 class="section-title">
                            <i class="fas fa-list-alt"></i>
                            Recent Activity
                        </h3>
                        
                        <div class="timeline" id="activityTimeline">
                            <?php 
                            $allActivities = [];
                            
                            // Add borrowing activities
                            foreach ($recentHistory as $record) {
                                $allActivities[] = [
                                    'type' => 'books',
                                    'date' => $record['created_at'],
                                    'title' => 'Book ' . ucfirst($record['status']),
                                    'description' => $record['title'] . ' by ' . $record['author'],
                                    'status' => $record['status']
                                ];
                            }
                            
                            // Add message activities
                            foreach ($recentMessages as $message) {
                                $isSent = $message['sender_id'] == $userId;
                                $allActivities[] = [
                                    'type' => 'messages',
                                    'date' => $message['created_at'],
                                    'title' => $isSent ? 'Message Sent' : 'Message Received',
                                    'description' => ($isSent ? 'To ' : 'From ') . ($isSent ? $message['recipient_name'] : $message['sender_name']) . ': ' . substr($message['message'], 0, 50) . '...',
                                    'status' => 'sent'
                                ];
                            }
                            
                            // Add call activities
                            foreach ($recentCalls as $call) {
                                $isCaller = $call['caller_id'] == $userId;
                                $allActivities[] = [
                                    'type' => 'calls',
                                    'date' => $call['call_started_at'],
                                    'title' => $isCaller ? 'Video Call Made' : 'Video Call Received',
                                    'description' => ($isCaller ? 'To ' : 'From ') . ($isCaller ? $call['receiver_name'] : $call['caller_name']) . ' - ' . ucfirst($call['call_status']),
                                    'status' => $call['call_status']
                                ];
                            }
                            
                            // Sort by date (newest first)
                            usort($allActivities, function($a, $b) {
                                return strtotime($b['date']) - strtotime($a['date']);
                            });
                            
                            // Display first 10 activities
                            $displayActivities = array_slice($allActivities, 0, 10);
                            
                            foreach ($displayActivities as $activity):
                            ?>
                                <div class="timeline-item" data-type="<?= $activity['type'] ?>">
                                    <div class="timeline-marker <?= $activity['type'] ?>"></div>
                                <div class="timeline-content">
                                        <div class="timeline-date"><?= date('M j, Y g:i A', strtotime($activity['date'])) ?></div>
                                        <div class="timeline-title"><?= $activity['title'] ?></div>
                                        <div class="timeline-desc"><?= htmlspecialchars($activity['description']) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Borrowing History Table -->
                    <div class="history-section">
                        <h3 class="section-title">
                            <i class="fas fa-book"></i>
                            Borrowing History
                        </h3>
                        
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Borrow Date</th>
                                    <th>Due Date</th>
                                    <th>Return Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentHistory as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars($record['title']) ?></td>
                                    <td><?= date('M j, Y', strtotime($record['borrow_date'])) ?></td>
                                    <td><?= date('M j, Y', strtotime($record['due_date'])) ?></td>
                                    <td><?= $record['return_date'] ? date('M j, Y', strtotime($record['return_date'])) : '-' ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $record['status'] ?>">
                                            <?= ucfirst($record['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Messages History Table -->
                    <div class="history-section">
                        <h3 class="section-title">
                            <i class="fas fa-envelope"></i>
                            Messages History
                        </h3>
                        
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>With</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentMessages as $message): ?>
                                <tr>
                                    <td>
                                        <?= $message['sender_id'] == $userId ? 'Sent' : 'Received' ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($message['sender_id'] == $userId ? $message['recipient_name'] : $message['sender_name']) ?>
                                    </td>
                                    <td>
                                        <div class="message-preview">
                                            <?= htmlspecialchars($message['message']) ?>
                                        </div>
                                    </td>
                                    <td><?= date('M j, Y g:i A', strtotime($message['created_at'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $message['is_read'] ? 'read' : 'unread' ?>">
                                            <?= $message['is_read'] ? 'Read' : 'Unread' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Video Calls History Table -->
                    <div class="history-section">
                        <h3 class="section-title">
                            <i class="fas fa-video"></i>
                            Video Calls History
                        </h3>
                        
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>With</th>
                                    <th>Duration</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentCalls as $call): ?>
                                <tr>
                                    <td>
                                        <?= $call['caller_id'] == $userId ? 'Outgoing' : 'Incoming' ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($call['caller_id'] == $userId ? $call['receiver_name'] : $call['caller_name']) ?>
                                    </td>
                                    <td>
                                        <?php if ($call['duration_seconds'] > 0): ?>
                                            <span class="call-duration">
                                                <?= gmdate('H:i:s', $call['duration_seconds']) ?>
                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('M j, Y g:i A', strtotime($call['call_started_at'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $call['call_status'] ?>">
                                            <?= ucfirst($call['call_status']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const activityFilter = document.getElementById('activityFilter');
            const timeFilter = document.getElementById('timeFilter');
            const timelineItems = document.querySelectorAll('.timeline-item');

            function filterActivities() {
                const activityType = activityFilter.value;
                const timeRange = timeFilter.value;

                timelineItems.forEach(item => {
                    const itemType = item.dataset.type;
                    const itemDate = new Date(item.querySelector('.timeline-date').textContent);
                    const now = new Date();
                    const daysDiff = Math.floor((now - itemDate) / (1000 * 60 * 60 * 24));

                    let showItem = true;

                    // Filter by activity type
                    if (activityType !== 'all' && itemType !== activityType) {
                        showItem = false;
                    }

                    // Filter by time range
                    if (timeRange !== 'all' && daysDiff > parseInt(timeRange)) {
                        showItem = false;
                    }

                    item.style.display = showItem ? 'block' : 'none';
                });
            }

            activityFilter.addEventListener('change', filterActivities);
            timeFilter.addEventListener('change', filterActivities);
        });
    </script>
</body>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
</html>