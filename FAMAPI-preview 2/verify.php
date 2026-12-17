<?php
header('X-Robots-Tag: noindex, nofollow, noarchive');
// verify.php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : 'verify';
$order_id = isset($_GET['order_id']) ? trim($_GET['order_id']) : '';
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$api_key = isset($_GET['api_key']) ? trim($_GET['api_key']) : '';

if (!$order_id) {
    echo json_encode(["status" => "error", "message" => "order_id required"]);
    exit;
}

$db = get_db();

// Verification must use the same valid seller key that created the order.
if (!$api_key) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "API key is required"]);
    exit;
}
$keyStmt = $db->prepare("SELECT user_id, status, expires_at FROM api_users WHERE api_key = ? LIMIT 1");
$keyStmt->execute([$api_key]);
$key = $keyStmt->fetch();
if (!$key || $key['status'] !== 'active' || ($key['expires_at'] && strtotime($key['expires_at']) < time())) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Invalid or expired API key"]);
    exit;
}

try {
    $stmt = $db->prepare("SELECT *, UNIX_TIMESTAMP(created_at) as created_ts, UNIX_TIMESTAMP(expires_at) as expires_ts FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if (!$order || (int)$order['user_id'] !== (int)$key['user_id']) {
        echo json_encode(["status" => "error", "message" => "Invalid order_id"]);
        exit;
    }
    
    if ($order['status'] === 'success') {
        echo json_encode([
            "status" => "success",
            "data" => [
                "order_id" => $order['order_id'],
                "transaction_id" => $order['transaction_id'],
                "amount" => (float)$order['amount'],
                "utr" => $order['utr'],
                "sender_name" => $order['sender_name'],
                "payment_time_ist" => $order['payment_time']
            ]
        ]);
        exit;
    }
    
    if ($order['expires_ts'] && time() > $order['expires_ts']) {
        $stmt = $db->prepare("UPDATE orders SET status='failed' WHERE id=?");
        $stmt->execute([$order['id']]);
        echo json_encode(["status" => "error", "message" => "Order expired"]);
        exit;
    }

    // External merchant orders are confirmed only by the SMS webhook.
    // Do not fall through to the legacy FamPay/Gmail IMAP verifier.
    $merchantStmt = $db->prepare(
        "SELECT id FROM merchant_connections
         WHERE user_id = ? AND status = 'active' AND upi_id = ? LIMIT 1"
    );
    $merchantStmt->execute([$order['user_id'], $order['upi_id']]);
    if ($merchantStmt->fetchColumn()) {
        echo json_encode([
            "status" => "pending",
            "message" => "Waiting for merchant SMS webhook verification"
        ]);
        exit;
    }
    
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
    exit;
}

// Fetch User Creds
$stmt = $db->prepare("SELECT gmail_user, gmail_pass, fampay_upi, status, expires_at, user_id, api_key FROM api_users WHERE user_id = ?");
$stmt->execute([$order['user_id']]);
$user_cred = $stmt->fetch();

if (!$user_cred) {
    echo json_encode(["status" => "error", "message" => "Integration not found for this seller"]);
    exit;
}

if ($user_cred['status'] !== 'active' || ($user_cred['expires_at'] && strtotime($user_cred['expires_at']) < time())) {
    echo json_encode(["status" => "error", "message" => "API Key is suspended or expired"]);
    exit;
}
$api_key = $user_cred['api_key'];

