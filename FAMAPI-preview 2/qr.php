<?php
header('X-Robots-Tag: noindex, nofollow, noarchive');
// qr.php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$upi = isset($_GET['upi']) ? trim($_GET['upi']) : '';
$amount_str = isset($_GET['amount']) ? trim($_GET['amount']) : '0';
$api_key = isset($_GET['api_key']) ? trim($_GET['api_key']) : '';
$redirect_url = isset($_GET['redirect_url']) ? trim($_GET['redirect_url']) : null;

// Every API order must belong to a real, active seller key. Never create
// anonymous orders: they cannot appear in the seller dashboard or match SMS.
if (!$api_key) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "API key is required"]);
    exit;
}

if (!$upi) {
    echo json_encode(["status" => "error", "message" => "UPI ID is required"]);
    exit;
}

$amount = floatval($amount_str);
if ($amount < 0) $amount = 0;

$order_id = "ZENTRO" . date("YmdHis") . strtoupper(bin2hex(random_bytes(2)));
$created_dt = time();
$expires_dt = $created_dt + (10 * 60);

$db = get_db();
$user_id = null;

if ($api_key) {
    $stmt = $db->prepare("SELECT user_id, status, expires_at FROM api_users WHERE api_key = ?");
    $stmt->execute([$api_key]);
    $cred = $stmt->fetch();
    
    if (!$cred) {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Invalid API key"]);
        exit;
    }
    if ($cred) {
        if ($cred['status'] !== 'active') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "API Key is suspended"]);
            exit;
        }
        if ($cred['expires_at'] && strtotime($cred['expires_at']) < time()) {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "API Key expired"]);
            exit;
        }
        $user_id = $cred['user_id'];
    }
}

if ($amount > 0) {
    $amount = zentro_unique_payment_amount($db, $user_id, $upi, $amount);
}

// Resolve the connected provider for this API key + UPI ID.
// The provider is only presentation metadata; payment confirmation still comes from SMS webhook.
$quotaState = $user_id ? get_user_quota_state($db, $user_id) : null;
if ($quotaState && !$quotaState['can_create']) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Monthly successful-transaction quota is exhausted or expired. Choose a plan to continue."]);
    exit;
}

$provider = 'upi';
if ($user_id) {
    $providerStmt = $db->prepare(
        "SELECT provider FROM merchant_connections
         WHERE user_id = ? AND status = 'active' AND upi_id = ?
         ORDER BY is_primary DESC, id DESC LIMIT 1"
    );
    $providerStmt->execute([$user_id, $upi]);
    $provider = strtolower(trim((string)($providerStmt->fetchColumn() ?: 'upi')));
}

$providerNames = [
    'phonepe' => 'PhonePe',
    'gpay' => 'GPay',
    'googlepay' => 'GPay',
    'paytm' => 'Paytm',
    'bank' => 'UPI Bank',
    'upi' => 'UPI'
];
$phonepeQrIcon = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRe0N6bjzJ89P1KNnl9g-kueY850sUinE6Hj4HQkpCGqQ8OlY1BzUoFdXk&s=10';
$payeeName = rawurlencode($providerNames[$provider] ?? 'UPI Payment');
$upi_url = "upi://pay?pa=" . rawurlencode($upi) . "&pn={$payeeName}&tr={$order_id}";
if ($amount > 0) {
    $upi_url .= "&am={$amount}";
}

$encoded_upi_url = urlencode($upi_url);

$custom_logo = isset($_GET['logo']) ? trim($_GET['logo']) : '';
if (!$custom_logo && $provider === 'phonepe') $custom_logo = $phonepeQrIcon;

$qr_color = isset($_GET['color']) ? trim($_GET['color']) : '1a2b4c';
if (strpos($qr_color, '#') === 0) {
    $qr_color = substr($qr_color, 1);
}

$qr_url = "https://quickchart.io/qr?text={$encoded_upi_url}&size=300&ecLevel=H&dark={$qr_color}";
if ($custom_logo) $qr_url .= '&centerImageUrl=' . urlencode($custom_logo);

try {
    $stmt = $db->prepare("
        INSERT INTO orders (order_id, user_id, upi_id, amount, created_at, expires_at, redirect_url)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $order_id, 
        $user_id, 
        $upi, 
        $amount, 
        date("Y-m-d H:i:s", $created_dt), 
        date("Y-m-d H:i:s", $expires_dt),
        $redirect_url
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
    exit;
}

echo json_encode([
    "status" => "success",
    "data" => [
        "order_id" => $order_id,
        "qr_url" => $qr_url,
        "upi_id" => $upi,
        "amount" => $amount > 0 ? (string)$amount : "0",
        "created_at_ist" => date("d-m-Y H:i:s", $created_dt),
        "expires_at_ist" => date("d-m-Y H:i:s", $expires_dt)
    ]
]);
?>
