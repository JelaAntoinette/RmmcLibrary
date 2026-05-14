<?php
require_once __DIR__ . '/../config/database.php';
session_start();
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$db = new Database();
$friend = (int)$_GET['friend_id'];
$sql = "SELECT * FROM messages
        WHERE (sender_id=:me AND recipient_id=:friend)
           OR (sender_id=:friend AND recipient_id=:me)
        ORDER BY created_at ASC";
$rows = $db->fetchAll($sql, ['me'=>$_SESSION['user_id'], 'friend'=>$friend]);
echo json_encode($rows);
?>