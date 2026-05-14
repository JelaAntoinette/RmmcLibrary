<?php
// Utility functions for the library management system

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setMessage($type, $message) {
    $_SESSION[$type] = $message;
}

function getMessage($type) {
    if (isset($_SESSION[$type])) {
        $message = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $message;
    }
    return null;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('0.1.php');
    }
}

function getUserRole() {
    return $_SESSION['role'] ?? 'student';
}

function isAdmin() {
    return getUserRole() === 'admin';
}

function isLibrarian() {
    return in_array(getUserRole(), ['admin', 'librarian']);
}

function formatDate($date, $format = 'Y-m-d') {
    return date($format, strtotime($date));
}

function calculateFine($dueDate, $returnDate = null) {
    $returnDate = $returnDate ?: date('Y-m-d');
    $daysOverdue = max(0, (strtotime($returnDate) - strtotime($dueDate)) / (60 * 60 * 24));
    return $daysOverdue * 1.00; // $1 per day
}

function getBookStatus($bookId, $db) {
    $sql = "SELECT available_copies, total_copies FROM books WHERE id = ?";
    $book = $db->fetchOne($sql, [$bookId]);
    
    if (!$book) return 'not_found';
    
    if ($book['available_copies'] > 0) {
        return 'available';
    } else {
        return 'unavailable';
    }
}

function canBorrowBook($userId, $bookId, $db) {
    // Check if user has any overdue books
    $sql = "SELECT COUNT(*) as overdue_count FROM borrowing_records 
            WHERE user_id = ? AND status = 'overdue'";
    $overdue = $db->fetchOne($sql, [$userId]);
    
    if ($overdue['overdue_count'] > 0) {
        return false;
    }
    
    // Check if user has reached borrowing limit (5 books)
    $sql = "SELECT COUNT(*) as borrowed_count FROM borrowing_records 
            WHERE user_id = ? AND status = 'borrowed'";
    $borrowed = $db->fetchOne($sql, [$userId]);
    
    if ($borrowed['borrowed_count'] >= 5) {
        return false;
    }
    
    // Check if book is available
    return getBookStatus($bookId, $db) === 'available';
}

function sendMessage($senderId, $recipientId, $subject, $message, $type = 'general', $db) {
    $data = [
        'sender_id' => $senderId,
        'recipient_id' => $recipientId,
        'subject' => $subject,
        'message' => $message,
        'message_type' => $type
    ];
    
    return $db->insert('messages', $data);
}


function markMessageAsRead($messageId, $db) {
    $sql = "UPDATE messages SET is_read = 1 WHERE id = ?";
    return $db->query($sql, [$messageId]);
}

function getBorrowingHistory($userId, $db, $limit = 10) {
    $sql = "SELECT br.*, b.title, b.author, b.isbn 
            FROM borrowing_records br 
            JOIN books b ON br.book_id = b.id 
            WHERE br.user_id = ? 
            ORDER BY br.created_at DESC 
            LIMIT ?";
    return $db->fetchAll($sql, [$userId, $limit]);
}

