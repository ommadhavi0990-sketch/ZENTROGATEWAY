<?php
// config.php
function load_env($path) {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Load .env
load_env(__DIR__ . '/.env');

// ---- ZENTRO QR CENTRE LOGO --------------------------------------------------
// Every QR the gateway generates (any merchant, any provider, any website that
// integrates ZENTRO Pay) carries the ZENTRO logo in the middle. The QR payload
// itself is never touched - only QuickChart's centerImageUrl is set.
// Public URL of the gateway: ZENTRO_APP_URL in .env if set, else the host the
// request came in on (Render gives https automatically).
function zentro_qr_logo_url() {
    $base = trim((string)(getenv('ZENTRO_APP_URL') ?: ''));
    if ($base === '') {
        $host = (string)($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? '');
        $host = trim(explode(',', $host)[0]);
        $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $host);
        if ($host === '') return '';
        $base = 'https://' . $host;
    }
    return rtrim($base, '/') . '/zentro-qr-logo.png?v=20261218';
}

// ---- ZENTRO TIMEZONE FIX ---------------------------------------------------
// Everything (PHP date(), MySQL NOW()/CURRENT_TIMESTAMP, SMS receipt time,
// order expiry) must use ONE clock: Indian Standard Time. Without this the
// hosting server's default zone (usually UTC) was used, so times showed
// 5h30m behind. Set APP_TIMEZONE in .env only if you need another zone.
$zentroTz = trim((string)(getenv('APP_TIMEZONE') ?: getenv('ZENTRO_TIMEZONE') ?: 'Asia/Kolkata'));
try { new DateTimeZone($zentroTz); } catch (Exception $e) { $zentroTz = 'Asia/Kolkata'; }
if (!defined('ZENTRO_TIMEZONE')) define('ZENTRO_TIMEZONE', $zentroTz);
date_default_timezone_set(ZENTRO_TIMEZONE);
// "+05:30" style offset for the MySQL session (shared hosts often lack tz tables)
if (!defined('ZENTRO_TZ_OFFSET')) define('ZENTRO_TZ_OFFSET', (new DateTime('now', new DateTimeZone(ZENTRO_TIMEZONE)))->format('P'));

// Require deployment-specific database credentials. JWT_SECRET is optional for
// backward compatibility with existing .env files; when absent, derive a stable
// signing key from the private DB password instead of using a public hard-coded key.
$requiredConfig = ['DB_NAME', 'DB_USER', 'DB_PASS'];
foreach ($requiredConfig as $requiredName) {
    $requiredValue = getenv($requiredName);
    if ($requiredValue === false || trim((string)$requiredValue) === '') {
        http_response_code(500);
        die('Server configuration missing required environment variable: ' . $requiredName);
    }
}
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASS', getenv('DB_PASS'));
// Subscription/plan payments always use the owner's receiving UPI.
// Customer merchant connections are used only for normal payment orders.
define('ZENTRO_SUBSCRIPTION_UPI_ID', '8369571010@axl');
$jwtSecret = getenv('JWT_SECRET');
if ($jwtSecret === false || trim((string)$jwtSecret) === '') {
    $jwtSecret = hash_hmac('sha256', 'zentro-jwt-signing-key-v1', DB_PASS);
}
define('JWT_SECRET', $jwtSecret);

function get_db() {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        // Keep MySQL NOW()/CURRENT_TIMESTAMP on the same clock as PHP (IST).
        // A fixed offset is used because shared hosts often lack tz tables.
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '" . ZENTRO_TZ_OFFSET . "'",
    ];
    // TiDB Cloud and other managed MySQL endpoints require TLS. Prefer an
    // explicitly supplied CA, otherwise use the image's system CA bundle;
    // never put certificates in the web root.
    $sslCa = trim((string)(getenv('DB_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt'));
    $sslVerify = filter_var(getenv('DB_SSL_VERIFY') ?: '1', FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if ($sslCa !== '' && is_readable($sslCa)) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = $sslVerify !== false;
    }
    try {
        $db = new PDO($dsn, DB_USER, DB_PASS, $options);
        ensure_schema_updates($db);
        return $db;
    } catch (\PDOException $e) {
        error_log('ZENTRO database connection failed: ' . $e->getMessage());
        http_response_code(503);
        die('Service temporarily unavailable. Please try again later.');
    }
}