// IMAP Sync Throttling (check max once every 10 seconds per user)
try {
    $db->exec("
        CREATE TABLE IF NOT EXISTS imap_syncs (
            user_id BIGINT PRIMARY KEY,
            last_sync DATETIME
        )
    ");
    
    $stmt = $db->prepare("SELECT TIMESTAMPDIFF(SECOND, last_sync, NOW()) as diff FROM imap_syncs WHERE user_id = ?");
    $stmt->execute([$order['user_id']]);
    $sync_row = $stmt->fetch();
    
    $should_sync = false;
    $time_diff = null;
    if (!$sync_row) {
        $should_sync = true;
    } else {
        $time_diff = $sync_row['diff'];
        if ($time_diff > 10 || $time_diff < 0) {
            $should_sync = true;
        }
    }
    
    $debug_info = [
        "imap_exists" => function_exists('imap_open'),
        "should_sync" => $should_sync,
        "time_since_last_sync" => $time_diff,
        "emails_found" => 0,
        "parsed_amounts" => []
    ];
    
    if ($should_sync && function_exists('imap_open')) {
        $stmt = $db->prepare("INSERT INTO imap_syncs (user_id, last_sync) VALUES (?, NOW()) ON DUPLICATE KEY UPDATE last_sync = NOW()");
        $stmt->execute([$order['user_id']]);
        
        $server = '{imap.gmail.com:993/imap/ssl/novalidate-cert}INBOX';
        imap_timeout(IMAP_OPENTIMEOUT, 5);
        $inbox = @imap_open($server, $user_cred['gmail_user'], $user_cred['gmail_pass'], OP_HALFOPEN, 1);
        
        if ($inbox) {
            $since = date("d-M-Y", strtotime("-2 days"));
            $emails = @imap_search($inbox, 'SINCE "' . $since . '"');
            
            if ($emails) {
                rsort($emails);
                $emails = array_slice($emails, 0, 15);
                $debug_info["emails_found"] = count($emails);
                
                foreach ($emails as $email_number) {
                    $header = @imap_headerinfo($inbox, $email_number);
                    $structure = @imap_fetchstructure($inbox, $email_number);
                    $message_id = trim((string)($header->message_id ?? "MSG-$email_number"));
                    $message_created_ts = isset($header->date) ? strtotime($header->date) : false;
                    
                    $body = "";
                    if (isset($structure->parts) && count($structure->parts)) {
                        for ($i = 0; $i < count($structure->parts); $i++) {
                            if ($structure->parts[$i]->subtype == 'HTML' || $structure->parts[$i]->subtype == 'PLAIN') {
                                $body = imap_fetchbody($inbox, $email_number, $i + 1);
                                if ($structure->parts[$i]->encoding == 3) {
                                    $body = base64_decode($body);
                                } elseif ($structure->parts[$i]->encoding == 4) {
                                    $body = quoted_printable_decode($body);
                                }
                                break;
                            }
                        }
                    } else {
                        $body = imap_body($inbox, $email_number);
                        if ($structure->encoding == 3) {
                            $body = base64_decode($body);
                        } elseif ($structure->encoding == 4) {
                            $body = quoted_printable_decode($body);
                        }
                    }
                    
                    $text = strip_tags($body);
                    $text = preg_replace('/\s+/', ' ', $text);
                    $text = str_replace(["\xc2\xa0", "\xe2\x80\x8b"], [' ', ''], $text);
                    
                    // Parse logic
                    $parsed_amt = null;
                    $amount_patterns = [
                        '/(?:₹|Rs\.?\s*|INR\s*)(\d{1,6}(?:\.\d{1,2})?)/i',
                        '/(\d{1,6}(?:\.\d{1,2})?)\s*(?:₹|Rs\.?|INR)/i',
                        '/(?:amount|paid|payment\s+of|debited|received)[^\d]{0,15}(\d{1,6}(?:\.\d{1,2})?)/i'
                    ];
                    foreach ($amount_patterns as $pat) {
                        if (preg_match($pat, $text, $matches)) {
                            $parsed_amt = (float)str_replace(',', '', $matches[1]);
                            break;
                        }
                    }
                    
                    if ($parsed_amt) {
                        $debug_info["parsed_amounts"][] = $parsed_amt;
                    }
                    
                    $parsed_utr = null;
                    $utr_patterns = [
                        '/UTR\s*(?:No\.?|Number|ID|#|:)?\s*[:\-]?\s*(\d{10,22})/i',
                        '/UPI\s+Ref(?:erence)?\s*[:\-]?\s*(\d{10,22})/i',
                        '/\bUTR[:\s]+(\d{10,22})/i',
                        '/\b(\d{12})\b/i'
                    ];
                    foreach ($utr_patterns as $pat) {
                        if (preg_match($pat, $text, $matches)) {
                            $parsed_utr = trim($matches[1]);
                            break;
                        }
                    }
                    
                    $parsed_txn = null;
                    $txn_patterns = [
                        '/transaction\s+id\s+(FMP[A-Z0-9]{5,20})/i',
                        '/\b(FMP[A-Z0-9]{5,20})\b/i',
                        '/txn\s*(?:id)?\s*[:\-]?\s*(FMP[A-Z0-9]{5,20})/i'
                    ];
                    foreach ($txn_patterns as $pat) {
                        if (preg_match($pat, $text, $matches)) {
                            $parsed_txn = strtoupper(trim($matches[1]));
                            break;
                        }
                    }
                    
                    $parsed_order_id = null;
                    if (preg_match('/\\b((?:FAMPAY|ZENTRO)[0-9]{8,}[A-Z0-9]{4,})\\b/i', $text, $matches)) {
                        $parsed_order_id = strtoupper(trim($matches[1]));
                    }

                    if (!$parsed_utr) {
                        $parsed_utr = $message_id;
                    }

                    if ($parsed_amt) {
                        $decision = 'rejected';
                        $reason = null;
                        $order_reference_matches = ($parsed_order_id !== null && hash_equals(strtoupper($order['order_id']), $parsed_order_id));
                        $transaction_is_fresh = ($message_created_ts !== false && $message_created_ts >= ($order['created_ts'] - 300) && $message_created_ts <= (time() + 300));

                        if ((float)$parsed_amt !== (float)$order['amount']) {
                            $reason = 'amount_mismatch';
                        } elseif ($parsed_order_id !== null && !$order_reference_matches) {
                            $reason = 'order_reference_mismatch';
                        } elseif (!$transaction_is_fresh) {
                            $reason = 'transaction_outside_order_window';
                        } else {
                            $stmt = $db->prepare("SELECT id FROM used_utrs WHERE api_key = ? AND utr = ?");
                            $stmt->execute([$api_key, $parsed_utr]);
                            if ($stmt->fetch()) {
                                $reason = 'transaction_already_consumed';
                            } else {
                                // Without an explicit order reference, do not guess when multiple same-amount orders are pending.
                                $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending' AND amount = ? AND created_at <= FROM_UNIXTIME(?) AND (expires_at IS NULL OR expires_at >= NOW())");
                                $stmt->execute([$order['user_id'], $parsed_amt, $message_created_ts]);
                                $same_amount_pending = (int)$stmt->fetchColumn();
                                if ($parsed_order_id === null && $same_amount_pending !== 1) {
                                    $reason = 'ambiguous_same_amount_orders';
                                } else {
                                    $stmt = $db->prepare("UPDATE orders SET status='success', utr=?, transaction_id=?, sender_name=?, payment_time=? WHERE id=? AND status='pending'");
                                    $stmt->execute([$parsed_utr, $parsed_txn ?: "N/A", "FamPay User", date("d-m-Y H:i:s", $message_created_ts), $order['id']]);

                                    if ($stmt->rowCount() === 1) {
                                        if (!empty($order['slug'])) {
                                            $stmt = $db->prepare("UPDATE payment_links SET status='paid' WHERE slug=?");
                                            $stmt->execute([$order['slug']]);
                                        }

                                        $stmt = $db->prepare("INSERT IGNORE INTO used_utrs (api_key, utr, amount) VALUES (?, ?, ?)");
                                        $stmt->execute([$api_key, $parsed_utr, $parsed_amt]);
                                        $decision = 'verified';
                                    } else {
                                        $reason = 'order_no_longer_pending';
                                    }
                                }
                            }
                        }

                        error_log('[payment-verification] ' . json_encode([
                            'order_id' => $order['order_id'],
                            'order_status' => $order['status'],
                            'expected_amount' => (float)$order['amount'],
                            'detected_amount' => (float)$parsed_amt,
                            'transaction_id' => $parsed_txn,
                            'utr' => $parsed_utr,
                            'message_id' => $message_id,
                            'transaction_timestamp' => $message_created_ts,
                            'decision' => $decision,
                            'reason' => $reason
                        ], JSON_UNESCAPED_SLASHES));
                    }
                }
            } else {
                $debug_info['imap_error'] = imap_last_error();
            }
            @imap_close($inbox);
        } else {
            $debug_info['imap_error'] = imap_last_error();
        }
    }
} catch (Exception $e) {
    $debug_info['exception'] = $e->getMessage();
}

echo json_encode(["status" => "pending", "message" => "Waiting for payment...", "debug" => $debug_info]);
?>
