<?php
declare(strict_types=1);

/**
 * Shared server-side password & IP rate-limit gate for internal document generators
 * (Sanction Letter Generator & Loan Agreement Generator).
 *
 * Security controls:
 * - Password verified via PBKDF2-SHA256 (100,000 iterations) + hash_equals()
 * - IP-based rate limit: max 5 failed attempts per IP before 1-hour lockout (HTTP 429)
 * - CSRF protection on login & lock/logout POST requests
 * - Strict no-cache & noindex headers
 */

require_once __DIR__ . '/../config/db.php';

if (!defined('WAQT_GENERATOR_SALT')) {
    define('WAQT_GENERATOR_SALT', '6a12272167fb23d2e2f88907d6d4645f');
}
if (!defined('WAQT_GENERATOR_PBKDF2_DIGEST')) {
    define('WAQT_GENERATOR_PBKDF2_DIGEST', '246b303935f361ce31fdd099804b292001e8105e586c0f3aef7d819b3d648c4e');
}
if (!defined('WAQT_GENERATOR_PBKDF2_ITERATIONS')) {
    define('WAQT_GENERATOR_PBKDF2_ITERATIONS', 100000);
}
if (!defined('WAQT_GENERATOR_MAX_ATTEMPTS')) {
    define('WAQT_GENERATOR_MAX_ATTEMPTS', 5);
}
if (!defined('WAQT_GENERATOR_LOCKOUT_SECONDS')) {
    define('WAQT_GENERATOR_LOCKOUT_SECONDS', 3600);
}
if (!defined('WAQT_GENERATOR_SESSION_IDLE_SECONDS')) {
    define('WAQT_GENERATOR_SESSION_IDLE_SECONDS', 14400);
}
if (!defined('WAQT_GENERATOR_RATE_KEY')) {
    define('WAQT_GENERATOR_RATE_KEY', 'generator_portal_fail_ip');
}

if (!function_exists('waqt_generator_current_path')) {
    function waqt_generator_current_path(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = strtok($uri, '?');
        return $path !== false && $path !== '' ? $path : './';
    }
}

if (!function_exists('waqt_verify_generator_password')) {
    function waqt_verify_generator_password(string $inputPassword): bool
    {
        if ($inputPassword === '') {
            return false;
        }

        $envHash = trim((string) (env_value('GENERATOR_ACCESS_PASS_HASH', '') ?? ''));
        if ($envHash !== '') {
            return password_verify($inputPassword, $envHash);
        }

        $envPlain = (string) (env_value('GENERATOR_ACCESS_PASS', '') ?? '');
        if ($envPlain !== '') {
            return hash_equals($envPlain, $inputPassword);
        }

        $computed = bin2hex(hash_pbkdf2(
            'sha256',
            $inputPassword,
            WAQT_GENERATOR_SALT,
            WAQT_GENERATOR_PBKDF2_ITERATIONS,
            32,
            true
        ));

        return hash_equals(WAQT_GENERATOR_PBKDF2_DIGEST, $computed);
    }
}

if (!function_exists('waqt_format_wait_duration')) {
    function waqt_format_wait_duration(int $seconds): string
    {
        $seconds = max(1, $seconds);
        if ($seconds < 60) {
            return $seconds . ' second(s)';
        }
        $minutes = (int) ceil($seconds / 60);
        if ($minutes < 60) {
            return $minutes . ' minute(s)';
        }
        $hours = (int) floor($minutes / 60);
        $remMins = $minutes % 60;
        return $remMins > 0
            ? "{$hours} hour(s) {$remMins} minute(s)"
            : "{$hours} hour(s)";
    }
}

if (!function_exists('waqt_clear_generator_session')) {
    function waqt_clear_generator_session(): void
    {
        unset(
            $_SESSION['waqt_generator_auth'],
            $_SESSION['waqt_generator_auth_at'],
            $_SESSION['waqt_generator_last_activity'],
            $_SESSION['waqt_generator_ip']
        );
    }
}

