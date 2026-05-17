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
