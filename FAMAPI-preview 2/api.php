<?php
header('X-Robots-Tag: noindex, nofollow, noarchive');
// api.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/jwt.php';

header('Content-Type: application/json');

$endpoint = isset($_GET['endpoint']) ? rtrim($_GET['endpoint'], '/') : '';
$method = $_SERVER['REQUEST_METHOD'];

// Parse JSON payload
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE) ?: [];

function get_auth_user() {
    $headers = getallheaders();
    $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
    if (empty($authHeader) && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    }
    
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $token = $matches[1];
        try {
            $decoded = decode_jwt($token);
            $db = get_db();
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$decoded['user_id']]);
            $user = $stmt->fetch();
            if ($user) {
                if (($user['role'] ?? '') !== 'admin' && !empty($user['is_banned'])) {
                    return null;
                }
                return $user;
            }
        } catch (Exception $e) {
            // Token invalid or expired
        }
    }
    return null;
}

function require_auth() {
    $user = get_auth_user();
    if (!$user) {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Unauthorized or token expired"]);
        exit;
    }
    return $user;
}

function require_admin() {
    $user = require_auth();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(["success" => false, "message" => "Admin access required"]);
        exit;
    }
    return $user;
}

// Applies a paid plan purchase to the user (monthly plan or top-up pack).
// Must be called inside a transaction, after the purchase row was claimed.
function zentro_activate_plan_purchase($db, $userId, $planId, $quota, $isMonthly) {
    if ((int)$isMonthly === 1) {
        $userQuota = $db->prepare("SELECT COALESCE(transactions_quota, 0) AS remaining, current_plan_id FROM users WHERE id = ? FOR UPDATE");
        $userQuota->execute([$userId]);
        $previous = $userQuota->fetch() ?: ['remaining' => 0, 'current_plan_id' => null];
        if (!empty($previous['current_plan_id'])) {
            $prevState = get_user_quota_state($db, $userId);
            $leftRaw = max(0, (int)($prevState['quota_total'] ?? 0) - (int)($prevState['quota_used'] ?? 0));
            $bonus = min(max(0, (int)($prevState['quota_bonus'] ?? 0)), $leftRaw);
        } else {
            $bonus = max(0, (int)$previous['remaining']);
        }
        $periodStart = new DateTimeImmutable('now');
        $periodEnd = $periodStart->modify('+1 month');
        $startText = $periodStart->format('Y-m-d H:i:s');
        $endText = $periodEnd->format('Y-m-d H:i:s');
        $db->prepare("UPDATE users SET transactions_quota = ?, current_plan_id = ?, quota_period_started_at = ?, quota_expires_at = ?, quota_bonus = ? WHERE id = ?")
           ->execute([(int)$quota + $bonus, $planId, $startText, $endText, $bonus, $userId]);
        return ['kind' => 'plan', 'period_start' => $startText, 'period_end' => $endText];
    }
    $db->prepare("UPDATE users SET transactions_quota = COALESCE(transactions_quota,0) + ?, quota_bonus = COALESCE(quota_bonus,0) + ? WHERE id = ?")
       ->execute([(int)$quota, (int)$quota, $userId]);
    return ['kind' => 'topup', 'period_start' => null, 'period_end' => null];
}

$db = get_db();