if (!function_exists('waqt_generator_lock_button_html')) {
    function waqt_generator_lock_button_html(string $buttonClass = 'btn btn-outline'): string
    {
        $token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
        $cls = htmlspecialchars($buttonClass, ENT_QUOTES, 'UTF-8');
        return '<form method="POST" action="" style="display:inline;margin:0;">'
            . '<input type="hidden" name="csrf_token" value="' . $token . '" />'
            . '<input type="hidden" name="waqt_gen_action" value="logout" />'
            . '<button type="submit" class="' . $cls . '" title="Lock generator session">'
            . '<i class="fa-solid fa-lock"></i> Lock</button>'
            . '</form>';
    }
}

if (!function_exists('waqt_render_generator_login')) {
    function waqt_render_generator_login(
        string $portalTitle,
        string $errorMsg,
        string $infoMsg,
        array $rateStatus,
        string $clientIp
    ): void {
        $isBlocked = !empty($rateStatus['blocked']);
        $hits = (int) ($rateStatus['hits'] ?? 0);
        $limit = (int) ($rateStatus['limit'] ?? WAQT_GENERATOR_MAX_ATTEMPTS);
        $remaining = max(0, $limit - $hits);
        $resetIn = (int) ($rateStatus['reset_in'] ?? 0);
        $titleEsc = htmlspecialchars($portalTitle, ENT_QUOTES, 'UTF-8');
        $csrfField = csrf_field();
        $ipEsc = htmlspecialchars($clientIp, ENT_QUOTES, 'UTF-8');
        $waitText = $isBlocked ? waqt_format_wait_duration(max(1, $resetIn)) : '';
        ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet" />
  <title><?= $titleEsc ?> | Protected Access - Waqt Finance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: radial-gradient(circle at top right, #1e3a8a 0%, #0c1a30 55%, #071121 100%);
      color: #0f172a;
    }
    .auth-card {
      width: 100%;
      max-width: 420px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 24px 60px rgba(2, 6, 23, 0.45);
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.14);
    }
    .auth-header {
      background: linear-gradient(135deg, #062b5d 0%, #18529c 100%);
      color: #ffffff;
      padding: 26px 24px 22px;
      text-align: center;
    }
    .auth-badge {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: #e0f2fe;
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      margin-bottom: 12px;
    }
    .auth-header h1 {
      font-family: 'Outfit', sans-serif;
      font-size: 21px;
      font-weight: 800;
      letter-spacing: 0.2px;
      margin-bottom: 4px;
    }
    .auth-header p {
      font-size: 12.5px;
      color: #cbd5e1;
    }
    .auth-body {
      padding: 24px;
    }
    .alert {
      border-radius: 10px;
      padding: 11px 13px;
      font-size: 12.5px;
      font-weight: 600;
      line-height: 1.45;
      margin-bottom: 16px;
      display: flex;
      align-items: flex-start;
      gap: 9px;
    }
    .alert i { margin-top: 2px; flex-shrink: 0; }
    .alert-error {
      background: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
    }
    .alert-info {
      background: #eff6ff;
      color: #1e40af;
      border: 1px solid #bfdbfe;
    }
    .field-label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 7px;
    }
    .pass-wrap {
      position: relative;
      margin-bottom: 16px;
    }
    .pass-wrap input {
      width: 100%;
      padding: 12px 44px 12px 14px;
      border: 1.5px solid #cbd5e1;
      border-radius: 10px;
      font-size: 14px;
      font-family: inherit;
      color: #0f172a;
      background: #f8fafc;
      transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .pass-wrap input:focus {
      outline: none;
      border-color: #18529c;
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(24, 82, 156, 0.15);
    }
    .pass-wrap input:disabled {
      background: #e2e8f0;
      cursor: not-allowed;
      color: #64748b;
    }
    .toggle-eye {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: #64748b;
      cursor: pointer;
      padding: 6px;
      font-size: 14px;
    }
    .toggle-eye:hover { color: #0f172a; }
    .submit-btn {
      width: 100%;
      border: none;
      border-radius: 10px;
      padding: 12px 16px;
      background: linear-gradient(135deg, #18529c 0%, #0f3a73 100%);
      color: #ffffff;
      font-family: inherit;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: opacity 0.15s, transform 0.1s;
    }
    .submit-btn:hover:not(:disabled) { opacity: 0.94; }
    .submit-btn:active:not(:disabled) { transform: translateY(1px); }
    .submit-btn:disabled {
      background: #94a3b8;
      cursor: not-allowed;
    }
    .auth-meta {
      margin-top: 16px;
      padding-top: 14px;
      border-top: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 11.5px;
      color: #64748b;
      gap: 8px;
      flex-wrap: wrap;
    }
    .attempt-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 9px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 11px;
      background: <?= $isBlocked ? '#fee2e2' : '#f1f5f9' ?>;
      color: <?= $isBlocked ? '#991b1b' : '#334155' ?>;
    }
  </style>
</head>
<body>
  <main class="auth-card">
    <div class="auth-header">
      <div class="auth-badge"><i class="fa-solid fa-shield-halved"></i> WAQT FINANCE INTERNAL</div>
      <h1><?= $titleEsc ?></h1>
      <p>Enter authorized password to continue</p>
    </div>
    <div class="auth-body">
      <?php if ($isBlocked): ?>
        <div class="alert alert-error">
          <i class="fa-solid fa-ban"></i>
          <div>
            Too many failed attempts (<?= $limit ?>/<?= $limit ?>) from your IP (<?= $ipEsc ?>).
            Access is temporarily locked for <strong><?= htmlspecialchars($waitText, ENT_QUOTES, 'UTF-8') ?></strong>.
          </div>
        </div>
      <?php elseif ($errorMsg !== ''): ?>
        <div class="alert alert-error">
          <i class="fa-solid fa-circle-exclamation"></i>
          <div><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
      <?php elseif ($infoMsg !== ''): ?>
        <div class="alert alert-info">
          <i class="fa-solid fa-circle-info"></i>
          <div><?= htmlspecialchars($infoMsg, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
      <?php endif; ?>

      <form method="POST" action="" autocomplete="off">
        <?= $csrfField ?>
        <input type="hidden" name="waqt_gen_action" value="login" />
        <label class="field-label" for="access_password">Access Password</label>
        <div class="pass-wrap">
          <input
            type="password"
            id="access_password"
            name="access_password"
            placeholder="Enter password"
            required
            autofocus
            <?= $isBlocked ? 'disabled' : '' ?>
          />
          <button type="button" class="toggle-eye" id="toggleEyeBtn" aria-label="Show password" <?= $isBlocked ? 'disabled' : '' ?>>
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
        <button type="submit" class="submit-btn" <?= $isBlocked ? 'disabled' : '' ?>>
          <i class="fa-solid fa-unlock-keyhole"></i> Unlock Generator
        </button>
      </form>

      <div class="auth-meta">
        <span><i class="fa-solid fa-network-wired"></i> IP: <?= $ipEsc ?></span>
        <span class="attempt-pill">
          <i class="fa-solid fa-shield"></i>
          <?= $isBlocked ? 'Locked (0/' . $limit . ' left)' : $remaining . '/' . $limit . ' attempts left' ?>
        </span>
      </div>
    </div>
  </main>

  <script>
    (function () {
      const btn = document.getElementById('toggleEyeBtn');
      const input = document.getElementById('access_password');
      if (!btn || !input) return;
      btn.addEventListener('click', function () {
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.innerHTML = isHidden ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
        input.focus();
      });
    })();
  </script>
</body>
</html>
<?php
    }
}

if (!function_exists('waqt_require_generator_auth')) {
    function waqt_require_generator_auth(string $portalTitle): void
    {
        start_secure_session();
        send_security_headers();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet');

        $clientIp = function_exists('waqt_client_ip')
            ? waqt_client_ip()
            : (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');

        $rateStatus = function_exists('waqt_get_rate_limit_status')
            ? waqt_get_rate_limit_status(WAQT_GENERATOR_RATE_KEY, $clientIp, WAQT_GENERATOR_MAX_ATTEMPTS)
            : ['blocked' => false, 'hits' => 0, 'limit' => WAQT_GENERATOR_MAX_ATTEMPTS, 'remaining' => WAQT_GENERATOR_MAX_ATTEMPTS, 'reset_in' => 0];

        $errorMsg = '';
        $infoMsg = isset($_GET['locked']) ? 'Session locked. Enter password to unlock.' : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string) ($_POST['waqt_gen_action'] ?? 'login');

            if ($action === 'logout') {
                if (verify_csrf_token()) {
                    waqt_clear_generator_session();
                    header('Location: ./?locked=1', true, 303);
                    exit;
                }
                http_response_code(403);
                $errorMsg = 'Security token expired. Please refresh the page.';
            } elseif (!empty($rateStatus['blocked'])) {
                $retryAfter = max(1, (int) ($rateStatus['reset_in'] ?? WAQT_GENERATOR_LOCKOUT_SECONDS));
                http_response_code(429);
                header('Retry-After: ' . $retryAfter);
                waqt_render_generator_login($portalTitle, '', '', $rateStatus, $clientIp);
                exit;
            } elseif (!verify_csrf_token()) {
                http_response_code(403);
                $errorMsg = 'Security token expired. Please refresh the page and try again.';
            } else {
                $submitted = (string) ($_POST['access_password'] ?? '');
                if ($submitted === '') {
                    http_response_code(400);
                    $errorMsg = 'Please enter the access password.';
                } elseif (waqt_verify_generator_password($submitted)) {
                    if (function_exists('waqt_reset_rate_limit')) {
                        waqt_reset_rate_limit(WAQT_GENERATOR_RATE_KEY, $clientIp);
                    }
                    session_regenerate_id(true);
                    $_SESSION['waqt_generator_auth'] = true;
                    $_SESSION['waqt_generator_auth_at'] = time();
                    $_SESSION['waqt_generator_last_activity'] = time();
                    $_SESSION['waqt_generator_ip'] = $clientIp;
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    header('Location: ' . waqt_generator_current_path(), true, 303);
                    exit;
                } else {
                    if (function_exists('waqt_record_failure')) {
                        $rateStatus = waqt_record_failure(
                            WAQT_GENERATOR_RATE_KEY,
                            $clientIp,
                            WAQT_GENERATOR_MAX_ATTEMPTS,
                            WAQT_GENERATOR_LOCKOUT_SECONDS
                        );
                    }
                    if (!empty($rateStatus['blocked'])) {
                        $retryAfter = max(1, (int) ($rateStatus['reset_in'] ?? WAQT_GENERATOR_LOCKOUT_SECONDS));
                        http_response_code(429);
                        header('Retry-After: ' . $retryAfter);
                    } else {
                        http_response_code(401);
                        $rem = (int) ($rateStatus['remaining'] ?? 0);
                        $errorMsg = "Incorrect password. {$rem} attempt(s) left before your IP is temporarily locked.";
                    }
                }
            }
        }

        // Check active authenticated session
        if (!empty($_SESSION['waqt_generator_auth']) && $_SESSION['waqt_generator_auth'] === true) {
            $lastActivity = (int) ($_SESSION['waqt_generator_last_activity'] ?? 0);
            if ($lastActivity > 0 && (time() - $lastActivity) <= WAQT_GENERATOR_SESSION_IDLE_SECONDS) {
                $_SESSION['waqt_generator_last_activity'] = time();
                return;
            }
            waqt_clear_generator_session();
            $infoMsg = 'Session expired due to inactivity. Please enter password again.';
        }

        if (!empty($rateStatus['blocked'])) {
            http_response_code(429);
            header('Retry-After: ' . max(1, (int) ($rateStatus['reset_in'] ?? WAQT_GENERATOR_LOCKOUT_SECONDS)));
        }

        waqt_render_generator_login($portalTitle, $errorMsg, $infoMsg, $rateStatus, $clientIp);
        exit;
    }
}
