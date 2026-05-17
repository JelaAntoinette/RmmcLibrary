<<<<<<< HEAD
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'config/layout.php';

requireLogin();

$db     = new Database();
$userId = $_SESSION['user_id'];

$user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
if (!$user) { setMessage('error','User not found'); redirect('0.1.php'); }

// Handle borrow POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'borrow') {
    $bookId = (int)($_POST['book_id'] ?? 0);
    if (canBorrowBook($userId, $bookId, $db)) {
        $db->insert('borrowing_records', [
            'user_id'     => $userId,
            'book_id'     => $bookId,
            'borrow_date' => date('Y-m-d'),
            'due_date'    => date('Y-m-d', strtotime('+14 days')),
            'status'      => 'borrowed',
        ]);
        $db->query("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?", [$bookId]);
        setMessage('success', 'Book borrowed successfully! Due in 14 days.');
    } else {
        setMessage('error', 'Cannot borrow this book. You may have overdue books or reached the borrowing limit.');
    }
    redirect('3.list.php');
}

$search   = sanitizeInput($_GET['search']   ?? '');
$category = sanitizeInput($_GET['category'] ?? 'all');
$page     = max(1, (int)($_GET['page'] ?? 1));
$limit    = 12;
$offset   = ($page - 1) * $limit;

$books      = getAvailableBooks($db, $search, $category, $limit, $offset);
$categories = getBookCategories($db);

// Which books has this user already borrowed?
$borrowedBooks = [];
if (!empty($books)) {
    $ids  = array_column($books, 'id');
    $ph   = implode(',', array_fill(0, count($ids), '?'));
    $rows = $db->fetchAll(
        "SELECT book_id FROM borrowing_records WHERE user_id = ? AND book_id IN ($ph) AND status = 'borrowed'",
        array_merge([$userId], $ids)
    );
    $borrowedBooks = array_column($rows, 'book_id');
}

