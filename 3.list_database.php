<<<<<<< HEAD
<?php 
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
requireLogin();

$db = new Database();

// Handle book borrowing
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'borrow') {
    $bookId = (int)$_POST['book_id'];
    $userId = $_SESSION['user_id'];
    
    if (canBorrowBook($userId, $bookId, $db)) {
        // Borrow the book
        $borrowData = [
            'user_id' => $userId,
            'book_id' => $bookId,
            'borrow_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+14 days')),
            'status' => 'borrowed'
        ];
        
        if ($db->insert('borrowing_records', $borrowData)) {
            // Update available copies
            $db->query("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?", [$bookId]);
            setMessage('success', 'Book borrowed successfully!');
        } else {
            setMessage('error', 'Failed to borrow book. Please try again.');
        }
    } else {
        setMessage('error', 'Cannot borrow this book. You may have overdue books or reached the borrowing limit.');
    }
    
    redirect('3.list.php');
}

// Get search parameters
$search = sanitizeInput($_GET['search'] ?? '');
$category = sanitizeInput($_GET['category'] ?? 'all');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

// Get books
$books = getAvailableBooks($db, $search, $category, $limit, $offset);
$categories = getBookCategories($db);

// Get user's borrowed books for status checking
$borrowedBooks = [];
if ($books) {
    $bookIds = array_column($books, 'id');
    $placeholders = str_repeat('?,', count($bookIds) - 1) . '?';
    $sql = "SELECT book_id FROM borrowing_records WHERE user_id = ? AND book_id IN ($placeholders) AND status = 'borrowed'";
    $params = array_merge([$_SESSION['user_id']], $bookIds);
    $borrowed = $db->fetchAll($sql, $params);
    $borrowedBooks = array_column($borrowed, 'book_id');
}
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
        
        .nav-item:hover {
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

        /* Message Styles */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            width: 80%;
            text-align: center;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Search Container */
        .search-container {
            width: 80%;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-input, .category-select, .sort-select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            flex: 1;
            min-width: 150px;
        }

        .search-btn {
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .search-btn:hover {
            background-color: var(--secondary-color);
        }

        /* Book Grid Styles */
        .book-grid {
            width: 80%;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .book-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .book-cover {
            height: 180px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #eee;
        }

        .book-cover i {
            font-size: 60px;
            color: var(--primary-color);
            opacity: 0.7;
        }

        .book-details {
            padding: 15px;
        }

        .book-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .book-author {
            color: #666;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .book-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

        .book-category {
            background-color: #f0f0f0;
            padding: 3px 8px;
            border-radius: 15px;
            color: #555;
        }

        .book-isbn {
            color: #777;
        }

        .book-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-available {
            background-color: #d4edda;
            color: var(--available-color);
        }
        
        .status-borrowed {
            background-color: #f8d7da;
            color: var(--borrowed-color);
        }

        .borrow-btn {
            padding: 8px 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 0.9rem;
        }
        
        .borrow-btn:hover:not(:disabled) {
            background-color: var(--secondary-color);
        }
        
        .borrow-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        /* Pagination */
        .pagination {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .page-link {
            padding: 8px 12px;
            background-color: white;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .page-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .page-link:hover:not(.active) {
            background-color: #f8f9fa;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .book-grid {
                width: 90%;
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
            
            .search-container, .page-title, .alert {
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
            
            .search-container {
                width: 100%;
                flex-direction: column;
            }
            
            .book-grid {
                width: 100%;
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .page-title, .alert {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .book-grid {
                grid-template-columns: 1fr;
            }
            
            .book-card {
                max-width: 100%;
            }
            
            .pagination {
                flex-wrap: wrap;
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

                <a href="3.list.php" class="nav-item active">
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
        <div class="main-content">
            <h2 class="page-title">BOOKS</h2>

            <!-- Display Messages -->
            <?php if ($error = getMessage('error')): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success = getMessage('success')): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <!-- Search Form -->
            <div class="search-container">
                <form method="GET" style="display: flex; gap: 10px; width: 100%; flex-wrap: wrap;">
                    <input type="text" name="search" class="search-input" placeholder="Search by title, author, or ISBN..." value="<?= htmlspecialchars($search) ?>">
                    <select name="category" class="category-select">
                        <option value="all">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>

            <!-- Book Grid -->
            <div class="book-grid">
                <?php if (empty($books)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-book" style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;"></i>
                        <h3>No books found</h3>
                        <p>Try adjusting your search criteria</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <div class="book-card">
                            <div class="book-cover">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="book-details">
                                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                                <div class="book-author"><?= htmlspecialchars($book['author']) ?></div>
                                <div class="book-meta">
                                    <span class="book-category"><?= htmlspecialchars($book['category']) ?></span>
                                    <span class="book-isbn"><?= htmlspecialchars($book['isbn']) ?></span>
                                </div>
                                <div class="book-status">
                                    <span class="status-badge status-available">
                                        <?= $book['available_copies'] ?> Available
                                    </span>
                                    <?php if (in_array($book['id'], $borrowedBooks)): ?>
                                        <button class="borrow-btn" disabled>Already Borrowed</button>
                                    <?php elseif ($book['available_copies'] > 0): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="borrow">
                                            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                            <button type="submit" class="borrow-btn" onclick="return confirm('Borrow <?= htmlspecialchars($book['title']) ?>?')">
                                                Borrow
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="borrow-btn" disabled>Unavailable</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" class="page-link">Previous</a>
                <?php endif; ?>
                
                <a href="?page=<?= $page ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" class="page-link active"><?= $page ?></a>
                
                <?php if (count($books) == $limit): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" class="page-link">Next</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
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

// Handle book borrowing
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'borrow') {
    $bookId = (int)$_POST['book_id'];
    $userId = $_SESSION['user_id'];
    
    if (canBorrowBook($userId, $bookId, $db)) {
        // Borrow the book
        $borrowData = [
            'user_id' => $userId,
            'book_id' => $bookId,
            'borrow_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+14 days')),
            'status' => 'borrowed'
        ];
        
        if ($db->insert('borrowing_records', $borrowData)) {
            // Update available copies
            $db->query("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?", [$bookId]);
            setMessage('success', 'Book borrowed successfully!');
        } else {
            setMessage('error', 'Failed to borrow book. Please try again.');
        }
    } else {
        setMessage('error', 'Cannot borrow this book. You may have overdue books or reached the borrowing limit.');
    }
    
    redirect('3.list.php');
}

// Get search parameters
$search = sanitizeInput($_GET['search'] ?? '');
$category = sanitizeInput($_GET['category'] ?? 'all');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

// Get books
$books = getAvailableBooks($db, $search, $category, $limit, $offset);
$categories = getBookCategories($db);

// Get user's borrowed books for status checking
$borrowedBooks = [];
if ($books) {
    $bookIds = array_column($books, 'id');
    $placeholders = str_repeat('?,', count($bookIds) - 1) . '?';
    $sql = "SELECT book_id FROM borrowing_records WHERE user_id = ? AND book_id IN ($placeholders) AND status = 'borrowed'";
    $params = array_merge([$_SESSION['user_id']], $bookIds);
    $borrowed = $db->fetchAll($sql, $params);
    $borrowedBooks = array_column($borrowed, 'book_id');
}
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
        
        .nav-item:hover {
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

        /* Message Styles */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            width: 80%;
            text-align: center;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Search Container */
        .search-container {
            width: 80%;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-input, .category-select, .sort-select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            flex: 1;
            min-width: 150px;
        }

        .search-btn {
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .search-btn:hover {
            background-color: var(--secondary-color);
        }

        /* Book Grid Styles */
        .book-grid {
            width: 80%;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .book-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .book-cover {
            height: 180px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #eee;
        }

        .book-cover i {
            font-size: 60px;
            color: var(--primary-color);
            opacity: 0.7;
        }

        .book-details {
            padding: 15px;
        }

        .book-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .book-author {
            color: #666;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .book-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

        .book-category {
            background-color: #f0f0f0;
            padding: 3px 8px;
            border-radius: 15px;
            color: #555;
        }

        .book-isbn {
            color: #777;
        }

        .book-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-available {
            background-color: #d4edda;
            color: var(--available-color);
        }
        
        .status-borrowed {
            background-color: #f8d7da;
            color: var(--borrowed-color);
        }

        .borrow-btn {
            padding: 8px 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 0.9rem;
        }
        
        .borrow-btn:hover:not(:disabled) {
            background-color: var(--secondary-color);
        }
        
        .borrow-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        /* Pagination */
        .pagination {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .page-link {
            padding: 8px 12px;
            background-color: white;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .page-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .page-link:hover:not(.active) {
            background-color: #f8f9fa;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .book-grid {
                width: 90%;
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
            
            .search-container, .page-title, .alert {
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
            
            .search-container {
                width: 100%;
                flex-direction: column;
            }
            
            .book-grid {
                width: 100%;
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .page-title, .alert {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .book-grid {
                grid-template-columns: 1fr;
            }
            
            .book-card {
                max-width: 100%;
            }
            
            .pagination {
                flex-wrap: wrap;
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

                <a href="3.list.php" class="nav-item active">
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
        <div class="main-content">
            <h2 class="page-title">BOOKS</h2>

            <!-- Display Messages -->
            <?php if ($error = getMessage('error')): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success = getMessage('success')): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <!-- Search Form -->
            <div class="search-container">
                <form method="GET" style="display: flex; gap: 10px; width: 100%; flex-wrap: wrap;">
                    <input type="text" name="search" class="search-input" placeholder="Search by title, author, or ISBN..." value="<?= htmlspecialchars($search) ?>">
                    <select name="category" class="category-select">
                        <option value="all">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>

            <!-- Book Grid -->
            <div class="book-grid">
                <?php if (empty($books)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-book" style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;"></i>
                        <h3>No books found</h3>
                        <p>Try adjusting your search criteria</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <div class="book-card">
                            <div class="book-cover">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="book-details">
                                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                                <div class="book-author"><?= htmlspecialchars($book['author']) ?></div>
                                <div class="book-meta">
                                    <span class="book-category"><?= htmlspecialchars($book['category']) ?></span>
                                    <span class="book-isbn"><?= htmlspecialchars($book['isbn']) ?></span>
                                </div>
                                <div class="book-status">
                                    <span class="status-badge status-available">
                                        <?= $book['available_copies'] ?> Available
                                    </span>
                                    <?php if (in_array($book['id'], $borrowedBooks)): ?>
                                        <button class="borrow-btn" disabled>Already Borrowed</button>
                                    <?php elseif ($book['available_copies'] > 0): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="borrow">
                                            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                            <button type="submit" class="borrow-btn" onclick="return confirm('Borrow <?= htmlspecialchars($book['title']) ?>?')">
                                                Borrow
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="borrow-btn" disabled>Unavailable</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" class="page-link">Previous</a>
                <?php endif; ?>
                
                <a href="?page=<?= $page ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" class="page-link active"><?= $page ?></a>
                
                <?php if (count($books) == $limit): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" class="page-link">Next</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
