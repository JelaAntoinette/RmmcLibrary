<?php
require_once __DIR__ . '/../config/database.php';
session_start();
$db = new Database();
$db->update('video_calls',
    ['end_time'=>date('Y-m-d H:i:s'),'call_status'=>'ended'],
    'id=:id AND caller_id=:me',
    ['id'=>(int)$_POST['call_id'], 'me'=>$_SESSION['user_id']]
);
echo json_encode(['success'=>true]);
?>