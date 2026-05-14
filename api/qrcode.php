<?php
session_start();
require_once '../config/database.php';
require_once '../config/functions.php';
require_once '../libs/qrcode.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$db = new Database();
$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'generate_book_qr':
            generateBookQR($db, $userId);
            break;
        case 'scan_qr':
            scanQR($db, $userId);
            break;
        case 'get_book_by_qr':
            getBookByQR($db, $userId);
            break;
        case 'search_book':
            searchBook($db, $userId);
            break;
        case 'generate_all_qr':
            generateAllBooksQR($db, $userId);
            break;
        case 'print_qr_codes':
            printQRCodes($db, $userId);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function generateBookQR($db, $userId) {
    $bookId = $_POST['book_id'] ?? $_GET['book_id'] ?? '';
    
    if (empty($bookId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID required']);
        return;
    }
    
    // Get book details
    $bookSql = "SELECT * FROM books WHERE id = ?";
    $book = $db->fetchOne($bookSql, [$bookId]);
    
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
        return;
    }
    
    try {
        // Generate QR code and barcode
        $codes = QRCodeGenerator::generateBookCodes($bookId, $book['isbn']);
        
        if (!$codes || !isset($codes['qr_code']['data'])) {
            throw new Exception('Failed to generate QR code data');
        }
        
        // Update book with generated codes
        $updateSql = "UPDATE books SET qr_code = ?, barcode = ? WHERE id = ?";
        $result = $db->query($updateSql, [$codes['qr_code']['data'], $codes['barcode'], $bookId]);
        
        if ($result !== false) {
            echo json_encode([
                'success' => true,
                'book' => $book,
                'qr_code' => $codes['qr_code'],
                'barcode' => $codes['barcode'],
                'barcode_image' => $codes['barcode_image']
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update book with QR code']);
        }
    } catch (Exception $e) {
        error_log("QR Code generation error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to generate QR code: ' . $e->getMessage()]);
    }
}

function scanQR($db, $userId) {
    $qrData = $_POST['qr_data'] ?? $_GET['qr_data'] ?? '';
    
    if (empty($qrData)) {
        http_response_code(400);
        echo json_encode(['error' => 'QR data required']);
        return;
    }
    
    // Parse QR code data
    $parsedData = QRCodeGenerator::parseQRData($qrData);
    
    if (!$parsedData) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid QR code format']);
        return;
    }
    
    if ($parsedData['type'] !== 'book') {
        http_response_code(400);
        echo json_encode(['error' => 'Not a book QR code']);
        return;
    }
    
    $bookId = $parsedData['id'];
    
    // Get book details
    $bookSql = "SELECT * FROM books WHERE id = ?";
    $book = $db->fetchOne($bookSql, [$bookId]);
    
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
        return;
    }
    
    // Get book status
    $statusSql = "SELECT 
        available_copies,
        total_copies,
        (SELECT COUNT(*) FROM borrowing_records WHERE book_id = ? AND status = 'borrowed') as borrowed_count
        FROM books WHERE id = ?";
    $status = $db->fetchOne($statusSql, [$bookId, $bookId]);
    
    echo json_encode([
        'success' => true,
        'book' => $book,
        'status' => $status,
        'scanned_at' => date('Y-m-d H:i:s')
    ]);
}

function getBookByQR($db, $userId) {
    $qrData = $_POST['qr_data'] ?? $_GET['qr_data'] ?? '';
    
    if (empty($qrData)) {
        http_response_code(400);
        echo json_encode(['error' => 'QR data required']);
        return;
    }
    
    // Try to find book by QR code data
    $bookSql = "SELECT * FROM books WHERE qr_code = ?";
    $book = $db->fetchOne($bookSql, [$qrData]);
    
    if (!$book) {
        // Try to parse QR data and find by book ID
        $parsedData = QRCodeGenerator::parseQRData($qrData);
        if ($parsedData && isset($parsedData['id'])) {
            $bookSql = "SELECT * FROM books WHERE id = ?";
            $book = $db->fetchOne($bookSql, [$parsedData['id']]);
        }
    }
    
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'book' => $book
    ]);
}

