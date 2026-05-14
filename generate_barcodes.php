<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'libs/qrcode.php';

// Check if user is logged in and is admin/librarian
requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Get user role
$userSql = "SELECT role FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!in_array($user['role'], ['admin', 'librarian'])) {
    setMessage('error', 'You do not have permission to generate barcodes');
    redirect('1.userdashboard.php');
}

$message = '';
$messageType = '';

// Handle barcode generation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'generate_all') {
        // Get all books without barcodes
        $booksSql = "SELECT * FROM books WHERE (barcode IS NULL OR barcode = '') AND is_active = 1";
        $books = $db->fetchAll($booksSql);
        
        $generated = 0;
        $errors = 0;
        
        foreach ($books as $book) {
            try {
                $codes = QRCodeGenerator::generateBookCodes($book['id'], $book['isbn']);
                
                $updateSql = "UPDATE books SET qr_code = ?, barcode = ? WHERE id = ?";
                $result = $db->query($updateSql, [$codes['qr_code']['data'], $codes['barcode'], $book['id']]);
                
                if ($result !== false) {
                    $generated++;
                } else {
                    $errors++;
                }
            } catch (Exception $e) {
                $errors++;
            }
        }
        
        $message = "Generated barcodes for $generated books. Errors: $errors";
        $messageType = $errors === 0 ? 'success' : 'warning';
    }
}

// Get books with and without barcodes
$booksWithBarcode = $db->fetchAll("SELECT id, isbn, title, barcode FROM books WHERE barcode IS NOT NULL AND barcode != '' ORDER BY title");
$booksWithoutBarcode = $db->fetchAll("SELECT id, isbn, title FROM books WHERE (barcode IS NULL OR barcode = '') AND is_active = 1 ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Barcodes - RMMC Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ecf0f1;
            color: #2d3748;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
            padding: 30px;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #2c3e50;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-label {
            color: #7f8c8d;
            margin-top: 5px;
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
            background: #2c3e50;
            color: white;
        }
        .btn-primary:hover {
            background: #1a252f;
        }
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 1.3em;
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ecf0f1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #2c3e50;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: bold;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-barcode"></i> Barcode Management</h1>
        <p class="subtitle">Generate and manage book barcodes for the library system</p>
        
        <?php if ($message): ?>
            <div class="message <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= count($booksWithBarcode) ?></div>
                <div class="stat-label">Books with Barcodes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($booksWithoutBarcode) ?></div>
                <div class="stat-label">Books without Barcodes</div>
            </div>
        </div>
        
        <?php if (!empty($booksWithoutBarcode)): ?>
            <div class="section">
                <h2 class="section-title">Generate Missing Barcodes</h2>
                <p>The following <?= count($booksWithoutBarcode) ?> books need barcodes:</p>
                
                <form method="POST" style="margin-bottom: 20px;">
                    <input type="hidden" name="action" value="generate_all">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sync"></i> Generate All Barcodes
                    </button>
                </form>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($booksWithoutBarcode as $book): ?>
                            <tr>
                                <td><?= (int)$book['id'] ?></td>
                                <td><?= htmlspecialchars($book['title']) ?></td>
                                <td><?= htmlspecialchars($book['author'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($book['isbn'] ?? 'N/A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($booksWithBarcode)): ?>
            <div class="section">
                <h2 class="section-title">Books with Barcodes</h2>
                <p><?= count($booksWithBarcode) ?> books have been assigned barcodes:</p>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Barcode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($booksWithBarcode as $book): ?>
                            <tr>
                                <td><?= (int)$book['id'] ?></td>
                                <td><?= htmlspecialchars($book['title']) ?></td>
                                <td><code><?= htmlspecialchars($book['barcode']) ?></code></td>
                                <td><span class="badge badge-success">Ready</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <a href="admin.books.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Books
        </a>
    </div>
</body>
</html>