function getAvailableBooks($db, $search = '', $category = 'all', $limit = 20, $offset = 0) {
    $sql = "SELECT * FROM books WHERE available_copies > 0 AND is_active = 1";
    $params = [];
    
    if (!empty($search)) {
        $sql .= " AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
        $searchTerm = "%{$search}%";
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
    }
    
    if ($category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY title ASC LIMIT ? OFFSET ?";
    $params = array_merge($params, [$limit, $offset]);
    
    return $db->fetchAll($sql, $params);
}

function getBookCategories($db) {
    $sql = "SELECT DISTINCT category FROM books WHERE is_active = 1 AND category IS NOT NULL ORDER BY category";
    $categories = $db->fetchAll($sql);
    return array_column($categories, 'category');
}

// Messaging and Video Call Functions
function getConversations($userId, $db) {
    $sql = "SELECT DISTINCT 
                c.id as conversation_id,
                CASE 
                    WHEN c.user1_id = ? THEN c.user2_id 
                    ELSE c.user1_id 
                END as other_user_id,
                u.fullname as other_user_name,
                u.username as other_user_username,
                m.message as last_message,
                m.created_at as last_message_time,
                m.is_read as last_message_read,
                us.is_online,
                us.last_seen,
                us.status_message
            FROM conversations c
            JOIN users u ON (c.user1_id = ? AND u.id = c.user2_id) OR (c.user2_id = ? AND u.id = c.user1_id)
            LEFT JOIN messages m ON c.last_message_id = m.id
            LEFT JOIN user_status us ON u.id = us.user_id
            WHERE c.user1_id = ? OR c.user2_id = ?
            ORDER BY c.last_message_at DESC, c.updated_at DESC";
    
    $conversations = $db->fetchAll($sql, [$userId, $userId, $userId, $userId, $userId]);
    
    // Add unread count for each conversation
    foreach ($conversations as &$conv) {
        $unreadSql = "SELECT COUNT(*) as unread_count 
                      FROM messages 
                      WHERE sender_id = ? AND recipient_id = ? AND is_read = 0";
        $unread = $db->fetchOne($unreadSql, [$conv['other_user_id'], $userId]);
        $conv['unread_count'] = $unread['unread_count'] ?? 0;
    }
    
    return $conversations;
}

function getConversationMessages($userId, $otherUserId, $db) {
    $sql = "SELECT m.*, 
                sender.fullname as sender_name,
                sender.username as sender_username
            FROM messages m
            JOIN users sender ON m.sender_id = sender.id
            WHERE ((m.sender_id = ? AND m.recipient_id = ?) OR 
                   (m.sender_id = ? AND m.recipient_id = ?))
            AND m.message_type = 'chat'
            ORDER BY m.created_at ASC";
    
    return $db->fetchAll($sql, [$userId, $otherUserId, $otherUserId, $userId]);
}

function createConversation($user1Id, $user2Id, $db) {
    // Ensure consistent ordering (smaller ID first)
    if ($user1Id > $user2Id) {
        $temp = $user1Id;
        $user1Id = $user2Id;
        $user2Id = $temp;
    }
    
    $convData = [
        'user1_id' => $user1Id,
        'user2_id' => $user2Id
    ];
    
    return $db->insert('conversations', $convData);
}

function getOrCreateConversation($user1Id, $user2Id, $db) {
    // Check if conversation exists
    $convSql = "SELECT id FROM conversations 
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
    $conversation = $db->fetchOne($convSql, [$user1Id, $user2Id, $user2Id, $user1Id]);
    
    if ($conversation) {
        return $conversation['id'];
    } else {
        return createConversation($user1Id, $user2Id, $db);
    }
}

function sendChatMessage($senderId, $recipientId, $message, $db) {
    try {
        // Validate inputs
        if (empty($senderId) || empty($recipientId) || empty($message)) {
            error_log("sendChatMessage: Invalid parameters - senderId: $senderId, recipientId: $recipientId, message: " . substr($message, 0, 50));
            return false;
        }
        
        // Get or create conversation
        $convId = getOrCreateConversation($senderId, $recipientId, $db);
        
        if (!$convId) {
            error_log("sendChatMessage: Failed to get or create conversation");
            return false;
        }
        
        // Insert message
        $messageData = [
            'sender_id' => $senderId,
            'recipient_id' => $recipientId,
            'message' => $message,
            'message_type' => 'chat'
        ];
        
        $messageId = $db->insert('messages', $messageData);
        
        if ($messageId) {
            // Update conversation with last message
            $updateConvSql = "UPDATE conversations 
                              SET last_message_id = ?, last_message_at = NOW(), updated_at = NOW() 
                              WHERE id = ?";
            $result = $db->query($updateConvSql, [$messageId, $convId]);
            
            if ($result !== false) {
                return $messageId;
            } else {
                error_log("sendChatMessage: Failed to update conversation");
                return false;
            }
        } else {
            error_log("sendChatMessage: Failed to insert message");
            return false;
        }
    } catch (Exception $e) {
        error_log("sendChatMessage: Exception - " . $e->getMessage());
        return false;
    }
}

function getOnlineUsers($db, $excludeUserId = null) {
    try {
        $sql = "SELECT u.id, u.fullname, u.username, us.is_online, us.last_seen, us.status_message
                FROM users u
                LEFT JOIN user_status us ON u.id = us.user_id
                WHERE u.is_active = 1";
        
        $params = [];
        if ($excludeUserId) {
            $sql .= " AND u.id != ?";
            $params[] = $excludeUserId;
        }
        
        $sql .= " ORDER BY us.is_online DESC, us.last_seen DESC";
        
        $result = $db->fetchAll($sql, $params);
        
        // Return empty array if no result or if fetchAll returns false
        return $result ?: [];
    } catch (Exception $e) {
        // Log error and return empty array
        error_log("Error in getOnlineUsers: " . $e->getMessage());
        return [];
    }
}

function updateUserOnlineStatus($userId, $isOnline, $statusMessage = 'Available', $db) {
    // Check if status record exists
    $checkSql = "SELECT user_id FROM user_status WHERE user_id = ?";
    $exists = $db->fetchOne($checkSql, [$userId]);
    
    if ($exists) {
        // Update existing status
        $updateSql = "UPDATE user_status 
                      SET is_online = ?, 
                          last_seen = NOW(), 
                          status_message = ? 
                      WHERE user_id = ?";
        return $db->query($updateSql, [$isOnline, $statusMessage, $userId]);
    } else {
        // Insert new status
        $insertData = [
            'user_id' => $userId,
            'is_online' => $isOnline,
            'status_message' => $statusMessage
        ];
        return $db->insert('user_status', $insertData);
    }
}

function getUnreadMessageCount($userId, $db) {
    if (empty($userId) || !$db) {
        return 0;
    }
    $sql = "SELECT COUNT(*) as count FROM messages WHERE recipient_id = ? AND is_read = 0 AND message_type = 'chat'";
    $result = $db->fetchOne($sql, [$userId]);
    if ($result && isset($result['count'])) {
        return (int)$result['count'];
    }
    return 0;
}

function getCallHistory($userId, $db, $limit = 20) {
    $sql = "SELECT vc.*, 
                caller.fullname as caller_name,
                receiver.fullname as receiver_name
            FROM video_calls vc
            JOIN users caller ON vc.caller_id = caller.id
            JOIN users receiver ON vc.receiver_id = receiver.id
            WHERE vc.caller_id = ? OR vc.receiver_id = ?
            ORDER BY vc.call_started_at DESC
            LIMIT ?";
    
    return $db->fetchAll($sql, [$userId, $userId, $limit]);
}
?>
