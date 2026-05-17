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
</html>