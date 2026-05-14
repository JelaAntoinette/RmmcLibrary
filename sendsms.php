<?php
session_start();
require_once __DIR__ . '/config/sms.php';

// Prevent caching for browsers and proxies
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Content-Type: application/json; charset=utf-8');

// Allow both GET and POST (prefer POST)
$pnum = isset($_POST['pnum']) ? $_POST['pnum'] : ($_GET['pnum'] ?? '');
$msg  = isset($_POST['msg'])  ? $_POST['msg']  : ($_GET['msg']  ?? '');
$rid  = isset($_POST['rid'])  ? $_POST['rid']  : ($_GET['rid']  ?? ''); // optional idempotency key from client

if (empty($pnum) || empty($msg)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing parameters.']);
    exit;
}

// Normalize number to 63XXXXXXXXXX
$pnum = trim($pnum);
if (preg_match('/^09\d{9}$/', $pnum)) {
    $pnum = '63' . substr($pnum, 1);
}

// Initialize session stores
$_SESSION['recent_sms'] = $_SESSION['recent_sms'] ?? []; // map hash => timestamp
$_SESSION['last_by_number'] = $_SESSION['last_by_number'] ?? []; // map number => timestamp

// Prune old entries (>120s)
$now = time();
foreach ($_SESSION['recent_sms'] as $h => $ts) {
    if ($now - (int)$ts > 120) {
        unset($_SESSION['recent_sms'][$h]);
    }
}

// Build dedupe hash after normalization
$dedupeHash = sha1($pnum . '|' . $msg);

// Idempotency key guard (optional)
if (!empty($rid)) {
    if (isset($_SESSION['last_rid']) && $_SESSION['last_rid'] === $rid) {
        echo json_encode(['success' => true, 'duplicate' => true, 'message' => 'Duplicate request (rid).']);
        exit;
    }
}

// Per-number short cooldown (2 seconds) to avoid burst resend behavior
if (isset($_SESSION['last_by_number'][$pnum]) && ($now - (int)$_SESSION['last_by_number'][$pnum]) < 2) {
    echo json_encode(['success' => true, 'duplicate' => true, 'message' => 'Per-number cooldown.']);
    exit;
}

// Exact payload dedupe window (60 seconds)
if (isset($_SESSION['recent_sms'][$dedupeHash]) && ($now - (int)$_SESSION['recent_sms'][$dedupeHash]) < 60) {
    echo json_encode(['success' => true, 'duplicate' => true, 'message' => 'Duplicate payload within window.']);
    exit;
}

// Prepare payload for SMSMobileAPI
$endpoint = SMSMOBILEAPI_ENDPOINT;
$payload = [
    'recipients' => $pnum,
    'message'    => $msg,
    'apikey'     => SMSMOBILEAPI_KEY,
    'sendsms'    => '1'
    // 'sendwa' => '1' // enable if you also want WhatsApp
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $endpoint,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 20,
]);
$response = curl_exec($ch);
$err = curl_error($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['success' => false, 'error' => 'Failed to send: ' . $err]);
    exit;
}

// Bubble up provider response; include a success hint for current UI
if ($http >= 200 && $http < 300) {
    // Save dedupe state
    $_SESSION['recent_sms'][$dedupeHash] = $now;
    $_SESSION['last_by_number'][$pnum] = $now;
    if (!empty($rid)) { $_SESSION['last_rid'] = $rid; }
    echo json_encode(['success' => true, 'duplicate' => false, 'provider' => $response]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'provider' => $response]);
}
?>
