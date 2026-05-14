<?php
require_once __DIR__ . '/../config/database.php';
session_start();
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }

$db = new Database();
$data = [
   'sender_id'   => $_SESSION['user_id'],
   'recipient_id'=> (int)$_POST['recipient_id'],
   'subject'     => '',
   'message'     => $_POST['message'],
   'message_type'=> 'general'
];
$id = $db->insert('messages',$data);
echo json_encode(['success'=> (bool)$id, 'id'=>$id]);
