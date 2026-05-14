<?php
// Harden API output: never emit HTML errors that would break JSON
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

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
        case 'initiate_call':
            initiateCall($db, $userId);
            break;
        case 'answer_call':
            answerCall($db, $userId);
            break;
        // WebRTC signaling endpoints
        case 'post_offer':
            postOffer($db, $userId);
            break;
        case 'get_offer':
            getOffer($db, $userId);
            break;
        case 'post_answer':
            postAnswer($db, $userId);
            break;
        case 'get_answer':
            getAnswer($db, $userId);
            break;
        case 'post_candidate':
            postCandidate($db, $userId);
            break;
        case 'get_candidates':
            getCandidates($db, $userId);
            break;
        case 'poll_incoming':
            pollIncoming($db, $userId);
            break;
        case 'end_call':
            endCall($db, $userId);
            break;
        case 'get_call_status':
            getCallStatus($db, $userId);
            break;
        case 'get_call_history':
            getCallHistory($db, $userId);
            break;
        case 'update_user_status':
            updateUserStatus($db, $userId);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function initiateCall($db, $userId) {
    $receiverId = $_POST['receiver_id'] ?? '';
    
    if (empty($receiverId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Receiver ID required']);
        return;
    }
    
    // Verify receiver exists and is online
    $userSql = "SELECT u.id, u.fullname, us.is_online 
                FROM users u 
                LEFT JOIN user_status us ON u.id = us.user_id 
                WHERE u.id = ? AND u.is_active = 1";
    $receiver = $db->fetchOne($userSql, [$receiverId]);
    
    if (!$receiver) {
        http_response_code(400);
        echo json_encode(['error' => 'Receiver not found']);
        return;
    }
    
    // Check if there's already an active call
    $activeCallSql = "SELECT id FROM video_calls 
                      WHERE ((caller_id = ? AND receiver_id = ?) OR (caller_id = ? AND receiver_id = ?))
                      AND call_status IN ('initiated', 'ringing', 'answered')";
    $activeCall = $db->fetchOne($activeCallSql, [$userId, $receiverId, $receiverId, $userId]);
    
    if ($activeCall) {
        http_response_code(400);
        echo json_encode(['error' => 'Call already in progress']);
        return;
    }
    
    // Generate unique room ID
    $roomId = 'room_' . uniqid() . '_' . time();
    
    // Create call record
    $callData = [
        'caller_id' => $userId,
        'receiver_id' => $receiverId,
        'call_status' => 'initiated',
        'call_room_id' => $roomId
    ];
    
    try {
        $callId = $db->insert('video_calls', $callData);
        if (!$callId) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to insert call record']);
            return;
        }

        // Update call status to ringing
        $updateSql = "UPDATE video_calls SET call_status = 'ringing' WHERE id = ?";
        $upd = $db->query($updateSql, [$callId]);
        if ($upd === false) {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to set ringing status']);
            return;
        }

        echo json_encode([
            'success' => true,
            'call_id' => $callId,
            'room_id' => $roomId,
            'receiver' => $receiver
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Exception: ' . $e->getMessage()]);
    }
}

/**
 * Signaling helpers - store transient signaling in table `call_signals`
 * Schema (created on first use):
 * id PK, call_id INT, sender_id INT, type ENUM('offer','answer','candidate'), payload TEXT, created_at TIMESTAMP
 */
function ensureSignalsTable($db) {
    $exists = $db->fetchOne("SHOW TABLES LIKE 'call_signals'");
    if (!$exists) {
        $sql = "CREATE TABLE call_signals (
            id INT AUTO_INCREMENT PRIMARY KEY,
            call_id INT NOT NULL,
            sender_id INT NOT NULL,
            type ENUM('offer','answer','candidate') NOT NULL,
            payload LONGTEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_call_type (call_id, type),
            FOREIGN KEY (call_id) REFERENCES video_calls(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $db->query($sql);
    }
}

function postOffer($db, $userId) {
    ensureSignalsTable($db);
    $callId = $_POST['call_id'] ?? '';
    $sdp = $_POST['sdp'] ?? '';
    if (empty($callId) || empty($sdp)) {
        http_response_code(400);
        echo json_encode(['error' => 'call_id and sdp required']);
        return;
    }
    // Remove previous offer for this call
    $db->query("DELETE FROM call_signals WHERE call_id = ? AND type = 'offer'", [$callId]);
    $db->insert('call_signals', [
        'call_id' => $callId,
        'sender_id' => $userId,
        'type' => 'offer',
        'payload' => $sdp
    ]);
    echo json_encode(['success' => true]);
}

function getOffer($db, $userId) {
    ensureSignalsTable($db);
    $callId = $_GET['call_id'] ?? '';
    if (empty($callId)) {
        http_response_code(400);
        echo json_encode(['error' => 'call_id required']);
        return;
    }
    $row = $db->fetchOne("SELECT payload FROM call_signals WHERE call_id = ? AND type = 'offer' ORDER BY id DESC LIMIT 1", [$callId]);
    echo json_encode(['sdp' => $row['payload'] ?? null]);
}

function postAnswer($db, $userId) {
    ensureSignalsTable($db);
    $callId = $_POST['call_id'] ?? '';
    $sdp = $_POST['sdp'] ?? '';
    if (empty($callId) || empty($sdp)) {
        http_response_code(400);
        echo json_encode(['error' => 'call_id and sdp required']);
        return;
    }
    $db->query("DELETE FROM call_signals WHERE call_id = ? AND type = 'answer'", [$callId]);
    $db->insert('call_signals', [
        'call_id' => $callId,
        'sender_id' => $userId,
        'type' => 'answer',
        'payload' => $sdp
    ]);
    echo json_encode(['success' => true]);
}

function getAnswer($db, $userId) {
    ensureSignalsTable($db);
    $callId = $_GET['call_id'] ?? '';
    if (empty($callId)) {
        http_response_code(400);
        echo json_encode(['error' => 'call_id required']);
        return;
    }
    $row = $db->fetchOne("SELECT payload FROM call_signals WHERE call_id = ? AND type = 'answer' ORDER BY id DESC LIMIT 1", [$callId]);
    echo json_encode(['sdp' => $row['payload'] ?? null]);
}

function postCandidate($db, $userId) {
    ensureSignalsTable($db);
    $callId = $_POST['call_id'] ?? '';
    $candidate = $_POST['candidate'] ?? '';
    if (empty($callId) || empty($candidate)) {
        http_response_code(400);
        echo json_encode(['error' => 'call_id and candidate required']);
        return;
    }
    $db->insert('call_signals', [
        'call_id' => $callId,
        'sender_id' => $userId,
        'type' => 'candidate',
        'payload' => $candidate
    ]);
    echo json_encode(['success' => true]);
}

function getCandidates($db, $userId) {
    ensureSignalsTable($db);
    $callId = $_GET['call_id'] ?? '';
    $afterId = $_GET['after_id'] ?? 0;
    if (empty($callId)) {
        http_response_code(400);
        echo json_encode(['error' => 'call_id required']);
        return;
    }
    $rows = $db->fetchAll("SELECT id, payload FROM call_signals WHERE call_id = ? AND type = 'candidate' AND id > ? ORDER BY id ASC", [$callId, $afterId]);
    echo json_encode(['candidates' => $rows ?: []]);
}

// Optional helper to let a user poll if there is an offer targeting them
function pollIncoming($db, $userId) {
    ensureSignalsTable($db);
    // Find latest ringing call where this user is the receiver
    $call = $db->fetchOne("SELECT vc.id, vc.call_room_id FROM video_calls vc WHERE receiver_id = ? AND call_status IN ('ringing','initiated','answered') ORDER BY vc.id DESC LIMIT 1", [$userId]);
    if (!$call) { echo json_encode(['call' => null]); return; }
    $offer = $db->fetchOne("SELECT payload FROM call_signals WHERE call_id = ? AND type='offer' ORDER BY id DESC LIMIT 1", [$call['id']]);
    echo json_encode(['call' => $call, 'offer' => $offer['payload'] ?? null]);
}

function answerCall($db, $userId) {
    $callId = $_POST['call_id'] ?? '';
    if (empty($callId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Call ID required']);
        return;
    }
    
    // Verify call exists and user is the receiver
    $callSql = "SELECT * FROM video_calls 
                WHERE id = ? AND receiver_id = ? AND call_status = 'ringing'";
    $call = $db->fetchOne($callSql, [$callId, $userId]);
    
    if (!$call) {
        http_response_code(400);
        echo json_encode(['error' => 'Call not found or not ringing']);
        return;
    }
    
    // Update call status to answered
    $updateSql = "UPDATE video_calls SET call_status = 'answered' WHERE id = ?";
    $result = $db->query($updateSql, [$callId]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'call_id' => $callId,
            'room_id' => $call['call_room_id']
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to answer call']);
    }
}

function endCall($db, $userId) {
    $callId = $_POST['call_id'] ?? '';
    
    if (empty($callId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Call ID required']);
        return;
    }
    
    // Verify call exists and user is part of it
    $callSql = "SELECT * FROM video_calls 
                WHERE id = ? AND (caller_id = ? OR receiver_id = ?) 
                AND call_status IN ('ringing', 'answered')";
    $call = $db->fetchOne($callSql, [$callId, $userId, $userId]);
    
    if (!$call) {
        http_response_code(400);
        echo json_encode(['error' => 'Call not found or already ended']);
        return;
    }
    
    // Calculate duration
    $duration = time() - strtotime($call['call_started_at']);
    
    // Update call status to ended
    $updateSql = "UPDATE video_calls 
                  SET call_status = 'ended', 
                      call_ended_at = NOW(), 
                      duration_seconds = ? 
                  WHERE id = ?";
    $result = $db->query($updateSql, [$duration, $callId]);
    
    if ($result) {
        echo json_encode(['success' => true, 'duration' => $duration]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to end call']);
    }
}

function getCallStatus($db, $userId) {
    $callId = $_GET['call_id'] ?? '';
    
    if (empty($callId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Call ID required']);
        return;
    }
    
    $callSql = "SELECT vc.*, 
                caller.fullname as caller_name,
                receiver.fullname as receiver_name
                FROM video_calls vc
                JOIN users caller ON vc.caller_id = caller.id
                JOIN users receiver ON vc.receiver_id = receiver.id
                WHERE vc.id = ? AND (vc.caller_id = ? OR vc.receiver_id = ?)";
    
    $call = $db->fetchOne($callSql, [$callId, $userId, $userId]);
    
    if (!$call) {
        http_response_code(404);
        echo json_encode(['error' => 'Call not found']);
        return;
    }
    
    echo json_encode(['call' => $call]);
}

function getCallHistory($db, $userId) {
    $limit = $_GET['limit'] ?? 20;
    $offset = $_GET['offset'] ?? 0;
    
    $sql = "SELECT vc.*, 
                caller.fullname as caller_name,
                receiver.fullname as receiver_name
            FROM video_calls vc
            JOIN users caller ON vc.caller_id = caller.id
            JOIN users receiver ON vc.receiver_id = receiver.id
            WHERE vc.caller_id = ? OR vc.receiver_id = ?
            ORDER BY vc.call_started_at DESC
            LIMIT ? OFFSET ?";
    
    $calls = $db->fetchAll($sql, [$userId, $userId, $limit, $offset]);
    
    echo json_encode(['calls' => $calls]);
}

function updateUserStatus($db, $userId) {
    $isOnline = $_POST['is_online'] ?? false;
    $statusMessage = $_POST['status_message'] ?? 'Available';
    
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
        $result = $db->query($updateSql, [$isOnline, $statusMessage, $userId]);
    } else {
        // Insert new status
        $insertData = [
            'user_id' => $userId,
            'is_online' => $isOnline,
            'status_message' => $statusMessage
        ];
        $result = $db->insert('user_status', $insertData);
    }
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update status']);
    }
}
?>
