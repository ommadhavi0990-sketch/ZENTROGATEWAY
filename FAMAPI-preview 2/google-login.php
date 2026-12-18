<?php
// ---------------------------------------------------------------------------
// ZENTRO - Continue with Google
//
//   GET  /google-login?config=1  -> { success, client_id }  (public value)
//   POST /google-login           -> { id_token, nonce }
//                                   verifies the Google ID token, finds or
//                                   creates the user, returns the SAME token
//                                   shape as /api/auth/login.
//
// Needs ONE environment variable on Render:  GOOGLE_CLIENT_ID
// (no client secret needed).
//
// Safety rules:
//   * the token must be issued by Google, for OUR client id, not expired,
//     and the email must be verified by Google
//   * nonce must match the one the browser generated (replay protection)
//   * ADMIN accounts can never be opened with Google - admins use
//     username + password only
//   * banned users are blocked exactly like the normal login
// ---------------------------------------------------------------------------
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/jwt.php';

function zg_out($code, $data) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function zg_http_get($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        $body = curl_exec($ch);
        curl_close($ch);
        return is_string($body) ? $body : '';
    }
    $ctx = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
    $body = @file_get_contents($url, false, $ctx);
    return is_string($body) ? $body : '';
}

function zg_b64url_decode($s) {
    $s = strtr($s, '-_', '+/');
    $pad = strlen($s) % 4;
    if ($pad) { $s .= str_repeat('=', 4 - $pad); }
    return base64_decode($s, true);
}

$clientId = trim((string)(getenv('GOOGLE_CLIENT_ID') ?: ''));
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    zg_out(200, ['success' => true, 'client_id' => $clientId]);
}
if ($method !== 'POST') {
    zg_out(405, ['success' => false, 'message' => 'Method not allowed']);
}
if ($clientId === '') {
    zg_out(503, ['success' => false, 'message' => 'Google login is not set up yet. Please use username and password.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) { $input = []; }
$idToken = trim((string)($input['id_token'] ?? ''));
$nonce = trim((string)($input['nonce'] ?? ''));

if ($idToken === '' || $nonce === '' || strlen($idToken) > 4096 || !preg_match('/^[A-Za-z0-9._-]+$/', $idToken)) {
    zg_out(400, ['success' => false, 'message' => 'Invalid Google sign-in response. Please try again.']);
}

// 1) Let Google verify the signature + expiry of the token
$raw = zg_http_get('https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($idToken));
$info = json_decode($raw, true);
if (!is_array($info) || empty($info['email'])) {
    zg_out(401, ['success' => false, 'message' => 'Google could not verify this sign-in. Please try again.']);
}

// 2) Check the token is really for us
$iss = (string)($info['iss'] ?? '');
$aud = (string)($info['aud'] ?? '');
$exp = (int)($info['exp'] ?? 0);
$verified = in_array($info['email_verified'] ?? false, [true, 'true', 1, '1'], true);
$email = strtolower(trim((string)$info['email']));

if (!hash_equals($clientId, $aud)
    || !in_array($iss, ['accounts.google.com', 'https://accounts.google.com'], true)
    || $exp < time()
    || !$verified
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    zg_out(401, ['success' => false, 'message' => 'Google sign-in was rejected. Please try again.']);
}

// 3) Nonce must match the one this browser started the sign-in with
$parts = explode('.', $idToken);
$payloadJson = isset($parts[1]) ? zg_b64url_decode($parts[1]) : false;
$payload = $payloadJson ? json_decode($payloadJson, true) : null;
if (!is_array($payload) || !isset($payload['nonce']) || !hash_equals((string)$payload['nonce'], $nonce)) {
    zg_out(401, ['success' => false, 'message' => 'Google sign-in session expired. Please try again.']);
}

try {
    $db = get_db();

    $stmt = $db->prepare('SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    $isNew = false;

    if ($user) {
        if (($user['role'] ?? '') === 'admin') {
            zg_out(403, ['success' => false, 'message' => 'Admin accounts cannot use Google login. Please login with username and password.']);
        }
        if (!empty($user['is_banned'])) {
            zg_out(403, ['success' => false, 'banned' => true, 'message' => 'Your account was banned by the owner. For queries, contact @ONExZEROXX.']);
        }
    } else {
        // New customer: create the account the same way /api/auth/register does
        $base = strtolower(preg_replace('/[^a-z0-9_]/i', '', explode('@', $email)[0]));
        if (strlen($base) < 3) { $base = 'user' . $base; }
        $base = substr($base, 0, 20);

        $created = false;
        for ($i = 0; $i < 10 && !$created; $i++) {
            $username = $i === 0 ? $base : substr($base, 0, 16) . random_int(100, 9999);
            $chk = $db->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
            $chk->execute([$username]);
            if ($chk->fetch()) { continue; }
            try {
                // Random password: this account signs in with Google
                $hashed = hash_password(bin2hex(random_bytes(24)));
                $ins = $db->prepare('INSERT INTO users (username, email, password_hash, transactions_quota) VALUES (?, ?, ?, ?)');
                $ins->execute([$username, $email, $hashed, 0]);
                $created = true;
            } catch (Throwable $e) {
                // username/email race: try the next candidate
            }
        }
        if (!$created) {
            zg_out(500, ['success' => false, 'message' => 'Could not create your account. Please try again.']);
        }
        $stmt = $db->prepare('SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        $isNew = true;
        if (!$user) {
            zg_out(500, ['success' => false, 'message' => 'Could not create your account. Please try again.']);
        }
    }

    $token = generate_jwt([
        'user_id' => $user['id'],
        'role' => $user['role'],
        'username' => $user['username'],
        'email' => $user['email'],
        'exp' => time() + (7 * 24 * 60 * 60),
    ]);

    zg_out(200, [
        'success' => true,
        'token' => $token,
        'is_new' => $isNew,
        'user' => ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']],
    ]);
} catch (Throwable $e) {
    zg_out(500, ['success' => false, 'message' => 'Server error during Google sign-in. Please try again.']);
}
