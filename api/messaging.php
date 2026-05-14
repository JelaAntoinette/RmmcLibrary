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
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get_conversations':
            $conversations = getConversations($userId, $db);
            echo json_encode(['conversations' => $conversations]);
            break;
            
        case 'get_messages':
            $otherUserId = $_GET['other_user_id'] ?? '';
            
            if (empty($otherUserId)) {
                http_response_code(400);
                echo json_encode(['error' => 'Other user ID required']);
                break;
            }
            
            $messages = getConversationMessages($userId, $otherUserId, $db);
            echo json_encode(['messages' => $messages]);
            break;
            
        case 'send_message':
            $recipientId = $_POST['recipient_id'] ?? '';
            $message = trim($_POST['message'] ?? '');
            
            if (empty($recipientId) || empty($message)) {
                http_response_code(400);
                echo json_encode(['error' => 'Recipient ID and message required']);
                break;
            }
            
            // Validate recipient exists
            $userSql = "SELECT id FROM users WHERE id = ? AND is_active = 1";
            $recipient = $db->fetchOne($userSql, [$recipientId]);
            
            if (!$recipient) {
                http_response_code(400);
                echo json_encode(['error' => 'Recipient not found']);
                break;
            }
            
            $messageId = sendChatMessage($userId, $recipientId, $message, $db);
            
            if ($messageId) {
                echo json_encode(['success' => true, 'message_id' => $messageId]);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to send message. Please try again.']);
            }
            break;
            
        case 'mark_as_read':
            $messageId = $_POST['message_id'] ?? '';
            
            if (empty($messageId)) {
                http_response_code(400);
                echo json_encode(['error' => 'Message ID required']);
                break;
            }
            
            $sql = "UPDATE messages SET is_read = 1 WHERE id = ? AND recipient_id = ?";
            $result = $db->query($sql, [$messageId, $userId]);
            
            if ($result !== false) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to mark message as read']);
            }
            break;
            
        case 'get_online_users':
            $users = getOnlineUsers($db, $userId);
            echo json_encode(['users' => $users]);
            break;
            
        case 'start_conversation':
            $otherUserId = $_POST['other_user_id'] ?? '';
            
            if (empty($otherUserId)) {
                http_response_code(400);
                echo json_encode(['error' => 'Other user ID required']);
                break;
            }
            
            // Check if conversation already exists
            $convSql = "SELECT id FROM conversations 
                        WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
            $conversation = $db->fetchOne($convSql, [$userId, $otherUserId, $otherUserId, $userId]);
            
            if ($conversation) {
                echo json_encode(['conversation_id' => $conversation['id']]);
            } else {
                $convId = createConversation($userId, $otherUserId, $db);
                if ($convId) {
                    echo json_encode(['conversation_id' => $convId]);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'Failed to create conversation']);
                }
            }
            break;
            
        case 'search_users':
            $query = $_GET['q'] ?? '';
            
            if (empty($query)) {
                echo json_encode(['users' => []]);
                break;
            }
            
            $sql = "SELECT u.id, u.fullname, u.username, u.email, us.is_online, us.last_seen
                    FROM users u
                    LEFT JOIN user_status us ON u.id = us.user_id
                    WHERE u.id != ? AND u.is_active = 1 
                    AND (u.fullname LIKE ? OR u.username LIKE ? OR u.email LIKE ?)
                    ORDER BY us.is_online DESC, u.fullname ASC";
            
            $searchTerm = "%{$query}%";
            $users = $db->fetchAll($sql, [$userId, $searchTerm, $searchTerm, $searchTerm]);
            echo json_encode(['users' => $users]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>