function searchBook($db, $userId) {
    $code = $_POST['code'] ?? $_GET['code'] ?? '';
    
    if (empty($code)) {
        http_response_code(400);
        echo json_encode(['error' => 'Code required']);
        return;
    }
    
    // Try to find book by barcode, ISBN, or QR code
    $bookSql = "SELECT * FROM books WHERE barcode = ? OR isbn = ? OR qr_code = ? OR id = ? LIMIT 1";
    $book = $db->fetchOne($bookSql, [$code, $code, $code, $code]);
    
    if (!$book) {
        // Try to parse QR data if it's base64 encoded
        $parsedData = QRCodeGenerator::parseQRData($code);
        if ($parsedData && isset($parsedData['id'])) {
            $bookSql = "SELECT * FROM books WHERE id = ?";
            $book = $db->fetchOne($bookSql, [$parsedData['id']]);
        }
    }
    
    if (!$book) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Book not found']);
        return;
    }
    
    // Get book status
    $statusSql = "SELECT 
        available_copies,
        total_copies,
        (SELECT COUNT(*) FROM borrowing_records WHERE book_id = ? AND status = 'borrowed') as borrowed_count
        FROM books WHERE id = ?";
    $status = $db->fetchOne($statusSql, [$book['id'], $book['id']]);
    
    echo json_encode([
        'success' => true,
        'book' => $book,
        'status' => $status,
        'scanned_at' => date('Y-m-d H:i:s')
    ]);
}

function generateAllBooksQR($db, $userId) {
    // Check if user has permission (admin or librarian)
    $userSql = "SELECT role FROM users WHERE id = ?";
    $user = $db->fetchOne($userSql, [$userId]);
    
    if (!in_array($user['role'], ['admin', 'librarian'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Permission denied']);
        return;
    }
    
    // Get all books without QR codes
    $booksSql = "SELECT * FROM books WHERE (qr_code IS NULL OR qr_code = '') AND is_active = 1";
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
    
    echo json_encode([
        'success' => true,
        'generated' => $generated,
        'errors' => $errors,
        'total_processed' => count($books)
    ]);
}

function printQRCodes($db, $userId) {
    // Check if user has permission
    $userSql = "SELECT role FROM users WHERE id = ?";
    $user = $db->fetchOne($userSql, [$userId]);
    
    if (!in_array($user['role'], ['admin', 'librarian'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Permission denied']);
        return;
    }
    
    $bookIds = $_POST['book_ids'] ?? [];
    
    if (empty($bookIds)) {
        http_response_code(400);
        echo json_encode(['error' => 'Book IDs required']);
        return;
    }
    
    $placeholders = str_repeat('?,', count($bookIds) - 1) . '?';
    $booksSql = "SELECT * FROM books WHERE id IN ($placeholders) AND is_active = 1";
    $books = $db->fetchAll($booksSql, $bookIds);
    
    $qrCodes = [];
    
    foreach ($books as $book) {
        if (empty($book['qr_code'])) {
            // Generate QR code if not exists
            $codes = QRCodeGenerator::generateBookCodes($book['id'], $book['isbn']);
            $updateSql = "UPDATE books SET qr_code = ?, barcode = ? WHERE id = ?";
            $db->query($updateSql, [$codes['qr_code']['data'], $codes['barcode'], $book['id']]);
            $book['qr_code'] = $codes['qr_code']['data'];
            $book['barcode'] = $codes['barcode'];
        }
        
        $qrCodes[] = [
            'book' => $book,
            'qr_image' => QRCodeGenerator::generateQRImage($book['qr_code']),
            'barcode_image' => QRCodeGenerator::generateBarcodeImage($book['barcode'])
        ];
    }
    
    echo json_encode([
        'success' => true,
        'qr_codes' => $qrCodes
    ]);
}
?>