// Total for pagination
$cntSql    = "SELECT COUNT(*) as total FROM books WHERE is_active = 1";
$cntParams = [];
if (!empty($search)) {
    $cntSql   .= " AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
    $t         = "%{$search}%";
    $cntParams = array_merge($cntParams, [$t, $t, $t]);
}
if ($category !== 'all') { $cntSql .= " AND category = ?"; $cntParams[] = $category; }
$totalBooks = (int)($db->fetchOne($cntSql, $cntParams)['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalBooks / $limit));

$unread = getUnreadMessageCount($userId, $db);

renderPublicHead('Book Catalog', '');
?>
  <style>
    body { font-family: 'Open Sans', sans-serif; }
    .search-bar {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,.07);
      padding: 18px 20px;
      margin-bottom: 24px;
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      align-items: center;
    }
    .search-bar input, .search-bar select {
      padding: 9px 14px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: 'Open Sans', sans-serif;
      font-size: .9rem;
    }
    .search-bar input { flex: 1; min-width: 200px; }
    .search-bar select { min-width: 160px; }
    .search-bar input:focus, .search-bar select:focus { outline: none; border-color: var(--accent); }

    .books-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 20px;
      margin-bottom: 28px;
    }
    .book-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 14px rgba(0,0,0,.07);
      overflow: hidden;
      transition: transform .2s, box-shadow .2s;
      display: flex;
      flex-direction: column;
    }
    .book-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
    .book-cover {
      height: 160px;
      background: linear-gradient(135deg, var(--primary) 0%, #3d5a80 100%);
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,.5);
      font-size: 3rem;
    }
    .book-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
    .book-title { font-weight: 700; color: var(--primary); margin-bottom: 4px; font-size: .95rem; line-height: 1.3; }
    .book-author { color: var(--text-muted); font-size: .85rem; margin-bottom: 10px; }
    .book-meta { font-size: .8rem; color: #666; margin-bottom: 12px; }
    .book-meta span { display: inline-block; background: #f0f4f8; border-radius: 12px; padding: 2px 8px; margin-right: 4px; margin-bottom: 4px; }
    .book-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: center; }
    .avail-badge { font-size: .78rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
    .avail-yes { background: #d4edda; color: #155724; }
    .avail-no  { background: #f8d7da; color: #721c24; }

    .pagination { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-top: 8px; }
    .pagination a, .pagination span {
      padding: 7px 13px;
      border-radius: 7px;
      border: 1px solid var(--border);
      text-decoration: none;
      font-size: .88rem;
      color: var(--primary);
      transition: background .2s;
    }
    .pagination a:hover { background: #f0f4f8; }
    .pagination .cur { background: var(--primary); color: #fff; border-color: var(--primary); }
    .pagination .dis { color: #aaa; cursor: default; }
  </style>
</head>
<body>
<?php renderDashNav('books', $unread); ?>

<div class="page-wrapper">

  <h1 style="font-size:1.5rem;font-weight:700;color:var(--primary);margin-bottom:20px;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-book" style="color:var(--accent);"></i> Book Catalog
    <span style="font-size:.9rem;font-weight:400;color:var(--text-muted);margin-left:4px;">(<?= $totalBooks ?> books)</span>
  </h1>

  <?php if ($err = getMessage('error')): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>
  <?php if ($suc = getMessage('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($suc) ?></div>
  <?php endif; ?>

  <!-- Search -->
  <form class="search-bar" method="GET">
    <input type="text" name="search" placeholder="Search by title, author, or ISBN…" value="<?= htmlspecialchars($search) ?>">
    <select name="category">
      <option value="all">All Categories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
    <?php if (!empty($search) || $category !== 'all'): ?>
      <a href="3.list.php" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    <?php endif; ?>
  </form>

  <!-- Grid -->
  <div class="books-grid">
    <?php if (empty($books)): ?>
      <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--text-muted);">
        <i class="fas fa-book" style="font-size:3rem;opacity:.3;display:block;margin-bottom:12px;"></i>
        <p>No books found matching your criteria.</p>
        <a href="3.list.php" style="color:var(--accent);">Clear filters</a>
      </div>
    <?php else: ?>
      <?php foreach ($books as $book): ?>
        <div class="book-card">
          <div class="book-cover"><i class="fas fa-book"></i></div>
          <div class="book-body">
            <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
            <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>
            <div class="book-meta">
              <?php if ($book['category']): ?><span><?= htmlspecialchars($book['category']) ?></span><?php endif; ?>
              <?php if ($book['publication_year']): ?><span><?= $book['publication_year'] ?></span><?php endif; ?>
              <?php if ($book['isbn']): ?><span>ISBN: <?= htmlspecialchars($book['isbn']) ?></span><?php endif; ?>
            </div>
            <div class="book-footer">
              <span class="avail-badge <?= $book['available_copies'] > 0 ? 'avail-yes' : 'avail-no' ?>">
                <?= $book['available_copies'] ?>/<?= $book['total_copies'] ?> available
              </span>
              <?php if (in_array($book['id'], $borrowedBooks)): ?>
                <button class="btn btn-secondary" disabled style="font-size:.8rem;padding:6px 12px;opacity:.6;cursor:not-allowed;">
                  <i class="fas fa-check"></i> Borrowed
                </button>
              <?php elseif ($book['available_copies'] > 0): ?>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="action"  value="borrow">
                  <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                  <button type="submit" class="btn btn-success" style="font-size:.8rem;padding:6px 12px;"
                          onclick="return confirm('Borrow &quot;<?= htmlspecialchars(addslashes($book['title'])) ?>&quot;?')">
                    <i class="fas fa-book"></i> Borrow
                  </button>
                </form>
              <?php else: ?>
                <button class="btn btn-secondary" disabled style="font-size:.8rem;padding:6px 12px;opacity:.6;cursor:not-allowed;">
                  Unavailable
                </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
  <div class="pagination">
    <?php if ($page > 1): ?>
      <a href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>"><i class="fas fa-chevron-left"></i> Prev</a>
    <?php else: ?>
      <span class="dis"><i class="fas fa-chevron-left"></i> Prev</span>
    <?php endif; ?>

    <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
      <?php if ($i === $page): ?>
        <span class="cur"><?= $i ?></span>
      <?php else: ?>
        <a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a>
      <?php endif; ?>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
      <a href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>">Next <i class="fas fa-chevron-right"></i></a>
    <?php else: ?>
      <span class="dis">Next <i class="fas fa-chevron-right"></i></span>
    <?php endif; ?>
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
$userId = $_SESSION['user_id'];

// Get user information
$userSql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}

// Get search parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? 'all';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 12;

$offset = ($page - 1) * $limit;

// Get books with QR code information
$books = getAvailableBooks($db, $search, $category, $limit, $offset);

// Get categories for filter
$categories = getBookCategories($db);

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM books WHERE available_copies > 0 AND is_active = 1";
$countParams = [];

if (!empty($search)) {
    $countSql .= " AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
    $searchTerm = "%{$search}%";
    $countParams = array_merge($countParams, [$searchTerm, $searchTerm, $searchTerm]);
}

if ($category !== 'all') {
    $countSql .= " AND category = ?";
    $countParams[] = $category;
}

$totalBooks = $db->fetchOne($countSql, $countParams)['total'];
$totalPages = ceil($totalBooks / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book List</title>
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

        /* Search and Filter Section */
        .search-section {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            padding: 20px;
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            min-width: 200px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.2);
        }

        .category-select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            min-width: 150px;
        }

        .search-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .search-btn:hover {
            background-color: var(--secondary-color);
        }

        .qr-actions {
            display: flex;
            gap: 10px;
            margin-left: auto;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-success {
            background-color: var(--available-color);
            color: white;
        }

        .btn-warning {
            background-color: var(--processing-color);
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* Books Grid */
        .books-grid {
            width: 80%;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .book-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .book-cover {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
        }

        .book-qr {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .book-qr:hover {
            background-color: white;
        }

        .book-qr img {
            width: 30px;
            height: 30px;
        }

        .book-info {
            padding: 20px;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .book-author {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .book-details {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }

        .book-details div {
            margin-bottom: 5px;
        }

        .book-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-available {
            background-color: #d4edda;
            color: var(--available-color);
        }
        
        .status-unavailable {
            background-color: #f8d7da;
            color: var(--borrowed-color);
        }

        .book-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .action-btn.borrow {
            background-color: var(--available-color);
            color: white;
        }

        .action-btn.return {
            background-color: var(--processing-color);
            color: white;
        }

        .action-btn.info {
            background-color: var(--primary-color);
            color: white;
        }

        .action-btn:hover {
            opacity: 0.9;
        }

        .action-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: var(--primary-color);
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .pagination a:hover {
            background-color: #f8f9fa;
        }

        .pagination .current {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination .disabled {
            color: #6c757d;
            cursor: not-allowed;
        }

        /* QR Code Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            display: none;
        }

        .modal {
            background-color: white;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .modal-body {
            padding: 20px;
            text-align: center;
        }

        .qr-code-display {
            margin: 20px 0;
        }

        .qr-code-display img {
            max-width: 100%;
            height: auto;
        }

        .barcode-display {
            margin: 20px 0;
        }

        .barcode-display img {
            max-width: 100%;
            height: auto;
        }

        .print-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px;
        }

        .print-btn:hover {
            background-color: var(--secondary-color);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .books-grid {
                width: 90%;
            }
            
            .search-section {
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
            
            .books-grid {
                width: 100%;
                grid-template-columns: 1fr;
            }
            
            .search-section {
                width: 100%;
            }
            
            .search-form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .qr-actions {
                margin-left: 0;
                justify-content: center;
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
                <a href="3.list.php" class="nav-item active">
                    <i class="fas fa-book"></i> Books
                </a>
                <a href="4.messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>
                <a href="barcode_scanner.php" class="nav-item">
                    <i class="fas fa-qrcode"></i> Barcode Scanner
                </a>
                 <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">BOOK CATALOG</h2>

            <!-- Search and Filter Section -->
            <div class="search-section">
                <form class="search-form" method="GET">
                    <input type="text" name="search" class="search-input" 
                           placeholder="Search books by title, author, or ISBN..." 
                           value="<?= htmlspecialchars($search) ?>">
                    
                    <select name="category" class="category-select">
                    <option value="all">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" 
                                    <?= $category === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                </select>
                    
                    <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i> Search
                </button>
                    
                    <div class="qr-actions">
                        <button type="button" class="btn btn-success" onclick="generateAllQRCodes()">
                            <i class="fas fa-qrcode"></i> Generate QR Codes
                        </button>
                        <button type="button" class="btn btn-warning" onclick="printQRCodes()">
                            <i class="fas fa-print"></i> Print QR Codes
                        </button>
                    </div>
                </form>
                </div>

            <!-- Books Grid -->
            <div class="books-grid">
                <?php if (empty($books)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #6c757d;">
                        <i class="fas fa-book" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                        <p>No books found matching your criteria.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                <div class="book-card">
                    <div class="book-cover">
                        <i class="fas fa-book"></i>
                                <div class="book-qr" onclick="showQRCode(<?= $book['id'] ?>, '<?= htmlspecialchars($book['title']) ?>')">
                                    <?php if ($book['qr_code']): ?>
                                        <img src="https://chart.googleapis.com/chart?chs=30x30&chld=M|0&cht=qr&chl=<?= urlencode($book['qr_code']) ?>" 
                                             alt="QR Code">
                                    <?php else: ?>
                                        <i class="fas fa-qrcode"></i>
                                    <?php endif; ?>
                    </div>
                </div>

                            <div class="book-info">
                                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                                <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>
                                
                    <div class="book-details">
                                    <div><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn'] ?: 'N/A') ?></div>
                                    <div><strong>Publisher:</strong> <?= htmlspecialchars($book['publisher'] ?: 'N/A') ?></div>
                                    <div><strong>Year:</strong> <?= htmlspecialchars($book['publication_year'] ?: 'N/A') ?></div>
                                    <div><strong>Category:</strong> <?= htmlspecialchars($book['category'] ?: 'N/A') ?></div>
                                    <div><strong>Location:</strong> <?= htmlspecialchars($book['location'] ?: 'N/A') ?></div>
                        </div>
                                
                        <div class="book-status">
                                    <span class="status-badge status-<?= $book['available_copies'] > 0 ? 'available' : 'unavailable' ?>">
                                        <?= $book['available_copies'] > 0 ? 'Available' : 'Unavailable' ?>
                                    </span>
                                    <small><?= $book['available_copies'] ?>/<?= $book['total_copies'] ?> copies</small>
                </div>

                                <div class="book-actions">
                                    <button class="action-btn info" onclick="showBookDetails(<?= $book['id'] ?>)">
                                        <i class="fas fa-info-circle"></i> Details
                                    </button>
                                    <?php if ($book['available_copies'] > 0): ?>
                                        <button class="action-btn borrow" onclick="borrowBook(<?= $book['id'] ?>)">
                                            <i class="fas fa-book"></i> Borrow
                                        </button>
                                    <?php else: ?>
                                        <button class="action-btn return" onclick="returnBook(<?= $book['id'] ?>)">
                                            <i class="fas fa-undo"></i> Return
                                        </button>
                                    <?php endif; ?>
                    </div>
                        </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php else: ?>
                        <span class="disabled"><i class="fas fa-chevron-left"></i> Previous</span>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="current"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <span class="disabled">Next <i class="fas fa-chevron-right"></i></span>
                    <?php endif; ?>
                    </div>
            <?php endif; ?>
                        </div>
                        </div>

    <!-- QR Code Modal -->
    <div class="modal-overlay" id="qrModal">
        <div class="modal">
            <div class="modal-header">
                <h3 id="qrModalTitle">QR Code</h3>
                <button class="modal-close" id="closeQRModal">&times;</button>
                    </div>
            <div class="modal-body">
                <div class="qr-code-display" id="qrCodeDisplay">
                    <!-- QR code will be loaded here -->
                </div>
                <div class="barcode-display" id="barcodeDisplay">
                    <!-- Barcode will be loaded here -->
            </div>
                <button class="print-btn" onclick="printQRCode()">
                    <i class="fas fa-print"></i> Print QR Code
                </button>
            </div>
        </div>
    </div>

    <script>
        // QR Code Modal
        const qrModal = document.getElementById('qrModal');
        const closeQRModal = document.getElementById('closeQRModal');
        const qrModalTitle = document.getElementById('qrModalTitle');
        const qrCodeDisplay = document.getElementById('qrCodeDisplay');
        const barcodeDisplay = document.getElementById('barcodeDisplay');

        closeQRModal.addEventListener('click', () => {
            qrModal.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target === qrModal) {
                qrModal.style.display = 'none';
            }
        });

        function showQRCode(bookId, bookTitle) {
            qrModalTitle.textContent = `QR Code - ${bookTitle}`;
            qrCodeDisplay.innerHTML = '<div style="text-align: center;"><i class="fas fa-spinner fa-spin"></i> Loading QR Code...</div>';
            barcodeDisplay.innerHTML = '';
            qrModal.style.display = 'flex';

            // Generate or get QR code
            fetch('api/qrcode.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=generate_book_qr&book_id=${bookId}`
            })
            .then(response => response.json())
            .then(data => {
                console.log('QR Code API Response:', data);
                if (data.success) {
                    qrCodeDisplay.innerHTML = `
                        <h4>QR Code</h4>
                        <img src="${data.qr_code.image_url}" alt="QR Code" style="max-width: 200px;" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display: none; color: #666; padding: 10px; border: 1px dashed #ccc;">
                            <strong>QR Code Data:</strong><br>
                            <code style="font-size: 12px; word-break: break-all;">${data.qr_code.data}</code>
                        </div>
                        <p><small>Scan this QR code to quickly access book information</small></p>
                    `;
                    barcodeDisplay.innerHTML = `
                        <h4>Barcode</h4>
                        <img src="${data.barcode_image}" alt="Barcode" style="max-width: 300px;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display: none; color: #666; padding: 10px; border: 1px dashed #ccc;">
                            <strong>Barcode Data:</strong><br>
                            <code style="font-size: 14px;">${data.barcode}</code>
                        </div>
                        <p><small>Barcode: ${data.barcode}</small></p>
                    `;
                } else {
                    qrCodeDisplay.innerHTML = `<p style="color: red;">Error: ${data.error}</p>`;
                }
            })
            .catch(error => {
                console.error('Error generating QR code:', error);
                qrCodeDisplay.innerHTML = '<p style="color: red;">Error generating QR code</p>';
            });
        }

        function generateAllQRCodes() {
            if (!confirm('This will generate QR codes for all books that don\'t have them. Continue?')) {
                return;
            }

            fetch('api/qrcode.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=generate_all_qr'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`QR codes generated successfully!\nGenerated: ${data.generated}\nErrors: ${data.errors}`);
                    location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error generating QR codes:', error);
                alert('Error generating QR codes');
            });
        }

        function printQRCodes() {
            // Get all book IDs
                const bookCards = document.querySelectorAll('.book-card');
            const bookIds = Array.from(bookCards).map(card => {
                const qrDiv = card.querySelector('.book-qr');
                return qrDiv ? qrDiv.getAttribute('onclick').match(/\d+/)[0] : null;
            }).filter(id => id);

            if (bookIds.length === 0) {
                alert('No books found to print QR codes for');
                return;
            }

            fetch('api/qrcode.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=print_qr_codes&book_ids=${JSON.stringify(bookIds)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Open print window with QR codes
                    const printWindow = window.open('', '_blank');
                    let printContent = `
                        <html>
                        <head>
                            <title>QR Codes - RMMC Library</title>
                            <style>
                                body { font-family: Arial, sans-serif; margin: 20px; }
                                .qr-page { page-break-after: always; margin-bottom: 30px; }
                                .qr-item { display: inline-block; margin: 10px; text-align: center; }
                                .qr-code img { max-width: 150px; }
                                .barcode img { max-width: 200px; }
                                .book-title { font-weight: bold; margin: 10px 0; }
                                .book-details { font-size: 0.9rem; color: #666; }
                            </style>
                        </head>
                        <body>
                            <h1>RMMC Library - QR Codes</h1>
                    `;

                    data.qr_codes.forEach((item, index) => {
                        printContent += `
                            <div class="qr-page">
                                <div class="qr-item">
                                    <div class="book-title">${item.book.title}</div>
                                    <div class="book-details">by ${item.book.author}</div>
                                    <div class="qr-code">
                                        <img src="${item.qr_image}" alt="QR Code">
                                    </div>
                                    <div class="barcode">
                                        <img src="${item.barcode_image}" alt="Barcode">
                                    </div>
                                    <div class="book-details">
                                        ISBN: ${item.book.isbn || 'N/A'}<br>
                                        Barcode: ${item.barcode}
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    printContent += '</body></html>';
                    printWindow.document.write(printContent);
                    printWindow.document.close();
                    printWindow.print();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error printing QR codes:', error);
                alert('Error printing QR codes');
            });
        }

        function printQRCode() {
            window.print();
        }

        function showBookDetails(bookId) {
            // Redirect to book details or show modal
            window.open(`book_details.php?id=${bookId}`, '_blank');
        }

        function borrowBook(bookId) {
            if (!confirm('Are you sure you want to borrow this book?')) {
                return;
            }

            fetch('api/borrow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'borrow',
                    book_id: bookId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Book borrowed successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.error || 'Failed to borrow book'));
                }
            })
            .catch(error => {
                console.error('Error borrowing book:', error);
                alert('Error borrowing book');
            });
        }

        function returnBook(bookId) {
            if (!confirm('Are you sure you want to return this book?')) {
                return;
            }

            fetch('api/borrow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'return',
                    book_id: bookId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Book returned successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.error || 'Failed to return book'));
                }
            })
            .catch(error => {
                console.error('Error returning book:', error);
                alert('Error returning book');
            });
        }
    </script>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