/** Allocate a non-colliding paise value among a merchant's active orders. */
function zentro_unique_payment_amount($db, $userId, $upiId, $baseAmount) {
    $baseAmount = round((float)$baseAmount, 2);
    if ($baseAmount <= 0) return $baseAmount;

    $baseCents = (int)round($baseAmount * 100);
    $stmt = $db->prepare("SELECT amount FROM orders WHERE user_id <=> ? AND upi_id = ? AND status = 'pending' AND (expires_at IS NULL OR expires_at > NOW()) AND amount >= ? AND amount < ?");
    $stmt->execute([$userId, $upiId, $baseAmount, $baseAmount + 1]);
    $usedOffsets = [];
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $reservedAmount) {
        $offset = (int)round((float)$reservedAmount * 100) - $baseCents;
        if ($offset >= 0 && $offset < 100) $usedOffsets[$offset] = true;
    }

    for ($offset = 0; $offset < 100; $offset++) {
        if (!isset($usedOffsets[$offset])) return round(($baseCents + $offset) / 100, 2);
    }
    throw new RuntimeException('All unique payment amounts for this base amount are currently in use.');
}

function ensure_schema_updates($db) {
    static $done = false;
    if ($done) return;
    // Schema checks are slow (dozens of round trips + DDL): run once per
    // container / config version, not on every request.
    $marker = zentro_schema_marker('core');
    if (is_file($marker)) { $done = true; return; }
    try {
        $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'transactions_quota'");
        if (!$stmt->fetch()) {
            $db->exec("ALTER TABLE users ADD COLUMN transactions_quota INT DEFAULT 0");
        }
        $bannedColumn = $db->query("SHOW COLUMNS FROM users LIKE 'is_banned'");
        if (!$bannedColumn->fetch()) {
            $db->exec("ALTER TABLE users ADD COLUMN is_banned TINYINT(1) NOT NULL DEFAULT 0");
        }
        try {
            $col = $db->query("SHOW COLUMNS FROM payment_links LIKE 'merchant_upi'");
            if (!$col->fetch()) $db->exec("ALTER TABLE payment_links ADD COLUMN merchant_upi VARCHAR(160) NULL AFTER amount");
        } catch (Exception $e) {}
        foreach ([['verification_source', 'VARCHAR(64) NULL'], ['verification_at', 'DATETIME NULL']] as $column) {
            try { $col = $db->query("SHOW COLUMNS FROM orders LIKE '" . $column[0] . "'"); if (!$col->fetch()) $db->exec("ALTER TABLE orders ADD COLUMN `" . $column[0] . "` " . $column[1]); } catch (Exception $e) {}
        }
        // New ZENTRO keys can be SMS-only; keep legacy columns for old accounts but allow NULL.
        try { $db->exec("ALTER TABLE api_users MODIFY COLUMN gmail_user VARCHAR(255) NULL, MODIFY COLUMN gmail_pass VARCHAR(255) NULL"); } catch (Exception $e) {}
        try {
            $col = $db->query("SHOW COLUMNS FROM api_users LIKE 'fampay_upi'");
            if (!$col->fetch()) $db->exec("ALTER TABLE api_users ADD COLUMN fampay_upi VARCHAR(255) NULL");
            else $db->exec("ALTER TABLE api_users MODIFY COLUMN fampay_upi VARCHAR(255) NULL");
        } catch (Exception $e) {}
        $db->exec("CREATE TABLE IF NOT EXISTS merchant_connections (id BIGINT AUTO_INCREMENT PRIMARY KEY, user_id BIGINT NOT NULL, merchant_name VARCHAR(160) NOT NULL, provider VARCHAR(32) NOT NULL, upi_id VARCHAR(160) NOT NULL, registered_mobile VARCHAR(32) NOT NULL, sender_filter VARCHAR(255) NOT NULL, webhook_url VARCHAR(255) NOT NULL, webhook_secret_hash VARCHAR(128) NOT NULL, status VARCHAR(24) NOT NULL DEFAULT 'active', is_primary TINYINT(1) NOT NULL DEFAULT 0, last_webhook_at DATETIME NULL, last_webhook_status VARCHAR(32) NULL, last_webhook_sender VARCHAR(255) NULL, last_webhook_preview TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, UNIQUE KEY user_provider_upi (user_id, provider, upi_id), FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        foreach ([['is_primary', 'TINYINT(1) NOT NULL DEFAULT 0'], ['last_webhook_at', 'DATETIME NULL'], ['last_webhook_status', 'VARCHAR(32) NULL'], ['last_webhook_sender', 'VARCHAR(255) NULL'], ['last_webhook_preview', 'TEXT NULL']] as $column) {
            try { $col = $db->query("SHOW COLUMNS FROM merchant_connections LIKE '" . $column[0] . "'"); if (!$col->fetch()) $db->exec("ALTER TABLE merchant_connections ADD COLUMN `" . $column[0] . "` " . $column[1]); } catch (Exception $e) {}
        }
        try {
            $indexes = $db->query("SHOW INDEX FROM merchant_connections")->fetchAll();
            $hasComposite = false; $legacyUserOnly = [];
            foreach ($indexes as $idx) {
                if ((int)$idx['Non_unique'] === 0 && $idx['Key_name'] !== 'PRIMARY') {
                    if ($idx['Key_name'] === 'user_provider_upi') $hasComposite = true;
                    if ($idx['Column_name'] === 'user_id' && strpos((string)$idx['Key_name'], 'user_provider') === false) $legacyUserOnly[$idx['Key_name']] = true;
                }
            }
            foreach (array_keys($legacyUserOnly) as $keyName) $db->exec('ALTER TABLE merchant_connections DROP INDEX `' . str_replace('`', '``', $keyName) . '`');
            if (!$hasComposite) $db->exec("ALTER TABLE merchant_connections ADD UNIQUE KEY user_provider_upi (user_id, provider, upi_id)");
        } catch (Exception $e) {}
        $db->exec("
            CREATE TABLE IF NOT EXISTS admin_settings (
                id INT PRIMARY KEY DEFAULT 1,
                master_api_key VARCHAR(255),
                master_upi_id VARCHAR(255)
            )
        ");
        // Apply the owner-confirmed PhonePe VPA repair once. The previous release
        // only seeded blank settings, which could leave an old recipient in place.
        $defaultMasterUpiId = '8369571010@axl';
        $db->prepare("INSERT IGNORE INTO admin_settings (id, master_api_key, master_upi_id) VALUES (1, NULL, ?)")->execute([$defaultMasterUpiId]);
        $db->exec("CREATE TABLE IF NOT EXISTS zentro_config_migrations (migration_key VARCHAR(100) PRIMARY KEY, applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $upiMigrationKey = 'owner_master_upi_repair_20261013';
        $upiMigration = $db->prepare("SELECT migration_key FROM zentro_config_migrations WHERE migration_key = ? LIMIT 1");
        $upiMigration->execute([$upiMigrationKey]);
        if (!$upiMigration->fetchColumn()) {
            $db->prepare("UPDATE admin_settings SET master_upi_id = ? WHERE id = 1")->execute([$defaultMasterUpiId]);
            $db->prepare("INSERT IGNORE INTO zentro_config_migrations (migration_key) VALUES (?)")->execute([$upiMigrationKey]);
        }
        $db->exec("
            CREATE TABLE IF NOT EXISTS plans (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                quota INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        foreach ([['plan_code', 'VARCHAR(48) NULL'], ['monthly_subscription', 'TINYINT(1) NOT NULL DEFAULT 0'], ['is_active', 'TINYINT(1) NOT NULL DEFAULT 1']] as $column) {
            try { $col = $db->query("SHOW COLUMNS FROM plans LIKE '" . $column[0] . "'"); if (!$col->fetch()) $db->exec("ALTER TABLE plans ADD COLUMN `" . $column[0] . "` " . $column[1]); } catch (Exception $e) {}
        }
        try { $db->exec("ALTER TABLE plans ADD UNIQUE KEY uq_plans_plan_code (plan_code)"); } catch (Exception $e) {}
        $monthlyDefaults = [
            ['starter_monthly', 'Starter', 499, 250, 100],
            ['growth_monthly', 'Growth', 999, 750, 500],
            ['business_monthly', 'Business', 1499, 1750, 1500],
        ];
        foreach ($monthlyDefaults as $defaultPlan) {
            $check = $db->prepare("SELECT id FROM plans WHERE plan_code = ? LIMIT 1");
            $check->execute([$defaultPlan[0]]);
            $existingPlan = $check->fetch();
            if ($existingPlan) {
                // Restore the original Starter ₹499 price once, while
                // retaining any custom admin-edited quota.
                $db->prepare("UPDATE plans SET price = ? WHERE id = ? AND monthly_subscription = 1 AND price = 10")
                   ->execute([$defaultPlan[2], $existingPlan['id']]);
                // Migrate only the previously shipped default quota.
                $db->prepare("UPDATE plans SET quota = ? WHERE id = ? AND monthly_subscription = 1 AND quota = ?")
                   ->execute([$defaultPlan[3], $existingPlan['id'], $defaultPlan[4]]);
            } else {
                $db->prepare("INSERT INTO plans (name, price, quota, plan_code, monthly_subscription, is_active) VALUES (?, ?, ?, ?, 1, 1)")
                   ->execute([$defaultPlan[1], $defaultPlan[2], $defaultPlan[3], $defaultPlan[0]]);
            }
        }
        // ---- Top-up transaction packs (extra successful transactions on an ACTIVE plan) ----
        foreach ([['topup_25', '25 Transactions', 10, 25], ['topup_80', '80 Transactions', 50, 80]] as $topup) {
            try {
                $chk = $db->prepare("SELECT id FROM plans WHERE plan_code = ? LIMIT 1");
                $chk->execute([$topup[0]]);
                if (!$chk->fetchColumn()) {
                    $db->prepare("INSERT INTO plans (name, price, quota, plan_code, monthly_subscription, is_active) VALUES (?, ?, ?, ?, 0, 1)")
                       ->execute([$topup[1], $topup[2], $topup[3], $topup[0]]);
                }
            } catch (Exception $e) {}
        }
        $db->exec("
            CREATE TABLE IF NOT EXISTS plan_purchases (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT NOT NULL,
                plan_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                order_id VARCHAR(255) NOT NULL,
                status VARCHAR(50) DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE CASCADE
            )
        ");
        $db->exec("
            CREATE TABLE IF NOT EXISTS subscription_grants (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT NOT NULL,
                admin_id BIGINT NOT NULL,
                plan_id INT NOT NULL,
                plan_name VARCHAR(255) NOT NULL,
                quota INT NOT NULL,
                quota_bonus INT NOT NULL DEFAULT 0,
                reason VARCHAR(255) NOT NULL,
                period_start DATETIME NOT NULL,
                period_end DATETIME NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                KEY idx_subscription_grants_user (user_id, created_at),
                KEY idx_subscription_grants_admin (admin_id, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        try { $col = $db->query("SHOW COLUMNS FROM subscription_grants LIKE 'quota_bonus'"); if (!$col->fetch()) $db->exec("ALTER TABLE subscription_grants ADD COLUMN quota_bonus INT NOT NULL DEFAULT 0"); } catch (Exception $e) {}
        foreach ([['period_start', 'DATETIME NULL'], ['period_end', 'DATETIME NULL']] as $column) {
            try { $col = $db->query("SHOW COLUMNS FROM plan_purchases LIKE '" . $column[0] . "'"); if (!$col->fetch()) $db->exec("ALTER TABLE plan_purchases ADD COLUMN `" . $column[0] . "` " . $column[1]); } catch (Exception $e) {}
        }
        foreach ([['current_plan_id', 'INT NULL'], ['quota_period_started_at', 'DATETIME NULL'], ['quota_expires_at', 'DATETIME NULL'], ['quota_bonus', 'INT NOT NULL DEFAULT 0']] as $column) {
            try { $col = $db->query("SHOW COLUMNS FROM users LIKE '" . $column[0] . "'"); if (!$col->fetch()) $db->exec("ALTER TABLE users ADD COLUMN `" . $column[0] . "` " . $column[1]); } catch (Exception $e) {}
        }
        @touch($marker);
    } catch (Exception $e) {}
    $done = true;
}

function zentro_schema_marker($name) {
    $key = md5(DB_HOST . '|' . DB_NAME . '|' . filemtime(__FILE__));
    return sys_get_temp_dir() . '/zentro-schema-' . $name . '-' . $key;
}

function get_user_quota_state($db, $userId) {
    $stmt = $db->prepare("SELECT u.id, u.role, COALESCE(u.transactions_quota, 0) AS stored_quota, COALESCE(u.quota_bonus, 0) AS quota_bonus, u.current_plan_id, u.quota_period_started_at, u.quota_expires_at, p.name AS plan_name, p.quota AS plan_quota, p.monthly_subscription FROM users u LEFT JOIN plans p ON p.id = u.current_plan_id WHERE u.id = ? LIMIT 1");
    $stmt->execute([(int)$userId]);
    $row = $stmt->fetch();
    if (!$row) return ['status' => 'none', 'can_create' => false, 'quota_total' => 0, 'quota_used' => 0, 'quota_remaining' => 0, 'plan_name' => null, 'current_plan_id' => null, 'expires_at' => null];
    if (($row['role'] ?? '') === 'admin') return ['status' => 'admin', 'can_create' => true, 'quota_total' => null, 'quota_used' => 0, 'quota_remaining' => null, 'plan_name' => 'Admin', 'current_plan_id' => null, 'expires_at' => null];

    $planId = (int)($row['current_plan_id'] ?? 0);
    if ($planId > 0 && (int)($row['monthly_subscription'] ?? 0) === 1) {
        $expiresAt = $row['quota_expires_at'] ?? null;
        $periodStart = $row['quota_period_started_at'] ?? null;
        $monthlyLimit = max(0, (int)($row['plan_quota'] ?? 0));
        $bonus = max(0, (int)($row['quota_bonus'] ?? 0));
        $total = $monthlyLimit + $bonus;
        $used = 0;
        if ($periodStart) {
            $count = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'success' AND verification_at >= ?");
            $count->execute([(int)$userId, $periodStart]);
            $used = (int)$count->fetchColumn();
        }
        $active = $expiresAt && strtotime($expiresAt) > time();
        $remaining = max(0, $total - $used);
        return [
            'status' => $active ? 'active' : 'expired',
            'can_create' => $active && $remaining > 0,
            'quota_total' => $total,
            'monthly_limit' => $monthlyLimit,
            'quota_bonus' => $bonus,
            'quota_used' => $used,
            'quota_remaining' => $active ? $remaining : 0,
            'plan_name' => $row['plan_name'] ?: 'Monthly plan',
            'current_plan_id' => $planId,
            'expires_at' => $expiresAt,
        ];
    }

    $legacyQuota = max(0, (int)$row['stored_quota']);
    return [
        'status' => $legacyQuota > 0 ? 'legacy' : 'none',
        'can_create' => false, // free/legacy quota no longer unlocks anything: a paid plan is required
        'quota_total' => $legacyQuota,
        'quota_used' => 0,
        'quota_remaining' => $legacyQuota,
        'plan_name' => $legacyQuota > 0 ? 'Legacy quota' : null,
        'current_plan_id' => null,
        'expires_at' => null,
    ];
}

/** A user is "unlocked" when they hold an active/admin/legacy quota. New users (status none) and expired plans stay locked. */
function zentro_is_unlocked($state) {
    return in_array($state['status'] ?? 'none', ['active', 'admin'], true);
}

/** Server-side feature lock: stops locked users from calling gateway features directly through the API. */
function zentro_require_subscription($db, $userId) {
    $state = get_user_quota_state($db, $userId);
    if (!zentro_is_unlocked($state)) {
        http_response_code(402);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'locked' => true, 'message' => 'Please buy a subscription plan first to unlock this feature.']);
        exit;
    }
    return $state;
}

function hash_password($password) {
    return hash('sha256', $password . "fampay_salt_xyz");
}

function check_password($password, $hashed) {
    return hash_password($password) === $hashed;
}
?>