function ensure_sms_pairing_tables($db) {
    $marker = zentro_schema_marker('sms');
    if (is_file($marker)) return;
    $db->exec("CREATE TABLE IF NOT EXISTS sms_pairing_tokens (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT NOT NULL,
        connection_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        used_at DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_sms_pairing_token_hash (token_hash),
        KEY idx_sms_pairing_connection (user_id, connection_id, expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->exec("CREATE TABLE IF NOT EXISTS sms_devices (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT NOT NULL,
        connection_id INT NOT NULL,
        device_name VARCHAR(120) NOT NULL DEFAULT 'Android phone',
        token_hash CHAR(64) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_seen_at DATETIME NULL,
        revoked_at DATETIME NULL,
        UNIQUE KEY uq_sms_device_token_hash (token_hash),
        KEY idx_sms_devices_owner (user_id, connection_id, revoked_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    @touch($marker);
}

function request_header_value($name) {
    if (function_exists('getallheaders')) {
        foreach (getallheaders() as $header => $value) {
            if (strcasecmp($header, $name) === 0) return (string)$value;
        }
    }
    $server_key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
    return (string)($_SERVER[$server_key] ?? '');
}

try {
    switch ($endpoint) {
        // --- SERVER CLOCK (used by the dashboard to show every time exactly right in the viewer's timezone) ---
        case 'server-time':
            header('Cache-Control: no-store');
            $zt = get_db()->query("SELECT NOW() AS w, UNIX_TIMESTAMP() AS e")->fetch();
            echo json_encode(['success' => true, 'epoch' => time(), 'php_wall' => date('Y-m-d H:i:s'), 'mysql_wall' => $zt['w'], 'mysql_epoch' => (int)$zt['e']]);
            exit;
        // --- AUTH ROUTES ---
        case 'auth/register':
            if ($method !== 'POST') break;
            if (empty($input['username']) || empty($input['password']) || empty($input['email'])) {
                echo json_encode(['success' => false, 'message' => 'Missing data']);
                exit;
            }
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$input['username']]);
            if ($stmt->fetch()) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'This Username is already taken! Please choose a different username.']);
                exit;
            }

            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$input['email']]);
            if ($stmt->fetch()) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'This Email is already registered!']);
                exit;
            }

            $hashed = hash_password($input['password']);
            try {
                $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, transactions_quota) VALUES (?, ?, ?, ?)");
                $stmt->execute([$input['username'], $input['email'], $hashed, 0]);
                echo json_encode(['success' => true, 'message' => 'Registered successfully']);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Failed to create account. Error: ' . $e->getMessage()]);
            }
            exit;
            
        case 'auth/login':
            if ($method !== 'POST') break;
            if (empty($input['username']) || empty($input['password'])) {
                echo json_encode(['success' => false, 'message' => 'Missing credentials']);
                exit;
            }
            $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$input['username']]);
            $user = $stmt->fetch();
            
            if ($user && check_password($input['password'], $user['password_hash'])) {
                if (($user['role'] ?? '') !== 'admin' && !empty($user['is_banned'])) {
                    http_response_code(403);
                    echo json_encode(['success' => false, 'banned' => true, 'message' => 'Your account was banned by the owner. For queries, contact @ONExZEROXX.']);
                    exit;
                }
                $payload = [
                    'user_id' => $user['id'],
                    'role' => $user['role'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'exp' => time() + (7 * 24 * 60 * 60)
                ];
                $token = generate_jwt($payload);
                echo json_encode([
                    'success' => true,
                    'token' => $token,
                    'user' => ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']]
                ]);
            } else {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
            }
            exit;
            
        // --- USER ROUTES ---
        case 'user/stats':
            $user = require_auth();
            $stmt = $db->prepare("SELECT * FROM api_users WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $api_key = $stmt->fetch();
            
            $today_start = date('Y-m-d 00:00:00');
            
            $stmt = $db->prepare("SELECT COUNT(*) as count, SUM(amount) as total FROM orders WHERE user_id = ? AND status = 'success'");
            $stmt->execute([$user['id']]);
            $all_time = $stmt->fetch();
            
            $stmt = $db->prepare("SELECT COUNT(*) as count, SUM(amount) as total FROM orders WHERE user_id = ? AND status = 'success' AND STR_TO_DATE(payment_time, '%d-%m-%Y %H:%i:%s') >= ?");
            $stmt->execute([$user['id'], $today_start]);
            $today = $stmt->fetch();
            
            $quota_state = get_user_quota_state($db, $user['id']);
            
            echo json_encode([
                'success' => true,
                'api_key' => $api_key,
                'quota'  => $quota_state['quota_remaining'],
                'subscription' => $quota_state,
                'stats' => [
                    'all_time' => ['count' => $all_time['count'] ?: 0, 'revenue' => $all_time['total'] ?: 0],
                    'today'    => ['count' => $today['count'] ?: 0, 'revenue' => $today['total'] ?: 0]
                ]
            ]);
            exit;
            

        case 'user/orders':
            $user = require_auth();
            $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
            $stmt->execute([$user['id']]);
            $orders = $stmt->fetchAll();
            echo json_encode(['success' => true, 'orders' => $orders]);
            exit;
            
        case 'user/transaction-history':
            $user = require_auth();
            $search = trim((string)($_GET['search'] ?? ''));
            if ($search !== '') {
                $like = '%' . $search . '%';
                $stmt = $db->prepare("SELECT order_id, amount, status, created_at, utr, upi_id, transaction_id, sender_name, payment_time, verification_source, verification_at FROM orders WHERE user_id = ? AND (order_id LIKE ? OR utr LIKE ? OR transaction_id LIKE ?) ORDER BY created_at DESC LIMIT 100");
                $stmt->execute([$user['id'], $like, $like, $like]);
            } else {
                $stmt = $db->prepare("SELECT order_id, amount, status, created_at, utr, upi_id, transaction_id, sender_name, payment_time, verification_source, verification_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 100");
                $stmt->execute([$user['id']]);
            }
            echo json_encode(['success' => true, 'transactions' => $stmt->fetchAll()]);
            exit;

        case 'user/recent-orders':
            $user = require_auth();
            $stmt = $db->prepare("SELECT order_id, amount, status, created_at, utr, upi_id, transaction_id, sender_name, payment_time, verification_source, verification_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
            $stmt->execute([$user['id']]);
            $orders = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $orders]);
            exit;
            
        case 'user/chart-data':
            $user = require_auth();
            $stmt = $db->prepare("
                SELECT DATE(STR_TO_DATE(payment_time, '%d-%m-%Y %H:%i:%s')) as date, SUM(amount) as revenue, COUNT(*) as requests
                FROM orders
                WHERE user_id = ? AND status = 'success' AND STR_TO_DATE(payment_time, '%d-%m-%Y %H:%i:%s') >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                GROUP BY DATE(STR_TO_DATE(payment_time, '%d-%m-%Y %H:%i:%s'))
                ORDER BY date ASC
            ");
            $stmt->execute([$user['id']]);
            $data = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $data]);
            exit;
            
        case 'user/keys/generate':
            if ($method !== 'POST') break;
            $user = require_auth();
            zentro_require_subscription($db, $user['id']);
            // ZENTRO keys are provider-neutral. Legacy Gmail fields remain optional
            // only for old FamPay accounts; SMS-connected providers need neither.
            $gmail_user = strtolower(trim($input['gmail_user'] ?? ''));
            $gmail_pass = str_replace([' ', "\xc2\xa0"], '', trim($input['gmail_pass'] ?? ''));
            $merchant_upi = strtolower(trim($input['merchant_upi'] ?? ($input['fampay_upi'] ?? '')));
            
            if (($gmail_user && !$gmail_pass) || (!$gmail_user && $gmail_pass)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Provide both Gmail fields or leave them empty for SMS providers']);
                exit;
            }
            
            $stmt = $db->prepare("SELECT * FROM api_users WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            if ($stmt->fetch()) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'You already have an API key. Please delete it first.']);
                exit;
            }
            
            // Verify IMAP only when legacy Gmail verification is explicitly used.
            if ($gmail_user && function_exists('imap_open')) {
                $server = '{imap.gmail.com:993/imap/ssl/novalidate-cert}INBOX';
                $inbox = @imap_open($server, $gmail_user, $gmail_pass, OP_HALFOPEN);
                if (!$inbox) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Gmail login failed: Invalid App Password OR IMAP is disabled.']);
                    exit;
                }
                @imap_close($inbox);
            }
            
            $api_key = "zentro_" . bin2hex(random_bytes(20));
            $expires_at = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60));
            
            $stmt = $db->prepare("INSERT INTO api_users (user_id, api_key, gmail_user, gmail_pass, fampay_upi, expires_at) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user['id'], $api_key, $gmail_user ?: null, $gmail_pass ?: null, $merchant_upi ?: null, $expires_at]);
            
            echo json_encode(['success' => true, 'message' => 'Key generated successfully', 'api_key' => $api_key]);
            exit;
            
        case 'user/keys/delete':
            if ($method !== 'POST') break;
            $user = require_auth();
            $stmt = $db->prepare("DELETE FROM api_users WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            echo json_encode(['success' => true, 'message' => 'Key deleted successfully']);
            exit;
            
        case 'user/merchant-connections/save':
            if ($method !== 'POST') break;
            $user = require_auth();
            zentro_require_subscription($db, $user['id']);
            $name = trim($input['merchant_name'] ?? '');
            $provider = strtolower(trim($input['provider'] ?? ''));
            $upi = strtolower(trim($input['upi_id'] ?? ''));
            $mobile = preg_replace('/\\D+/', '', (string)($input['registered_mobile'] ?? ''));
            $sender = trim($input['sender_filter'] ?? '');
            if (!$name || !in_array($provider, ['phonepe','gpay','paytm','bank'], true) || !$upi || strlen($mobile) < 10 || !$sender) {
                http_response_code(400); echo json_encode(['success' => false, 'message' => 'Merchant name, provider, UPI ID, mobile number, and sender filter are required']); exit;
            }
            $db->exec("CREATE TABLE IF NOT EXISTS merchant_connections (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, merchant_name VARCHAR(160) NOT NULL, provider VARCHAR(32) NOT NULL, upi_id VARCHAR(160) NOT NULL, registered_mobile VARCHAR(32) NOT NULL, sender_filter VARCHAR(255) NOT NULL, webhook_url VARCHAR(255) NOT NULL, webhook_secret_hash VARCHAR(128) NOT NULL, status VARCHAR(24) NOT NULL DEFAULT 'active', is_primary TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, UNIQUE KEY user_provider_upi (user_id, provider, upi_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            // Keep the legacy non-null column populated. Device auth uses a per-device key.
            $hash = hash('sha256', bin2hex(random_bytes(24)));
            $webhook = '/receiver/webhook';
            $stmt = $db->prepare("INSERT INTO merchant_connections (user_id, merchant_name, provider, upi_id, registered_mobile, sender_filter, webhook_url, webhook_secret_hash, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active') ON DUPLICATE KEY UPDATE merchant_name=VALUES(merchant_name), registered_mobile=VALUES(registered_mobile), sender_filter=VALUES(sender_filter), webhook_url=VALUES(webhook_url), webhook_secret_hash=VALUES(webhook_secret_hash), status='active'");
            $stmt->execute([$user['id'], $name, $provider, $upi, $mobile, $sender, $webhook, $hash]);
            $primaryCheck = $db->prepare("SELECT COUNT(*) FROM merchant_connections WHERE user_id = ? AND is_primary = 1");
            $primaryCheck->execute([$user['id']]);
            if ((int)$primaryCheck->fetchColumn() === 0) {
                $db->prepare("UPDATE merchant_connections SET is_primary = 1 WHERE user_id = ? AND provider = ? AND upi_id = ?")->execute([$user['id'], $provider, $upi]);
            }
            $saved = $db->prepare("SELECT id FROM merchant_connections WHERE user_id = ? AND provider = ? AND upi_id = ? LIMIT 1");
            $saved->execute([$user['id'], $provider, $upi]);
            $connection_id = (int)$saved->fetchColumn();
            echo json_encode(['success' => true, 'message' => 'Merchant profile saved. Generate a manual device key to connect the Android app.', 'connection_id' => $connection_id, 'webhook_url' => 'https://zentrogateway.onrender.com' . $webhook, 'provider' => $provider]);
            exit;

        case 'user/merchant-connections/pairing-code':
            if ($method !== 'POST') break;
            $user = require_auth();
            zentro_require_subscription($db, $user['id']);
            ensure_sms_pairing_tables($db);
            $connection_id = (int)($input['id'] ?? 0);
            $stmt = $db->prepare("SELECT id FROM merchant_connections WHERE id = ? AND user_id = ? AND status = 'active'");
            $stmt->execute([$connection_id, $user['id']]);
            if (!$connection_id || !$stmt->fetch()) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Active merchant connection not found']); exit; }
            $pairing_token = bin2hex(random_bytes(32));
            $stmt = $db->prepare("INSERT INTO sms_pairing_tokens (user_id, connection_id, token_hash, expires_at) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))");
            $stmt->execute([$user['id'], $connection_id, hash('sha256', $pairing_token)]);
            echo json_encode(['success' => true, 'pairing_token' => $pairing_token, 'expires_in_seconds' => 300]);
            exit;

        case 'user/merchant-connections/list':
            $user = require_auth();
            $db->exec("CREATE TABLE IF NOT EXISTS merchant_connections (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, merchant_name VARCHAR(160) NOT NULL, provider VARCHAR(32) NOT NULL, upi_id VARCHAR(160) NOT NULL, registered_mobile VARCHAR(32) NOT NULL, sender_filter VARCHAR(255) NOT NULL, webhook_url VARCHAR(255) NOT NULL, webhook_secret_hash VARCHAR(128) NOT NULL, status VARCHAR(24) NOT NULL DEFAULT 'active', is_primary TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, UNIQUE KEY user_provider_upi (user_id, provider, upi_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $stmt = $db->prepare("SELECT id, merchant_name, provider, upi_id, registered_mobile, sender_filter, webhook_url, status, is_primary, last_webhook_at, last_webhook_status, last_webhook_sender, last_webhook_preview, created_at FROM merchant_connections WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user['id']]);
            echo json_encode(['success' => true, 'connections' => $stmt->fetchAll()]);
            exit;

        case 'user/merchant-connections/recheck-last-sms':
            if ($method !== 'POST') break;
            $user = require_auth();
            $connection_id = (int)($input['id'] ?? 0);
            $stmt = $db->prepare("SELECT * FROM merchant_connections WHERE id = ? AND user_id = ? LIMIT 1");
            $stmt->execute([$connection_id, $user['id']]);
            $connection = $stmt->fetch();
            if (!$connection) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Merchant connection not found']); exit; }
            if (!in_array($connection['last_webhook_status'] ?? '', ['unmatched','received','ambiguous'], true)
                || empty($connection['last_webhook_at']) || empty($connection['last_webhook_preview'])) {
                http_response_code(409); echo json_encode(['success' => false, 'message' => 'There is no stored unmatched SMS to recheck']); exit;
            }

            // Recheck only the SMS already received from the authenticated paired
            // device. The timestamp window prevents an old credit from being
            // attached to a newer order created after that SMS arrived.
            $raw_sms = (string)$connection['last_webhook_preview'];
            $sender = (string)($connection['last_webhook_sender'] ?? '');
            $senderFilter = trim((string)$connection['sender_filter']);
            if ($senderFilter === '*') {
                $senderMatches = true;
            } elseif (strncmp($senderFilter, '*-', 2) === 0) {
                $suffix = substr($senderFilter, 1);
                $senderMatches = $suffix !== '' && strlen($sender) > strlen($suffix) && strcasecmp(substr($sender, -strlen($suffix)), $suffix) === 0;
            } else {
                $senderMatches = strcasecmp($sender, $senderFilter) === 0;
            }
            if (!$senderMatches || preg_match('/\b(?:OTP|one[ -]?time password|verification code|login code|security code)\b/i', $raw_sms)
                || !preg_match('/\b(?:credited|received|paid|successful|success)\b/i', $raw_sms)
                || preg_match('/\b(?:debited|withdrawn|withdrawal|spent|purchase|refund|reversed)\b/i', $raw_sms)) {
                http_response_code(422); echo json_encode(['success' => false, 'message' => 'Stored SMS is not an eligible credit alert for this sender']); exit;
            }

            $amount = null;
            foreach ([
                '/credited\s+by\s+(?:Rs\.?|INR|₹)\s*([\d,]+(?:\.\d{1,2})?)/i',
                '/(?:Rs\.?|INR|₹)\s*([\d,]+(?:\.\d{1,2})?)\s+(?:credited|received|paid)/i',
                '/(?:credited|received|paid).*?(?:Rs\.?|INR|₹)\s*([\d,]+(?:\.\d{1,2})?)/i',
                '/(?:amount|amt)\s*(?:credited|received|paid)?\s*[:=-]?\s*(?:Rs\.?|INR|₹)\s*([\d,]+(?:\.\d{1,2})?)/i',
                '/(?:successful|success|completed).*?(?:Rs\.?|INR|₹)\s*([\d,]+(?:\.\d{1,2})?)/i'
            ] as $pattern) {
                if (preg_match($pattern, $raw_sms, $match)) { $amount = (float)str_replace(',', '', $match[1]); break; }
            }
            $utr = null;
            if (preg_match('/(?:\b(?:RRN|UTR|UPI\s+Ref(?:erence)?(?:\s+No\.?)?|transaction\s+id|reference(?:\s+number)?|ref(?:erence)?\s*no\.?)\s*[:#-]?\s*|\bref\s*-\s*upi\s*\/\s*)(\d{10,22})\b/i', $raw_sms, $match)) $utr = trim($match[1]);
            if ($amount === null || !$utr) { http_response_code(422); echo json_encode(['success' => false, 'message' => 'Stored SMS does not contain a recognizable amount and RRN/UTR']); exit; }

            $eventAt = (string)$connection['last_webhook_at'];
            $namespace = 'merchant_sms_' . $connection['id'];
            $dup = $db->prepare("SELECT id FROM used_utrs WHERE api_key = ? AND utr = ?");
            $dup->execute([$namespace, $utr]);
            if ($dup->fetch()) { http_response_code(409); echo json_encode(['success' => false, 'message' => 'This RRN/UTR was already used']); exit; }

            $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? AND upi_id = ? AND status = 'pending' AND amount = ? AND created_at <= ? AND (expires_at IS NULL OR expires_at >= ?) ORDER BY created_at ASC");
            $stmt->execute([$connection['user_id'], $connection['upi_id'], $amount, $eventAt, $eventAt]);
            $orders = $stmt->fetchAll();
            if (count($orders) !== 1) {
                http_response_code(409);
                echo json_encode(['success' => false, 'message' => count($orders) > 1 ? 'More than one order matched at SMS receipt time; none was changed' : 'No pending order was active for this exact amount when the SMS arrived']);
                exit;
            }

            $order = $orders[0];
            $source = strtolower($connection['provider']) === 'bank' ? 'bank_sms_webhook' : strtolower($connection['provider']) . '_sms_webhook';
            $update = $db->prepare("UPDATE orders SET status='success', utr=?, transaction_id=?, sender_name=?, payment_time=?, verification_source=?, verification_at=NOW() WHERE id=? AND status='pending'");
            $update->execute([$utr, 'SMS-' . $connection['provider'], $connection['provider'] . ' SMS', date('d-m-Y H:i:s', strtotime($eventAt)), $source, $order['id']]);
            if ($update->rowCount() !== 1) { http_response_code(409); echo json_encode(['success' => false, 'message' => 'Order was already processed']); exit; }
            if (!empty($order['slug'])) $db->prepare("UPDATE payment_links SET status='paid' WHERE slug=?")->execute([$order['slug']]);
            $db->prepare("INSERT IGNORE INTO used_utrs (api_key, utr, amount) VALUES (?, ?, ?)")->execute([$namespace, $utr, $amount]);
            $db->prepare("UPDATE users SET transactions_quota = GREATEST(0, transactions_quota - 1) WHERE id = ? AND role <> 'admin'")->execute([$connection['user_id']]);
            $db->prepare("UPDATE merchant_connections SET last_webhook_status='verified' WHERE id=? AND user_id=?")->execute([$connection_id, $user['id']]);
            echo json_encode(['success' => true, 'message' => 'Stored bank SMS matched and payment verified', 'order_id' => $order['order_id'], 'amount' => $amount, 'utr' => $utr]);
            exit;

        case 'user/merchant-connections/devices/list':
            if ($method !== 'POST') break;
            $user = require_auth();
            ensure_sms_pairing_tables($db);
            $connection_id = (int)($input['id'] ?? 0);
            $stmt = $db->prepare("SELECT id FROM merchant_connections WHERE id = ? AND user_id = ?");
            $stmt->execute([$connection_id, $user['id']]);
            if (!$connection_id || !$stmt->fetch()) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Merchant connection not found']); exit; }
            $stmt = $db->prepare("SELECT id, device_name, created_at, last_seen_at, revoked_at FROM sms_devices WHERE user_id = ? AND connection_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user['id'], $connection_id]);
            echo json_encode(['success' => true, 'devices' => $stmt->fetchAll()]);
            exit;

        case 'user/merchant-connections/manual-credentials':
            if ($method !== 'POST') break;
            $user = require_auth();
            zentro_require_subscription($db, $user['id']);
            ensure_sms_pairing_tables($db);
            $connection_id = (int)($input['id'] ?? 0);
            $stmt = $db->prepare("SELECT id, merchant_name, sender_filter, webhook_url FROM merchant_connections WHERE id = ? AND user_id = ? AND status = 'active' LIMIT 1");
            $stmt->execute([$connection_id, $user['id']]);
            $merchant = $stmt->fetch();
            if (!$connection_id || !$merchant) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Active merchant profile not found']); exit; }
            $device_token = bin2hex(random_bytes(32));
            $device_name = trim(preg_replace('/[[:cntrl:]]/', ' ', (string)($input['device_name'] ?? 'Manual Android setup')));
            if ($device_name === '') $device_name = 'Manual Android setup';
            $device_name = substr($device_name, 0, 120);
            $stmt = $db->prepare("INSERT INTO sms_devices (user_id, connection_id, device_name, token_hash) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user['id'], $connection_id, $device_name, hash('sha256', $device_token)]);
            echo json_encode([
                'success' => true,
                'connection_id' => $connection_id,
                'merchant_name' => $merchant['merchant_name'],
                'sender_filter' => $merchant['sender_filter'],
                'webhook_url' => 'https://zentrogateway.onrender.com' . $merchant['webhook_url'],
                'device_name' => $device_name,
                'device_token' => $device_token,
                'message' => 'Copy this device key now. For security it will not be displayed again.'
            ]);
            exit;

        case 'user/merchant-connections/devices/revoke':
            if ($method !== 'POST') break;
            $user = require_auth();
            ensure_sms_pairing_tables($db);
            $device_id = (int)($input['device_id'] ?? 0);
            $stmt = $db->prepare("UPDATE sms_devices SET revoked_at = NOW() WHERE id = ? AND user_id = ? AND revoked_at IS NULL");
            $stmt->execute([$device_id, $user['id']]);
            if (!$stmt->rowCount()) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Active paired phone not found']); exit; }
            echo json_encode(['success' => true, 'message' => 'Phone access revoked']);
            exit;

        case 'user/merchant-connections/set-primary':
            if ($method !== 'POST') break;
            $user = require_auth();
            $connection_id = (int)($input['id'] ?? 0);
            if (!$connection_id) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Merchant connection id is required']); exit; }
            $check = $db->prepare("SELECT id FROM merchant_connections WHERE id = ? AND user_id = ? AND status = 'active'");
            $check->execute([$connection_id, $user['id']]);
            if (!$check->fetch()) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Active merchant not found']); exit; }
            $db->beginTransaction();
            $db->prepare("UPDATE merchant_connections SET is_primary = 0 WHERE user_id = ?")->execute([$user['id']]);
            $db->prepare("UPDATE merchant_connections SET is_primary = 1 WHERE id = ? AND user_id = ?")->execute([$connection_id, $user['id']]);
            $db->commit();
            echo json_encode(['success' => true, 'message' => 'Primary route updated']);
            exit;

        case 'user/merchant-connections/delete':
            if ($method !== 'POST') break;
            $user = require_auth();
            $connection_id = (int)($input['id'] ?? 0);
            if (!$connection_id) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Merchant connection id is required']); exit; }
            $stmt = $db->prepare("DELETE FROM merchant_connections WHERE id = ? AND user_id = ?");
            $stmt->execute([$connection_id, $user['id']]);
            if ($stmt->rowCount()) {
                $fallback = $db->prepare("SELECT id FROM merchant_connections WHERE user_id = ? AND status = 'active' ORDER BY created_at ASC LIMIT 1");
                $fallback->execute([$user['id']]);
                if ($next = $fallback->fetchColumn()) $db->prepare("UPDATE merchant_connections SET is_primary = 1 WHERE id = ?")->execute([$next]);
            }
            echo json_encode(['success' => true, 'message' => 'Merchant deleted']);
            exit;

        case 'user/merchant-connections/toggle':
            if ($method !== 'POST') break;
            $user = require_auth();
            $connection_id = (int)($input['id'] ?? 0);
            $enabled = !empty($input['enabled']);
            if (!$connection_id) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Merchant connection id is required']); exit; }
            $stmt = $db->prepare("UPDATE merchant_connections SET status = ?, is_primary = CASE WHEN ? = 'active' THEN is_primary ELSE 0 END WHERE id = ? AND user_id = ?");
            $stmt->execute([$enabled ? 'active' : 'paused', $enabled ? 'active' : 'paused', $connection_id, $user['id']]);
            echo json_encode(['success' => $stmt->rowCount() > 0, 'status' => $enabled ? 'active' : 'paused']);
            exit;

        case 'receiver/pair/redeem':
            if ($method !== 'POST') { http_response_code(405); echo json_encode(['success' => false, 'message' => 'POST required']); exit; }
            ensure_sms_pairing_tables($db);
            $pairing_token = trim((string)($input['token'] ?? ''));
            if (!preg_match('/^[a-f0-9]{64}$/i', $pairing_token)) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Invalid pairing code']); exit; }
            try {
                $db->beginTransaction();
                $stmt = $db->prepare("SELECT user_id, connection_id FROM sms_pairing_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() FOR UPDATE");
                $stmt->execute([hash('sha256', $pairing_token)]);
                $pairing = $stmt->fetch();
                if (!$pairing) { $db->rollBack(); http_response_code(400); echo json_encode(['success' => false, 'message' => 'Pairing QR expired or already used. Create a fresh QR.']); exit; }
                $stmt = $db->prepare("SELECT id, merchant_name, provider, sender_filter FROM merchant_connections WHERE id = ? AND user_id = ? AND status = 'active'");
                $stmt->execute([$pairing['connection_id'], $pairing['user_id']]);
                $connection = $stmt->fetch();
                if (!$connection) { $db->rollBack(); http_response_code(400); echo json_encode(['success' => false, 'message' => 'Merchant connection is no longer active']); exit; }
                $device_token = bin2hex(random_bytes(32));
                $device_name = trim(preg_replace('/[[:cntrl:]]/', ' ', (string)($input['device_name'] ?? 'Android phone')));
                if ($device_name === '') $device_name = 'Android phone';
                $device_name = substr($device_name, 0, 120);
                $stmt = $db->prepare("INSERT INTO sms_devices (user_id, connection_id, device_name, token_hash) VALUES (?, ?, ?, ?)");
                $stmt->execute([$pairing['user_id'], $pairing['connection_id'], $device_name, hash('sha256', $device_token)]);
                $stmt = $db->prepare("UPDATE sms_pairing_tokens SET used_at = NOW() WHERE token_hash = ? AND used_at IS NULL");
                $stmt->execute([hash('sha256', $pairing_token)]);
                if ($stmt->rowCount() !== 1) { $db->rollBack(); http_response_code(400); echo json_encode(['success' => false, 'message' => 'Pairing code was already used. Create a fresh QR.']); exit; }
                $db->commit();
                echo json_encode(['success' => true, 'connection_id' => (int)$connection['id'], 'merchant_name' => $connection['merchant_name'], 'provider' => $connection['provider'], 'sender_filter' => $connection['sender_filter'], 'webhook_path' => '/receiver/webhook', 'device_token' => $device_token]);
                exit;
            } catch (Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                throw $e;
            }

        case 'receiver/webhook':
            if ($method !== 'POST') { http_response_code(405); echo json_encode(['success' => false, 'message' => 'POST required']); exit; }
            ensure_sms_pairing_tables($db);
            $device_token = trim(request_header_value('X-Device-Token'));
            if (!preg_match('/^[a-f0-9]{64}$/i', $device_token)) { http_response_code(401); echo json_encode(['success' => false, 'message' => 'Paired device token required']); exit; }
            $stmt = $db->prepare("SELECT d.id AS paired_device_id, d.token_hash AS paired_token_hash, c.* FROM sms_devices d JOIN merchant_connections c ON c.id = d.connection_id WHERE d.token_hash = ? AND d.revoked_at IS NULL AND c.status = 'active' LIMIT 1");
            $stmt->execute([hash('sha256', $device_token)]);
            $connection = $stmt->fetch();
            if (!$connection || !hash_equals((string)$connection['paired_token_hash'], hash('sha256', $device_token))) { http_response_code(401); echo json_encode(['success' => false, 'message' => 'Paired device is invalid, revoked, or inactive']); exit; }
            $reported_connection_id = trim(request_header_value('X-Zentro-Connection-Id'));
            if ($reported_connection_id !== '' && (!ctype_digit($reported_connection_id) || (int)$reported_connection_id !== (int)$connection['id'])) { http_response_code(403); echo json_encode(['success' => false, 'message' => 'Merchant profile does not match this device key']); exit; }
            $raw_body = trim((string)$inputJSON);
            $webhook_input = is_array($input) && $input ? $input : $_POST;
            $raw_sms = trim((string)($webhook_input['rawSms'] ?? $webhook_input['message'] ?? $webhook_input['body'] ?? $webhook_input['text'] ?? $raw_body));
            $sender = trim((string)($webhook_input['sender'] ?? $webhook_input['from'] ?? $_SERVER['HTTP_X_SMS_SENDER'] ?? ''));
            if (!$raw_sms || !$sender) { http_response_code(400); echo json_encode(['success' => false, 'message' => 'SMS sender and body are required']); exit; }
            $receivedAt = time();
            $receivedStamp = filter_var($webhook_input['receivedStamp'] ?? null, FILTER_VALIDATE_INT);
            if ($receivedStamp !== false && $receivedStamp > 0) {
                if ($receivedStamp > 100000000000) $receivedStamp = (int)floor($receivedStamp / 1000);
                if ($receivedStamp <= time() + 300 && $receivedStamp >= time() - 86400) $receivedAt = $receivedStamp;
            }
            $eventAt = date('Y-m-d H:i:s', $receivedAt);
            $senderFilter = (string)$connection['sender_filter'];
            if ($senderFilter === '*') {
                $senderMatches = true;
            } elseif (strlen($senderFilter) > 1 && $senderFilter[0] === '*') {
                $senderSuffix = substr($senderFilter, 1);
                $senderMatches = $senderSuffix !== '' && strlen($sender) > strlen($senderSuffix)
                    && strcasecmp(substr($sender, -strlen($senderSuffix)), $senderSuffix) === 0;
            } else {
                // Keep the server rule consistent with the Android app: a plain
                // sender filter is an exact (case-insensitive) sender ID, never a
                // substring. Rotating prefixes use the explicit *-suffix form.
                $senderMatches = strcasecmp($sender, $senderFilter) === 0;
            }
            if (!$senderMatches) { http_response_code(403); echo json_encode(['success' => false, 'message' => 'SMS sender does not match this paired merchant']); exit; }
            // SMS OTP/authentication messages are never payment evidence. Reject
            // them before parsing amounts, even if their text happens to contain
            // a currency amount or a long reference-like number.
            if (preg_match('/\b(?:OTP|one[ -]?time password|verification code|login code|security code)\b/i', $raw_sms)) {
                http_response_code(422); echo json_encode(['success' => false, 'message' => 'Authentication-code SMS is not accepted as payment evidence']); exit;
            }
            $db->prepare("UPDATE sms_devices SET last_seen_at = NOW() WHERE id = ?")->execute([$connection['paired_device_id']]);

            $preview = substr(preg_replace('/\\s+/', ' ', $raw_sms), 0, 500);
            $amount = null;
            foreach ([
                '/credited\\s+by\\s+(?:Rs\\.?|INR|₹)\\s*([\\d,]+(?:\\.\\d{1,2})?)/i',
                '/(?:Rs\\.?|INR|₹)\\s*([\\d,]+(?:\\.\\d{1,2})?)\\s+(?:credited|received|paid)/i',
                '/(?:credited|received|paid).*?(?:Rs\\.?|INR|₹)\\s*([\\d,]+(?:\\.\\d{1,2})?)/i',
                '/(?:amount|amt)\\s*(?:credited|received|paid)?\\s*[:=-]?\\s*(?:Rs\\.?|INR|₹)\\s*([\\d,]+(?:\\.\\d{1,2})?)/i',
                '/(?:successful|success|completed).*?(?:Rs\\.?|INR|₹)\\s*([\\d,]+(?:\\.\\d{1,2})?)/i'
            ] as $pattern) {
                if (preg_match($pattern, $raw_sms, $match)) { $amount = (float)str_replace(',', '', $match[1]); break; }
            }
            $utr = null;
            if (preg_match('/(?:\\b(?:RRN|UTR|UPI\\s+Ref(?:erence)?(?:\\s+No\\.?)?|transaction\\s+id|reference(?:\\s+number)?|ref(?:erence)?\\s*no\\.?)\\s*[:#-]?\\s*|\\bref\\s*-\\s*upi\\s*\\/\\s*)(\\d{10,22})\\b/i', $raw_sms, $match)) $utr = trim($match[1]);
            $status = 'received'; $message = 'SMS webhook received'; $verifiedOrder = null;

            if ($amount !== null && $utr
                && preg_match('/\\b(?:credited|received|paid|successful|success)\\b/i', $raw_sms)
                && !preg_match('/\\b(?:debited|withdrawn|withdrawal|spent|purchase|refund|reversed)\\b/i', $raw_sms)) {
                $stmt = $db->prepare("SELECT o.*, pp.id AS plan_purchase_id FROM orders o LEFT JOIN plan_purchases pp ON pp.order_id = o.order_id WHERE o.upi_id = ? AND o.status = 'pending' AND o.amount = ? AND o.created_at <= ? AND (o.expires_at IS NULL OR o.expires_at >= ?) AND (o.user_id = ? OR pp.id IS NOT NULL) ORDER BY o.created_at ASC");
                $stmt->execute([$connection['upi_id'], $amount, $eventAt, $eventAt, $connection['user_id']]);
                $orders = $stmt->fetchAll();
                // Bank SMS formats (including IndusInd RRN alerts) often omit the
                // QR's UPI `tr` order ID. Match only the exact amount, a unique UTR,
                // the paired merchant/device, and exactly one active pending order.
                // Checkout assigns a distinct paise amount to concurrent orders.
                $namespace = 'merchant_sms_' . $connection['id'];
                $dup = $db->prepare("SELECT id FROM used_utrs WHERE api_key = ? AND utr = ?");
                $dup->execute([$namespace, $utr]);
                if ($dup->fetch()) {
                    $status = 'duplicate'; $message = 'Duplicate UTR rejected';
                } elseif (count($orders) !== 1) {
                    $status = count($orders) > 1 ? 'ambiguous' : 'unmatched';
                    $message = count($orders) > 1
                        ? 'More than one active order has this exact amount; no order was verified'
                        : 'No active pending merchant order matches this exact amount';
                } else {
                    $order = $orders[0];
                    $source = strtolower($connection['provider']) === 'bank' ? 'bank_sms_webhook' : strtolower($connection['provider']) . '_sms_webhook';
                    $update = $db->prepare("UPDATE orders SET status='success', utr=?, transaction_id=?, sender_name=?, payment_time=?, verification_source=?, verification_at=NOW() WHERE id=? AND status='pending'");
                    $update->execute([$utr, 'SMS-' . $connection['provider'], $connection['provider'] . ' SMS', date('d-m-Y H:i:s', $receivedAt), $source, $order['id']]);
                    if ($update->rowCount() === 1) {
                        if (!empty($order['slug'])) $db->prepare("UPDATE payment_links SET status='paid' WHERE slug=?")->execute([$order['slug']]);
                        $db->prepare("INSERT IGNORE INTO used_utrs (api_key, utr, amount) VALUES (?, ?, ?)")->execute([$namespace, $utr, $amount]);
                        if (empty($order['plan_purchase_id'])) {
                            $db->prepare("UPDATE users SET transactions_quota = GREATEST(0, transactions_quota - 1) WHERE id = ? AND role <> 'admin'")->execute([$connection['user_id']]);
                        }
                        $status = 'verified'; $message = 'Payment verified from SMS webhook'; $verifiedOrder = $order['order_id'];
                        // Plan order: buyer ke dashboard kholne ka wait kiye bina activate karo.
                        // Fail hua to purchase pending rahegi aur dashboard wala check ise activate karega.
                        if (!empty($order['plan_purchase_id'])) {
                            try {
                                $db->beginTransaction();
                                $q = $db->prepare("SELECT pp.user_id, pp.plan_id, pl.quota, pl.monthly_subscription FROM plan_purchases pp JOIN plans pl ON pl.id = pp.plan_id WHERE pp.id = ? AND pp.status = 'pending' FOR UPDATE");
                                $q->execute([$order['plan_purchase_id']]);
                                if ($pp = $q->fetch()) {
                                    $db->prepare("UPDATE plan_purchases SET status = 'success' WHERE id = ?")->execute([$order['plan_purchase_id']]);
                                    $applied = zentro_activate_plan_purchase($db, (int)$pp['user_id'], (int)$pp['plan_id'], (int)$pp['quota'], (int)$pp['monthly_subscription']);
                                    if (!empty($applied['period_start'])) $db->prepare("UPDATE plan_purchases SET period_start = ?, period_end = ? WHERE id = ?")->execute([$applied['period_start'], $applied['period_end'], $order['plan_purchase_id']]);
                                }
                                $db->commit();
                            } catch (Throwable $e) {
                                if ($db->inTransaction()) $db->rollBack();
                                error_log('Plan auto-activation failed: ' . $e->getMessage());
                            }
                        }
                    }
                }
            }

            $db->prepare("UPDATE merchant_connections SET last_webhook_at = ?, last_webhook_status = ?, last_webhook_sender = ?, last_webhook_preview = ? WHERE id = ?")
               ->execute([$eventAt, $status, $sender ?: null, $preview, $connection['id']]);
            echo json_encode(['success' => true, 'message' => $message, 'merchant_id' => $connection['id'], 'provider' => $connection['provider'], 'status' => $status, 'order_id' => $verifiedOrder, 'amount' => $amount, 'utr' => $utr]);
            exit;

        case 'user/profile/update':
            if ($method !== 'POST') break;
            $user = require_auth();
            $new_password = $input['password'] ?? '';
            $avatar_url = $input['avatar_url'] ?? null;
            
            $updates = [];
            $params = [];
            
            if ($new_password && strlen($new_password) >= 6) {
                $updates[] = "password_hash = ?";
                $params[] = hash_password($new_password);
            }
            if ($avatar_url !== null) {
                $updates[] = "avatar_url = ?";
                $params[] = $avatar_url;
            }
            
            if (empty($updates)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'No valid data provided']);
                exit;
            }
            
            $params[] = $user['id'];
            $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
            exit;
            
        // --- PAYMENT LINKS ---
        case 'payment-links/create':
            if ($method !== 'POST') break;
            $user = require_auth();
            zentro_require_subscription($db, $user['id']);
            $amount = $input['amount'] ?? 0;
            $slug = trim($input['slug'] ?? '');
            $expiry = $input['expiry'] ?? '';
            $redirect_url = trim($input['redirect_url'] ?? '');
            $merchant_upi = strtolower(trim($input['merchant_upi'] ?? ''));
            if ($merchant_upi && !preg_match('/^[^\\s@]+@[^\\s@]+$/', $merchant_upi)) {
                http_response_code(400); echo json_encode(['success' => false, 'message' => 'Invalid merchant UPI ID']); exit;
            }
            if ($merchant_upi) {
                $connected = $db->prepare("SELECT id FROM merchant_connections WHERE user_id = ? AND status = 'active' AND LOWER(upi_id) = ? LIMIT 1");
                $connected->execute([$user['id'], $merchant_upi]);
                $isConnected = (bool)$connected->fetchColumn();
                if (!$isConnected) {
                    $legacy = $db->prepare("SELECT id FROM api_users WHERE user_id = ? AND status = 'active' AND LOWER(fampay_upi) = ? LIMIT 1");
                    $legacy->execute([$user['id'], $merchant_upi]);
                    if (!$legacy->fetchColumn()) {
                        http_response_code(400); echo json_encode(['success' => false, 'message' => 'Select an active UPI from Connect Merchants, or connect the legacy API UPI first']); exit;
                    }
                }
            }
            
            if (!$amount) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Amount is required']);
                exit;
            }
            if (!$slug) {
                $slug = rtrim(strtr(base64_encode(random_bytes(5)), '+/', '-_'), '=');
            }
            
            $expires_at = null;
            if ($expiry) {
                $time = time();
                if ($expiry == '1_min') $expires_at = $time + 60;
                elseif ($expiry == '5_mins') $expires_at = $time + 300;
                elseif ($expiry == '30_mins') $expires_at = $time + 1800;
                elseif ($expiry == '1_hour') $expires_at = $time + 3600;
                elseif ($expiry == '2_hours') $expires_at = $time + 7200;
                elseif ($expiry == '1_day') $expires_at = $time + 86400;
                elseif ($expiry == '3_days') $expires_at = $time + 259200;
            }
            
            try {
                if ($expires_at) {
                    $stmt = $db->prepare("INSERT INTO payment_links (user_id, slug, amount, merchant_upi, status, expires_at, redirect_url) VALUES (?, ?, ?, ?, 'active', ?, ?)");
                    $stmt->execute([$user['id'], $slug, $amount, $merchant_upi ?: null, date('Y-m-d H:i:s', $expires_at), $redirect_url ?: null]);
                } else {
                    $stmt = $db->prepare("INSERT INTO payment_links (user_id, slug, amount, merchant_upi, status, redirect_url) VALUES (?, ?, ?, ?, 'active', ?)");
                    $stmt->execute([$user['id'], $slug, $amount, $merchant_upi ?: null, $redirect_url ?: null]);
                }
                echo json_encode(['success' => true, 'message' => 'Link created successfully', 'slug' => $slug]);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Slug already exists. Choose a different one.']);
            }
            exit;
            
        case 'payment-links/list':
            $user = require_auth();
            $stmt = $db->prepare("SELECT * FROM payment_links WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user['id']]);
            $links = $stmt->fetchAll();
            echo json_encode(['success' => true, 'links' => $links]);
            exit;
            
        case 'payment-links/delete':
            if ($method !== 'POST') break;
            $user = require_auth();
            $link_id = $input['id'] ?? 0;
            $stmt = $db->prepare("DELETE FROM payment_links WHERE id = ? AND user_id = ?");
            $stmt->execute([$link_id, $user['id']]);
            echo json_encode(['success' => true, 'message' => 'Link deleted successfully']);
            exit;
            
        case 'payment-links/check':
            $slug = $_GET['slug'] ?? '';
            $stmt = $db->prepare("SELECT status FROM payment_links WHERE slug = ?");
            $stmt->execute([$slug]);
            $row = $stmt->fetch();
            echo json_encode(['status' => $row ? $row['status'] : 'not_found']);
            exit;
            
        case 'payment-links/generate_order':
            $slug = $_GET['slug'] ?? ($input['slug'] ?? ($_POST['slug'] ?? ''));
            if (!$slug) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "Slug required"]);
                exit;
            }
            
            $stmt = $db->prepare("SELECT * FROM payment_links WHERE slug = ?");
            $stmt->execute([$slug]);
            $link = $stmt->fetch();
            
            if (!$link) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Payment link not found"]);
                exit;
            }
            if ($link['status'] === 'paid') {
                http_response_code(403);
                echo json_encode(["status" => "error", "message" => "This payment link has already been paid"]);
                exit;
            }
            if ($link['status'] !== 'active') {
                http_response_code(403);
                echo json_encode(["status" => "error", "message" => "This payment link is inactive"]);
                exit;
            }
            if ($link['expires_at'] && strtotime($link['expires_at']) < time()) {
                http_response_code(403);
                echo json_encode(["status" => "error", "message" => "This payment link has expired"]);
                exit;
            }
            
            $stmt = $db->prepare("SELECT username FROM users WHERE id = ?");
            $stmt->execute([$link['user_id']]);
            $user = $stmt->fetch();
            $stmt = $db->prepare("SELECT * FROM orders WHERE slug = ? AND status = 'pending' AND (expires_at IS NULL OR expires_at > NOW()) ORDER BY created_at DESC LIMIT 1");
            $stmt->execute([$slug]);
            $existing_order = $stmt->fetch();

            $stmt = $db->prepare("SELECT * FROM api_users WHERE user_id = ? AND status = 'active'");
            $stmt->execute([$link['user_id']]);
            $api_user = $stmt->fetch() ?: null;

            // A payment link created from Connect Merchants must use that exact active UPI.
            // The old API/Gmail integration remains a fallback for existing legacy accounts.
            $requested_upi = strtolower(trim((string)($existing_order['upi_id'] ?? $link['merchant_upi'] ?? '')));
            $selected_merchant = null;
            if ($requested_upi !== '') {
                $merchantStmt = $db->prepare("SELECT upi_id, provider FROM merchant_connections WHERE user_id = ? AND status = 'active' AND LOWER(upi_id) = ? ORDER BY is_primary DESC, id DESC LIMIT 1");
                $merchantStmt->execute([$link['user_id'], $requested_upi]);
                $selected_merchant = $merchantStmt->fetch() ?: null;
            } else {
                $merchantStmt = $db->prepare("SELECT upi_id, provider FROM merchant_connections WHERE user_id = ? AND status = 'active' ORDER BY is_primary DESC, id DESC LIMIT 1");
                $merchantStmt->execute([$link['user_id']]);
                $selected_merchant = $merchantStmt->fetch() ?: null;
            }

            $legacy_upi = strtolower(trim((string)($api_user['fampay_upi'] ?? '')));
            if ($requested_upi !== '' && !$selected_merchant && $legacy_upi !== $requested_upi) $legacy_upi = '';
            $upi_id = $selected_merchant ? strtolower(trim($selected_merchant['upi_id'])) : $legacy_upi;
            $provider = strtolower(trim((string)($selected_merchant['provider'] ?? 'upi')));
            if (!$upi_id || !preg_match('/^[^\\s@]+@[^\\s@]+$/', $upi_id)) {
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "No active receiving UPI is connected. Add or activate the merchant profile, then create the link again."]);
                exit;
            }
            
            if ($existing_order) {
                $order_id = $existing_order['order_id'];
                $created_dt = strtotime($existing_order['created_at']);
                $expires_dt = strtotime($existing_order['expires_at']);
                $upi_id = $existing_order['upi_id'];
            } else {
                $quotaState = get_user_quota_state($db, $link['user_id']);
                if (!$quotaState['can_create']) {
                    http_response_code(403);
                    echo json_encode(["status" => "error", "message" => "Monthly successful-transaction quota is exhausted or expired. Choose a plan to continue."]);
                    exit;
                }
                $order_id = "ZENTRO" . date("YmdHis") . strtoupper(bin2hex(random_bytes(2)));
                $created_dt = time();
                $expires_dt = $created_dt + (10 * 60);
                
                $redirect_url_input = $input['redirect_url'] ?? ($_POST['redirect_url'] ?? ($_GET['redirect_url'] ?? ''));
                $final_redirect = $redirect_url_input ?: $link['redirect_url'];
                
                $originalAmount = (float)$link['amount'];
                $amt = zentro_unique_payment_amount($db, $link['user_id'], $upi_id, $originalAmount);

                try {
                    $stmt = $db->prepare("INSERT INTO orders (order_id, user_id, upi_id, amount, created_at, expires_at, slug, redirect_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $order_id, $link['user_id'], $upi_id, $amt, 
                        date("Y-m-d H:i:s", $created_dt), date("Y-m-d H:i:s", $expires_dt), $slug, $final_redirect
                    ]);
                } catch (Exception $e) {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
                    exit;
                }
            }
            
            $providerNames = ['phonepe' => 'PhonePe', 'gpay' => 'GPay', 'googlepay' => 'GPay', 'paytm' => 'Paytm', 'bank' => 'UPI Bank', 'upi' => 'UPI'];
            $phonepeQrIcon = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRe0N6bjzJ89P1KNnl9g-kueY850sUinE6Hj4HQkpCGqQ8OlY1BzUoFdXk&s=10';
            $payee = rawurlencode($providerNames[$provider] ?? 'UPI');
            $upi_url = "upi://pay?pa=" . rawurlencode($upi_id) . "&pn={$payee}&tr={$order_id}&am={$amt}";
            $encoded_upi_url = urlencode($upi_url);
            $qr_url = "https://quickchart.io/qr?text={$encoded_upi_url}&size=300&ecLevel=H&dark=1a2b4c";
            if ($provider === 'phonepe') $qr_url .= '&centerImageUrl=' . urlencode($phonepeQrIcon);
            
            echo json_encode([
                "status" => "success",
                "data" => [
                    "order_id" => $order_id,
                    "qr_url" => $qr_url,
                    "upi_id" => $upi_id,
                    "amount" => (string)$amt,
                    "created_at_ist" => date("d-m-Y H:i:s", $created_dt),
                    "expires_at_ist" => date("d-m-Y H:i:s", $expires_dt)
                ]
            ]);
            exit;
            
        // --- WALLET RECHARGE ROUTES ---
        // --- PLANS ROUTES ---
        case 'plans':
            if ($method === 'GET') {
                $stmt = $db->query("SELECT id, name, price, quota, plan_code, monthly_subscription FROM plans WHERE monthly_subscription = 1 AND is_active = 1 AND quota >= 100 ORDER BY price ASC");
                echo json_encode(['success' => true, 'plans' => $stmt->fetchAll()]);
            }
            exit;
            
        case 'plans/topups':
            if ($method === 'GET') {
                $stmt = $db->query("SELECT id, name, price, quota, plan_code FROM plans WHERE monthly_subscription = 0 AND is_active = 1 AND plan_code IN ('topup_25','topup_80') ORDER BY price ASC");
                echo json_encode(['success' => true, 'topups' => $stmt->fetchAll()]);
            }
            exit;

        case 'plans/purchase':
            if ($method !== 'POST') break;
            $user = require_auth();
            $plan_id = (int)($input['plan_id'] ?? 0);
            
            $is_topup = !empty($input['topup']);
            if ($is_topup) {
                $stmt = $db->prepare("SELECT * FROM plans WHERE id = ? AND monthly_subscription = 0 AND is_active = 1 AND plan_code IN ('topup_25','topup_80')");
            } else {
                $stmt = $db->prepare("SELECT * FROM plans WHERE id = ? AND monthly_subscription = 1 AND is_active = 1 AND quota >= 100");
            }
            $stmt->execute([$plan_id]);
            $plan = $stmt->fetch();
            if (!$plan) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Plan not found']);
                exit;
            }

            $quota_state = get_user_quota_state($db, $user['id']);
            if ($is_topup && $quota_state['status'] !== 'active') {
                http_response_code(403);
                echo json_encode(['success' => false, 'locked' => true, 'message' => 'Buy or renew a monthly plan first. Extra transactions can be added only to an active plan.']);
                exit;
            }
            if (!$is_topup && $quota_state['status'] === 'active' && (int)$quota_state['quota_remaining'] > 0) {
                http_response_code(409);
                echo json_encode(['success' => false, 'message' => 'Your monthly plan still has ' . (int)$quota_state['quota_remaining'] . ' successful transactions and is active until ' . date('d M Y', strtotime($quota_state['expires_at'])) . '. You can renew after the quota is used or the plan expires.']);
                exit;
            }

            $pendingStmt = $db->prepare("SELECT pp.order_id, pp.plan_id, pp.amount FROM plan_purchases pp JOIN orders o ON o.order_id = pp.order_id WHERE pp.user_id = ? AND pp.status = 'pending' AND o.status = 'pending' AND o.expires_at > NOW() ORDER BY pp.id DESC LIMIT 1");
            $pendingStmt->execute([$user['id']]);
            $pendingPurchase = $pendingStmt->fetch();
            if ($pendingPurchase) {
                if ((int)$pendingPurchase['plan_id'] === $plan_id) {
                    // Re-use the open order ONLY if the plan price has not changed since it was
                    // created (amount = price + unique paise offset 0..99). If the owner edited the
                    // price, the old QR is stale: cancel it and fall through to create a fresh order.
                    $baseCents = (int)round((float)$plan['price'] * 100);
                    $pendingCents = (int)round((float)$pendingPurchase['amount'] * 100);
                    if ($pendingCents >= $baseCents && $pendingCents < $baseCents + 100) {
                        echo json_encode(['success' => true, 'payment_url' => '/pay.php?order_id=' . rawurlencode($pendingPurchase['order_id'])]);
                        exit;
                    }
                    $db->prepare("UPDATE orders SET status = 'failed' WHERE order_id = ? AND status = 'pending'")->execute([$pendingPurchase['order_id']]);
                    $db->prepare("UPDATE plan_purchases SET status = 'failed' WHERE order_id = ? AND status = 'pending'")->execute([$pendingPurchase['order_id']]);
                } else {
                    http_response_code(409);
                    echo json_encode(['success' => false, 'message' => 'You already have a pending plan payment. Finish it or let it expire before choosing another plan.']);
                    exit;
                }
            }
            
            // Subscription payments are owner revenue: never use a customer's
            // connected merchant UPI or a user-editable UPI for this order.
            $subscription_upi = ZENTRO_SUBSCRIPTION_UPI_ID;
            // Bind plan orders only to an active merchant connection owned by an
            // admin account. Customer merchant connections must never receive or
            // verify subscription payments.
            $ownerMerchant = $db->prepare("SELECT mc.user_id FROM merchant_connections mc JOIN users owner ON owner.id = mc.user_id WHERE owner.role = 'admin' AND mc.status = 'active' AND LOWER(mc.upi_id) = LOWER(?) ORDER BY mc.is_primary DESC, mc.id DESC LIMIT 1");
            $ownerMerchant->execute([$subscription_upi]);
            $ownerMerchantUserId = (int)($ownerMerchant->fetchColumn() ?: 0);
            if (!$ownerMerchantUserId) {
                http_response_code(503);
                echo json_encode(['success' => false, 'message' => 'Owner subscription receiver is not configured. Admin ko apne account ke Connect Merchant mein 8369571010@axl add karke SMS receiver pair karna hoga.']);
                exit;
            }
            $admin_user_id = $ownerMerchantUserId;

            // Multiple different users may buy the same plan concurrently. Give
            // each pending owner-UPI order a unique paise amount so SMS matching
            // remains deterministic (e.g. 499.00, 499.01, 499.02).
            $payment_amount = zentro_unique_payment_amount($db, $admin_user_id, $subscription_upi, $plan['price']);

            $order_id = "PLAN" . date("YmdHis") . strtoupper(bin2hex(random_bytes(2)));
            $created_dt = time();
            $expires_dt = $created_dt + (10 * 60);

            try {
                $db->beginTransaction();
                $stmt = $db->prepare("INSERT INTO orders (order_id, user_id, upi_id, amount, created_at, expires_at, redirect_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $admin_user_id, $subscription_upi, $payment_amount, date("Y-m-d H:i:s", $created_dt), date("Y-m-d H:i:s", $expires_dt), '/dashboard.php?subscription_return=1']);
                
                $db->prepare("INSERT INTO plan_purchases (user_id, plan_id, amount, order_id) VALUES (?, ?, ?, ?)")
                   ->execute([$user['id'], $plan_id, $payment_amount, $order_id]);
                $db->commit();
                
                echo json_encode(['success' => true, 'payment_url' => "/pay.php?order_id=" . rawurlencode($order_id), 'amount' => (string)$payment_amount]);
            } catch (Exception $e) {
                $db->rollBack();
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to create order']);
            }
            exit;

        case 'plans/verify_purchase':
            if ($method !== 'POST') break;
            $user = require_auth();
            $stmt = $db->prepare("
                SELECT p.id, p.plan_id, pl.quota, pl.monthly_subscription, o.status
                FROM plan_purchases p
                JOIN orders o ON p.order_id = o.order_id
                JOIN plans pl ON p.plan_id = pl.id
                WHERE p.user_id = ? AND p.status = 'pending'
            ");
            $stmt->execute([$user['id']]);
            $purchases = $stmt->fetchAll();
            $updated = 0; $lastKind = 'plan'; $lastAdded = 0;
            
            foreach ($purchases as $p) {
                if ($p['status'] === 'success') {
                    $db->beginTransaction();
                    $claim = $db->prepare("UPDATE plan_purchases SET status = 'success' WHERE id = ? AND status = 'pending'");
                    $claim->execute([$p['id']]);
                    if ($claim->rowCount() === 1) {
                        if ((int)$p['monthly_subscription'] === 1) {
                            $userQuota = $db->prepare("SELECT COALESCE(transactions_quota, 0) AS remaining, current_plan_id FROM users WHERE id = ? FOR UPDATE");
                            $userQuota->execute([$user['id']]);
                            $previous = $userQuota->fetch() ?: ['remaining' => 0, 'current_plan_id' => null];
                            if (!empty($previous['current_plan_id'])) {
                                // Renewal: keep any unused top-up transactions, never the old monthly allowance.
                                $prevState = get_user_quota_state($db, $user['id']);
                                $leftRaw = max(0, (int)($prevState['quota_total'] ?? 0) - (int)($prevState['quota_used'] ?? 0));
                                $bonus = min(max(0, (int)($prevState['quota_bonus'] ?? 0)), $leftRaw);
                            } else {
                                $bonus = max(0, (int)$previous['remaining']);
                            }
                            $periodStart = new DateTimeImmutable('now');
                            $periodEnd = $periodStart->modify('+1 month');
                            $startText = $periodStart->format('Y-m-d H:i:s');
                            $endText = $periodEnd->format('Y-m-d H:i:s');
                            $db->prepare("UPDATE users SET transactions_quota = ?, current_plan_id = ?, quota_period_started_at = ?, quota_expires_at = ?, quota_bonus = ? WHERE id = ?")
                               ->execute([(int)$p['quota'] + $bonus, $p['plan_id'], $startText, $endText, $bonus, $user['id']]);
                            $db->prepare("UPDATE plan_purchases SET period_start = ?, period_end = ? WHERE id = ?")
                               ->execute([$startText, $endText, $p['id']]);
                        } else {
                            // Top-up pack: add exactly the purchased transactions on top of the active plan.
                            $db->prepare("UPDATE users SET transactions_quota = COALESCE(transactions_quota,0) + ?, quota_bonus = COALESCE(quota_bonus,0) + ? WHERE id = ?")
                               ->execute([(int)$p['quota'], (int)$p['quota'], $user['id']]);
                            $lastKind = 'topup';
                            $lastAdded = (int)$p['quota'];
                        }
                        $db->commit();
                        $updated++;
                    } else {
                        $db->commit();
                    }
                } else if ($p['status'] === 'failed' || $p['status'] === 'expired') {
                    $db->prepare("UPDATE plan_purchases SET status = 'failed' WHERE id = ?")->execute([$p['id']]);
                }
            }
            echo json_encode(['success' => true, 'purchases_processed' => $updated, 'kind' => $lastKind, 'added' => $lastAdded, 'subscription' => get_user_quota_state($db, $user['id'])]);
            exit;

        // --- ADMIN ROUTES ---
        case 'admin/settings':
            $user = require_admin();
            if ($method === 'GET') {
                $stmt = $db->query("SELECT * FROM admin_settings WHERE id = 1");
                $settings = $stmt->fetch();
                $settings = $settings ?: ['master_api_key' => ''];
                // This field is display-only for plan payments; keep it owner-locked.
                $settings['master_upi_id'] = ZENTRO_SUBSCRIPTION_UPI_ID;
                echo json_encode(['success' => true, 'settings' => $settings]);
            } else if ($method === 'POST') {
                $api_key = trim($input['master_api_key'] ?? '');
                $upi_id = ZENTRO_SUBSCRIPTION_UPI_ID;
                $db->prepare("INSERT INTO admin_settings (id, master_api_key, master_upi_id) VALUES (1, ?, ?) ON DUPLICATE KEY UPDATE master_api_key=?, master_upi_id=?")
                   ->execute([$api_key, $upi_id, $api_key, $upi_id]);
                echo json_encode(['success' => true, 'message' => 'Settings updated']);
            }
            exit;

        case 'admin/owner-receiver':
            $admin = require_admin();
            ensure_sms_pairing_tables($db);
            if ($method === 'GET') {
                $stmt = $db->prepare("SELECT id, merchant_name, provider, upi_id, registered_mobile, sender_filter, webhook_url, status, is_primary, last_webhook_at, last_webhook_status, last_webhook_sender, last_webhook_preview FROM merchant_connections WHERE user_id = ? AND LOWER(upi_id) = LOWER(?) ORDER BY id DESC LIMIT 1");
                $stmt->execute([(int)$admin['id'], ZENTRO_SUBSCRIPTION_UPI_ID]);
                $receiver = $stmt->fetch() ?: null;
                if ($receiver) {
                    $devices = $db->prepare("SELECT id, device_name, created_at, last_seen_at, revoked_at FROM sms_devices WHERE user_id = ? AND connection_id = ? ORDER BY created_at DESC");
                    $devices->execute([(int)$admin['id'], (int)$receiver['id']]);
                    $receiver['devices'] = $devices->fetchAll();
                }
                echo json_encode(['success' => true, 'owner_upi' => ZENTRO_SUBSCRIPTION_UPI_ID, 'receiver' => $receiver]);
            } else if ($method === 'POST') {
                $provider = strtolower(trim((string)($input['provider'] ?? '')));
                $mobile = preg_replace('/\D+/', '', (string)($input['registered_mobile'] ?? ''));
                $sender = trim((string)($input['sender_filter'] ?? ''));
                $name = trim((string)($input['merchant_name'] ?? 'Owner Subscription Receiver'));
                if (!in_array($provider, ['phonepe','gpay','paytm','bank'], true) || strlen($mobile) < 10 || $sender === '') { http_response_code(400); echo json_encode(['success' => false, 'message' => 'Provider, registered mobile, and SMS sender filter are required.']); exit; }
                $hash = hash('sha256', bin2hex(random_bytes(24)));
                $stmt = $db->prepare("INSERT INTO merchant_connections (user_id, merchant_name, provider, upi_id, registered_mobile, sender_filter, webhook_url, webhook_secret_hash, status, is_primary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', 1) ON DUPLICATE KEY UPDATE merchant_name=VALUES(merchant_name), provider=VALUES(provider), registered_mobile=VALUES(registered_mobile), sender_filter=VALUES(sender_filter), webhook_url=VALUES(webhook_url), webhook_secret_hash=VALUES(webhook_secret_hash), status='active', is_primary=1");
                $stmt->execute([(int)$admin['id'], $name, $provider, ZENTRO_SUBSCRIPTION_UPI_ID, $mobile, $sender, '/receiver/webhook', $hash]);
                $find = $db->prepare("SELECT id FROM merchant_connections WHERE user_id = ? AND LOWER(upi_id) = LOWER(?) LIMIT 1");
                $find->execute([(int)$admin['id'], ZENTRO_SUBSCRIPTION_UPI_ID]);
                echo json_encode(['success' => true, 'connection_id' => (int)$find->fetchColumn(), 'owner_upi' => ZENTRO_SUBSCRIPTION_UPI_ID, 'webhook_url' => 'https://zentrogateway.onrender.com/receiver/webhook']);
            }
            exit;

        case 'admin/owner-receiver/device':
            if ($method !== 'POST') break;
            $admin = require_admin();
            ensure_sms_pairing_tables($db);
            $stmt = $db->prepare("SELECT id, merchant_name, sender_filter, webhook_url FROM merchant_connections WHERE id = ? AND user_id = ? AND LOWER(upi_id) = LOWER(?) AND status = 'active' LIMIT 1");
            $stmt->execute([(int)($input['connection_id'] ?? 0), (int)$admin['id'], ZENTRO_SUBSCRIPTION_UPI_ID]);
            $receiver = $stmt->fetch();
            if (!$receiver) { http_response_code(404); echo json_encode(['success' => false, 'message' => 'Save the owner receiver first.']); exit; }
            $deviceToken = bin2hex(random_bytes(32));
            $deviceName = trim((string)($input['device_name'] ?? 'Owner subscription phone'));
            $deviceName = substr(preg_replace('/[[:cntrl:]]/', ' ', $deviceName) ?: 'Owner subscription phone', 0, 120);
            $stmt = $db->prepare("INSERT INTO sms_devices (user_id, connection_id, device_name, token_hash) VALUES (?, ?, ?, ?)");
            $stmt->execute([(int)$admin['id'], (int)$receiver['id'], $deviceName, hash('sha256', $deviceToken)]);
            echo json_encode(['success' => true, 'device_token' => $deviceToken, 'sender_filter' => $receiver['sender_filter'], 'webhook_url' => 'https://zentrogateway.onrender.com' . $receiver['webhook_url'], 'message' => 'Copy this private key now. It will not be shown again.']);
            exit;

        case 'admin/plan-purchases/update':
            if ($method !== 'POST') break;
            $admin = require_admin();
            $purchaseId = (int)($input['purchase_id'] ?? 0);
            $newStatus = (string)($input['status'] ?? '');
            if ($purchaseId <= 0 || !in_array($newStatus, ['success', 'failed'], true)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid purchase or status.']);
                exit;
            }
            try {
                $db->beginTransaction();
                $q = $db->prepare("SELECT pp.id, pp.user_id, pp.plan_id, pp.status, pp.order_id, pl.quota, pl.monthly_subscription FROM plan_purchases pp JOIN plans pl ON pl.id = pp.plan_id WHERE pp.id = ? FOR UPDATE");
                $q->execute([$purchaseId]);
                $pp = $q->fetch();
                if (!$pp) {
                    $db->rollBack();
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Purchase not found.']);
                    exit;
                }
                if ($newStatus === 'failed') {
                    if ($pp['status'] !== 'pending') {
                        $db->rollBack();
                        http_response_code(409);
                        echo json_encode(['success' => false, 'message' => 'Only pending payments can be marked failed (current: ' . $pp['status'] . ').']);
                        exit;
                    }
                    $db->prepare("UPDATE plan_purchases SET status = 'failed' WHERE id = ? AND status = 'pending'")->execute([$pp['id']]);
                    $db->prepare("UPDATE orders SET status = 'failed' WHERE order_id = ? AND status = 'pending'")->execute([$pp['order_id']]);
                    $db->commit();
                    echo json_encode(['success' => true, 'message' => 'Payment marked as failed.']);
                    exit;
                }
                // success: allowed from pending, or from failed/expired (owner saw the money arrive late)
                if (!in_array($pp['status'], ['pending', 'failed', 'expired'], true)) {
                    $db->rollBack();
                    http_response_code(409);
                    echo json_encode(['success' => false, 'message' => 'This payment is already ' . $pp['status'] . '.']);
                    exit;
                }
                $claim = $db->prepare("UPDATE plan_purchases SET status = 'success' WHERE id = ? AND status IN ('pending','failed','expired')");
                $claim->execute([$pp['id']]);
                if ($claim->rowCount() !== 1) {
                    $db->rollBack();
                    http_response_code(409);
                    echo json_encode(['success' => false, 'message' => 'Payment was already processed.']);
                    exit;
                }
                $db->prepare("UPDATE orders SET status = 'success', transaction_id = 'ADMIN-MANUAL', sender_name = 'Owner manual approval', payment_time = ?, verification_source = 'admin_manual', verification_at = NOW() WHERE order_id = ? AND status IN ('pending','failed','expired')")
                   ->execute([date('d-m-Y H:i:s'), $pp['order_id']]);
                $applied = zentro_activate_plan_purchase($db, (int)$pp['user_id'], (int)$pp['plan_id'], (int)$pp['quota'], (int)$pp['monthly_subscription']);
                if ($applied['period_start']) {
                    $db->prepare("UPDATE plan_purchases SET period_start = ?, period_end = ? WHERE id = ?")->execute([$applied['period_start'], $applied['period_end'], $pp['id']]);
                }
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Payment marked as success and the plan was activated for the user.']);
            } catch (Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Could not update this payment.']);
            }
            exit;

        case 'admin/plan-purchases':
            if ($method !== 'GET') break;
            require_admin();
            $stmt = $db->query("SELECT pp.id, pp.order_id, pp.amount, pp.status, pp.created_at, pp.period_start, pp.period_end, u.username, u.email, pl.name AS plan_name, pl.quota, o.status AS order_status, o.utr, o.verification_source, o.payment_time FROM plan_purchases pp JOIN users u ON u.id = pp.user_id JOIN plans pl ON pl.id = pp.plan_id LEFT JOIN orders o ON o.order_id = pp.order_id ORDER BY pp.created_at DESC, pp.id DESC LIMIT 200");
            echo json_encode(['success' => true, 'purchases' => $stmt->fetchAll()]);
            exit;

        case 'admin/stats':
            $user = require_admin();
            
            // Total users
            $stmt = $db->query("SELECT COUNT(*) as c FROM users WHERE role = 'user'");
            $total_users = $stmt->fetch()['c'] ?? 0;
            
            // Active users (with api key and status = active)
            $stmt = $db->query("SELECT COUNT(*) as c FROM api_users WHERE status = 'active'");
            $active_users = $stmt->fetch()['c'] ?? 0;
            
            // Total plan revenue
            $stmt = $db->query("SELECT SUM(amount) as r FROM plan_purchases WHERE status = 'success'");
            $total_revenue = $stmt->fetch()['r'] ?? 0.00;
            
            // Recent purchases
            $stmt = $db->query("
                SELECT pp.*, u.username, u.email 
                FROM plan_purchases pp 
                JOIN users u ON pp.user_id = u.id 
                ORDER BY pp.created_at DESC LIMIT 5
            ");
            $recent_purchases = $stmt->fetchAll();

            echo json_encode([
                'success' => true,
                'stats' => [
                    'total_users' => $total_users,
                    'active_users' => $active_users,
                    'total_revenue' => (float)$total_revenue,
                    'recent_purchases' => $recent_purchases
                ]
            ]);
            exit;

        case 'admin/users':
            $user = require_admin();
            $stmt = $db->query("
                SELECT u.id, u.username, u.email, u.role, u.created_at, COALESCE(u.is_banned, 0) AS is_banned,
                       COALESCE(u.transactions_quota, 0) as transactions_quota,
                       a.api_key, a.status, a.expires_at 
                FROM users u 
                LEFT JOIN api_users a ON u.id = a.user_id
            ");
            echo json_encode(['success' => true, 'users' => $stmt->fetchAll()]);
            exit;

        case 'admin/user/account-action':
            if ($method !== 'POST') break;
            $admin = require_admin();
            $userId = (int)($input['user_id'] ?? 0);
            $action = (string)($input['action'] ?? '');
            if ($userId <= 0 || !in_array($action, ['ban', 'unban', 'delete'], true)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid user action.']);
                exit;
            }
            $targetQuery = $db->prepare("SELECT id, role FROM users WHERE id = ? LIMIT 1");
            $targetQuery->execute([$userId]);
            $target = $targetQuery->fetch();
            if (!$target || ($target['role'] ?? '') === 'admin') {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'User not found or protected.']);
                exit;
            }
            try {
                if ($action === 'delete') {
                    $delete = $db->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
                    $delete->execute([$userId]);
                    echo json_encode(['success' => true, 'message' => 'User deleted.']);
                } else {
                    $banValue = $action === 'ban' ? 1 : 0;
                    $update = $db->prepare("UPDATE users SET is_banned = ? WHERE id = ? AND role <> 'admin'");
                    $update->execute([$banValue, $userId]);
                    echo json_encode(['success' => true, 'message' => $banValue ? 'User banned.' : 'User unbanned.']);
                }
            } catch (PDOException $e) {
                http_response_code(409);
                echo json_encode(['success' => false, 'message' => $action === 'delete' ? 'Could not delete user because related records are still linked. Remove linked records first.' : 'Could not update this user.']);
            }
            exit;
            
        case 'admin/user/update':
            if ($method !== 'POST') break;
            $user = require_admin();
            $user_id = $input['user_id'] ?? 0;
            $status = $input['status'] ?? '';
            $add_days = (int)($input['add_days'] ?? 0);
            
            if ($status) {
                $stmt = $db->prepare("UPDATE api_users SET status = ? WHERE user_id = ?");
                $stmt->execute([$status, $user_id]);
            }
            if ($add_days) {
                $stmt = $db->prepare("UPDATE api_users SET expires_at = DATE_ADD(COALESCE(expires_at, NOW()), INTERVAL ? DAY) WHERE user_id = ?");
                $stmt->execute([$add_days, $user_id]);
            }
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
            exit;

        case 'admin/user/grant-plan':
            if ($method !== 'POST') break;
            $admin = require_admin();
            $userId = (int)($input['user_id'] ?? 0);
            $planId = (int)($input['plan_id'] ?? 0);
            $reason = trim((string)($input['reason'] ?? 'Complimentary plan grant'));
            if ($userId <= 0 || $planId <= 0 || $reason === '' || strlen($reason) > 255) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Choose a user and monthly plan, and enter a reason of up to 255 characters.']);
                exit;
            }

            try {
                $db->beginTransaction();
                $targetQuery = $db->prepare("SELECT id, username, role FROM users WHERE id = ? LIMIT 1 FOR UPDATE");
                $targetQuery->execute([$userId]);
                $target = $targetQuery->fetch();
                if (!$target || ($target['role'] ?? '') === 'admin') {
                    $db->rollBack();
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'User not found or cannot receive a complimentary plan.']);
                    exit;
                }

                $pendingPlan = $db->prepare("SELECT pp.id FROM plan_purchases pp JOIN orders o ON o.order_id = pp.order_id WHERE pp.user_id = ? AND pp.status = 'pending' AND o.status = 'pending' AND o.expires_at > NOW() LIMIT 1");
                $pendingPlan->execute([$userId]);
                if ($pendingPlan->fetchColumn()) {
                    $db->rollBack();
                    http_response_code(409);
                    echo json_encode(['success' => false, 'message' => 'This user already has a pending plan payment. Let it complete or expire before granting free access.']);
                    exit;
                }

                $planQuery = $db->prepare("SELECT id, name, quota FROM plans WHERE id = ? AND monthly_subscription = 1 AND is_active = 1 AND quota >= 100 LIMIT 1 FOR UPDATE");
                $planQuery->execute([$planId]);
                $plan = $planQuery->fetch();
                if (!$plan) {
                    $db->rollBack();
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Selected monthly plan is unavailable.']);
                    exit;
                }

                $current = get_user_quota_state($db, $userId);
                if (($current['status'] ?? '') === 'active' && (int)($current['quota_remaining'] ?? 0) > 0) {
                    $db->rollBack();
                    http_response_code(409);
                    echo json_encode(['success' => false, 'message' => 'This user still has an active plan with quota remaining. Wait until it expires or is exhausted so paid access is not overwritten.']);
                    exit;
                }

                $quotaBonus = ($current['status'] ?? '') === 'legacy' ? max(0, (int)($current['quota_remaining'] ?? 0)) : 0;
                $periodStart = date('Y-m-d H:i:s');
                $periodEnd = date('Y-m-d H:i:s', strtotime('+1 month', strtotime($periodStart)));
                $totalQuota = (int)$plan['quota'] + $quotaBonus;
                $db->prepare("UPDATE users SET transactions_quota = ?, current_plan_id = ?, quota_period_started_at = ?, quota_expires_at = ?, quota_bonus = ? WHERE id = ?")
                   ->execute([$totalQuota, (int)$plan['id'], $periodStart, $periodEnd, $quotaBonus, $userId]);
                $db->prepare("INSERT INTO subscription_grants (user_id, admin_id, plan_id, plan_name, quota, quota_bonus, reason, period_start, period_end) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$userId, (int)$admin['id'], (int)$plan['id'], (string)$plan['name'], (int)$plan['quota'], $quotaBonus, $reason, $periodStart, $periodEnd]);
                $db->commit();

                echo json_encode(['success' => true, 'message' => 'Complimentary monthly plan granted.', 'grant' => ['username' => $target['username'], 'plan_name' => $plan['name'], 'quota' => (int)$plan['quota'], 'quota_bonus' => $quotaBonus, 'quota_total' => $totalQuota, 'period_start' => $periodStart, 'period_end' => $periodEnd]]);
                exit;
            } catch (Throwable $e) {
                if ($db->inTransaction()) $db->rollBack();
                error_log('Complimentary plan grant failed: ' . $e->getMessage());
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Could not grant the plan. Check the server error log.']);
                exit;
            }

        case 'admin/subscription-grants':
            if ($method !== 'GET') break;
            require_admin();
            $stmt = $db->query("SELECT g.id, g.user_id, g.admin_id, g.plan_name, g.quota, g.quota_bonus, g.reason, g.period_start, g.period_end, g.created_at, target.username AS target_username, admin.username AS admin_username FROM subscription_grants g LEFT JOIN users target ON target.id = g.user_id LEFT JOIN users admin ON admin.id = g.admin_id ORDER BY g.created_at DESC, g.id DESC LIMIT 25");
            echo json_encode(['success' => true, 'grants' => $stmt->fetchAll()]);
            exit;

        case 'admin/user/quota':
            if ($method !== 'POST') break;
            $user = require_admin();
            $user_id = $input['user_id'] ?? 0;
            $add_quota = (int)($input['add_quota'] ?? 0);

            if (!$user_id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'user_id is required']);
                exit;
            }

            if ($add_quota != 0) {
                $stmt = $db->prepare("UPDATE users SET transactions_quota = GREATEST(0, transactions_quota + ?) WHERE id = ?");
                $stmt->execute([$add_quota, $user_id]);
            }
            echo json_encode(['success' => true, 'message' => 'Quota updated successfully']);
            exit;

        case 'admin/plans':
            $user = require_admin();
            if ($method === 'GET') {
                $stmt = $db->query("SELECT * FROM plans ORDER BY price ASC");
                echo json_encode(['success' => true, 'plans' => $stmt->fetchAll()]);
            } else if ($method === 'POST') {
                $action = $input['action'] ?? '';
                if ($action === 'create' || $action === 'update') {
                    $id = (int)($input['id'] ?? 0);
                    $name = trim($input['name'] ?? '');
                    $price = (float)($input['price'] ?? 0);
                    $quota = (int)($input['quota'] ?? 0);
                    $monthlySubscription = !empty($input['monthly_subscription']) ? 1 : 0;
                    $planCodeInput = trim((string)($input['plan_code'] ?? ''));
                    $planCode = $monthlySubscription && $planCodeInput !== '' ? strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $planCodeInput)) : null;
                    
                    if (!$name || $price < 0 || $quota <= 0 || ($monthlySubscription && ($quota < 100 || $price <= 0))) {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Monthly subscriptions require a positive price and at least 100 successful transactions.']);
                        exit;
                    }
                    if ($action === 'create') {
                        $db->prepare("INSERT INTO plans (name, price, quota, plan_code, monthly_subscription, is_active) VALUES (?, ?, ?, ?, ?, 1)")
                           ->execute([$name, $price, $quota, $planCode, $monthlySubscription]);
                    } else {
                        $db->prepare("UPDATE plans SET name=?, price=?, quota=?, plan_code=?, monthly_subscription=? WHERE id=?")
                           ->execute([$name, $price, $quota, $planCode, $monthlySubscription, $id]);
                    }
                    echo json_encode(['success' => true, 'message' => 'Plan saved']);
                } else if ($action === 'delete') {
                    $id = (int)($input['id'] ?? 0);
                    $refs = $db->prepare("SELECT (SELECT COUNT(*) FROM plan_purchases WHERE plan_id = ?) + (SELECT COUNT(*) FROM users WHERE current_plan_id = ?) AS refs");
                    $refs->execute([$id, $id]);
                    if ((int)$refs->fetchColumn() > 0) {
                        $db->prepare("UPDATE plans SET is_active = 0 WHERE id = ?")->execute([$id]);
                        echo json_encode(['success' => true, 'message' => 'Plan archived; purchase history and active subscribers were preserved.']);
                    } else {
                        $db->prepare("DELETE FROM plans WHERE id=?")->execute([$id]);
                        echo json_encode(['success' => true, 'message' => 'Plan deleted']);
                    }
                }
            }
            exit;
            
        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Endpoint not found']);
            exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
