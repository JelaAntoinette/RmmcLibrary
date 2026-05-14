<?php
session_start();
require_once 'config/database.php';

// Basic access control
if (!isset($_SESSION['username'])) {
    header('Location: 0.1.php');
    exit();
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: 1.userdashboard.php');
    exit();
}

// Fetch KPIs and recent activity
$db = new Database();

// KPI: total active users
$kpi_users = 0;
$row = $db->fetchOne("SELECT COUNT(*) AS c FROM users WHERE is_active = 1");
if ($row && isset($row['c'])) { $kpi_users = (int)$row['c']; }

// KPI: total active books
$kpi_books = 0;
$row = $db->fetchOne("SELECT COUNT(*) AS c FROM books WHERE is_active = 1");
if ($row && isset($row['c'])) { $kpi_books = (int)$row['c']; }

// KPI: active borrows
$kpi_borrows = 0;
$row = $db->fetchOne("SELECT COUNT(*) AS c FROM borrowing_records WHERE status = 'borrowed'");
if ($row && isset($row['c'])) { $kpi_borrows = (int)$row['c']; }

// KPI: overdues
$kpi_overdue = 0;
$row = $db->fetchOne("SELECT COUNT(*) AS c FROM borrowing_records WHERE status = 'overdue'");
if ($row && isset($row['c'])) { $kpi_overdue = (int)$row['c']; }

// Recent activity: last 10 borrow/return events
$recentActivity = $db->fetchAll(
    "SELECT br.created_at, br.status, u.fullname, u.username, b.title
     FROM borrowing_records br
     JOIN users u ON br.user_id = u.id
     JOIN books b ON br.book_id = b.id
     ORDER BY br.created_at DESC
     LIMIT 10"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #1a252f;
            --light-bg: #ecf0f1;
            --dark-text: #2d3748;
            --light-text: #f7fafc;
            --accent: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: var(--light-bg); color: var(--dark-text); line-height: 1.6; }
        .container { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 260px; background-color: var(--primary-color); color: var(--light-text); padding: 20px 0; box-shadow: 2px 0 5px rgba(0,0,0,0.1); display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { text-align: center; padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .user-profile { display: flex; flex-direction: column; align-items: center; }
        .user-avatar { width: 80px; height: 80px; border-radius: 50%; background-color: #ecf0f1; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; color: var(--primary-color); font-size: 30px; }
        .user-info { text-align: center; }
        .user-name { font-weight: bold; margin-bottom: 5px; }
        .user-role { font-size: 0.9rem; opacity: 0.9; }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 20px 0; }
        .nav-item { display: flex; align-items: center; padding: 12px 20px; color: var(--light-text); text-decoration: none; transition: all 0.3s; }
        .nav-item:hover { background-color: var(--secondary-color); }
        .nav-item i { margin-right: 10px; font-size: 18px; }

        /* Main content */
        .main-content { flex: 1; margin-left: 260px; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .page-title { color: white; background-color: var(--primary-color); padding: 15px; width: 90%; text-align: center; margin: 20px 0; border-radius: 5px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .grid { width: 90%; display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .card { background: white; border-radius: 10px; padding: 18px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .card .title { font-size: 14px; opacity: 0.7; }
        .card .value { font-size: 28px; font-weight: bold; margin-top: 6px; }
        .card-row { display: flex; align-items: center; justify-content: space-between; }
        .badge { font-size: 12px; padding: 4px 8px; border-radius: 999px; color: white; }
        .badge.accent { background: var(--accent); }
        .badge.warn { background: var(--warning); }
        .badge.danger { background: var(--danger); }

        /* Tables */
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .table th { font-size: 12px; text-transform: uppercase; opacity: 0.7; }

        .section { width: 90%; margin-top: 20px; }
        .section h3 { margin-bottom: 10px; }

        @media (max-width: 1200px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } .main-content { margin-left: 0; } .sidebar { position: relative; width: 100%; height: auto; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="user-profile">
                    <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
                    <div class="user-info">
                        <div class="user-name"><?= $_SESSION['fullname'] ?? $_SESSION['username'] ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="admin.dashboard.php" class="nav-item"><i class="fas fa-gauge"></i> Dashboard</a>
                <a href="admin.users.php" class="nav-item"><i class="fas fa-users"></i> Users</a>
                <a href="admin.books.php" class="nav-item"><i class="fas fa-book"></i> Books</a>
                <a href="admin.transactions.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Transactions</a>
                <a href="admin.messages.php" class="nav-item"><i class="fas fa-envelope"></i> Messages</a>
                <a href="admin.reports.php" class="nav-item"><i class="fas fa-file-alt"></i> Reports</a>
                <a href="admin.settings.php" class="nav-item"><i class="fas fa-gear"></i> Settings</a>
                <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>

        <div class="main-content">
            <div class="page-title">Admin Dashboard</div>

            <!-- KPI Cards -->
            <div class="grid">
                <div class="card">
                    <div class="card-row">
                        <div>
                            <div class="title">Total Users</div>
                            <div class="value" id="kpi-users"><?= number_format($kpi_users) ?></div>
                        </div>
                        <i class="fas fa-users" style="font-size:26px;color:#64748b"></i>
                    </div>
                </div>
                <div class="card">
                    <div class="card-row">
                        <div>
                            <div class="title">Books</div>
                            <div class="value" id="kpi-books"><?= number_format($kpi_books) ?></div>
                        </div>
                        <i class="fas fa-book" style="font-size:26px;color:#64748b"></i>
                    </div>
                </div>
                <div class="card">
                    <div class="card-row">
                        <div>
                            <div class="title">Active Borrows</div>
                            <div class="value" id="kpi-borrows"><?= number_format($kpi_borrows) ?></div>
                        </div>
                        <span class="badge warn">Live</span>
                    </div>
                </div>
                <div class="card">
                    <div class="card-row">
                        <div>
                            <div class="title">Overdues</div>
                            <div class="value" id="kpi-overdue"><?= number_format($kpi_overdue) ?></div>
                        </div>
                        <span class="badge danger">Alert</span>
                    </div>
                </div>
            </div>

            <!-- Recent activity placeholder -->
            <div class="section">
                <h3>Recent Activity</h3>
                <div class="card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Event</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentActivity)): ?>
                                <?php foreach ($recentActivity as $ev): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($ev['created_at']) ?></td>
                                        <td>
                                            <?php
                                                $status = strtolower($ev['status']);
                                                if ($status === 'borrowed') {
                                                    echo 'Borrowed "' . htmlspecialchars($ev['title']) . '"';
                                                } elseif ($status === 'returned') {
                                                    echo 'Returned "' . htmlspecialchars($ev['title']) . '"';
                                                } elseif ($status === 'overdue') {
                                                    echo 'Overdue "' . htmlspecialchars($ev['title']) . '"';
                                                } elseif ($status === 'renewed') {
                                                    echo 'Renewed "' . htmlspecialchars($ev['title']) . '"';
                                                } else {
                                                    echo ucfirst(htmlspecialchars($ev['status'])) . ' "' . htmlspecialchars($ev['title']) . '"';
                                                }
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($ev['fullname'] ?: $ev['username']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" style="opacity:.7">No data yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
