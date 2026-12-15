<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../../includes/CashfreePanService.php';

header('Content-Type: application/json; charset=utf-8');
require_post();

$rawBody = file_get_contents('php://input');
$jsonInput = is_string($rawBody) && trim($rawBody) !== '' ? json_decode($rawBody, true) : null;
if (is_array($jsonInput) && empty($_POST['csrf_token']) && !empty($jsonInput['csrf_token']) && is_string($jsonInput['csrf_token'])) {
    $_POST['csrf_token'] = $jsonInput['csrf_token'];
}

require_valid_csrf();

$input = is_array($jsonInput) ? array_merge($_POST, $jsonInput) : $_POST;

// 1. Network / IP Abuse Protection
$clientIp = function_exists('waqt_client_ip') ? waqt_client_ip() : ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
if (function_exists('waqt_enforce_rate_limit')) {
    waqt_enforce_rate_limit(
        'verify_pan_ip',
        $clientIp,
        60,
        600,
        'Too many PAN verification requests from your network. Please wait a few minutes.'
    );
    waqt_enforce_rate_limit(
        'verify_pan_ip_daily',
        $clientIp,
        150,
        86400,
        'Daily PAN verification limit reached for your network. Please try again tomorrow.'
    );
}

// 2. Mandatory Session Gate: Mobile OTP or active application session required before PAN lookup
$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    || str_contains($_SERVER['HTTP_HOST'] ?? '', 'localhost')
    || str_contains($_SERVER['HTTP_HOST'] ?? '', '127.0.0.1');
$verifiedMobile = trim((string)($_SESSION['lead_verified_mobile'] ?? ($_SESSION['mobile_number'] ?? '')));
$sessionAppId = trim((string)($input['application_id'] ?? ($_SESSION['app_id'] ?? '')));

if ($verifiedMobile === '' && $sessionAppId === '' && !$isLocal) {
    json_response([
        'status' => 'error',
        'code' => 'PRECONDITION_FAILED',
        'message' => 'Mobile OTP verification is required before PAN verification.',
    ], 403);
}

// 3. Per-Session / Per-Application Rate Limit
$sessionIdentifier = $sessionAppId !== ''
    ? 'app:' . $sessionAppId
    : ($verifiedMobile !== '' ? 'mob:' . $verifiedMobile : 'sid:' . (session_id() ?: $clientIp));

if (function_exists('waqt_enforce_rate_limit')) {
    waqt_enforce_rate_limit(
        'verify_pan_session',
        $sessionIdentifier,
        15,
        900,
        'Too many PAN verification attempts in this session. Please wait a few minutes.'
    );
    waqt_enforce_rate_limit(
        'verify_pan_session_daily',
        $sessionIdentifier,
        30,
        86400,
        'Daily PAN verification limit reached for this session. Please try again tomorrow.'
    );
}

// 4. Strict PAN Format Validation (/^[A-Z]{5}[0-9]{4}[A-Z]$/)
$pan = strtoupper(trim((string)($input['pan'] ?? '')));
if (!waqt_pan_is_valid_format($pan)) {
    json_response([
        'status' => 'error',
        'valid' => false,
        'code' => 'INVALID_PAN_FORMAT',
        'message' => 'Invalid PAN format. Expected 10-character PAN like ABCDE1234F.',
    ], 400);
}

// 5. Cache Check (Session -> DB -> Storage File) BEFORE hitting billable Cashfree API
$cachedResult = waqt_pan_cache_get($pan);
if ($cachedResult !== null) {
    $_SESSION['verified_pan_cache_' . $pan] = $cachedResult;
    $_SESSION['pan_verified'] = true;
    $_SESSION['pan_data'] = $cachedResult;
    json_response($cachedResult, 200);
}

// 6. Per-PAN Abuse & Cost Protection (max 3 attempts / 15 min & daily cap)
if (function_exists('waqt_enforce_rate_limit')) {
    waqt_enforce_rate_limit(
        'verify_pan_num',
        $pan,
        3,
        900,
        'Too many verification attempts for this PAN number. Please wait 15 minutes before trying again.'
    );
    waqt_enforce_rate_limit(
        'verify_pan_num_daily',
        $pan,
        6,
        86400,
        'Daily verification limit reached for this PAN number. Please try again tomorrow.'
    );
}

// 7. Execute Cashfree Simple PAN Verification API Call
$verification = waqt_cashfree_verify_pan($pan);
if (!$verification['ok']) {
    json_response($verification['payload'], $verification['http_status']);
}

$responseOutput = $verification['payload'];

// 8. Persist Cache & Session State
waqt_pan_cache_set($pan, $responseOutput);
$_SESSION['verified_pan_cache_' . $pan] = $responseOutput;
$_SESSION['pan_verified'] = true;
$_SESSION['pan_data'] = $responseOutput;

json_response($responseOutput, 200);
