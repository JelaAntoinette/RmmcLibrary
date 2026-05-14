<?php
session_start();
require_once '../config/database.php';
require_once '../config/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$db = new Database();
$userId = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        case 'borrow':
            borrowBook($db, $userId, $input);
            break;
        case 'return':
            returnBook($db, $userId, $input);
            break;
        case 'check_availability':
            checkAvailability($db, $input);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function borrowBook($db, $userId, $input) {
    $bookId = $input['book_id'] ?? '';
    
    if (empty($bookId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID required']);
        return;
    }
    
    // Check if user can borrow
    if (!canBorrowBook($userId, $bookId, $db)) {
        http_response_code(400);
        echo json_encode(['error' => 'Cannot borrow this book. Check borrowing limits or book availability.']);
        return;
    }
    
    // Get book details
    $bookSql = "SELECT * FROM books WHERE id = ? AND is_active = 1";
    $book = $db->fetchOne($bookSql, [$bookId]);
    
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
        return;
    }
    
    if ($book['available_copies'] <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'No copies available']);
        return;
    }
    
    // Calculate due date (14 days from now)
    $borrowDate = date('Y-m-d');
    $dueDate = date('Y-m-d', strtotime('+14 days'));
    
    // Create borrowing record
    $borrowData = [
        'user_id' => $userId,
        'book_id' => $bookId,
        'borrow_date' => $borrowDate,
        'due_date' => $dueDate,
        'status' => 'borrowed'
    ];
    
    $borrowId = $db->insert('borrowing_records', $borrowData);
    
    if ($borrowId) {
        // Update available copies
        $updateSql = "UPDATE books SET available_copies = available_copies - 1 WHERE id = ?";
        $db->query($updateSql, [$bookId]);
        
        // Send notification message
        $message = "You have successfully borrowed '{$book['title']}' by {$book['author']}. Due date: {$dueDate}";
        sendMessage($userId, $userId, 'Book Borrowed', $message, 'book_reminder', $db);
        
        echo json_encode([
            'success' => true,
            'borrow_id' => $borrowId,
            'due_date' => $dueDate,
            'message' => 'Book borrowed successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to borrow book']);
    }
}

function returnBook($db, $userId, $input) {
    $bookId = $input['book_id'] ?? '';
    
    if (empty($bookId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID required']);
        return;
    }
    
    // Find active borrowing record
    $borrowSql = "SELECT * FROM borrowing_records 
                  WHERE user_id = ? AND book_id = ? AND status = 'borrowed' 
                  ORDER BY created_at DESC LIMIT 1";
    $borrowRecord = $db->fetchOne($borrowSql, [$userId, $bookId]);
    
    if (!$borrowRecord) {
        http_response_code(400);
        echo json_encode(['error' => 'No active borrowing record found for this book']);
        return;
    }
    
    $returnDate = date('Y-m-d');
    
    // Update borrowing record
    $updateBorrowSql = "UPDATE borrowing_records 
                        SET status = 'returned', return_date = ? 
                        WHERE id = ?";
    $result = $db->query($updateBorrowSql, [$returnDate, $borrowRecord['id']]);
    
    if ($result) {
        // Update available copies
        $updateBookSql = "UPDATE books SET available_copies = available_copies + 1 WHERE id = ?";
        $db->query($updateBookSql, [$bookId]);
        
        // Get book details for notification
        $bookSql = "SELECT * FROM books WHERE id = ?";
        $book = $db->fetchOne($bookSql, [$bookId]);
        
        // Send notification message
        $message = "You have successfully returned '{$book['title']}' by {$book['author']}. Thank you!";
        sendMessage($userId, $userId, 'Book Returned', $message, 'book_reminder', $db);
        
        echo json_encode([
            'success' => true,
            'return_date' => $returnDate,
            'message' => 'Book returned successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to return book']);
    }
}

function checkAvailability($db, $input) {
    $bookId = $input['book_id'] ?? '';
    
    if (empty($bookId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID required']);
        return;
    }
    
    $bookSql = "SELECT available_copies, total_copies FROM books WHERE id = ?";
    $book = $db->fetchOne($bookSql, [$bookId]);
    
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'available_copies' => $book['available_copies'],
        'total_copies' => $book['total_copies'],
        'is_available' => $book['available_copies'] > 0
    ]);
}
?>
