<?php
declare(strict_types=1);

/**
 * Cashfree Simple PAN Verification Service
 *
 * Encapsulates:
 * - Strict PAN format validation
 * - Multi-tier caching (Session -> MySQL `waqt_pan_cache` -> file fallback)
 * - Multi-tier rate limiting (IP, Session/Application, Per-PAN 15m + daily caps)
 * - Cashfree /verification/pan integration with resilient 400/422 & blank-name retries
 * - Safe holder name parsing without fabricating DOB
 */

if (!function_exists('waqt_pan_is_valid_format')) {
    function waqt_pan_is_valid_format(string $pan): bool
    {
        return preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan) === 1;
    }
}

if (!function_exists('waqt_pan_extract_holder_name')) {
    function waqt_pan_extract_holder_name(array $data): string
    {
        $candidates = [
            'registered_name',
            'full_name',
            'fullName',
            'name_pan_card',
            'name_on_card',
            'name',
        ];

        $ignoredFlags = ['Y', 'N', 'YES', 'NO', 'NA', 'N/A', 'NULL', 'NONE', '-'];

        foreach ($candidates as $key) {
            if (!isset($data[$key]) || is_array($data[$key]) || is_bool($data[$key])) {
                continue;
            }

            $cleaned = preg_replace('/\s+/', ' ', trim((string)$data[$key]));
            if ($cleaned === null || $cleaned === '') {
                continue;
            }

            if (in_array(strtoupper($cleaned), $ignoredFlags, true)) {
                continue;
            }

            return $cleaned;
        }

        return '';
    }
}

if (!function_exists('waqt_pan_cache_hash')) {
    function waqt_pan_cache_hash(string $pan): string
    {
        if (function_exists('waqt_sensitive_key')) {
            return hash_hmac('sha256', $pan, waqt_sensitive_key());
        }

        $appSecret = (string)(env_value('APP_SECRET_KEY', '') ?? '');
        if ($appSecret === '') {
            throw new RuntimeException('APP_SECRET_KEY is required for PAN cache hashing.');
        }

        return hash_hmac('sha256', $pan, hash('sha256', $appSecret, true));
    }
}

if (!function_exists('waqt_pan_mask')) {
    function waqt_pan_mask(string $pan): string
    {
        if (strlen($pan) !== 10) {
            return 'XXXXXXXXXX';
        }
        return substr($pan, 0, 2) . 'XXX' . substr($pan, 5, 4) . substr($pan, 9, 1);
    }
}

