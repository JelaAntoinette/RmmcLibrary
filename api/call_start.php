<?php
require_once __DIR__ . '/../config/database.php';
session_start();
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$db = new Database();
$id = $db->insert('video_calls', [
    'caller_id'   => $_SESSION['user_id'],
    'receiver_id' => (int)$_POST['receiver_id']
]);
echo json_encode(['call_id'=>$id]);
?>