if (!function_exists('waqt_pan_ensure_cache_table')) {
    function waqt_pan_ensure_cache_table(mysqli $db): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }

        $sql = "CREATE TABLE IF NOT EXISTS `waqt_pan_cache` (
            `pan_hash` CHAR(64) NOT NULL,
            `pan_masked` VARCHAR(16) NOT NULL DEFAULT '',
            `full_name` VARCHAR(191) NOT NULL,
            `pan_status` VARCHAR(64) NOT NULL DEFAULT 'VALID',
            `pan_type` VARCHAR(64) NULL,
            `aadhaar_seeding_status` VARCHAR(32) NULL,
            `provider` VARCHAR(32) NOT NULL DEFAULT 'cashfree',
            `verified_at` INT UNSIGNED NOT NULL,
            `expires_at` INT UNSIGNED NOT NULL,
            PRIMARY KEY (`pan_hash`),
            KEY `idx_expires_at` (`expires_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $db->query($sql);
        $ensured = true;
    }
}

if (!function_exists('waqt_pan_cache_get')) {
    function waqt_pan_cache_get(string $pan): ?array
    {
        $now = time();

        if (isset($_SESSION['verified_pan_cache_' . $pan]) && is_array($_SESSION['verified_pan_cache_' . $pan])) {
            $cached = $_SESSION['verified_pan_cache_' . $pan];
            $name = waqt_pan_extract_holder_name($cached);
            if ($name !== '') {
                $cached['cached'] = true;
                return $cached;
            }
        }

        $panHash = waqt_pan_cache_hash($pan);

        // Try MySQL persistent cache first
        try {
            if (function_exists('db')) {
                $conn = db();
                waqt_pan_ensure_cache_table($conn);
                $stmt = $conn->prepare(
                    "SELECT full_name, pan_status, pan_type, aadhaar_seeding_status, expires_at
                     FROM `waqt_pan_cache`
                     WHERE `pan_hash` = ? AND `expires_at` > ? LIMIT 1"
                );
                if ($stmt) {
                    $stmt->bind_param('si', $panHash, $now);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $row = $res ? $res->fetch_assoc() : null;
                    $stmt->close();

                    if ($row && trim((string)$row['full_name']) !== '') {
                        return [
                            'status' => 'success',
                            'valid' => true,
                            'pan' => $pan,
                            'full_name' => trim((string)$row['full_name']),
                            'registered_name' => trim((string)$row['full_name']),
                            'pan_status' => trim((string)($row['pan_status'] ?: 'VALID')),
                            'pan_type' => $row['pan_type'] !== null ? trim((string)$row['pan_type']) : null,
                            'aadhaar_seeding_status' => $row['aadhaar_seeding_status'] !== null ? trim((string)$row['aadhaar_seeding_status']) : null,
                            'cached' => true,
                        ];
                    }
                }
            }
        } catch (Throwable $e) {
            error_log('PAN cache DB lookup failed: ' . $e->getMessage());
        }

        // Fallback to local protected storage cache
        $cacheFile = dirname(__DIR__) . '/storage/pan_cache/' . $panHash . '.json';
        if (is_readable($cacheFile)) {
            $raw = @file_get_contents($cacheFile);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (
                is_array($decoded)
                && (int)($decoded['expires_at'] ?? 0) > $now
                && trim((string)($decoded['full_name'] ?? '')) !== ''
            ) {
                return [
                    'status' => 'success',
                    'valid' => true,
                    'pan' => $pan,
                    'full_name' => trim((string)$decoded['full_name']),
                    'registered_name' => trim((string)$decoded['full_name']),
                    'pan_status' => trim((string)($decoded['pan_status'] ?? 'VALID')),
                    'pan_type' => $decoded['pan_type'] ?? null,
                    'aadhaar_seeding_status' => $decoded['aadhaar_seeding_status'] ?? null,
                    'cached' => true,
                ];
            }
        }

        return null;
    }
}

if (!function_exists('waqt_pan_cache_set')) {
    function waqt_pan_cache_set(string $pan, array $payload, int $ttlSeconds = 2592000): void
    {
        $holderName = waqt_pan_extract_holder_name($payload);
        if ($holderName === '') {
            return;
        }

        $now = time();
        $expiresAt = $now + $ttlSeconds;
        $panHash = waqt_pan_cache_hash($pan);
        $panMasked = waqt_pan_mask($pan);
        $panStatus = (string)($payload['pan_status'] ?? 'VALID');
        $panType = isset($payload['pan_type']) && $payload['pan_type'] !== '' ? (string)$payload['pan_type'] : null;
        $aadhaarSeedingStatus = isset($payload['aadhaar_seeding_status']) && $payload['aadhaar_seeding_status'] !== ''
            ? (string)$payload['aadhaar_seeding_status']
            : null;

        try {
            if (function_exists('db')) {
                $conn = db();
                waqt_pan_ensure_cache_table($conn);
                $stmt = $conn->prepare(
                    "INSERT INTO `waqt_pan_cache`
                        (`pan_hash`, `pan_masked`, `full_name`, `pan_status`, `pan_type`, `aadhaar_seeding_status`, `provider`, `verified_at`, `expires_at`)
                     VALUES (?, ?, ?, ?, ?, ?, 'cashfree', ?, ?)
                     ON DUPLICATE KEY UPDATE
                        `full_name` = VALUES(`full_name`),
                        `pan_status` = VALUES(`pan_status`),
                        `pan_type` = VALUES(`pan_type`),
                        `aadhaar_seeding_status` = VALUES(`aadhaar_seeding_status`),
                        `verified_at` = VALUES(`verified_at`),
                        `expires_at` = VALUES(`expires_at`)"
                );
                if ($stmt) {
                    $stmt->bind_param(
                        'ssssssii',
                        $panHash,
                        $panMasked,
                        $holderName,
                        $panStatus,
                        $panType,
                        $aadhaarSeedingStatus,
                        $now,
                        $expiresAt
                    );
                    $stmt->execute();
                    $stmt->close();
                }
            }
        } catch (Throwable $e) {
            error_log('PAN cache DB save failed: ' . $e->getMessage());
        }

        $dir = dirname(__DIR__) . '/storage/pan_cache';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        if (is_dir($dir)) {
            $record = [
                'pan_masked' => $panMasked,
                'full_name' => $holderName,
                'pan_status' => $panStatus,
                'pan_type' => $panType,
                'aadhaar_seeding_status' => $aadhaarSeedingStatus,
                'verified_at' => $now,
                'expires_at' => $expiresAt,
            ];
            @file_put_contents($dir . '/' . $panHash . '.json', json_encode($record, JSON_UNESCAPED_SLASHES), LOCK_EX);
        }
    }
}

if (!function_exists('waqt_cashfree_http_post')) {
    function waqt_cashfree_http_post(string $url, array $headers, array $body, int $timeoutMs = 10000): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return [
                'http_code' => 0,
                'error' => 'Unable to initialize HTTP client.',
                'body' => '',
                'data' => null,
            ];
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_SLASHES),
            CURLOPT_CONNECTTIMEOUT_MS => min(5000, $timeoutMs),
            CURLOPT_TIMEOUT_MS => $timeoutMs,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_NOSIGNAL => 1,
        ]);

        $rawBody = curl_exec($ch);
        $curlErr = curl_error($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($rawBody === false) {
            return [
                'http_code' => $httpCode,
                'error' => $curlErr !== '' ? $curlErr : 'HTTP transport failed.',
                'body' => '',
                'data' => null,
            ];
        }

        $decoded = json_decode((string)$rawBody, true);
        return [
            'http_code' => $httpCode,
            'error' => '',
            'body' => (string)$rawBody,
            'data' => is_array($decoded) ? $decoded : null,
        ];
    }
}

if (!function_exists('waqt_cashfree_detect_outbound_ipv4')) {
    function waqt_cashfree_detect_outbound_ipv4(): string
    {
        $ch = curl_init('https://api4.ipify.org');
        if ($ch === false) {
            return '';
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT_MS => 1500,
            CURLOPT_TIMEOUT_MS => 2000,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_NOSIGNAL => 1,
        ]);
        $ip = trim((string)curl_exec($ch));
        curl_close($ch);

        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false ? $ip : '';
    }
}

if (!function_exists('waqt_cashfree_ip_error_response')) {
    function waqt_cashfree_ip_error_response(array $data, bool $detectLiveOutboundIp = true): array
    {
        $cfMessage = (string)($data['message'] ?? '');
        $detectedIp = '';

        if (preg_match('/\b(?:\d{1,3}\.){3}\d{1,3}\b/', $cfMessage, $matches) === 1) {
            if (filter_var($matches[0], FILTER_VALIDATE_IP) !== false) {
                $detectedIp = $matches[0];
            }
        }

        if ($detectedIp === '' && $detectLiveOutboundIp) {
            $detectedIp = waqt_cashfree_detect_outbound_ipv4();
        }

        if ($detectedIp !== '') {
            error_log('Cashfree Secure ID IP whitelist block. Outbound IP: ' . $detectedIp);
        } else {
            error_log('Cashfree Secure ID IP whitelist block: ' . $cfMessage);
        }

        $ipHint = $detectedIp !== '' ? ' Outbound Server IP: ' . $detectedIp : '';

        return [
            'ok' => false,
            'http_status' => 403,
            'payload' => [
                'status' => 'error',
                'code' => 'IP_VALIDATION_FAILED',
                'detected_ip' => $detectedIp !== '' ? $detectedIp : null,
                'message' => 'Server IP is not whitelisted in Cashfree Secure ID. Please whitelist the server IP address in the Cashfree dashboard.' . $ipHint,
            ],
        ];
    }
}

if (!function_exists('waqt_cashfree_verify_pan')) {
    /**
     * Call Cashfree Simple PAN Verification API with resilient retry and validation.
     *
     * @param string        $pan
     * @param array         $config Optional overrides (url, api_version, client_id, client_secret, timeout_ms)
     * @param callable|null $httpClient Optional transport fn(string $url, array $headers, array $body, int $timeoutMs): array
     * @param callable|null $sleepFn Optional delay fn(int $microseconds): void
     * @return array{ok:bool, http_status:int, payload:array}
     */
    function waqt_cashfree_verify_pan(
        string $pan,
        array $config = [],
        ?callable $httpClient = null,
        ?callable $sleepFn = null
    ): array {
        $pan = strtoupper(trim($pan));
        if (!waqt_pan_is_valid_format($pan)) {
            return [
                'ok' => false,
                'http_status' => 400,
                'payload' => [
                    'status' => 'error',
                    'valid' => false,
                    'code' => 'INVALID_PAN_FORMAT',
                    'message' => 'Invalid PAN format. Expected format: ABCDE1234F.',
                ],
            ];
        }

        $url = trim((string)($config['url'] ?? env_value('CASHFREE_VERIFICATION_PAN_URL', 'https://api.cashfree.com/verification/pan')));
        $apiVersion = trim((string)($config['api_version'] ?? env_value('CASHFREE_VERIFICATION_API_VERSION', '2024-12-01')));
        $clientId = trim((string)($config['client_id'] ?? env_value('CASHFREE_VERIFICATION_CLIENT_ID', '')));
        $clientSecret = trim((string)($config['client_secret'] ?? env_value('CASHFREE_VERIFICATION_CLIENT_SECRET', '')));
        $timeoutMs = (int)($config['timeout_ms'] ?? 10000);

        if ($url === '' || $clientId === '' || $clientSecret === '') {
            return [
                'ok' => false,
                'http_status' => 500,
                'payload' => [
                    'status' => 'error',
                    'code' => 'CASHFREE_CONFIG_MISSING',
                    'message' => 'PAN verification service is not configured.',
                ],
            ];
        }

        $transport = $httpClient ?? 'waqt_cashfree_http_post';
        $delayFn = $sleepFn ?? static function (int $microseconds): void {
            usleep($microseconds);
        };

        $buildHeaders = static function (bool $includeApiVersion) use ($clientId, $clientSecret, $apiVersion): array {
            $headers = [
                'Content-Type: application/json',
                'Accept: application/json',
                'x-client-id: ' . $clientId,
                'x-client-secret: ' . $clientSecret,
            ];
            if ($includeApiVersion && $apiVersion !== '') {
                $headers[] = 'x-api-version: ' . $apiVersion;
            }
            return $headers;
        };

        $verificationId = substr('WF_PAN_' . date('YmdHis') . '_' . bin2hex(random_bytes(5)), 0, 50);
        $useMinimal = false;
        $resp = $transport(
            $url,
            $buildHeaders(true),
            [
                'verification_id' => $verificationId,
                'pan' => $pan,
            ],
            $timeoutMs
        );

        // Retry rule 1: HTTP 400 or 422 schema mismatch -> retry once with minimal body & without x-api-version
        if (in_array((int)$resp['http_code'], [400, 422], true)) {
            $useMinimal = true;
            $resp = $transport(
                $url,
                $buildHeaders(false),
                ['pan' => $pan],
                $timeoutMs
            );
        }

        $httpCode = (int)$resp['http_code'];
        $data = is_array($resp['data']) ? $resp['data'] : [];

        // Check IP whitelist failure (403 or ip_validation_failed)
        if ($httpCode === 403 || strtolower((string)($data['code'] ?? '')) === 'ip_validation_failed') {
            return waqt_cashfree_ip_error_response($data, $httpClient === null);
        }

        // Retry rule 2: HTTP 200 with valid=true but registered_name / full_name is empty -> wait 250ms & retry once
        if (
            $httpCode === 200
            && ($data['valid'] ?? null) === true
            && waqt_pan_extract_holder_name($data) === ''
        ) {
            $delayFn(250000);
            $retryHeaders = $buildHeaders(!$useMinimal);
            $retryBody = $useMinimal
                ? ['pan' => $pan]
                : [
                    'verification_id' => substr('WF_PAN_' . date('YmdHis') . '_' . bin2hex(random_bytes(5)), 0, 50),
                    'pan' => $pan,
                ];
            $resp = $transport($url, $retryHeaders, $retryBody, $timeoutMs);
            $httpCode = (int)$resp['http_code'];
            $data = is_array($resp['data']) ? $resp['data'] : [];

            if ($httpCode === 403 || strtolower((string)($data['code'] ?? '')) === 'ip_validation_failed') {
                return waqt_cashfree_ip_error_response($data, $httpClient === null);
            }
        }

        if ($httpCode === 0 || ($resp['error'] ?? '') !== '') {
            error_log('Cashfree PAN curl error: ' . ($resp['error'] ?? 'unknown'));
            return [
                'ok' => false,
                'http_status' => 502,
                'payload' => [
                    'status' => 'error',
                    'code' => 'UPSTREAM_UNAVAILABLE',
                    'message' => 'PAN verification service temporarily unavailable. Please try again.',
                ],
            ];
        }

        // Handle upstream 4xx / 5xx after retries
        if ($httpCode >= 400) {
            $cfCode = strtolower((string)($data['code'] ?? ''));
            $cfMsg = (string)($data['message'] ?? '');
            if (
                in_array($httpCode, [400, 404, 422], true)
                || ($data['valid'] ?? null) === false
                || stripos($cfMsg, 'invalid') !== false
                || stripos($cfMsg, 'not found') !== false
                || stripos($cfCode, 'invalid') !== false
            ) {
                return [
                    'ok' => false,
                    'http_status' => 400,
                    'payload' => [
                        'status' => 'error',
                        'valid' => false,
                        'code' => 'INVALID_PAN',
                        'message' => 'Invalid PAN number or PAN details not found.',
                    ],
                ];
            }

            if ($httpCode === 429) {
                return [
                    'ok' => false,
                    'http_status' => 429,
                    'payload' => [
                        'status' => 'error',
                        'code' => 'UPSTREAM_RATE_LIMIT',
                        'message' => 'PAN verification service is busy. Please try again shortly.',
                    ],
                ];
            }

            return [
                'ok' => false,
                'http_status' => 502,
                'payload' => [
                    'status' => 'error',
                    'code' => 'UPSTREAM_ERROR',
                    'message' => 'Unable to verify PAN right now. Please try again.',
                ],
            ];
        }

        // Validate Cashfree PAN status and validity flags
        $allowedPanStatuses = ['VALID', 'SUCCESS', 'E', 'EXISTING AND VALID'];
        $rawPanStatus = $data['pan_status'] ?? ($data['status'] ?? null);
        $normalizedPanStatus = is_string($rawPanStatus) ? strtoupper(trim($rawPanStatus)) : '';

        $isInvalidPan = (($data['valid'] ?? null) === false)
            || ($normalizedPanStatus === '' && ($data['valid'] ?? null) !== true)
            || ($normalizedPanStatus !== '' && !in_array($normalizedPanStatus, $allowedPanStatuses, true));

        if ($isInvalidPan) {
            return [
                'ok' => false,
                'http_status' => 400,
                'payload' => [
                    'status' => 'error',
                    'valid' => false,
                    'code' => 'INVALID_PAN',
                    'message' => 'Invalid PAN number or PAN details not found.',
                ],
            ];
        }

        $holderName = waqt_pan_extract_holder_name($data);
        if ($holderName === '') {
            return [
                'ok' => false,
                'http_status' => 400,
                'payload' => [
                    'status' => 'error',
                    'valid' => false,
                    'code' => 'INVALID_PAN',
                    'message' => 'Invalid PAN number or PAN details not found.',
                ],
            ];
        }

        $panType = isset($data['type']) && is_string($data['type']) ? trim($data['type']) : null;
        if ($panType === null && isset($data['category']) && is_string($data['category'])) {
            $panType = trim($data['category']);
        }

        $aadhaarSeeding = isset($data['aadhaar_seeding_status']) && is_string($data['aadhaar_seeding_status'])
            ? trim($data['aadhaar_seeding_status'])
            : null;

        return [
            'ok' => true,
            'http_status' => 200,
            'payload' => [
                'status' => 'success',
                'valid' => true,
                'pan' => $pan,
                'full_name' => $holderName,
                'registered_name' => $holderName,
                'pan_status' => $normalizedPanStatus !== '' ? $normalizedPanStatus : 'VALID',
                'pan_type' => $panType,
                'aadhaar_seeding_status' => $aadhaarSeeding,
                'cached' => false,
            ],
        ];
    }
}
