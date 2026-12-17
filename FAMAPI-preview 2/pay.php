<?php
header('X-Robots-Tag: noindex, nofollow, noarchive');
/**
 * pay.php - Payment Checkout Page
 * 100% PHP/MySQL — No Python dependency
 */
    session_start();
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    set_error_handler(function($errno, $errstr, $errfile, $errline) {
        // Only die on fatal errors, ignore warnings/notices (E_WARNING=2, E_NOTICE=8)
        if (in_array($errno, [E_WARNING, E_NOTICE, E_DEPRECATED, E_USER_NOTICE, E_USER_WARNING])) {
            return false; // Let PHP handle it normally
        }
        http_response_code(500);
        die("FATAL PHP ERROR: [$errno] $errstr on line $errline in file $errfile");
    });
    set_exception_handler(function($e) {
        http_response_code(500);
        die("UNCAUGHT EXCEPTION: " . $e->getMessage() . " on line " . $e->getLine());
    });

    require_once __DIR__ . '/config.php';

function zentro_qr_url($db, $userId, $upiId, $orderId, $amount) {
    $provider = 'upi';
    if ($userId && $upiId) {
        $stmt = $db->prepare("SELECT provider FROM merchant_connections WHERE user_id = ? AND upi_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$userId, $upiId]);
        $provider = strtolower(trim((string)($stmt->fetchColumn() ?: 'upi')));
    }
    $names = ['phonepe' => 'PhonePe', 'gpay' => 'GPay', 'googlepay' => 'GPay', 'paytm' => 'Paytm', 'bank' => 'UPI Bank', 'upi' => 'UPI'];
    // QuickChart rejects the old SVG center assets. Use the supplied PNG PhonePe icon only for PhonePe;
    // other providers intentionally render without a center image to preserve scan reliability.
    $phonepeQrIcon = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRe0N6bjzJ89P1KNnl9g-kueY850sUinE6Hj4HQkpCGqQ8OlY1BzUoFdXk&s=10';
    $payee = rawurlencode($names[$provider] ?? 'UPI');
    $upiUrl = "upi://pay?pa=" . rawurlencode($upiId) . "&pn={$payee}&tr=" . rawurlencode($orderId) . "&am=" . rawurlencode((string)$amount);
    $qrUrl = "https://quickchart.io/qr?text=" . urlencode($upiUrl) . "&size=300&ecLevel=H&dark=1a2b4c";
    if ($provider === 'phonepe') $qrUrl .= '&centerImageUrl=' . urlencode($phonepeQrIcon);
    return $qrUrl;
}

    $slug    = trim($_GET['slug'] ?? '');
    $API_KEY = trim($_GET['api_key'] ?? '');
    $upi     = trim($_GET['upi'] ?? '');
    $amount  = trim($_GET['amount'] ?? '0');
    $order_id_get = trim($_GET['order_id'] ?? '');
    $redirect_url = trim($_GET['redirect_url'] ?? '');

if (!$slug && (!$API_KEY || !$upi) && !$order_id_get) {
    die("<div style='font-family:sans-serif;text-align:center;margin-top:50px'><h2>Invalid Request</h2><p>Please provide a valid payment link or API parameters.</p></div>");
}

// ============================================================
// AJAX VERIFY ENDPOINT — handled here directly (no HTTP call)
// ============================================================
if (isset($_GET['action']) && $_GET['action'] === 'verify') {
    header('Content-Type: application/json');
    $order_id = trim($_GET['order_id'] ?? '');
    $tamper_token = $_SESSION['tamper_token_' . $order_id] ?? '';
    session_write_close(); // release session lock immediately

    if (!$order_id) {
        echo json_encode(["status" => "error", "message" => "Missing order_id"]);
        exit;
    }

    $db = get_db();

    // 1. Check order in DB
    $stmt = $db->prepare("SELECT *, UNIX_TIMESTAMP(created_at) as created_ts, UNIX_TIMESTAMP(expires_at) as expires_ts FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(["status" => "error", "message" => "Invalid order_id"]);
        exit;
    }

    // External merchant links must be verified by the SMS webhook, never by FamPay email polling.
    $merchantStmt = $db->prepare("SELECT id FROM merchant_connections WHERE user_id = ? AND status = 'active' AND upi_id = ? LIMIT 1");
    $merchantStmt->execute([$order['user_id'], $order['upi_id']]);
    $isExternalMerchantOrder = (bool)$merchantStmt->fetchColumn();

    // 2. Already paid? Return success immediately
    if ($order['status'] === 'success') {
        echo json_encode([
            "status" => "success",
            "token"  => $tamper_token,
            "data" => [
                "order_id"        => $order['order_id'],
                "transaction_id"  => $order['transaction_id'],
                "amount"          => (float)$order['amount'],
                "utr"             => $order['utr'],
                "sender_name"     => $order['sender_name'],
                "payment_time_ist"=> $order['payment_time']
            ]
        ]);
        exit;
    }

    // 3. Expired?
    if ($order['expires_ts'] && time() > $order['expires_ts']) {
        $db->prepare("UPDATE orders SET status='failed' WHERE id=?")->execute([$order['id']]);
        echo json_encode(["status" => "error", "message" => "Order expired"]);
        exit;
    }

    if ($isExternalMerchantOrder) {
        echo json_encode(["status" => "pending", "message" => "Waiting for merchant SMS webhook verification"]);
        exit;
    }

    // 4. Get user Gmail credentials & Wallet info
    $stmt = $db->prepare("SELECT * FROM api_users WHERE user_id = ? AND status = 'active'");
    $stmt->execute([$order['user_id']]);
    $cred = $stmt->fetch();

    if (!$cred) {
        echo json_encode(["status" => "pending", "message" => "Waiting for payment..."]);
        exit;
    }

    if ($cred['expires_at'] && strtotime($cred['expires_at']) < time()) {
        echo json_encode(["status" => "pending", "message" => "Waiting for payment..."]);
        exit;
    }

    // Check Seller Transactions Quota
    $stmt = $db->prepare("SELECT COALESCE(transactions_quota, 0) as quota, role FROM users WHERE id = ?");
    $stmt->execute([$order['user_id']]);
    $user_data = $stmt->fetch();
    $quota = (int)($user_data['quota'] ?? 0);
    $role = $user_data['role'] ?? 'user';

    // Do not block verification of an order that already exists: it may already be paid.
    // New order creation paths enforce the subscription quota before inserting an order.

    // 5. IMAP throttle — max once per 8 seconds per user
    $db->exec("CREATE TABLE IF NOT EXISTS imap_syncs (user_id BIGINT PRIMARY KEY, last_sync DATETIME)");
    $stmt = $db->prepare("SELECT TIMESTAMPDIFF(SECOND, last_sync, NOW()) as diff FROM imap_syncs WHERE user_id = ?");
    $stmt->execute([$order['user_id']]);
    $sync_row = $stmt->fetch();

    $should_sync = (!$sync_row || $sync_row['diff'] === null || $sync_row['diff'] > 5 || $sync_row['diff'] < 0);

    $debug_info = [
        "role" => $role,
        "quota" => $quota,
        "imap_exists" => function_exists('imap_open'),
        "should_sync" => $should_sync,
        "time_since_last_sync" => $sync_row['diff'] ?? null,
        "emails_found" => 0,
        "parsed_amounts" => []
    ];

    if ($should_sync && function_exists('imap_open')) {
        // Mark sync time BEFORE connecting (prevent stampede)
        $db->prepare("INSERT INTO imap_syncs (user_id, last_sync) VALUES (?, NOW()) ON DUPLICATE KEY UPDATE last_sync = NOW()")->execute([$order['user_id']]);

        imap_timeout(IMAP_OPENTIMEOUT, 4);
        imap_timeout(IMAP_READTIMEOUT, 4);
        imap_timeout(IMAP_WRITETIMEOUT, 4);

        $server = '{imap.gmail.com:993/imap/ssl/novalidate-cert}INBOX';
        $inbox  = @imap_open($server, $cred['gmail_user'], $cred['gmail_pass']);

        if ($inbox) {
            $since  = date("d-M-Y", strtotime("-2 days"));
            $payment_found = false;

            for ($attempt = 1; $attempt <= 1; $attempt++) {
                if ($attempt > 1) {
                    sleep(10);
                    imap_ping($inbox);
                }

                $emails = @imap_search($inbox, 'SINCE "' . $since . '"');

            if ($emails) {
                rsort($emails);
                $emails = array_slice($emails, 0, 20);
                $debug_info["emails_found"] = count($emails);

                foreach ($emails as $num) {
                    $header    = @imap_headerinfo($inbox, $num);
                    $structure = @imap_fetchstructure($inbox, $num);
                    $message_id = trim((string)($header->message_id ?? "MSG-$num"));
                    $message_created_ts = isset($header->date) ? strtotime($header->date) : false;
                    $body      = "";

                    if (isset($structure->parts) && count($structure->parts)) {
                        for ($i = 0; $i < count($structure->parts); $i++) {
                            $sub = strtoupper($structure->parts[$i]->subtype ?? '');
                            if ($sub === 'HTML' || $sub === 'PLAIN') {
                                $body = @imap_fetchbody($inbox, $num, $i + 1);
                                if ($structure->parts[$i]->encoding == 3) $body = base64_decode($body);
                                elseif ($structure->parts[$i]->encoding == 4) $body = quoted_printable_decode($body);
                                break;
                            }
                        }
                    } else {
                        $body = @imap_body($inbox, $num);
                        if (isset($structure->encoding)) {
                            if ($structure->encoding == 3) $body = base64_decode($body);
                            elseif ($structure->encoding == 4) $body = quoted_printable_decode($body);
                        }
                    }

                    $text = strip_tags($body);
                    $text = preg_replace('/\s+/', ' ', $text);
                    $text = str_replace(["\xc2\xa0", "\xe2\x80\x8b"], [' ', ''], $text);

                    // Parse amount
                    $parsed_amt = null;
                    $amt_patterns = [
                        '/(?:₹|Rs\.?\s*|INR\s*)(\d{1,6}(?:\.\d{1,2})?)/i',
                        '/(\d{1,6}(?:\.\d{1,2})?)\s*(?:₹|Rs\.?|INR)/i',
                        '/(?:amount|paid|payment\s+of|debited|received)[^\d]{0,15}(\d{1,6}(?:\.\d{1,2})?)/i'
                    ];
                    foreach ($amt_patterns as $pat) {
                        if (preg_match($pat, $text, $m)) {
                            $parsed_amt = (float)str_replace(',', '', $m[1]);
                            break;
                        }
                    }
                    if ($parsed_amt) {
                        $debug_info["parsed_amounts"][] = $parsed_amt;
                    }

                    // Parse UTR
                    $parsed_utr = null;
                    $utr_patterns = [
                        '/UTR\s*(?:No\.?|Number|ID|#|:)?\s*[:\-]?\s*(\d{10,22})/i',
                        '/UPI\s+Ref(?:erence)?\s*[:\-]?\s*(\d{10,22})/i',
                        '/\bUTR[:\s]+(\d{10,22})/i',
                        '/\b(\d{12})\b/'
                    ];
                    foreach ($utr_patterns as $pat) {
                        if (preg_match($pat, $text, $m)) {
                            $parsed_utr = trim($m[1]);
                            break;
                        }
                    }
                    if (!$parsed_utr) {
                        $parsed_utr = $message_id;
                    }

                    // Parse transaction ID
                    $parsed_txn = null;
                    foreach (['/transaction\s+id\s+(FMP[A-Z0-9]{5,20})/i', '/\b(FMP[A-Z0-9]{5,20})\b/i'] as $pat) {
                        if (preg_match($pat, $text, $m)) { $parsed_txn = strtoupper($m[1]); break; }
                    }

                    $parsed_order_id = null;
                    if (preg_match('/\\b((?:FAMPAY|ZENTRO)[0-9]{8,}[A-Z0-9]{4,})\\b/i', $text, $m)) {
                        $parsed_order_id = strtoupper(trim($m[1]));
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
                            $stmt->execute([$cred['api_key'], $parsed_utr]);
                            if ($stmt->fetch()) {
                                $reason = 'transaction_already_consumed';
                            } else {
                                // Never guess when several same-amount orders are eligible.
                                $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending' AND amount = ? AND created_at <= FROM_UNIXTIME(?) AND (expires_at IS NULL OR expires_at >= NOW())");
                                $stmt->execute([$order['user_id'], $parsed_amt, $message_created_ts]);
                                $same_amount_pending = (int)$stmt->fetchColumn();
                                if ($parsed_order_id === null && $same_amount_pending !== 1) {
                                    $reason = 'ambiguous_same_amount_orders';
                                } else {
                                    $stmt = $db->prepare("UPDATE orders SET status='success', utr=?, transaction_id=?, sender_name=?, payment_time=?, verification_source='fampay_email', verification_at=NOW() WHERE id=? AND status='pending'");
                                    $stmt->execute([$parsed_utr, $parsed_txn ?: "N/A", "FamPay User", date("d-m-Y H:i:s", $message_created_ts), $order['id']]);

                                    if ($stmt->rowCount() === 1) {
                                        if (!empty($order['slug'])) {
                                            $db->prepare("UPDATE payment_links SET status='paid' WHERE slug=?")->execute([$order['slug']]);
                                        }

                                        $db->prepare("INSERT IGNORE INTO used_utrs (api_key, utr, amount) VALUES (?, ?, ?)")
                                           ->execute([$cred['api_key'], $parsed_utr, $parsed_amt]);

                                        if ($role !== 'admin') {
                                            $db->prepare("UPDATE users SET transactions_quota = GREATEST(0, transactions_quota - 1) WHERE id = ?")
                                               ->execute([$order['user_id']]);
                                        }
                                        $decision = 'verified';
                                        $payment_found = true;
                                        error_log('[payment-verification] ' . json_encode([
                                            'order_id' => $order['order_id'],
                                            'expected_amount' => (float)$order['amount'],
                                            'detected_amount' => (float)$parsed_amt,
                                            'transaction_id' => $parsed_txn,
                                            'utr' => $parsed_utr,
                                            'message_id' => $message_id,
                                            'transaction_timestamp' => $message_created_ts,
                                            'decision' => $decision,
                                            'reason' => $reason
                                        ], JSON_UNESCAPED_SLASHES));
                                        break;
                                    } else {
                                        $reason = 'order_no_longer_pending';
                                    }
                                }
                            }
                        }

                        error_log('[payment-verification] ' . json_encode([
                            'order_id' => $order['order_id'],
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
                if ($payment_found) {
                    break; // Break attempt loop
                }
            } // end if ($emails)
            } // end for attempt loop
            @imap_close($inbox);
        } // end if inbox
    } // end if should_sync

    // 6. Re-check order status after sync
    $stmt = $db->prepare("SELECT status, utr, transaction_id, sender_name, payment_time FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $refreshed = $stmt->fetch();

    if ($refreshed && $refreshed['status'] === 'success') {
        echo json_encode([
            "status" => "success",
            "token"  => $tamper_token,
            "data" => [
                "order_id"         => $order_id,
                "transaction_id"   => $refreshed['transaction_id'],
                "amount"           => (float)$order['amount'],
                "utr"              => $refreshed['utr'],
                "sender_name"      => $refreshed['sender_name'],
                "payment_time_ist" => $refreshed['payment_time']
            ]
        ]);
    } else {
        echo json_encode(["status" => "pending", "message" => "Waiting for payment...", "debug" => $debug_info]);
    }
    exit;
} // end verify block

// ============================================================
// PAGE LOAD — Generate QR / load from session
// ============================================================

// Check if link already paid (DB only — no Python call)
if ($slug) {
    $db = get_db();
    $stmt = $db->prepare("SELECT status FROM payment_links WHERE slug = ?");
    $stmt->execute([$slug]);
    $link_row = $stmt->fetch();
    if ($link_row && $link_row['status'] === 'paid') {
        die(<<<'HTML'
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Payment secured — ZENTRO PAY GATEWAY</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#080617;--text:#fbfaff;--muted:#aaa5c4;--purple:#a855f7;--pink:#ff3cac;--blue:#00d9ff}
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:radial-gradient(circle at 50% 25%,rgba(168,85,247,.35),transparent 34%),radial-gradient(circle at 15% 80%,rgba(255,60,172,.18),transparent 30%),radial-gradient(circle at 88% 72%,rgba(0,217,255,.14),transparent 28%),var(--bg);color:var(--text);font-family:'Plus Jakarta Sans',sans-serif;overflow:hidden}.success-card{position:relative;width:min(480px,100%);padding:56px 42px 38px;text-align:center;border:1px solid rgba(255,60,172,.48);border-radius:32px;background:linear-gradient(145deg,rgba(29,18,63,.98),rgba(9,7,25,.99));box-shadow:0 0 90px rgba(168,85,247,.3),0 30px 100px rgba(0,0,0,.65);overflow:hidden}.success-card:before{content:'PAYMENT VERIFIED';position:absolute;top:20px;left:0;right:0;color:#9defff;font:700 .57rem 'DM Mono', monospace;letter-spacing:.18em}.success-ring{width:118px;height:118px;margin:0 auto 28px;position:relative}.success-ring:before{content:'';position:absolute;inset:-8px;border-radius:50%;background:conic-gradient(from 90deg,var(--purple),var(--pink),var(--blue),var(--purple));filter:blur(1px);opacity:.45;animation:ring 2s ease-in-out infinite}.success-ring:after{content:'✓';position:absolute;inset:13px;display:grid;place-items:center;border-radius:50%;color:#fff;font-size:3rem;font-weight:800;background:linear-gradient(135deg,var(--purple),var(--pink) 56%,var(--blue));box-shadow:0 10px 34px rgba(255,60,172,.45)}@keyframes ring{50%{transform:scale(1.12);opacity:.8}}.verified{display:inline-block;padding:8px 15px;border:1px solid rgba(0,217,255,.35);border-radius:999px;background:rgba(0,217,255,.1);color:#9defff;font:700 .65rem 'DM Mono', monospace;letter-spacing:.14em;text-transform:uppercase}.success-title{margin:18px 0 12px;font-size:2.25rem;letter-spacing:-.08em;background:linear-gradient(100deg,#fff,#d7c5ff 46%,#ff86c7);-webkit-background-clip:text;background-clip:text;color:transparent}.success-copy{max-width:315px;margin:0 auto;color:var(--muted);font-size:.9rem;line-height:1.7}.divider{width:86px;height:3px;margin:25px auto 19px;border-radius:4px;background:linear-gradient(90deg,transparent,var(--pink),var(--blue),transparent)}.brand{display:flex;align-items:center;justify-content:center;gap:9px;color:#81779f;font:600 .62rem 'DM Mono', monospace;letter-spacing:.12em;text-transform:uppercase}.brand img{width:30px;height:30px;object-fit:cover;border-radius:9px;border:2px solid rgba(255,255,255,.85)}
</style>
<style id="wallet-success-final">
/* Calm, wallet-style confirmation surface */
.success-overlay{background:#f4f6fa!important;backdrop-filter:blur(12px)!important;padding:18px!important;align-items:center!important}
.success-overlay .success-card{width:min(440px,100%)!important;max-width:440px!important;padding:34px 28px 24px!important;border:1px solid #e7ebf1!important;border-radius:24px!important;background:#fff!important;box-shadow:0 24px 70px rgba(18,32,56,.16),0 4px 16px rgba(18,32,56,.06)!important;color:#172033!important;overflow:hidden!important}
.success-overlay .success-card:before,.success-overlay .success-card:after{content:none!important}
.success-topline{justify-content:flex-start!important;gap:8px!important;margin:0 0 28px!important;color:#6b7280!important;font:700 .62rem 'DM Mono',monospace!important;letter-spacing:.13em!important}
.success-live-dot{width:7px!important;height:7px!important;background:#16a56b!important;box-shadow:0 0 0 4px #e1f5ec!important;animation:none!important}
.success-topline-line{background:#e5eaf0!important}
.success-ring{width:88px!important;height:88px!important;margin:0 auto 20px!important}
.success-ring-outer{inset:-4px!important;background:#dff6e9!important;opacity:1!important;filter:none!important;animation:none!important}
.success-ring-outer:after{display:none!important}
.success-icon-circle{inset:8px!important;background:#18a66b!important;border:0!important;box-shadow:0 8px 20px rgba(24,166,107,.22)!important;transform:scale(1)!important}
.success-icon-circle svg{width:38px!important;height:38px!important;stroke:#fff!important;filter:none!important}
.success-badge{padding:7px 12px!important;margin:0 0 14px!important;border:1px solid #bfe9d1!important;border-radius:999px!important;background:#effaf3!important;color:#118553!important;font:700 .61rem 'DM Mono',monospace!important;letter-spacing:.11em!important}
.success-badge span{width:14px!important;height:14px!important;background:#18a66b!important;color:#fff!important}
.success-title{margin:0 0 9px!important;color:#101828!important;background:none!important;-webkit-text-fill-color:initial!important;font:800 clamp(2rem,7vw,2.55rem)/1.08 'Plus Jakarta Sans',sans-serif!important;letter-spacing:-.065em!important;text-shadow:none!important}
.success-sub{max-width:325px!important;margin:0 auto!important;color:#667085!important;font:500 .86rem/1.6 'Plus Jakarta Sans',sans-serif!important}
.success-details{display:block!important;margin:26px 0 16px!important;padding:20px 16px!important;border:1px solid #e5eaf0!important;border-radius:18px!important;background:#f8fafc!important;text-align:center!important;box-shadow:none!important}
.success-detail{padding:0!important;border:0!important}
.success-detail:nth-child(2){display:none!important}
.success-detail span{margin:0 0 6px!important;color:#98a2b3!important;font:700 .57rem 'DM Mono',monospace!important;letter-spacing:.13em!important}
.success-detail:first-child strong{color:#101828!important;font:800 2.35rem/1 'Plus Jakarta Sans',sans-serif!important;letter-spacing:-.06em!important}
.success-meta{display:grid!important;grid-template-columns:1fr 1fr!important;gap:8px!important;margin:0 0 18px!important;text-align:left!important}
.success-meta-item{min-width:0!important;padding:11px 12px!important;border:1px solid #e8ecf1!important;border-radius:13px!important;background:#fff!important;box-shadow:none!important}
.success-meta-item span{display:block!important;margin:0 0 5px!important;color:#98a2b3!important;font:700 .52rem 'DM Mono',monospace!important;letter-spacing:.1em!important}
.success-meta-item strong{display:block!important;overflow:hidden!important;color:#344054!important;font:700 .68rem 'DM Mono',monospace!important;text-overflow:ellipsis!important;white-space:nowrap!important}
.success-meta-item strong.success-confirmed{color:#118553!important}
.success-divider{display:none!important}
.success-brand{display:flex!important;align-items:center!important;justify-content:flex-start!important;gap:9px!important;padding:13px 14px!important;border:1px solid #e5eaf0!important;border-radius:14px!important;background:#fbfcfd!important;color:#344054!important;font:800 .72rem 'Plus Jakarta Sans',sans-serif!important;letter-spacing:.04em!important}
.success-brand-mark{width:28px!important;height:28px!important;border:0!important;border-radius:9px!important;background:#101828!important;box-shadow:none!important;color:#fff!important;font:800 .9rem 'Plus Jakarta Sans',sans-serif!important}
.success-brand em{color:#118553!important;font-style:normal!important}
.success-brand small{margin-left:auto!important;color:#98a2b3!important;font:700 .48rem 'DM Mono',monospace!important;letter-spacing:.08em!important;text-align:right!important}
@media(max-width:520px){.success-overlay{padding:12px!important}.success-overlay .success-card{padding:27px 17px 17px!important;border-radius:20px!important}.success-topline{margin-bottom:24px!important}.success-ring{width:78px!important;height:78px!important;margin-bottom:17px!important}.success-icon-circle{inset:7px!important}.success-icon-circle svg{width:33px!important;height:33px!important}.success-title{font-size:2rem!important}.success-sub{font-size:.8rem!important}.success-details{margin-top:22px!important;padding:17px 12px!important}.success-detail:first-child strong{font-size:2.1rem!important}.success-meta-item{padding:10px 9px!important}.success-meta-item strong{font-size:.6rem!important}.success-brand{padding:11px!important}.success-brand small{font-size:.42rem!important}}
</style>

<style id="wallet-qr-final">
/* Clean wallet-style QR checkout */
body{background:#f4f6fa!important;color:#172033!important;overflow-x:hidden!important}
.orb{display:none!important}
.card{width:min(440px,calc(100% - 24px))!important;margin:18px auto!important;overflow:hidden!important;border:1px solid #e7ebf1!important;border-radius:24px!important;background:#fff!important;box-shadow:0 24px 70px rgba(18,32,56,.14),0 4px 16px rgba(18,32,56,.05)!important;backdrop-filter:none!important}
.card:before,.card:after{content:none!important}
.card-top{padding:20px 22px 17px!important;border-bottom:1px solid #edf0f3!important}
.brand-logo{width:34px!important;height:34px!important;border-radius:10px!important;background:#101828!important;box-shadow:none!important}
.brand-name{color:#101828!important;font-size:1rem!important;letter-spacing:-.03em!important}
.secure-badge{padding:6px 9px!important;border:1px solid #bfe9d1!important;border-radius:999px!important;background:#effaf3!important;color:#118553!important;font-size:.58rem!important;letter-spacing:.08em!important}
.secure-dot{width:6px!important;height:6px!important;background:#18a66b!important;box-shadow:none!important}
.amount-section{padding:23px 22px 17px!important}
.amount-label{color:#98a2b3!important;font-size:.6rem!important;letter-spacing:.14em!important}
.amount-value{margin:10px 0 6px!important;color:#101828!important;background:none!important;-webkit-text-fill-color:initial!important;font-size:3.4rem!important;letter-spacing:-.1em!important;text-shadow:none!important}
.amount-currency{color:#667085!important;font-size:.68em!important;vertical-align:.08em!important;margin-right:2px!important}
.amount-inr{color:#98a2b3!important;font-size:.6rem!important;letter-spacing:.1em!important}
.upi-apps{padding:14px 22px!important;border-top:1px solid #edf0f3!important;border-bottom:1px solid #edf0f3!important}
.upi-label{color:#667085!important;font-size:.59rem!important;letter-spacing:.1em!important}
.upi-icon{width:30px!important;height:30px!important;border-radius:9px!important;box-shadow:0 3px 9px rgba(18,32,56,.1)!important}
.upi-icon.upi-gpay{background:#fff!important;border:1px solid #e5e7eb!important;color:#4285f4!important}.upi-icon.upi-phonepe{background:#673ab7!important}.upi-icon.upi-paytm{background:#00a9e0!important}.upi-icon.upi-more{background:#f2f4f7!important;border:1px solid #e4e7ec!important;color:#667085!important}
.qr-section{padding:24px 22px 20px!important}
.qr-frame{padding:14px!important;border:1px solid #dfe5ec!important;border-radius:18px!important;background:#fff!important;box-shadow:0 8px 28px rgba(18,32,56,.09)!important;animation:none!important}
.qr-frame img{width:224px!important;height:224px!important;border-radius:4px!important}
.qr-corner{display:none!important}
.scan-hint{margin-top:15px!important;color:#667085!important;font-size:.74rem!important}.scan-hint::before{content:none!important}.scan-hint span{color:#118553!important;font-weight:700!important}
.meta-row{gap:8px!important;padding:0 22px 17px!important}
.order-id-box,.timer-box{padding:11px 12px!important;border-radius:13px!important;background:#f8fafc!important;border:1px solid #e5eaf0!important}
.meta-label,.timer-label{color:#98a2b3!important;font-size:.52rem!important;letter-spacing:.1em!important}.order-id-val{color:#344054!important;font-size:.68rem!important}.timer-val{color:#118553!important;font-size:1.05rem!important;text-shadow:none!important}
.status-bar{margin:0 22px 18px!important;padding:13px 14px!important;border:1px solid #d9efe2!important;border-radius:14px!important;background:#f3fbf6!important;box-shadow:none!important}.status-text{color:#3b6b56!important;font-size:.73rem!important}.spinner{border-color:#cce9d8!important;border-top-color:#18a66b!important}
.card-footer{padding:13px 22px 19px!important;border-top:1px solid #edf0f3!important}.footer-lock{font-size:.74rem!important;filter:grayscale(1)!important;opacity:.7!important}.footer-text{color:#98a2b3!important;font-size:.58rem!important;letter-spacing:.05em!important}
@media(max-width:520px){.card{width:calc(100% - 20px)!important;margin:10px auto!important;border-radius:20px!important}.card-top{padding:17px 17px 14px!important}.brand-name{font-size:.9rem!important}.amount-section{padding:20px 17px 15px!important}.amount-value{font-size:3rem!important}.upi-apps{padding:13px 17px!important}.qr-section{padding:20px 17px 17px!important}.qr-frame{padding:11px!important}.qr-frame img{width:200px!important;height:200px!important}.meta-row{padding:0 17px 15px!important}.status-bar{margin:0 17px 16px!important}.card-footer{padding:12px 17px 17px!important}}
</style>

<style id="real-upi-brand-icons">
.upi-icon{display:grid!important;place-items:center!important;overflow:hidden!important}.upi-icon img{display:block!important;width:19px!important;height:19px!important;object-fit:contain!important}.upi-icon.upi-gpay img{width:22px!important;height:22px!important}.upi-icon.upi-phonepe img{filter:brightness(0) invert(1)!important}.upi-icon.upi-paytm img{filter:brightness(0) invert(1)!important}.upi-icon.upi-fampay{background:#101828!important}.upi-icon.upi-fampay img{filter:brightness(0) invert(1)!important}.upi-icon.upi-more{display:none!important}
</style>

<style id="full-space-payment-theme">
body{background:radial-gradient(ellipse at 15% 15%,rgba(110,231,255,.18),transparent 28%),radial-gradient(ellipse at 84% 24%,rgba(139,124,255,.27),transparent 34%),radial-gradient(ellipse at 55% 100%,rgba(255,91,214,.16),transparent 32%),#020511!important;color:#eff7ff!important}
.card{background:linear-gradient(145deg,rgba(10,26,59,.96),rgba(3,8,25,.98))!important;border-color:rgba(110,231,255,.32)!important;box-shadow:0 30px 110px rgba(0,0,0,.7),0 0 90px rgba(83,91,255,.2)!important}.card:before{background:conic-gradient(from 180deg,rgba(110,231,255,.18),rgba(139,124,255,.2),rgba(255,91,214,.14),rgba(110,231,255,.18))!important}.card:after{background:linear-gradient(145deg,rgba(12,31,68,.97),rgba(3,8,25,.99) 72%)!important}.card-top{border-bottom-color:rgba(168,213,255,.18)!important}.brand-name{color:#eff7ff!important}.secure-badge{border-color:rgba(110,231,255,.34)!important;background:rgba(110,231,255,.08)!important;color:#6ee7ff!important}.secure-dot{background:#6ee7ff!important;box-shadow:0 0 13px #6ee7ff!important}.amount-label,.amount-inr,.meta-label,.timer-label,.scan-hint{color:#91a9c6!important}.amount-value{color:#f4fbff!important;background:linear-gradient(100deg,#fff,#6ee7ff 44%,#c4b5fd 72%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 30px rgba(110,231,255,.2)!important}.upi-apps{border-color:rgba(168,213,255,.18)!important}.upi-label{color:#a8bdd5!important}.qr-frame{border-color:rgba(110,231,255,.68)!important;box-shadow:0 0 0 8px rgba(110,231,255,.05),0 0 50px rgba(83,91,255,.32),0 22px 60px rgba(0,0,0,.55)!important}.scan-hint span{color:#6ee7ff!important}.order-id-box,.timer-box{background:rgba(110,231,255,.06)!important;border-color:rgba(168,213,255,.2)!important}.order-id-val{color:#d2e8ff!important}.timer-val{color:#6ee7ff!important;text-shadow:0 0 18px rgba(110,231,255,.55)!important}.status-bar{background:linear-gradient(100deg,rgba(110,231,255,.1),rgba(139,124,255,.1))!important;border-color:rgba(110,231,255,.24)!important}.status-text{color:#cce8ff!important}.spinner{border-color:rgba(255,255,255,.15)!important;border-top-color:#ff5bd6!important}.card-footer{border-top-color:rgba(168,213,255,.16)!important}.footer-text{color:#829ab8!important}
.success-overlay{background:radial-gradient(ellipse at 50% 10%,rgba(83,91,255,.3),transparent 35%),radial-gradient(ellipse at 12% 82%,rgba(110,231,255,.14),transparent 32%),#020511!important}.success-overlay .success-card{background:linear-gradient(145deg,rgba(10,28,63,.98),rgba(3,8,25,.99))!important;border-color:rgba(110,231,255,.38)!important;box-shadow:0 30px 110px rgba(0,0,0,.75),0 0 75px rgba(83,91,255,.22)!important;color:#eff7ff!important}.success-topline{color:#6ee7ff!important}.success-live-dot{background:#6ee7ff!important;box-shadow:0 0 0 4px rgba(110,231,255,.1),0 0 14px #6ee7ff!important}.success-ring-outer{background:#173f6a!important}.success-icon-circle{background:linear-gradient(145deg,#6ee7ff,#2375bd 52%,#8b7cff)!important;box-shadow:0 0 0 8px rgba(110,231,255,.1),0 12px 32px rgba(83,91,255,.45)!important}.success-badge{border-color:rgba(59,214,157,.35)!important;background:rgba(59,214,157,.1)!important;color:#72f5c2!important}.success-title{color:#f4fbff!important;background:linear-gradient(100deg,#fff,#6ee7ff 55%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important}.success-sub{color:#a8bdd5!important}.success-details{border-color:rgba(168,213,255,.2)!important;background:rgba(3,12,32,.7)!important}.success-detail span,.success-meta-item span{color:#7891b1!important}.success-detail:first-child strong{color:#6ee7ff!important}.success-meta-item{border-color:rgba(168,213,255,.18)!important;background:rgba(110,231,255,.045)!important}.success-meta-item strong{color:#d8ecff!important}.success-meta-item strong.success-confirmed{color:#72f5c2!important}.success-brand{border-color:rgba(110,231,255,.25)!important;background:rgba(110,231,255,.06)!important;color:#d8ecff!important}.success-brand-mark{background:linear-gradient(145deg,#6ee7ff,#8b7cff)!important;color:#020511!important}.success-brand em{color:#6ee7ff!important}.success-brand small{color:#7891b1!important}
</style>

<style id="real-space-objects">
.space-decor{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden;isolation:isolate}.space-decor>*{pointer-events:none}.space-decor:before{content:'';position:absolute;inset:0;background-image:radial-gradient(circle,rgba(255,255,255,.9) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.75) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(255,145,226,.55) 0 1px,transparent 1.5px);background-size:131px 149px,211px 191px,307px 283px;background-position:17px 23px,83px 57px,41px 121px;opacity:.5;animation:spaceDrift 26s linear infinite}.space-decor:after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 46%,transparent 0 38%,rgba(0,5,18,.32) 78%,rgba(0,2,10,.72));z-index:1}.starfield{position:absolute;display:block;width:2px;height:2px;border-radius:50%;background:#fff;box-shadow:0 0 8px #fff,48px 86px 0 1px #6ee7ff,117px 35px 0 0 #fff,192px 149px 0 1px #ff91e2,268px 71px 0 0 #fff,333px 187px 0 1px #6ee7ff,419px 21px 0 0 #fff,501px 132px 0 1px #b9b0ff,588px 86px 0 0 #fff,677px 177px 0 1px #6ee7ff,751px 42px 0 0 #fff,832px 202px 0 1px #ff91e2,921px 111px 0 0 #fff,1012px 27px 0 1px #6ee7ff,1115px 167px 0 0 #fff,1212px 92px 0 1px #b9b0ff}.starfield-a{left:7%;top:12%;animation:twinkle 3.5s ease-in-out infinite}.starfield-b{left:48%;top:20%;transform:scale(.7);animation:twinkle 4.8s 1s ease-in-out infinite}.starfield-c{left:22%;top:74%;transform:scale(.55);animation:twinkle 5.4s 2s ease-in-out infinite}.shooting-star{position:absolute;width:120px;height:1px;background:linear-gradient(90deg,transparent,#6ee7ff,#fff,transparent);box-shadow:0 0 8px #6ee7ff;transform:rotate(-28deg);opacity:0}.shooting-star-a{top:20%;left:8%;animation:shoot 11s 2s ease-out infinite}.shooting-star-b{top:63%;left:72%;animation:shoot 14s 7s ease-out infinite;background:linear-gradient(90deg,transparent,#ff91e2,#fff,transparent)}
.space-planet{position:absolute;border-radius:50%;z-index:0;filter:saturate(1.12);box-shadow:inset -28px -22px 45px rgba(0,0,0,.45),inset 15px 10px 30px rgba(255,255,255,.16),0 0 45px rgba(110,231,255,.18)}.planet-a{width:92px;height:92px;right:5%;top:16%;background:radial-gradient(circle at 31% 28%,#d9ffff 0 4%,#5fc9df 17%,#3769a9 43%,#1a1747 76%);animation:floatPlanet 8s ease-in-out infinite}.planet-b{width:46px;height:46px;left:5%;top:57%;background:radial-gradient(circle at 33% 28%,#ffd1f3,#d75cae 25%,#563b9b 70%,#171536);box-shadow:inset -14px -10px 22px rgba(0,0,0,.5),0 0 30px rgba(255,91,214,.3);animation:floatPlanet 10s 2s ease-in-out infinite}.planet-ring{position:absolute;inset:30% -30%;border:1px solid rgba(110,231,255,.65);border-radius:50%;transform:rotate(-22deg);box-shadow:0 0 12px rgba(110,231,255,.3)}.planet-b .planet-ring{border-color:rgba(255,145,226,.55);inset:34% -42%}.planet-glow{position:absolute;inset:-30%;border-radius:50%;background:radial-gradient(circle,rgba(110,231,255,.22),transparent 68%);z-index:-1}.space-moon{position:absolute;width:26px;height:26px;right:18%;bottom:22%;border-radius:50%;background:radial-gradient(circle at 30% 26%,#eef7ff,#a6b5d4 32%,#536283 70%,#1a2240);box-shadow:0 0 20px rgba(173,215,255,.35);animation:moonFloat 9s ease-in-out infinite}.crater{position:absolute;border-radius:50%;background:rgba(40,55,91,.35)}.crater-a{width:6px;height:4px;left:7px;top:8px}.crater-b{width:4px;height:3px;left:15px;top:16px}.crater-c{width:3px;height:3px;left:7px;top:18px}
.space-orbit{position:absolute;border:1px solid rgba(110,231,255,.18);border-radius:50%;z-index:0}.orbit-a{width:360px;height:130px;right:-80px;top:26%;transform:rotate(-22deg);animation:orbitSpin 20s linear infinite}.orbit-b{width:250px;height:90px;left:-95px;bottom:20%;transform:rotate(28deg);border-color:rgba(255,91,214,.2);animation:orbitSpin 26s linear infinite reverse}.orbit-satellite{position:absolute;right:8%;top:-7px;color:#6ee7ff;font-size:10px;text-shadow:0 0 12px #6ee7ff;background:#08172f;padding:3px;border:1px solid #6ee7ff;transform:rotate(22deg)}.satellite-b{left:12%;right:auto;top:auto;bottom:-7px;color:#ff91e2;border-color:#ff91e2;background:#261133}
.space-constellation{position:absolute;left:10%;top:27%;width:140px;height:110px;opacity:.55}.space-constellation:before,.space-constellation:after{content:'';position:absolute;height:1px;background:linear-gradient(90deg,transparent,rgba(110,231,255,.65),transparent);transform-origin:left center}.space-constellation:before{width:155px;left:10px;top:45px;transform:rotate(-18deg)}.space-constellation:after{width:125px;left:37px;top:64px;transform:rotate(37deg)}.space-constellation b{position:absolute;width:5px;height:5px;border-radius:50%;background:#dffbff;box-shadow:0 0 10px #6ee7ff}.space-constellation b:nth-child(1){left:8px;top:48px}.space-constellation b:nth-child(2){left:51px;top:35px}.space-constellation b:nth-child(3){left:91px;top:57px}.space-constellation b:nth-child(4){left:35px;top:84px}.space-constellation b:nth-child(5){left:116px;top:81px}
.space-craft{position:absolute;right:32%;top:11%;width:36px;height:18px;border:1px solid rgba(213,239,255,.78);border-radius:52% 48% 42% 44%;background:linear-gradient(135deg,#d6f7ff,#6b8fd0 50%,#293069);box-shadow:0 0 20px rgba(110,231,255,.55);transform:rotate(-14deg);animation:craftCruise 17s ease-in-out infinite}.craft-window{position:absolute;width:8px;height:8px;border-radius:50%;left:13px;top:3px;background:#ff91e2;box-shadow:0 0 9px #ff91e2}.craft-wing{position:absolute;width:14px;height:5px;top:11px;background:#6ee7ff;border:1px solid #b9f5ff}.wing-left{left:-9px;transform:skewY(22deg)}.wing-right{right:-9px;transform:skewY(-22deg)}.craft-trail{position:absolute;right:34px;top:8px;width:40px;height:2px;background:linear-gradient(90deg,transparent,#ff91e2,#6ee7ff);filter:blur(1px)}
@keyframes twinkle{0%,100%{opacity:.25;transform:scale(.7)}50%{opacity:1;transform:scale(1.5)}}@keyframes spaceDrift{to{background-position:81px 73px,3px 129px,99px 37px}}@keyframes shoot{0%,75%{opacity:0;transform:translate(0,0) rotate(-28deg)}80%{opacity:1}100%{opacity:0;transform:translate(360px,190px) rotate(-28deg)}}@keyframes floatPlanet{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-16px) rotate(8deg)}}@keyframes moonFloat{0%,100%{transform:translate(0,0)}50%{transform:translate(-12px,-14px)}}@keyframes orbitSpin{to{transform:rotate(338deg) rotate(-22deg)}}@keyframes craftCruise{0%{transform:translate(0,0) rotate(-14deg)}45%{transform:translate(-110px,80px) rotate(-4deg)}100%{transform:translate(0,0) rotate(-14deg)}}
body>*:not(.space-decor){position:relative;z-index:2}.space-decor{z-index:1}.space-decor .space-orbit,.space-decor .space-planet,.space-decor .space-moon,.space-decor .space-craft,.space-decor .space-constellation{z-index:1}@media(max-width:700px){.planet-a{right:-20px;top:12%;transform:scale(.7)}.planet-b{left:-12px;top:63%;transform:scale(.75)}.space-craft{right:24%;top:9%;transform:scale(.72)}.orbit-a{right:-170px}.orbit-b{left:-170px}.space-constellation{left:4%;top:31%;transform:scale(.72)}}@media(prefers-reduced-motion:reduce){.space-decor *,.space-decor:before{animation:none!important}}
</style>
<style id="payment-premium-space-fixes">
/* Final premium space checkout theme; retain white QR canvas for UPI scan reliability. */
html{min-height:100%;background:#020511}
body{position:relative;display:grid!important;place-items:center!important;min-height:100vh;min-height:100svh;height:auto!important;padding:clamp(14px,3vh,28px)!important;overflow-x:hidden!important;overflow-y:auto!important;background:radial-gradient(ellipse at 15% 10%,rgba(110,231,255,.18),transparent 30%),radial-gradient(ellipse at 86% 18%,rgba(139,124,255,.24),transparent 34%),radial-gradient(ellipse at 54% 100%,rgba(255,91,214,.13),transparent 34%),#020511!important;color:#eff7ff!important;isolation:isolate}
body:before{content:"";position:fixed;inset:0;z-index:0;pointer-events:none;background-image:radial-gradient(circle,rgba(255,255,255,.72) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.56) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(255,145,226,.42) 0 1px,transparent 1.5px);background-size:131px 149px,211px 191px,307px 283px;background-position:17px 23px,83px 57px,41px 121px;opacity:.38}
.orb-1{width:min(500px,75vw)!important;height:min(500px,75vw)!important;background:radial-gradient(circle,rgba(83,91,255,.23),transparent 70%)!important;filter:blur(70px)!important;top:-180px!important}
.orb-2{background:radial-gradient(circle,rgba(0,217,255,.16),transparent 70%)!important;filter:blur(72px)!important}
.card{position:relative!important;z-index:1!important;width:min(440px,calc(100% - 20px))!important;max-width:440px!important;margin:auto!important;border:1px solid rgba(110,231,255,.3)!important;border-radius:28px!important;background:linear-gradient(145deg,rgba(10,26,59,.97),rgba(3,8,25,.985))!important;box-shadow:0 30px 100px rgba(0,0,0,.68),0 0 72px rgba(83,91,255,.18),inset 0 1px rgba(255,255,255,.06)!important;backdrop-filter:blur(24px)!important;overflow:hidden!important}
.card:before{content:""!important;position:absolute!important;inset:-42%!important;z-index:0!important;pointer-events:none!important;background:conic-gradient(from 180deg,rgba(110,231,255,.17),rgba(139,124,255,.18),rgba(255,91,214,.12),rgba(110,231,255,.17))!important;filter:blur(52px)!important;opacity:.7!important;animation:spaceCheckoutGlow 16s linear infinite!important}
.card:after{content:""!important;position:absolute!important;inset:1px!important;z-index:0!important;pointer-events:none!important;border-radius:27px!important;background:linear-gradient(145deg,rgba(12,31,68,.97),rgba(3,8,25,.99) 72%)!important}
.card>*{position:relative;z-index:1}
@keyframes spaceCheckoutGlow{to{transform:rotate(360deg)}}
.card-top{padding:20px 24px 16px!important;border-bottom-color:rgba(168,213,255,.16)!important;background:linear-gradient(110deg,rgba(110,231,255,.08),rgba(139,124,255,.07),rgba(255,91,214,.05))!important}
.brand-logo{width:40px!important;height:40px!important;border-radius:13px!important;box-shadow:0 0 26px rgba(110,231,255,.22),0 0 20px rgba(139,124,255,.22)!important}
.brand-name{color:#f3f8ff!important;letter-spacing:.035em!important}
.secure-badge{border-color:rgba(110,231,255,.3)!important;background:rgba(110,231,255,.08)!important;color:#a8f4ff!important}
.secure-dot{background:#55eec5!important;box-shadow:0 0 12px rgba(85,238,197,.7)!important}
.amount-section{padding:22px 24px 15px!important;text-align:center!important}
.amount-label,.amount-inr,.meta-label,.timer-label,.upi-label,.scan-hint{color:#91a9c6!important}
.amount-value{background:linear-gradient(100deg,#fff 12%,#6ee7ff 46%,#b8a4ff 72%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 28px rgba(110,231,255,.16)!important;letter-spacing:-.085em!important}
.amount-currency{color:#6ee7ff!important}
.upi-apps{padding:14px 24px!important;border-top:1px solid rgba(168,213,255,.12)!important;border-bottom:1px solid rgba(168,213,255,.16)!important}
.upi-icon{border:1px solid rgba(168,213,255,.2)!important;box-shadow:0 5px 18px rgba(0,0,0,.24)!important}
.upi-more{background:rgba(110,231,255,.08)!important;color:#9defff!important}
.qr-section{padding:22px 24px 18px!important}
.qr-frame{padding:13px!important;border:1px solid rgba(110,231,255,.65)!important;border-radius:21px!important;background:#fff!important;box-shadow:0 0 0 7px rgba(110,231,255,.055),0 0 42px rgba(83,91,255,.24),0 20px 50px rgba(0,0,0,.48)!important;animation:spaceQrGlow 4s ease-in-out infinite!important}
.qr-frame img{width:210px!important;height:210px!important;border-radius:5px!important}
.qr-corner{border-color:#ff91e2!important}
.qr-center-logo{background:#090716!important}
.scan-hint{margin-top:15px!important}
.scan-hint span{color:#9defff!important}
@keyframes spaceQrGlow{50%{box-shadow:0 0 0 2px rgba(255,145,226,.62),0 0 0 9px rgba(255,145,226,.045),0 23px 56px rgba(0,0,0,.5),0 0 50px rgba(110,231,255,.25)}}
.meta-row{padding:0 22px 16px!important;gap:10px!important}
.order-id-box,.timer-box{padding:10px 12px!important;border:1px solid rgba(168,213,255,.16)!important;border-radius:13px!important;background:rgba(4,12,34,.62)!important}
.order-id-val{color:#cce8ff!important}
.timer-val{color:#6ee7ff!important;text-shadow:0 0 16px rgba(110,231,255,.4)!important}
.status-bar{margin:0 22px 18px!important;border-color:rgba(110,231,255,.19)!important;border-radius:14px!important;background:linear-gradient(100deg,rgba(110,231,255,.08),rgba(139,124,255,.08),rgba(255,91,214,.045))!important;box-shadow:inset 0 1px rgba(255,255,255,.04)!important}
.status-text{color:#c4d7f0!important}
.spinner{border-color:rgba(168,213,255,.2)!important;border-top-color:#6ee7ff!important}
.card-footer{padding:13px 22px 18px!important;border-top-color:rgba(168,213,255,.14)!important}
.footer-lock{color:#6ee7ff!important}
.footer-text{color:#91a9c6!important}
.success-overlay{padding:clamp(14px,3vh,28px)!important;overflow-x:hidden!important;overflow-y:auto!important;background:radial-gradient(ellipse at 50% 12%,rgba(83,91,255,.28),transparent 34%),radial-gradient(ellipse at 12% 82%,rgba(110,231,255,.12),transparent 32%),radial-gradient(ellipse at 92% 74%,rgba(255,91,214,.12),transparent 30%),rgba(2,5,17,.96)!important;backdrop-filter:blur(18px)!important}
.success-overlay .success-card{width:min(520px,100%)!important;max-width:520px!important;padding:clamp(22px,4vh,32px) clamp(18px,4vw,30px)!important;border:1px solid rgba(110,231,255,.36)!important;border-radius:28px!important;background:linear-gradient(150deg,rgba(10,28,63,.99),rgba(4,9,27,.99) 78%)!important;box-shadow:0 28px 100px rgba(0,0,0,.76),0 0 76px rgba(83,91,255,.2)!important;color:#eff7ff!important}
.success-overlay .success-card:before{content:""!important}
.success-overlay .success-card:after{border-color:rgba(110,231,255,.24)!important;box-shadow:0 0 55px rgba(110,231,255,.16)!important}
.success-overlay .success-topline{color:#9defff!important}
.success-overlay .success-ring-outer{background:conic-gradient(from 20deg,#6ee7ff,#8b7cff,#ff91e2,#50f2c0,#6ee7ff)!important;box-shadow:0 0 28px rgba(110,231,255,.25)}
.success-overlay .success-icon-circle{background:radial-gradient(circle at 35% 20%,#80edff,#5545c8 55%,#21154c)!important;box-shadow:inset 0 1px rgba(255,255,255,.4),0 0 0 8px rgba(110,231,255,.1),0 16px 38px rgba(88,68,225,.4)!important}
.success-overlay .success-badge{border-color:rgba(80,242,192,.3)!important;background:rgba(80,242,192,.08)!important;color:#8ff7d3!important}
.success-overlay .success-title{background:linear-gradient(100deg,#fff,#b9dfff 45%,#ffb0e8)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 24px rgba(110,231,255,.13)!important}
.success-overlay .success-sub{color:#b3c2da!important}
.success-overlay .success-details{border-color:rgba(110,231,255,.2)!important;background:rgba(3,10,29,.68)!important;box-shadow:inset 0 0 26px rgba(110,231,255,.035),0 0 22px rgba(83,91,255,.09)!important}
.success-overlay .success-details .success-detail:first-child strong{color:#6ee7ff!important;text-shadow:0 0 20px rgba(110,231,255,.22)!important}
.success-overlay .success-details .success-detail span,.success-overlay .success-meta-item span{color:#91a9c6!important}
.success-overlay .success-meta-item{border-color:rgba(168,213,255,.17)!important;background:rgba(4,12,34,.65)!important}
.success-overlay .success-meta-item strong{color:#e4efff!important}
.success-overlay .success-brand{border-color:rgba(168,213,255,.2)!important;background:rgba(4,12,34,.75)!important;color:#cce8ff!important}
.success-overlay .success-brand-mark{border-color:rgba(110,231,255,.4)!important;background:linear-gradient(145deg,#5142be,#173c62)!important;box-shadow:0 0 20px rgba(110,231,255,.18)!important}
.success-overlay .success-brand em{color:#6ee7ff!important}
.success-overlay .success-brand small{color:#91a9c6!important}
@media(max-width:520px){
 body{padding:12px!important;place-items:start center!important}
 .card{width:min(440px,100%)!important;border-radius:23px!important}
 .card-top{padding:16px 17px 13px!important}
 .amount-section{padding:19px 16px 13px!important}
 .amount-value{font-size:clamp(2.6rem,13vw,3.1rem)!important}
 .upi-apps{padding:12px 16px!important;gap:7px!important}
 .upi-label{margin-right:auto!important}
 .qr-section{padding:19px 16px 16px!important}
 .qr-frame{padding:11px!important;border-radius:18px!important}
 .qr-frame img{width:min(200px,58vw)!important;height:min(200px,58vw)!important}
 .qr-center-logo{width:40px!important;height:40px!important}
 .meta-row{padding:0 15px 14px!important}
 .status-bar{margin:0 15px 16px!important;padding:11px 12px!important}
 .card-footer{padding:12px 13px 16px!important}
 .footer-text{font-size:.63rem!important;text-align:center}
}
@media(prefers-reduced-motion:reduce){.card,.card:before,.qr-frame,.success-overlay *,.orb{animation:none!important;transition:none!important}}

</style>
<style id="payment-received-cosmic-scene">
/* Standalone payment-received page: make its existing space scene unmistakable and keep the receipt foreground readable. */
.space-decor{position:fixed!important;inset:0!important;z-index:1!important;overflow:hidden!important;pointer-events:none!important;opacity:1!important}
.space-decor:before{opacity:.72!important;background-size:115px 127px,187px 173px,271px 251px!important}
.space-decor:after{z-index:2!important;background:radial-gradient(ellipse at 50% 48%,transparent 0 34%,rgba(1,4,18,.18) 66%,rgba(1,3,13,.52) 100%)!important}
.space-decor .starfield{z-index:1!important;opacity:.9!important}
.space-decor .shooting-star{z-index:2!important;opacity:0;filter:drop-shadow(0 0 6px rgba(110,231,255,.7))}
.space-decor .space-planet{z-index:2!important;opacity:.95!important;filter:saturate(1.2) drop-shadow(0 0 24px rgba(110,231,255,.22))!important}
.space-decor .planet-a{width:clamp(104px,10vw,148px)!important;height:clamp(104px,10vw,148px)!important;right:8%!important;top:13%!important}
.space-decor .planet-b{width:clamp(58px,6vw,82px)!important;height:clamp(58px,6vw,82px)!important;left:8%!important;top:auto!important;bottom:12%!important}
.space-decor .space-moon{z-index:2!important;width:34px!important;height:34px!important;right:24%!important;bottom:20%!important}
.space-decor .space-orbit{z-index:1!important;opacity:.76!important}
.space-decor .orbit-a{width:min(560px,48vw)!important;height:188px!important;right:-90px!important;top:23%!important;border-color:rgba(110,231,255,.3)!important}
.space-decor .orbit-b{width:min(400px,40vw)!important;height:144px!important;left:-100px!important;bottom:18%!important;border-color:rgba(255,145,226,.23)!important}
.space-decor .space-constellation{z-index:2!important;opacity:.78!important;left:13%!important;top:23%!important}
.space-decor .space-craft{z-index:3!important;right:34%!important;top:13%!important;filter:drop-shadow(0 0 12px rgba(110,231,255,.55))!important}
.success-card{position:relative!important;z-index:4!important;width:min(520px,calc(100vw - 32px))!important;max-width:520px!important;padding:clamp(36px,6vh,58px) clamp(24px,5vw,48px) clamp(30px,5vh,42px)!important;border:1px solid rgba(110,231,255,.42)!important;border-radius:32px!important;background:radial-gradient(ellipse at 50% 0%,rgba(83,91,255,.23),transparent 54%),linear-gradient(150deg,rgba(13,31,68,.96),rgba(3,8,25,.985) 76%)!important;box-shadow:0 0 0 1px rgba(110,231,255,.06),0 32px 110px rgba(0,0,0,.78),0 0 80px rgba(83,91,255,.2)!important;backdrop-filter:blur(22px)!important}
.success-card>*{position:relative;z-index:1}
.success-card:before{content:'PAYMENT RECEIVED'!important;top:21px!important;color:#9defff!important;font-size:.61rem!important;letter-spacing:.2em!important;text-shadow:0 0 16px rgba(110,231,255,.3)!important}
.success-card:after{content:''!important;position:absolute!important;z-index:0!important;top:-168px!important;right:-174px!important;width:315px!important;height:315px!important;border:1px solid rgba(110,231,255,.24)!important;border-radius:50%!important;box-shadow:0 0 36px rgba(110,231,255,.1),0 0 0 24px rgba(139,124,255,.035),0 0 0 54px rgba(255,91,214,.025)!important;pointer-events:none!important}
.success-ring{filter:drop-shadow(0 0 24px rgba(110,231,255,.3))!important}
.success-ring:before{background:conic-gradient(from 40deg,#6ee7ff,#8b7cff,#ff91e2,#6ee7ff)!important;opacity:.82!important;animation:ring 4s linear infinite!important}
.success-ring:after{background:radial-gradient(circle at 35% 25%,#b9f7ff,#5676df 52%,#2a1c69)!important;box-shadow:0 0 0 8px rgba(110,231,255,.09),0 12px 35px rgba(83,91,255,.4)!important}
.verified{border-color:rgba(80,242,192,.32)!important;background:rgba(80,242,192,.08)!important;color:#9af5d7!important;box-shadow:0 0 22px rgba(80,242,192,.08)!important}
.success-title{margin-top:20px!important;color:#f4fbff!important;background:linear-gradient(100deg,#fff 8%,#8cecff 49%,#d0b8ff 75%,#ffb0e8)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 28px rgba(110,231,255,.14)!important}
.success-copy{color:#b4c5df!important}
.divider{background:linear-gradient(90deg,transparent,#6ee7ff,#8b7cff,#ff91e2,transparent)!important;box-shadow:0 0 18px rgba(110,231,255,.2)!important}
.brand{color:#b9cae4!important}
.brand img{border-color:rgba(110,231,255,.62)!important;box-shadow:0 0 24px rgba(110,231,255,.2)!important}
@media(max-width:700px){
 .space-decor .planet-a{width:76px!important;height:76px!important;right:-10px!important;top:10%!important}
 .space-decor .planet-b{width:54px!important;height:54px!important;left:-8px!important;bottom:9%!important}
 .space-decor .space-moon{right:10%!important;bottom:26%!important}
 .space-decor .space-craft{right:26%!important;top:8%!important;transform:scale(.8)!important}
 .space-decor .orbit-a{right:-210px!important;width:360px!important}
 .space-decor .orbit-b{left:-210px!important;width:320px!important}
 .space-decor .space-constellation{left:5%!important;top:25%!important;transform:scale(.78)!important}
 .success-card{padding:42px 22px 31px!important;border-radius:26px!important}
 .success-title{font-size:clamp(1.9rem,9vw,2.4rem)!important}
 .success-copy{font-size:.84rem!important}
}
@media(prefers-reduced-motion:reduce){.space-decor *,.space-decor:before,.success-ring:before{animation:none!important}}

</style>
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261017">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&display=swap" rel="stylesheet">
<style id="zentro-ultra-paid-v4">
@property --zxa{syntax:'<angle>';inherits:false;initial-value:0deg}
@keyframes zxspin{to{--zxa:360deg}}
@keyframes zxrise{from{opacity:0;transform:translate3d(0,26px,0) scale(.97)}to{opacity:1;transform:none}}
@keyframes zxripple{0%{opacity:.8;transform:scale(.8)}100%{opacity:0;transform:scale(1.85)}}
@keyframes zxdraw{to{stroke-dashoffset:0}}
@keyframes zxholo{to{transform:translateX(420%) skewX(-14deg)}}
html body main.success-card{position:relative!important;width:min(440px,calc(100vw - 28px))!important;max-width:440px!important;padding:40px 26px 24px!important;border:0!important;border-radius:32px!important;background:linear-gradient(160deg,rgba(14,24,62,.92),rgba(4,8,26,.97) 72%)!important;box-shadow:0 40px 130px rgba(0,0,0,.78),0 0 100px rgba(80,242,192,.14),0 0 80px rgba(88,76,255,.22),inset 0 1px 0 rgba(255,255,255,.09)!important;overflow:hidden!important;text-align:center!important;animation:zxrise .9s cubic-bezier(.2,.85,.25,1) both!important}
html body main.success-card:before{content:''!important;position:absolute!important;inset:0!important;top:0!important;left:0!important;right:0!important;z-index:6!important;border-radius:inherit!important;padding:1.5px!important;pointer-events:none!important;background:conic-gradient(from var(--zxa),rgba(80,242,192,0) 0 50%,#50f2c0 66%,#6ee7ff 78%,#8b7cff 88%,#ff5bd6 95%,rgba(255,91,214,0))!important;-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0)!important;-webkit-mask-composite:xor!important;mask-composite:exclude!important;animation:zxspin 6s linear infinite!important;text-shadow:none!important;font-size:0!important}
html body main.success-card:after{content:''!important;position:absolute!important;left:-30%!important;top:0!important;right:auto!important;width:60%!important;height:100%!important;z-index:5!important;border:0!important;border-radius:0!important;background:linear-gradient(105deg,transparent,rgba(255,255,255,.12),transparent)!important;box-shadow:none!important;transform:translateX(-60%) skewX(-14deg);animation:zxholo 1.6s .5s ease-out 1 both;pointer-events:none}
html body main.success-card>*{position:relative;z-index:2}
html body main.success-card .success-ring{width:116px!important;height:116px!important;margin:6px auto 24px!important;position:relative!important;filter:none!important;overflow:visible!important}
html body main.success-card .success-ring:before{content:''!important;position:absolute!important;inset:-7px!important;border-radius:50%!important;background:conic-gradient(from 0deg,#50f2c0,#6ee7ff,#8b7cff,#ff5bd6,#50f2c0)!important;opacity:.9!important;filter:none!important;animation:zxrot 6s linear infinite!important;-webkit-mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));box-shadow:0 0 34px rgba(80,242,192,.4)}
@keyframes zxrot{to{transform:rotate(360deg)}}
html body main.success-card .success-ring:after{content:''!important;position:absolute!important;inset:10px!important;border-radius:50%!important;border:1px solid rgba(255,255,255,.4)!important;background:radial-gradient(circle at 32% 24%,#b4ffe6,#1ccf95 46%,#06594f)!important;box-shadow:inset 0 2px 0 rgba(255,255,255,.5),0 0 0 8px rgba(80,242,192,.1),0 16px 40px rgba(20,200,150,.5)!important;font-size:0!important}
html body main.success-card .success-ring svg{position:absolute;inset:0;margin:auto;width:48px;height:48px;z-index:3;stroke:#fff;stroke-width:3;fill:none;stroke-linecap:round;stroke-linejoin:round}
html body main.success-card .success-ring svg polyline{stroke-dasharray:24;stroke-dashoffset:24;animation:zxdraw .55s .55s cubic-bezier(.6,.1,.3,1) forwards}
html body main.success-card .success-ring i{position:absolute;inset:0;border-radius:50%;border:2px solid rgba(80,242,192,.55);opacity:0;animation:zxripple 2.4s .7s ease-out infinite}
html body main.success-card .success-ring i+i{animation-delay:1.5s;border-color:rgba(110,231,255,.5)}
html body main.success-card .verified{padding:7px 14px!important;border:1px solid rgba(80,242,192,.4)!important;background:rgba(80,242,192,.1)!important;color:#8ff7d3!important;font:700 .62rem 'DM Mono',monospace!important;letter-spacing:.18em!important}
html body main.success-card .success-title{margin:16px 0 10px!important;font:800 clamp(2.1rem,9vw,2.8rem)/1.05 'Sora','Plus Jakarta Sans',sans-serif!important;letter-spacing:-.05em!important;background:linear-gradient(100deg,#fff 12%,#a8f7de 48%,#9defff 72%,#ffb8ec)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important}
html body main.success-card .success-copy{max-width:310px!important;color:#a9bddb!important;font-size:.86rem!important}
html body main.success-card .divider{width:100%!important;height:0!important;margin:24px 0 16px!important;border-top:2px dashed rgba(160,200,255,.26)!important;background:none!important;border-radius:0!important}
html body main.success-card .brand{justify-content:center!important;padding:11px 13px!important;border:1px solid rgba(160,200,255,.14)!important;border-radius:16px!important;background:rgba(4,10,30,.6)!important;color:#9fb6d6!important}
html body main.success-card .brand img{border:0!important;border-radius:9px!important}
@media(prefers-reduced-motion:reduce){html body main.success-card,html body main.success-card *,html body main.success-card:before,html body main.success-card:after{animation:none!important}html body main.success-card .success-ring svg polyline{stroke-dashoffset:0}}

html body main.success-card:before{content:none!important;display:none!important}
html body main.success-card{border:1.5px solid transparent!important;background:linear-gradient(160deg,#0e1840,#050a1e 74%) padding-box,conic-gradient(from var(--zxa),rgba(80,242,192,.14) 0 52%,#50f2c0 68%,#8b7cff 82%,#ff5bd6 93%,rgba(80,242,192,.14)) border-box!important;animation:zxrise .9s cubic-bezier(.2,.85,.25,1) both,zxspin 6s linear infinite!important}

</style>
</head><body><div class="space-decor" aria-hidden="true">
  <i class="starfield starfield-a"></i><i class="starfield starfield-b"></i><i class="starfield starfield-c"></i>
  <i class="shooting-star shooting-star-a"></i><i class="shooting-star shooting-star-b"></i>
  <div class="space-planet planet-a"><span class="planet-ring"></span><span class="planet-glow"></span></div>
  <div class="space-planet planet-b"><span class="planet-ring"></span></div>
  <div class="space-moon"><span class="crater crater-a"></span><span class="crater crater-b"></span><span class="crater crater-c"></span></div>
  <div class="space-orbit orbit-a"><span class="orbit-satellite">◆</span></div>
  <div class="space-orbit orbit-b"><span class="orbit-satellite satellite-b">●</span></div>
  <div class="space-constellation"><b></b><b></b><b></b><b></b><b></b></div>
  <div class="space-craft"><span class="craft-window"></span><span class="craft-wing wing-left"></span><span class="craft-wing wing-right"></span><span class="craft-trail"></span></div>
</div><main class="success-card"><div class="success-ring"><i></i><i></i><svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg></div><div class="verified">✓ &nbsp; Verified</div><h1 class="success-title">Payment received.</h1><p class="success-copy">Your payment has been confirmed and securely recorded.<br>You can safely close this window.</p><div class="divider"></div><div class="brand"><img src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY"><span>ZENTRO PAY GATEWAY · SECURE CHECKOUT</span></div></main></body></html>
HTML);
    }
}

// Session caching to prevent QR reset on page reload
$session_key = "zentro_order_" . ($slug ? "slug_$slug" : "api_{$upi}_{$amount}");

if (isset($_SESSION[$session_key]) && time() < ($_SESSION[$session_key]['expires_at'] ?? 0)) {
    $data     = $_SESSION[$session_key]['data'];
    $timeLeft = $_SESSION[$session_key]['expires_at'] - time();
} else {
    // Generate order via api.php logic (same server, no HTTP)
    if (!isset($db)) $db = get_db();

    if ($order_id_get && (!isset($_GET['action']) || $_GET['action'] !== 'verify')) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE order_id = ?");
        $stmt->execute([$order_id_get]);
        $existing = $stmt->fetch();
        
        if (!$existing) die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff;background:#000;height:100vh'><h2>Invalid Order</h2></div><style>body{background:#000}</style>");
        if ($existing['status'] !== 'pending') die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff;background:#000;height:100vh'><h2>Order already processed</h2></div><style>body{background:#000}</style>");
        if (strtotime($existing['expires_at']) < time()) die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff;background:#000;height:100vh'><h2>Order Expired</h2></div><style>body{background:#000}</style>");

        $order_id = $existing['order_id'];
        $created_dt = strtotime($existing['created_at']);
        $expires_dt = strtotime($existing['expires_at']);
        $amt = $existing['amount'];
        $upi_id = $existing['upi_id'];
        
        if (!$redirect_url && !empty($existing['redirect_url'])) {
            $redirect_url = $existing['redirect_url'];
        }

        $qr_url = zentro_qr_url($db, $existing['user_id'] ?? $link['user_id'], $upi_id, $order_id, $amt);

        $data = [
            "status" => "success",
            "data"   => [
                "order_id"       => $order_id,
                "qr_url"         => $qr_url,
                "upi_id"         => $upi_id,
                "amount"         => (string)$amt,
                "created_at_ist" => date("d-m-Y H:i:s", $created_dt),
                "expires_at_ist" => date("d-m-Y H:i:s", $expires_dt)
            ]
        ];
    } else if ($slug) {
        // Payment link flow
        $stmt = $db->prepare("SELECT * FROM payment_links WHERE slug = ?");
        $stmt->execute([$slug]);
        $link = $stmt->fetch();

        if (!$link) die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff;background:#000;height:100vh'><h2>Link Not Found</h2><p>This payment link does not exist.</p></div><style>body{background:#000}</style>");
        if ($link['status'] !== 'active') die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff'><h2>Link Inactive</h2><p>This payment link is no longer active.</p></div><style>body{background:#000}</style>");
        if ($link['expires_at'] && strtotime($link['expires_at']) < time()) die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff'><h2>Link Expired</h2></div><style>body{background:#000}</style>");

        $stmt = $db->prepare("SELECT * FROM api_users WHERE user_id = ? AND status = 'active'");
        $stmt->execute([$link['user_id']]);
        $api_user = $stmt->fetch();

        if (!$api_user) die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff'><h2>Setup Required</h2><p>Seller has not connected a ZENTRO merchant account yet.</p></div><style>body{background:#000}</style>");

        $stmt = $db->prepare("SELECT username FROM users WHERE id = ?");
        $stmt->execute([$link['user_id']]);
        $user_row = $stmt->fetch();

        $upi_id = !empty($link['merchant_upi']) ? strtolower(trim($link['merchant_upi'])) : (!empty($api_user['fampay_upi']) ? $api_user['fampay_upi'] : ($user_row['username'] . "@upi"));

        // Reuse existing pending order for this slug (multi-device fix)
        $stmt = $db->prepare("SELECT * FROM orders WHERE slug = ? AND status = 'pending' AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$slug]);
        $existing = $stmt->fetch();

        if ($existing) {
            $order_id   = $existing['order_id'];
            $created_dt = strtotime($existing['created_at']);
            $expires_dt = strtotime($existing['expires_at']);
            $amt        = $existing['amount'];
            if (!$redirect_url && !empty($existing['redirect_url'])) $redirect_url = $existing['redirect_url'];
        } else {
            $quotaState = get_user_quota_state($db, $link['user_id']);
            if (!$quotaState['can_create']) {
                die("<div style='font-family:sans-serif;text-align:center;margin:50px auto;max-width:520px;color:#fff'><h2>Monthly quota unavailable</h2><p>Your plan has expired or its successful-transaction limit is used. Select a monthly plan from the dashboard to continue.</p></div><style>body{background:#000}</style>");
            }
            $order_id   = "ZENTRO" . date("YmdHis") . strtoupper(bin2hex(random_bytes(2)));
            $created_dt = time();
            $expires_dt = $created_dt + 600;
            
            $originalAmount = (float)$link['amount'];
            $amt = zentro_unique_payment_amount($db, $link['user_id'], $upi_id, $originalAmount);
            
            if (!$redirect_url && !empty($link['redirect_url'])) $redirect_url = $link['redirect_url'];

            try {
                $db->prepare("INSERT INTO orders (order_id, user_id, upi_id, amount, created_at, expires_at, slug, redirect_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                   ->execute([$order_id, $link['user_id'], $upi_id, $amt, date("Y-m-d H:i:s", $created_dt), date("Y-m-d H:i:s", $expires_dt), $slug, $redirect_url ?: null]);
            } catch (Exception $e) {
                die("Database Error in Orders Insert (Link Flow): " . $e->getMessage());
            }
        }

        $qr_url = zentro_qr_url($db, $existing['user_id'] ?? $link['user_id'], $upi_id, $order_id, $amt);

        $data = [
            "status" => "success",
            "data"   => [
                "order_id"       => $order_id,
                "qr_url"         => $qr_url,
                "upi_id"         => $upi_id,
                "amount"         => (string)$amt,
                "created_at_ist" => date("d-m-Y H:i:s", $created_dt),
                "expires_at_ist" => date("d-m-Y H:i:s", $expires_dt)
            ]
        ];

    } else {
        // Direct API key flow
        $stmt = $db->prepare("SELECT * FROM api_users WHERE api_key = ? AND status = 'active'");
        $stmt->execute([$API_KEY]);
        $api_user = $stmt->fetch();

        if (!$api_user) die("<div style='font-family:sans-serif;text-align:center;margin-top:50px;color:#fff'><h2>Invalid API Key</h2></div><style>body{background:#000}</style>");

        $quotaState = get_user_quota_state($db, $api_user['user_id']);
        if (!$quotaState['can_create']) {
            die("<div style='font-family:sans-serif;text-align:center;margin:50px auto;max-width:520px;color:#fff'><h2>Monthly quota unavailable</h2><p>This account's plan expired or used its successful-transaction limit. Please choose a monthly plan in the dashboard.</p></div><style>body{background:#000}</style>");
        }

        $order_id   = "ZENTRO" . date("YmdHis") . strtoupper(bin2hex(random_bytes(2)));
        $created_dt = time();
        $expires_dt = $created_dt + 600;

        $originalAmount = (float)$amount;
        $amt = zentro_unique_payment_amount($db, $api_user['user_id'], $upi, $originalAmount);

        try {
            $db->prepare("INSERT INTO orders (order_id, user_id, upi_id, amount, created_at, expires_at, redirect_url) VALUES (?, ?, ?, ?, ?, ?, ?)")
               ->execute([$order_id, $api_user['user_id'], $upi, $amt, date("Y-m-d H:i:s", $created_dt), date("Y-m-d H:i:s", $expires_dt), $redirect_url ?: null]);
        } catch (Exception $e) {
            die("Database Error in Orders Insert (API Flow): " . $e->getMessage());
        }

        $qr_url = zentro_qr_url($db, $api_user['user_id'], $upi, $order_id, $amt);

        $data = [
            "status" => "success",
            "data"   => [
                "order_id"       => $order_id,
                "qr_url"         => $qr_url,
                "upi_id"         => $upi,
                "amount"         => (string)$amount,
                "created_at_ist" => date("d-m-Y H:i:s", $created_dt),
                "expires_at_ist" => date("d-m-Y H:i:s", $expires_dt)
            ]
        ];
    }

    $_SESSION[$session_key] = ['data' => $data, 'expires_at' => $expires_dt];
    $timeLeft = $expires_dt - time();
}

$order_id      = $data['data']['order_id'];
$qr_url        = $data['data']['qr_url'];
$created_at    = $data['data']['created_at_ist'];
$expires_at    = $data['data']['expires_at_ist'];
$display_amount = $data['data']['amount'];

$anti_tamper_token = bin2hex(random_bytes(16));
$_SESSION['tamper_token_' . $order_id] = $anti_tamper_token;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment — ₹<?php echo htmlspecialchars($display_amount); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange: #f5a623;
            --orange-light: #facc15;
            --orange-glow: rgba(245,166,35,0.25);
            --bg: #050505;
            --card: rgba(13,13,13,0.85);
            --border: rgba(255,255,255,0.07);
            --text: #f1f5f9;
            --muted: #64748b;
            --success-green: #22c55e;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            font-family: 'Outfit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            overflow: hidden;
        }

        /* Animated background orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(245,166,35,0.15), transparent 70%);
            top: -150px; left: 50%; transform: translateX(-50%);
            animation: orb-float 8s ease-in-out infinite;
        }
        .orb-2 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(168,85,247,0.08), transparent 70%);
            bottom: -100px; right: -100px;
            animation: orb-float 10s ease-in-out infinite reverse;
        }
        @keyframes orb-float { 0%,100%{transform:translateX(-50%) scale(1)} 50%{transform:translateX(-50%) scale(1.1)} }

        /* Card */
        .card {
            position: relative;
            z-index: 1;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 0;
            width: 100%;
            max-width: 380px;
            box-shadow:
                0 0 0 1px rgba(245,166,35,0.05),
                0 40px 80px rgba(0,0,0,0.7),
                inset 0 1px 0 rgba(255,255,255,0.05);
            backdrop-filter: blur(24px);
            overflow: hidden;
            animation: card-in 0.5s cubic-bezier(0.34,1.56,0.64,1);
        }
        @keyframes card-in { from{opacity:0;transform:translateY(30px) scale(0.97)} to{opacity:1;transform:translateY(0) scale(1)} }

        /* Card top bar */
        .card-top {
            background: linear-gradient(135deg, rgba(245,166,35,0.12), rgba(245,166,35,0.03));
            border-bottom: 1px solid var(--border);
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand { display: flex; align-items: center; gap: 8px; }
        .brand-logo {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, #f5a623, #facc15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(245,166,35,0.3);
        }
        .brand-name { font-size: 0.95rem; font-weight: 700; color: var(--text); }
        .secure-badge {
            display: flex; align-items: center; gap: 5px;
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.2);
            padding: 4px 10px;
            border-radius: 100px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #4ade80;
        }
        .secure-dot { width: 6px; height: 6px; background: #22c55e; border-radius: 50%; animation: blink 2s ease-in-out infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* Amount section */
        .amount-section { padding: 24px 24px 0; }
        .amount-label { font-size: 0.72rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .amount-value {
            font-size: 3rem;
            font-weight: 900;
            color: var(--text);
            line-height: 1;
            letter-spacing: -2px;
        }
        .amount-currency { font-size: 1.4rem; font-weight: 600; color: var(--orange); vertical-align: super; letter-spacing: 0; margin-right: 2px; }
        .amount-inr { font-size: 0.75rem; font-weight: 600; color: var(--muted); margin-top: 4px; letter-spacing: 0.5px; }

        /* UPI app icons */
        .upi-apps {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
        }
        .upi-label { font-size: 0.72rem; color: var(--muted); font-weight: 500; margin-right: 4px; }
        .upi-icon {
            width: 28px; height: 28px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .upi-gpay { background: #fff; color: #1a73e8; }
        .upi-phonepe { background: #5f259f; color: #fff; }
        .upi-paytm { background: #00BAF2; color: #fff; }
        .upi-more { background: rgba(255,255,255,0.06); color: var(--muted); font-size: 0.7rem; font-weight: 600; }

        /* QR section */
        .qr-section { padding: 20px 24px; display: flex; flex-direction: column; align-items: center; }
        .qr-frame {
            position: relative;
            background: #fff;
            border-radius: 20px;
            padding: 14px;
            box-shadow:
                0 0 0 1px rgba(245,166,35,0.15),
                0 20px 40px rgba(0,0,0,0.4);
            animation: qr-pulse 3s ease-in-out infinite;
        }
        @keyframes qr-pulse {
            0%,100%{ box-shadow: 0 0 0 1px rgba(245,166,35,0.15), 0 20px 40px rgba(0,0,0,0.4); }
            50%{ box-shadow: 0 0 0 3px rgba(245,166,35,0.25), 0 20px 40px rgba(0,0,0,0.4), 0 0 30px rgba(245,166,35,0.1); }
        }
        .qr-frame img { display: block; width: 210px; height: 210px; border-radius: 8px; }
        .qr-center-logo { position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); width:44px; height:44px; display:grid; place-items:center; border:5px solid #fff; border-radius:13px; background:linear-gradient(135deg,#a855f7 0%,#ff3cac 58%,#00d9ff 100%); box-shadow:0 0 0 2px rgba(8,5,25,.28),0 8px 24px rgba(168,85,247,.48); color:#fff; font-size:22px; line-height:1; z-index:3; text-shadow:0 1px 2px rgba(0,0,0,.35); }
        .qr-center-logo::after { content:'⚡'; transform:translateY(-1px); }

        /* Corner decorations */
        .qr-corner {
            position: absolute;
            width: 20px; height: 20px;
            border-color: var(--orange);
            border-style: solid;
        }
        .qr-corner.tl { top: 6px; left: 6px; border-width: 2px 0 0 2px; border-radius: 4px 0 0 0; }
        .qr-corner.tr { top: 6px; right: 6px; border-width: 2px 2px 0 0; border-radius: 0 4px 0 0; }
        .qr-corner.bl { bottom: 6px; left: 6px; border-width: 0 0 2px 2px; border-radius: 0 0 0 4px; }
        .qr-corner.br { bottom: 6px; right: 6px; border-width: 0 2px 2px 0; border-radius: 0 0 4px 0; }

        .scan-hint { font-size: 0.8rem; color: var(--muted); margin-top: 14px; text-align: center; }
        .scan-hint span { color: var(--orange); font-weight: 600; }

        /* Order + Timer row */
        .meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px 16px;
            gap: 12px;
        }
        .order-id-box { flex: 1; min-width: 0; }
        .meta-label { font-size: 0.65rem; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px; }
        .order-id-val { font-size: 0.72rem; color: #94a3b8; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .timer-box {
            background: rgba(245,166,35,0.08);
            border: 1px solid rgba(245,166,35,0.15);
            border-radius: 10px;
            padding: 8px 12px;
            text-align: center;
            flex-shrink: 0;
        }
        .timer-label { font-size: 0.6rem; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
        .timer-val { font-size: 1.1rem; font-weight: 800; color: var(--orange); font-variant-numeric: tabular-nums; letter-spacing: 1px; }

        /* Status bar */
        .status-bar {
            margin: 0 24px 20px;
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .spinner {
            width: 16px; height: 16px; flex-shrink: 0;
            border: 2px solid rgba(245,166,35,0.2);
            border-top-color: var(--orange);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .status-text { font-size: 0.82rem; color: var(--muted); font-weight: 500; }

        /* Footer */
        .card-footer {
            padding: 12px 24px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-top: 1px solid var(--border);
        }
        .footer-lock { color: var(--muted); font-size: 0.7rem; }
        .footer-text { font-size: 0.7rem; color: rgba(100,116,139,0.7); }

        /* ===== SUCCESS OVERLAY ===== */
        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }
        .success-overlay.active { opacity: 1; pointer-events: all; }

        .success-card {
            background: rgba(10,10,10,0.95);
            border: 1px solid rgba(34,197,94,0.2);
            border-radius: 28px;
            padding: 48px 40px;
            text-align: center;
            max-width: 360px;
            width: 100%;
            box-shadow: 0 0 80px rgba(34,197,94,0.12), 0 40px 80px rgba(0,0,0,0.6);
            transform: scale(0.85);
            transition: transform 0.5s cubic-bezier(0.34,1.56,0.64,1);
        }
        .success-overlay.active .success-card { transform: scale(1); }

        .success-ring {
            width: 100px; height: 100px;
            margin: 0 auto 24px;
            position: relative;
        }
        .success-ring-outer {
            position: absolute; inset: 0;
            border-radius: 50%;
            background: rgba(34,197,94,0.1);
            animation: ring-pulse 2s ease-in-out infinite;
        }
        @keyframes ring-pulse { 0%,100%{transform:scale(1);opacity:0.6} 50%{transform:scale(1.15);opacity:1} }
        .success-icon-circle {
            position: absolute; inset: 10px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 24px rgba(34,197,94,0.4);
            transform: scale(0);
            transition: transform 0.5s 0.1s cubic-bezier(0.34,1.56,0.64,1);
        }
        .success-overlay.active .success-icon-circle { transform: scale(1); }
        .success-icon-circle svg { width: 36px; height: 36px; stroke: #fff; }

        .success-badge {
            display: inline-block;
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.25);
            color: #4ade80;
            padding: 4px 14px;
            border-radius: 100px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .success-title { font-size: 1.8rem; font-weight: 900; color: #fff; margin-bottom: 8px; letter-spacing: -0.5px; }
        .success-sub { font-size: 0.88rem; color: var(--muted); line-height: 1.5; }
        .success-divider { width: 48px; height: 2px; background: linear-gradient(90deg,transparent,rgba(34,197,94,0.5),transparent); margin: 20px auto; border-radius:2px; }
        .success-brand { font-size: 0.72rem; color: #374151; display:flex; align-items:center; justify-content:center; gap:6px; }
        /* ZENTRO payment UI skin — QR generation and payment logic remain unchanged. */
        :root{--z-bg:#080617;--z-panel:#14102d;--z-purple:#a855f7;--z-pink:#ff3cac;--z-blue:#00d9ff;--z-text:#fbfaff;--z-muted:#aaa5c4}
        body{background:radial-gradient(circle at 18% 8%,rgba(168,85,247,.25),transparent 32%),radial-gradient(circle at 88% 80%,rgba(255,60,172,.18),transparent 30%),radial-gradient(circle at 60% 25%,rgba(0,217,255,.12),transparent 24%),var(--z-bg);color:var(--z-text)}
        .card{background:linear-gradient(145deg,rgba(26,18,56,.94),rgba(10,8,26,.96));border:1px solid rgba(168,85,247,.34);box-shadow:0 30px 90px rgba(0,0,0,.55),0 0 70px rgba(168,85,247,.13);border-radius:28px;backdrop-filter:blur(20px)}
        .brand-logo{background:linear-gradient(135deg,var(--z-purple),var(--z-pink));box-shadow:0 0 26px rgba(255,60,172,.35)}.brand-name{color:#fff;letter-spacing:.04em}.secure-badge{border-color:rgba(0,217,255,.32);background:rgba(0,217,255,.08);color:#9defff}.secure-dot{background:var(--z-blue);box-shadow:0 0 12px var(--z-blue)}
        .amount-value{background:linear-gradient(100deg,#fff 15%,#c084fc 48%,#ff86c7 75%,#9defff);-webkit-background-clip:text;background-clip:text;color:transparent;text-shadow:0 0 28px rgba(168,85,247,.2)}.amount-label,.amount-inr,.meta-label,.scan-hint{color:var(--z-muted)}
        .upi-icon{border-color:rgba(168,85,247,.25);background:rgba(168,85,247,.12)}.qr-frame{border-color:rgba(0,217,255,.65);background:#fff;box-shadow:0 0 0 8px rgba(0,217,255,.05),0 0 44px rgba(168,85,247,.32)}.qr-corner{border-color:var(--z-pink)}.scan-hint span{color:#ff9dce}.meta-row{border-color:rgba(168,85,247,.2)}.order-id-box,.timer-box{background:rgba(168,85,247,.08);border-color:rgba(168,85,247,.2)}.order-id-val{color:#d7c5ff}.timer-value{color:#9defff;text-shadow:0 0 18px rgba(0,217,255,.5)}
        .status-box{background:linear-gradient(100deg,rgba(168,85,247,.12),rgba(0,217,255,.07));border-color:rgba(0,217,255,.22)}.status-text{color:#d7c5ff}.spinner{border-color:rgba(255,255,255,.14);border-top-color:var(--z-pink)}
        .success-overlay{background:radial-gradient(circle at 50% 35%,rgba(168,85,247,.22),rgba(5,4,17,.94) 58%)}.success-card{background:linear-gradient(145deg,rgba(27,17,58,.97),rgba(9,7,24,.98));border-color:rgba(255,60,172,.45);box-shadow:0 0 90px rgba(168,85,247,.28),0 30px 100px rgba(0,0,0,.6)}.success-ring-outer{background:conic-gradient(from 90deg,var(--z-purple),var(--z-pink),var(--z-blue),var(--z-purple));opacity:.28}.success-icon-circle{background:linear-gradient(135deg,var(--z-purple),var(--z-pink) 58%,var(--z-blue));box-shadow:0 10px 32px rgba(255,60,172,.45)}.success-badge{background:rgba(0,217,255,.1);border-color:rgba(0,217,255,.35);color:#9defff}.success-title{background:linear-gradient(100deg,#fff,#d7c5ff 45%,#ff86c7);-webkit-background-clip:text;background-clip:text;color:transparent}.success-sub{color:var(--z-muted)}.success-divider{background:linear-gradient(90deg,transparent,var(--z-pink),var(--z-blue),transparent)}        .success-brand{color:#81779f}
        /* Premium payment presentation v2 — styles and copy only. */
        .card{position:relative;isolation:isolate;overflow:hidden}.card::before{content:'';position:absolute;inset:-45%;z-index:-1;background:conic-gradient(from 180deg,rgba(168,85,247,.2),rgba(255,60,172,.12),rgba(0,217,255,.16),rgba(168,85,247,.2));filter:blur(55px);animation:paymentAura 12s linear infinite}.card::after{content:'';position:absolute;inset:1px;z-index:-1;border-radius:27px;background:linear-gradient(145deg,rgba(28,19,62,.96),rgba(9,7,25,.98) 70%)}@keyframes paymentAura{to{transform:rotate(360deg)}}
        .card-top{padding:22px 26px 14px}.brand-logo{width:38px;height:38px;border-radius:12px;font-size:1.05rem}.brand-name{font-size:1.05rem}.secure-badge{padding:7px 11px;border-radius:999px;font-size:.62rem;letter-spacing:.08em;text-transform:uppercase}.amount-section{padding:22px 26px 14px;text-align:center}.amount-label{font:600 .63rem 'DM Mono', monospace;letter-spacing:.18em;text-transform:uppercase}.amount-value{font-size:3.6rem;line-height:1;letter-spacing:-.11em;margin:12px 0}.amount-inr{font:500 .63rem 'DM Mono', monospace;letter-spacing:.1em}.upi-apps{padding:16px 26px;border-top:1px solid rgba(215,193,255,.12);border-bottom:1px solid rgba(215,193,255,.12)}.upi-label{font:600 .62rem 'DM Mono', monospace;letter-spacing:.12em;text-transform:uppercase}.upi-icon{width:32px;height:32px;border-radius:10px;box-shadow:0 5px 18px rgba(0,0,0,.28)}
        .qr-section{padding:28px 24px 22px}.qr-frame{padding:18px;border-radius:24px;box-shadow:0 0 0 1px rgba(0,217,255,.72),0 0 0 9px rgba(0,217,255,.045),0 22px 60px rgba(0,0,0,.55),0 0 55px rgba(168,85,247,.35);animation:qrGlow 3.6s ease-in-out infinite}.qr-frame img{width:224px;height:224px}.qr-center-logo{width:44px;height:44px}.qr-corner{width:25px;height:25px;border-width:3px}.scan-hint{font-size:.76rem;margin-top:18px}.scan-hint::before{content:'✦ ';color:#ff3cac}.meta-row{padding:0 24px 19px}.order-id-box,.timer-box{border-radius:13px;padding:11px 13px}.order-id-box{background:rgba(255,255,255,.035);border:1px solid rgba(215,193,255,.14)}.timer-val{color:#00d9ff;font-size:1.2rem;text-shadow:0 0 18px rgba(0,217,255,.55)}.status-bar{margin:0 24px 22px;border-color:rgba(168,85,247,.24);background:linear-gradient(100deg,rgba(168,85,247,.13),rgba(0,217,255,.06));border-radius:15px;padding:14px 16px;box-shadow:inset 0 1px rgba(255,255,255,.05)}.status-text{font-size:.78rem}.card-footer{padding:14px 24px 22px;border-color:rgba(215,193,255,.13)}
        .success-overlay{background:radial-gradient(circle at 50% 28%,rgba(168,85,247,.38),transparent 32%),radial-gradient(circle at 18% 78%,rgba(255,60,172,.2),transparent 28%),radial-gradient(circle at 88% 66%,rgba(0,217,255,.18),transparent 28%),rgba(5,3,17,.9)}.success-card{position:relative;overflow:hidden;max-width:480px;padding:52px 46px 38px;border-radius:32px}.success-card::before{content:'PAYMENT VERIFIED';position:absolute;top:19px;left:50%;transform:translateX(-50%);font:700 .57rem 'DM Mono', monospace;letter-spacing:.18em;color:rgba(157,239,255,.78)}.success-ring{width:118px;height:118px;margin-bottom:28px}.success-ring-outer{inset:-8px;filter:blur(1px)}.success-icon-circle{inset:13px}.success-icon-circle svg{width:42px;height:42px}.success-badge{padding:7px 15px;margin-bottom:17px;font-size:.65rem;letter-spacing:.14em}.success-title{font-size:2.25rem;letter-spacing:-.07em;margin-bottom:12px}.success-sub{font-size:.9rem;max-width:305px;margin:0 auto;line-height:1.7}.success-divider{width:86px;height:3px;margin:25px auto 19px}.success-brand{font:600 .62rem 'DM Mono', monospace;letter-spacing:.12em;text-transform:uppercase}.success-card::after{content:'';position:absolute;width:250px;height:250px;left:-140px;bottom:-155px;border-radius:50%;border:1px solid rgba(0,217,255,.3);box-shadow:0 0 50px rgba(0,217,255,.18)}
        @keyframes qrGlow{0%,100%{transform:translateY(0);box-shadow:0 0 0 1px rgba(0,217,255,.72),0 0 0 9px rgba(0,217,255,.045),0 22px 60px rgba(0,0,0,.55),0 0 42px rgba(168,85,247,.28)}50%{transform:translateY(-5px);box-shadow:0 0 0 2px rgba(255,60,172,.72),0 0 0 10px rgba(255,60,172,.05),0 25px 66px rgba(0,0,0,.58),0 0 60px rgba(0,217,255,.32)}}
        @media(max-width:520px){.amount-value{font-size:3rem}.qr-frame img{width:200px;height:200px}.qr-center-logo{width:40px;height:40px;font-size:20px}.success-card{padding:48px 24px 34px}.success-title{font-size:1.9rem}}
    </style>
    <style id="premium-success-v3">
        .success-overlay{background:radial-gradient(circle at 50% 18%,rgba(72,56,160,.34),transparent 34%),radial-gradient(circle at 12% 86%,rgba(0,217,255,.12),transparent 31%),radial-gradient(circle at 92% 76%,rgba(255,60,172,.12),transparent 30%),rgba(4,5,16,.94);backdrop-filter:blur(18px);padding:20px}
        .success-card{position:relative;isolation:isolate;overflow:hidden;max-width:488px;padding:30px 40px 32px;border:1px solid rgba(185,170,255,.25);border-radius:30px;background:linear-gradient(145deg,rgba(25,24,58,.98),rgba(8,10,25,.99) 72%);box-shadow:0 0 0 1px rgba(0,217,255,.06),0 24px 90px rgba(0,0,0,.72),0 0 80px rgba(113,84,255,.19);transform:translateY(18px) scale(.94);transition:transform .62s cubic-bezier(.2,.9,.25,1.2),opacity .4s ease;opacity:0}
        .success-card:before{content:'';position:absolute;inset:0;z-index:-2;background:linear-gradient(120deg,rgba(0,217,255,.11),transparent 28%,rgba(255,60,172,.08) 72%,transparent);pointer-events:none}.success-card:after{content:'';position:absolute;z-index:-1;width:300px;height:160px;right:-140px;top:-95px;border-radius:50%;border:1px solid rgba(0,217,255,.18);box-shadow:0 0 55px rgba(0,217,255,.14),-80px 120px 0 -40px rgba(255,60,172,.06);transform:rotate(-18deg);pointer-events:none}.success-overlay.active .success-card{transform:translateY(0) scale(1);opacity:1}
        .success-topline{display:flex;align-items:center;gap:9px;margin-bottom:24px;color:#9defff;font:700 .58rem 'DM Mono',monospace;letter-spacing:.16em;text-align:left}.success-live-dot{width:7px;height:7px;border-radius:50%;background:#50f2c0;box-shadow:0 0 0 4px rgba(80,242,192,.1),0 0 14px #50f2c0;animation:successDot 1.8s ease-in-out infinite}.success-topline-line{height:1px;flex:1;background:linear-gradient(90deg,rgba(157,239,255,.28),transparent)}@keyframes successDot{50%{opacity:.45;transform:scale(.76)}}
        .success-ring{width:126px;height:126px;margin:4px auto 23px;position:relative}.success-ring-outer{position:absolute;inset:-9px;border-radius:50%;background:conic-gradient(from 20deg,#00d9ff,#8b5cf6,#ff3cac,#50f2c0,#00d9ff);opacity:.58;filter:blur(1px);animation:successOrbit 5s linear infinite}.success-ring-outer:after{content:'';position:absolute;inset:6px;border-radius:50%;border:1px dashed rgba(255,255,255,.4)}@keyframes successOrbit{to{transform:rotate(360deg)}}.success-icon-circle{position:absolute;inset:14px;display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.35);border-radius:50%;background:radial-gradient(circle at 35% 25%,#7c5cff,#5332c5 50%,#1f124f);box-shadow:inset 0 1px rgba(255,255,255,.35),0 0 0 8px rgba(100,73,224,.11),0 16px 38px rgba(88,68,225,.48);transform:scale(0) rotate(-12deg);transition:transform .65s .16s cubic-bezier(.2,.9,.25,1.2)}.success-overlay.active .success-icon-circle{transform:scale(1) rotate(0)}.success-icon-circle svg{width:44px;height:44px;stroke:#fff;filter:drop-shadow(0 3px 9px rgba(0,0,0,.35))}
        .success-badge{display:inline-flex;align-items:center;gap:7px;padding:8px 13px;margin-bottom:16px;border:1px solid rgba(80,242,192,.3);border-radius:999px;background:rgba(80,242,192,.08);color:#8ff7d3;font:700 .62rem 'DM Mono',monospace;letter-spacing:.14em}.success-badge span{display:grid;place-items:center;width:15px;height:15px;border-radius:50%;background:#50f2c0;color:#06251f;font-size:.66rem;letter-spacing:0}
        .success-title{margin:0 0 10px;color:#fff;font:800 clamp(2rem,6vw,2.65rem)/1.05 'Plus Jakarta Sans',sans-serif;letter-spacing:-.065em;text-shadow:0 4px 20px rgba(0,0,0,.35)}.success-sub{max-width:330px;margin:0 auto;color:#aaa8ca;font:500 .86rem/1.65 'Plus Jakarta Sans',sans-serif}.success-details{display:grid;grid-template-columns:1fr 1.45fr;gap:10px;margin:25px 0 21px;padding:11px;border:1px solid rgba(180,171,255,.14);border-radius:16px;background:rgba(5,7,21,.46);text-align:left}.success-detail{min-width:0;padding:8px 10px}.success-detail+ .success-detail{border-left:1px solid rgba(180,171,255,.12)}.success-detail span{display:block;margin-bottom:7px;color:#79799f;font:700 .55rem 'DM Mono',monospace;letter-spacing:.13em}.success-detail strong{display:block;overflow:hidden;color:#f4f2ff;font:700 .78rem 'DM Mono',monospace;text-overflow:ellipsis;white-space:nowrap}.success-detail:first-child strong{color:#9defff;font-size:1rem;letter-spacing:-.03em}.success-divider{display:flex;align-items:center;gap:9px;width:100%;height:auto;margin:0 0 22px;color:#8d80dc;font-size:.54rem}.success-divider i{height:1px;flex:1;background:linear-gradient(90deg,transparent,rgba(141,128,220,.4))}.success-divider i:last-child{background:linear-gradient(90deg,rgba(141,128,220,.4),transparent)}.success-brand{display:grid;grid-template-columns:31px auto;grid-template-rows:auto auto;align-items:center;justify-content:center;column-gap:9px;color:#f5f2ff;font:800 .76rem 'Plus Jakarta Sans',sans-serif;letter-spacing:.1em}.success-brand em{color:#9defff;font-style:normal}.success-brand small{grid-column:2;color:#77769b;font:700 .5rem 'DM Mono',monospace;letter-spacing:.15em;text-align:left}.success-brand-mark{grid-row:1 / span 2;display:grid;place-items:center;width:31px;height:31px;border:1px solid rgba(157,239,255,.4);border-radius:10px;background:linear-gradient(145deg,#7c5cff,#3c217e);box-shadow:0 0 18px rgba(124,92,255,.35);color:#fff;font:900 1rem 'Plus Jakarta Sans',sans-serif}
        @media(max-width:520px){.success-overlay{padding:14px}.success-card{padding:25px 20px 26px;border-radius:25px}.success-topline{margin-bottom:20px;font-size:.5rem}.success-ring{width:112px;height:112px;margin-bottom:20px}.success-icon-circle{inset:13px}.success-icon-circle svg{width:39px;height:39px}.success-title{font-size:2rem}.success-sub{font-size:.8rem}.success-details{margin-top:21px;gap:4px;padding:7px}.success-detail{padding:7px 8px}.success-detail strong{font-size:.68rem}.success-detail:first-child strong{font-size:.88rem}}
    </style>
    <style id="premium-success-v4">
        .success-card{max-width:520px!important;padding:28px 30px 26px!important;border-color:rgba(157,239,255,.25)!important;background:linear-gradient(150deg,rgba(24,22,55,.99),rgba(7,10,25,.99) 78%)!important;box-shadow:0 0 0 1px rgba(157,239,255,.04),0 28px 100px rgba(0,0,0,.78),0 0 90px rgba(124,92,255,.22)!important}.success-topline{margin-bottom:20px!important}.success-ring{width:112px!important;height:112px!important;margin-bottom:20px!important}.success-title{font-size:clamp(2.15rem,6vw,3rem)!important;letter-spacing:-.075em!important}.success-sub{max-width:360px!important}.success-details{grid-template-columns:1fr 1fr!important;gap:8px!important;margin:22px 0 18px!important;padding:8px!important;background:rgba(3,6,20,.62)!important}.success-detail{padding:11px 12px!important;border:1px solid rgba(180,171,255,.1)!important;border-radius:12px!important}.success-detail + .success-detail{border-left:1px solid rgba(180,171,255,.1)!important}.success-detail:first-child strong{font-size:1.12rem!important}.success-meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:21px;text-align:left}.success-meta-item{min-width:0;padding:10px 12px;border:1px solid rgba(180,171,255,.11);border-radius:12px;background:rgba(255,255,255,.025)}.success-meta-item span{display:block;margin-bottom:6px;color:#77769b;font:700 .52rem 'DM Mono', monospace;letter-spacing:.12em}.success-meta-item strong{display:block;overflow:hidden;color:#dcd8f4;font:700 .7rem 'DM Mono', monospace;text-overflow:ellipsis;white-space:nowrap}.success-meta-item strong.success-confirmed{color:#50f2c0}.success-divider{margin-bottom:19px!important}@media(max-width:520px){.success-card{padding:23px 18px 22px!important}.success-meta{grid-template-columns:1fr 1fr}.success-meta-item{padding:9px}.success-meta-item strong{font-size:.62rem}}
    </style>
    <style id="success-reference-neon">
        .success-overlay{background:radial-gradient(ellipse at 50% 12%,rgba(0,255,190,.16),transparent 30%),radial-gradient(ellipse at 8% 78%,rgba(0,255,128,.12),transparent 32%),radial-gradient(ellipse at 92% 72%,rgba(0,205,170,.12),transparent 32%),#020d0d!important;padding:18px!important}.success-card{max-width:620px!important;padding:28px 28px 24px!important;border:1px solid rgba(74,255,208,.72)!important;border-radius:28px!important;background:linear-gradient(155deg,rgba(3,26,27,.98),rgba(2,12,17,.99) 68%)!important;box-shadow:0 0 0 1px rgba(0,255,196,.09),0 0 40px rgba(0,255,175,.16),0 28px 100px rgba(0,0,0,.86)!important}.success-card:before{content:none!important}.success-card:after{width:420px!important;height:240px!important;right:-200px!important;top:-160px!important;border-color:rgba(70,255,205,.24)!important;box-shadow:0 0 70px rgba(0,255,175,.24)!important}.success-topline{justify-content:space-between;margin-bottom:25px!important;color:#eafff9!important;font-size:.72rem!important;letter-spacing:.16em!important}.success-topline:before{content:'ZENTRO';font:800 1.25rem 'Plus Jakarta Sans';letter-spacing:.02em;color:#effffc;text-shadow:0 0 18px rgba(0,255,190,.32)}.success-topline:after{content:'GATEWAY';position:absolute;margin:25px 0 0 0;color:#73a9a0;font:600 .48rem 'DM Mono', monospace;letter-spacing:.38em}.success-topline-line{display:none!important}.success-live-dot{background:#43ffc0!important;box-shadow:0 0 0 4px rgba(67,255,192,.12),0 0 18px #43ffc0!important}.success-ring{width:152px!important;height:152px!important;margin:11px auto 27px!important}.success-ring-outer{inset:-11px!important;background:conic-gradient(from 20deg,#00ffb7,#39ffd0,#03a879,#00ffb7)!important;opacity:.78!important;filter:blur(1px)!important;box-shadow:0 0 30px rgba(0,255,170,.35)}.success-ring-outer:after{border-color:rgba(157,255,231,.65)!important}.success-icon-circle{inset:18px!important;background:radial-gradient(circle at 35% 20%,#5dffe0,#06bc89 48%,#063a35)!important;border-color:rgba(170,255,236,.78)!important;box-shadow:inset 0 1px rgba(255,255,255,.55),0 0 0 9px rgba(0,255,179,.12),0 0 45px rgba(0,255,163,.48)!important}.success-badge{padding:10px 22px!important;margin-bottom:19px!important;border-color:rgba(47,255,187,.7)!important;background:rgba(0,255,178,.12)!important;color:#53ffc9!important;font-size:.78rem!important;box-shadow:0 0 22px rgba(0,255,175,.16)}.success-title{font-size:clamp(2.45rem,8vw,4.1rem)!important;letter-spacing:-.075em!important;color:#f5fffd!important;background:linear-gradient(105deg,#fff 34%,#58ffca 73%,#1affb1)!important;-webkit-background-clip:text!important;background-clip:text!important;text-shadow:0 0 28px rgba(0,255,174,.15)!important}.success-sub{max-width:470px!important;color:#d1ebe5!important;font-size:1rem!important;line-height:1.55!important}.success-details{display:block!important;margin:27px 0 13px!important;padding:24px 25px!important;border:1px solid rgba(67,255,196,.62)!important;border-radius:24px!important;background:linear-gradient(135deg,rgba(4,48,45,.82),rgba(4,23,27,.78))!important;box-shadow:inset 0 0 26px rgba(0,255,173,.07),0 0 26px rgba(0,255,173,.12)!important;text-align:center!important}.success-details .success-detail{padding:0!important;border:0!important}.success-details .success-detail:nth-child(2){display:none}.success-details .success-detail span{color:#c7e8e0!important;font-size:.72rem!important;letter-spacing:.22em!important}.success-details .success-detail:first-child strong{margin-top:8px!important;color:#5affc9!important;font-size:3.35rem!important;letter-spacing:-.08em!important;text-shadow:0 0 24px rgba(0,255,167,.38)}.success-meta{grid-template-columns:1fr 1fr!important;gap:10px!important;margin:0 0 19px!important}.success-meta-item{padding:15px 16px!important;border:1px solid rgba(105,202,187,.35)!important;border-radius:18px!important;background:rgba(3,32,34,.74)!important;box-shadow:inset 0 0 20px rgba(0,255,172,.035)}.success-meta-item span{color:#91b9b1!important;font-size:.58rem!important}.success-meta-item strong{color:#ecfffb!important;font-size:.78rem!important}.success-meta-item strong.success-confirmed{color:#4dffc5!important}.success-meta-item:nth-child(4) strong:after{content:'UPI';margin-left:8px;color:#8dfff0;font-size:.62rem}.success-divider{display:none!important}.success-brand{display:flex!important;justify-content:space-between!important;align-items:center!important;padding:16px 18px!important;border:1px solid rgba(96,205,188,.36)!important;border-radius:18px!important;background:rgba(1,31,31,.76)!important;color:#55ffc9!important;font-size:.72rem!important;letter-spacing:.16em!important}.success-brand-mark{width:34px!important;height:34px!important;border-color:#49ffc7!important;background:linear-gradient(145deg,#0bdba1,#075847)!important;box-shadow:0 0 20px rgba(0,255,177,.35)!important}.success-brand em{color:#baffef!important}.success-brand small{margin-left:auto!important;color:#7ea69f!important;font-size:.54rem!important}@media(max-width:520px){.success-card{padding:22px 16px 18px!important;border-radius:24px!important}.success-topline{margin-bottom:20px!important}.success-topline:before{font-size:1.05rem}.success-ring{width:125px!important;height:125px!important}.success-title{font-size:2.55rem!important}.success-sub{font-size:.82rem!important}.success-details{padding:18px 15px!important}.success-details .success-detail:first-child strong{font-size:2.75rem!important}.success-meta{gap:7px!important}.success-meta-item{padding:12px 10px!important}.success-meta-item strong{font-size:.64rem!important}.success-brand{padding:12px 13px!important}}
    </style>
    <style id="zentro-logo-overrides">
.zentro-site-logo{display:block;object-fit:contain;object-position:center;background:#090716;border-radius:12px;box-shadow:0 0 22px rgba(255,60,172,.28),0 0 10px rgba(0,217,255,.18)}
.logo-box.zentro-site-logo{width:34px!important;height:34px!important;padding:3px!important;border-radius:10px}
.auth-side-brand{display:flex!important;align-items:center;gap:10px}.auth-side-brand .zentro-site-logo{width:42px;height:42px;padding:2px;border-radius:12px}
.zentro-auth-logo{display:flex!important;align-items:center;gap:11px}.zentro-auth-logo .zentro-site-logo{width:42px;height:42px;padding:2px;border-radius:12px}.zentro-auth-logo b{color:#ff86c7}
.sidebar-logo .zentro-site-logo{width:38px;height:38px;padding:2px;border-radius:11px}.sidebar-logo{display:flex;align-items:center;justify-content:center}
.logo-icon.zentro-site-logo{width:36px;height:36px;padding:2px;font-size:0!important;border-radius:10px}
.brand-logo.zentro-site-logo{width:38px;height:38px;padding:2px;border-radius:12px}
.qr-center-logo{object-fit:cover!important;object-position:center!important;padding:0!important;border:4px solid #fff!important;border-radius:13px!important;background:#090716!important;display:block!important;box-shadow:0 0 0 2px rgba(8,5,25,.28),0 8px 24px rgba(168,85,247,.48)!important}
.qr-center-logo::after{content:none!important}.qr-frame img.qr-center-logo{width:44px!important;height:44px!important;max-width:44px!important;max-height:44px!important;position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);z-index:4}@media(max-width:520px){.qr-frame img.qr-center-logo{width:40px!important;height:40px!important;max-width:40px!important;max-height:40px!important}}
</style>
<style id="payment-premium-space-fixes">
/* Final premium space checkout theme; retain white QR canvas for UPI scan reliability. */
html{min-height:100%;background:#020511}
body{position:relative;display:grid!important;place-items:center!important;min-height:100vh;min-height:100svh;height:auto!important;padding:clamp(14px,3vh,28px)!important;overflow-x:hidden!important;overflow-y:auto!important;background:radial-gradient(ellipse at 15% 10%,rgba(110,231,255,.18),transparent 30%),radial-gradient(ellipse at 86% 18%,rgba(139,124,255,.24),transparent 34%),radial-gradient(ellipse at 54% 100%,rgba(255,91,214,.13),transparent 34%),#020511!important;color:#eff7ff!important;isolation:isolate}
body:before{content:"";position:fixed;inset:0;z-index:0;pointer-events:none;background-image:radial-gradient(circle,rgba(255,255,255,.72) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.56) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(255,145,226,.42) 0 1px,transparent 1.5px);background-size:131px 149px,211px 191px,307px 283px;background-position:17px 23px,83px 57px,41px 121px;opacity:.38}
.orb-1{width:min(500px,75vw)!important;height:min(500px,75vw)!important;background:radial-gradient(circle,rgba(83,91,255,.23),transparent 70%)!important;filter:blur(70px)!important;top:-180px!important}
.orb-2{background:radial-gradient(circle,rgba(0,217,255,.16),transparent 70%)!important;filter:blur(72px)!important}
.card{position:relative!important;z-index:1!important;width:min(440px,calc(100% - 20px))!important;max-width:440px!important;margin:auto!important;border:1px solid rgba(110,231,255,.3)!important;border-radius:28px!important;background:linear-gradient(145deg,rgba(10,26,59,.97),rgba(3,8,25,.985))!important;box-shadow:0 30px 100px rgba(0,0,0,.68),0 0 72px rgba(83,91,255,.18),inset 0 1px rgba(255,255,255,.06)!important;backdrop-filter:blur(24px)!important;overflow:hidden!important}
.card:before{content:""!important;position:absolute!important;inset:-42%!important;z-index:0!important;pointer-events:none!important;background:conic-gradient(from 180deg,rgba(110,231,255,.17),rgba(139,124,255,.18),rgba(255,91,214,.12),rgba(110,231,255,.17))!important;filter:blur(52px)!important;opacity:.7!important;animation:spaceCheckoutGlow 16s linear infinite!important}
.card:after{content:""!important;position:absolute!important;inset:1px!important;z-index:0!important;pointer-events:none!important;border-radius:27px!important;background:linear-gradient(145deg,rgba(12,31,68,.97),rgba(3,8,25,.99) 72%)!important}
.card>*{position:relative;z-index:1}
@keyframes spaceCheckoutGlow{to{transform:rotate(360deg)}}
.card-top{padding:20px 24px 16px!important;border-bottom-color:rgba(168,213,255,.16)!important;background:linear-gradient(110deg,rgba(110,231,255,.08),rgba(139,124,255,.07),rgba(255,91,214,.05))!important}
.brand-logo{width:40px!important;height:40px!important;border-radius:13px!important;box-shadow:0 0 26px rgba(110,231,255,.22),0 0 20px rgba(139,124,255,.22)!important}
.brand-name{color:#f3f8ff!important;letter-spacing:.035em!important}
.secure-badge{border-color:rgba(110,231,255,.3)!important;background:rgba(110,231,255,.08)!important;color:#a8f4ff!important}
.secure-dot{background:#55eec5!important;box-shadow:0 0 12px rgba(85,238,197,.7)!important}
.amount-section{padding:22px 24px 15px!important;text-align:center!important}
.amount-label,.amount-inr,.meta-label,.timer-label,.upi-label,.scan-hint{color:#91a9c6!important}
.amount-value{background:linear-gradient(100deg,#fff 12%,#6ee7ff 46%,#b8a4ff 72%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 28px rgba(110,231,255,.16)!important;letter-spacing:-.085em!important}
.amount-currency{color:#6ee7ff!important}
.upi-apps{padding:14px 24px!important;border-top:1px solid rgba(168,213,255,.12)!important;border-bottom:1px solid rgba(168,213,255,.16)!important}
.upi-icon{border:1px solid rgba(168,213,255,.2)!important;box-shadow:0 5px 18px rgba(0,0,0,.24)!important}
.upi-more{background:rgba(110,231,255,.08)!important;color:#9defff!important}
.qr-section{padding:22px 24px 18px!important}
.qr-frame{padding:13px!important;border:1px solid rgba(110,231,255,.65)!important;border-radius:21px!important;background:#fff!important;box-shadow:0 0 0 7px rgba(110,231,255,.055),0 0 42px rgba(83,91,255,.24),0 20px 50px rgba(0,0,0,.48)!important;animation:spaceQrGlow 4s ease-in-out infinite!important}
.qr-frame img{width:210px!important;height:210px!important;border-radius:5px!important}
.qr-corner{border-color:#ff91e2!important}
.qr-center-logo{background:#090716!important}
.scan-hint{margin-top:15px!important}
.scan-hint span{color:#9defff!important}
@keyframes spaceQrGlow{50%{box-shadow:0 0 0 2px rgba(255,145,226,.62),0 0 0 9px rgba(255,145,226,.045),0 23px 56px rgba(0,0,0,.5),0 0 50px rgba(110,231,255,.25)}}
.meta-row{padding:0 22px 16px!important;gap:10px!important}
.order-id-box,.timer-box{padding:10px 12px!important;border:1px solid rgba(168,213,255,.16)!important;border-radius:13px!important;background:rgba(4,12,34,.62)!important}
.order-id-val{color:#cce8ff!important}
.timer-val{color:#6ee7ff!important;text-shadow:0 0 16px rgba(110,231,255,.4)!important}
.status-bar{margin:0 22px 18px!important;border-color:rgba(110,231,255,.19)!important;border-radius:14px!important;background:linear-gradient(100deg,rgba(110,231,255,.08),rgba(139,124,255,.08),rgba(255,91,214,.045))!important;box-shadow:inset 0 1px rgba(255,255,255,.04)!important}
.status-text{color:#c4d7f0!important}
.spinner{border-color:rgba(168,213,255,.2)!important;border-top-color:#6ee7ff!important}
.card-footer{padding:13px 22px 18px!important;border-top-color:rgba(168,213,255,.14)!important}
.footer-lock{color:#6ee7ff!important}
.footer-text{color:#91a9c6!important}
.success-overlay{padding:clamp(14px,3vh,28px)!important;overflow-x:hidden!important;overflow-y:auto!important;background:radial-gradient(ellipse at 50% 12%,rgba(83,91,255,.28),transparent 34%),radial-gradient(ellipse at 12% 82%,rgba(110,231,255,.12),transparent 32%),radial-gradient(ellipse at 92% 74%,rgba(255,91,214,.12),transparent 30%),rgba(2,5,17,.96)!important;backdrop-filter:blur(18px)!important}
.success-overlay .success-card{width:min(520px,100%)!important;max-width:520px!important;padding:clamp(22px,4vh,32px) clamp(18px,4vw,30px)!important;border:1px solid rgba(110,231,255,.36)!important;border-radius:28px!important;background:linear-gradient(150deg,rgba(10,28,63,.99),rgba(4,9,27,.99) 78%)!important;box-shadow:0 28px 100px rgba(0,0,0,.76),0 0 76px rgba(83,91,255,.2)!important;color:#eff7ff!important}
.success-overlay .success-card:before{content:""!important}
.success-overlay .success-card:after{border-color:rgba(110,231,255,.24)!important;box-shadow:0 0 55px rgba(110,231,255,.16)!important}
.success-overlay .success-topline{color:#9defff!important}
.success-overlay .success-ring-outer{background:conic-gradient(from 20deg,#6ee7ff,#8b7cff,#ff91e2,#50f2c0,#6ee7ff)!important;box-shadow:0 0 28px rgba(110,231,255,.25)}
.success-overlay .success-icon-circle{background:radial-gradient(circle at 35% 20%,#80edff,#5545c8 55%,#21154c)!important;box-shadow:inset 0 1px rgba(255,255,255,.4),0 0 0 8px rgba(110,231,255,.1),0 16px 38px rgba(88,68,225,.4)!important}
.success-overlay .success-badge{border-color:rgba(80,242,192,.3)!important;background:rgba(80,242,192,.08)!important;color:#8ff7d3!important}
.success-overlay .success-title{background:linear-gradient(100deg,#fff,#b9dfff 45%,#ffb0e8)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 24px rgba(110,231,255,.13)!important}
.success-overlay .success-sub{color:#b3c2da!important}
.success-overlay .success-details{border-color:rgba(110,231,255,.2)!important;background:rgba(3,10,29,.68)!important;box-shadow:inset 0 0 26px rgba(110,231,255,.035),0 0 22px rgba(83,91,255,.09)!important}
.success-overlay .success-details .success-detail:first-child strong{color:#6ee7ff!important;text-shadow:0 0 20px rgba(110,231,255,.22)!important}
.success-overlay .success-details .success-detail span,.success-overlay .success-meta-item span{color:#91a9c6!important}
.success-overlay .success-meta-item{border-color:rgba(168,213,255,.17)!important;background:rgba(4,12,34,.65)!important}
.success-overlay .success-meta-item strong{color:#e4efff!important}
.success-overlay .success-brand{border-color:rgba(168,213,255,.2)!important;background:rgba(4,12,34,.75)!important;color:#cce8ff!important}
.success-overlay .success-brand-mark{border-color:rgba(110,231,255,.4)!important;background:linear-gradient(145deg,#5142be,#173c62)!important;box-shadow:0 0 20px rgba(110,231,255,.18)!important}
.success-overlay .success-brand em{color:#6ee7ff!important}
.success-overlay .success-brand small{color:#91a9c6!important}
@media(max-width:520px){
 body{padding:12px!important;place-items:start center!important}
 .card{width:min(440px,100%)!important;border-radius:23px!important}
 .card-top{padding:16px 17px 13px!important}
 .amount-section{padding:19px 16px 13px!important}
 .amount-value{font-size:clamp(2.6rem,13vw,3.1rem)!important}
 .upi-apps{padding:12px 16px!important;gap:7px!important}
 .upi-label{margin-right:auto!important}
 .qr-section{padding:19px 16px 16px!important}
 .qr-frame{padding:11px!important;border-radius:18px!important}
 .qr-frame img{width:min(200px,58vw)!important;height:min(200px,58vw)!important}
 .qr-center-logo{width:40px!important;height:40px!important}
 .meta-row{padding:0 15px 14px!important}
 .status-bar{margin:0 15px 16px!important;padding:11px 12px!important}
 .card-footer{padding:12px 13px 16px!important}
 .footer-text{font-size:.63rem!important;text-align:center}
}
@media(prefers-reduced-motion:reduce){.card,.card:before,.qr-frame,.success-overlay *,.orb{animation:none!important;transition:none!important}}

</style>
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261017">
<style id="active-payment-received-space-final">
/* Final styling for the success overlay actually injected by showSuccessUI(). */
#successOverlay.success-overlay{position:fixed!important;inset:0!important;z-index:10000!important;display:grid!important;place-items:center!important;width:100vw!important;height:100vh!important;height:100dvh!important;margin:0!important;padding:clamp(14px,3vh,28px)!important;overflow:hidden!important;isolation:isolate!important;background:radial-gradient(ellipse at 50% 12%,rgba(71,86,233,.24),transparent 34%),radial-gradient(ellipse at 12% 82%,rgba(27,177,220,.14),transparent 32%),radial-gradient(ellipse at 90% 76%,rgba(208,48,193,.12),transparent 30%),#020511!important;backdrop-filter:blur(18px)!important}
#successOverlay .receipt-space-scene{position:fixed!important;inset:0!important;z-index:0!important;overflow:hidden!important;pointer-events:none!important;background:radial-gradient(ellipse at 50% 50%,transparent 20%,rgba(1,4,16,.18) 68%,rgba(0,2,10,.55) 100%)!important}
#successOverlay .scene-starfield{position:absolute!important;inset:0!important;opacity:.74!important;background-image:radial-gradient(circle,rgba(255,255,255,.9) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.8) 0 1px,transparent 1.6px),radial-gradient(circle,rgba(255,145,226,.65) 0 1px,transparent 1.5px)!important;background-size:109px 127px,173px 197px,263px 251px!important;background-position:12px 19px,54px 82px,107px 37px!important;animation:receiptStarDrift 38s linear infinite!important}
#successOverlay .scene-planet{position:absolute!important;display:block!important;border-radius:50%!important;filter:saturate(1.15)!important;box-shadow:inset -25px -20px 38px rgba(0,0,0,.47),inset 12px 8px 24px rgba(255,255,255,.15),0 0 42px rgba(110,231,255,.25)!important;animation:receiptPlanetFloat 8s ease-in-out infinite!important}
#successOverlay .scene-planet-cyan{left:7%!important;top:14%!important;width:clamp(84px,10vw,142px)!important;aspect-ratio:1!important;background:radial-gradient(circle at 31% 27%,#e5ffff 0 4%,#5acde1 18%,#386eb3 46%,#181947 78%)!important}
#successOverlay .scene-planet-pink{right:7%!important;bottom:11%!important;width:clamp(56px,6vw,84px)!important;aspect-ratio:1!important;background:radial-gradient(circle at 32% 25%,#ffe1f6,#e76ab7 27%,#66419d 68%,#171536)!important;box-shadow:inset -15px -11px 24px rgba(0,0,0,.48),0 0 34px rgba(255,91,214,.34)!important;animation-delay:-2.5s!important}
#successOverlay .scene-planet-ring{position:absolute!important;left:-31%!important;top:40%!important;width:162%!important;height:33%!important;border:1px solid rgba(178,246,255,.76)!important;border-radius:50%!important;transform:rotate(-23deg)!important;box-shadow:0 0 13px rgba(110,231,255,.33)!important}
#successOverlay .scene-planet-pink .scene-planet-ring{border-color:rgba(255,190,241,.7)!important;box-shadow:0 0 13px rgba(255,91,214,.35)!important}
#successOverlay .scene-moon{position:absolute!important;right:25%!important;bottom:22%!important;width:30px!important;aspect-ratio:1!important;border-radius:50%!important;background:radial-gradient(circle at 30% 25%,#f6fbff,#aabbd7 35%,#394867 74%)!important;box-shadow:0 0 24px rgba(186,224,255,.42)!important;animation:receiptMoonFloat 9s ease-in-out infinite!important}
#successOverlay .scene-orbit{position:absolute!important;display:block!important;border:1px solid rgba(110,231,255,.25)!important;border-radius:50%!important;transform:rotate(-20deg)!important}
#successOverlay .scene-orbit-one{width:min(38vw,430px)!important;height:120px!important;right:-72px!important;top:25%!important}
#successOverlay .scene-orbit-two{width:min(35vw,390px)!important;height:110px!important;left:-90px!important;bottom:22%!important;border-color:rgba(255,145,226,.2)!important;transform:rotate(24deg)!important}
#successOverlay .scene-spacecraft{position:absolute!important;left:52%!important;top:12%!important;width:52px!important;height:27px!important;filter:drop-shadow(0 0 12px rgba(110,231,255,.7))!important;animation:receiptCraftFlight 12s ease-in-out infinite!important}
#successOverlay .scene-spacecraft svg{width:100%!important;height:100%!important;overflow:visible!important}
#successOverlay .success-card{position:relative!important;z-index:3!important;width:min(540px,calc(100vw - 32px))!important;max-width:540px!important;margin:0!important;padding:clamp(26px,4.5vh,38px) clamp(20px,4vw,36px) clamp(23px,4vh,32px)!important;border:1px solid rgba(110,231,255,.42)!important;border-radius:30px!important;background:radial-gradient(ellipse at 50% 0%,rgba(64,87,216,.2),transparent 52%),linear-gradient(150deg,rgba(10,28,63,.985),rgba(3,8,25,.99) 76%)!important;box-shadow:0 0 0 1px rgba(110,231,255,.07),0 30px 100px rgba(0,0,0,.78),0 0 88px rgba(73,90,238,.23)!important;color:#eff7ff!important;backdrop-filter:blur(24px)!important}
#successOverlay .success-card:before{content:""!important;position:absolute!important;inset:0!important;z-index:-1!important;border-radius:inherit!important;background:radial-gradient(ellipse at 92% 0%,rgba(110,231,255,.12),transparent 34%),radial-gradient(ellipse at 5% 100%,rgba(255,91,214,.08),transparent 38%)!important;pointer-events:none!important}
#successOverlay .success-card:after{border-color:rgba(110,231,255,.28)!important;box-shadow:0 0 55px rgba(110,231,255,.16),0 0 0 18px rgba(139,124,255,.035)!important}
#successOverlay .success-topline{position:relative!important;color:#9defff!important}
#successOverlay .success-ring-outer{background:conic-gradient(from 20deg,#6ee7ff,#8b7cff,#ff91e2,#50f2c0,#6ee7ff)!important;box-shadow:0 0 30px rgba(110,231,255,.3)!important}
#successOverlay .success-icon-circle{background:radial-gradient(circle at 35% 20%,#b2f8ff,#5666d8 52%,#21164f)!important;box-shadow:inset 0 1px rgba(255,255,255,.42),0 0 0 8px rgba(110,231,255,.11),0 16px 38px rgba(75,93,220,.48)!important}
#successOverlay .success-badge{border-color:rgba(80,242,192,.38)!important;background:rgba(80,242,192,.09)!important;color:#9cf7d8!important}
#successOverlay .success-title{background:linear-gradient(100deg,#fff 8%,#a6eaff 53%,#e6baff 88%)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:0 0 24px rgba(110,231,255,.15)!important}
#successOverlay .success-sub{color:#bfd0e8!important}
#successOverlay .success-details{border-color:rgba(110,231,255,.24)!important;background:linear-gradient(135deg,rgba(5,18,43,.82),rgba(22,19,60,.66))!important;box-shadow:inset 0 0 26px rgba(110,231,255,.045),0 0 22px rgba(83,91,255,.1)!important}
#successOverlay .success-detail{border-color:rgba(168,213,255,.15)!important}
#successOverlay .success-detail span,#successOverlay .success-meta-item span{color:#9ab3d0!important}
#successOverlay .success-detail strong{color:#eaf5ff!important}
#successOverlay .success-detail:first-child strong{color:#6ee7ff!important;text-shadow:0 0 20px rgba(110,231,255,.24)!important}
#successOverlay .success-meta-item{border-color:rgba(168,213,255,.2)!important;background:rgba(4,13,35,.76)!important}
#successOverlay .success-meta-item strong{color:#e5f1ff!important}
#successOverlay .success-meta-item strong.success-confirmed{color:#79f5c8!important}
#successOverlay .success-brand{display:flex!important;align-items:center!important;justify-content:center!important;gap:10px!important;grid-template-columns:none!important;grid-template-rows:none!important;margin-top:2px!important;padding:12px 14px!important;border:1px solid rgba(110,231,255,.24)!important;border-radius:15px!important;background:linear-gradient(100deg,rgba(110,231,255,.07),rgba(139,124,255,.08),rgba(255,91,214,.06))!important;color:#e3f0ff!important}
#successOverlay .success-brand-logo{display:block!important;flex:0 0 38px!important;width:38px!important;height:38px!important;object-fit:cover!important;border:1px solid rgba(110,231,255,.62)!important;border-radius:50%!important;box-shadow:0 0 20px rgba(110,231,255,.24)!important}
#successOverlay .success-brand em{color:#6ee7ff!important}
#successOverlay .success-brand small{margin-left:auto!important;color:#9ab3d0!important}
#successOverlay .success-topline{display:flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;text-align:center!important}
#successOverlay .success-topline:before,#successOverlay .success-topline:after{content:none!important;display:none!important}
#successOverlay .success-live-dot{background:#6ee7ff!important;box-shadow:0 0 12px rgba(110,231,255,.65)!important}
#successOverlay .success-detail:first-child strong{font-size:1.3rem!important}
/* Compact receipt geometry prevents vertical clipping on laptop/phone viewports. */
#successOverlay.success-overlay{overflow-y:auto!important;overflow-x:hidden!important}
#successOverlay .success-card{padding:19px 26px 17px!important}
#successOverlay .success-topline{margin-bottom:12px!important}
#successOverlay .success-ring{width:86px!important;height:86px!important;margin:0 auto 12px!important}
#successOverlay .success-icon-circle{inset:10px!important}
#successOverlay .success-icon-circle svg{width:33px!important;height:33px!important}
#successOverlay .success-badge{padding:6px 11px!important;margin-bottom:9px!important;font-size:.56rem!important}
#successOverlay .success-title{font-size:clamp(1.85rem,3.4vw,2.35rem)!important;line-height:1.06!important;margin-bottom:6px!important;white-space:nowrap!important}
#successOverlay .success-sub{font-size:.77rem!important;line-height:1.4!important}
#successOverlay .success-details{margin:12px 0 9px!important;padding:7px!important}
#successOverlay .success-detail{padding:6px 8px!important}
#successOverlay .success-detail span{margin-bottom:4px!important;font-size:.48rem!important}
#successOverlay .success-detail strong{font-size:.85rem!important}
#successOverlay .success-meta{gap:5px!important;margin-bottom:10px!important}
#successOverlay .success-meta-item{padding:7px 9px!important}
#successOverlay .success-meta-item span{margin-bottom:3px!important;font-size:.46rem!important}
#successOverlay .success-meta-item strong{font-size:.61rem!important}
#successOverlay .success-brand{padding:7px 10px!important;font-size:.67rem!important}
#successOverlay .success-brand-logo{width:33px!important;height:33px!important;flex-basis:33px!important}
@media(max-width:600px){
 #successOverlay.success-overlay{display:flex!important;align-items:flex-start!important;justify-content:center!important;padding:12px!important}
 #successOverlay .success-card{width:min(520px,calc(100vw - 24px))!important;padding:16px 13px 14px!important}
 #successOverlay .success-topline{font-size:.46rem!important;margin-bottom:10px!important}
 #successOverlay .success-ring{width:74px!important;height:74px!important;margin-bottom:9px!important}
 #successOverlay .success-icon-circle{inset:8px!important}
 #successOverlay .success-icon-circle svg{width:29px!important;height:29px!important}
 #successOverlay .success-title{font-size:clamp(1.65rem,7vw,2rem)!important}
 #successOverlay .success-sub{font-size:.7rem!important}
 #successOverlay .success-details{margin:10px 0 7px!important;padding:5px!important}
 #successOverlay .success-detail{padding:5px!important}
 #successOverlay .success-meta{gap:4px!important;margin-bottom:7px!important}
 #successOverlay .success-meta-item{padding:6px!important}
 #successOverlay .success-meta-item strong{font-size:.54rem!important}
 #successOverlay .success-brand{padding:6px 8px!important}
}
@media(max-height:720px) and (min-width:601px){#successOverlay.success-overlay{display:flex!important;align-items:flex-start!important;justify-content:center!important;padding:12px!important}#successOverlay .success-card{margin:auto!important}}
@keyframes receiptStarDrift{to{background-position:86px 67px,5px 129px,71px 11px}}
@keyframes receiptPlanetFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
@keyframes receiptMoonFloat{0%,100%{transform:translate(0,0)}50%{transform:translate(-10px,-12px)}}
@keyframes receiptCraftFlight{0%,100%{transform:translate(0,0) rotate(-12deg)}50%{transform:translate(-38px,24px) rotate(-5deg)}}
@media(max-width:600px){
 #successOverlay.success-overlay{padding:14px!important}
 #successOverlay .success-card{width:min(520px,calc(100vw - 24px))!important;padding:24px 17px 21px!important;border-radius:24px!important}
 #successOverlay .success-topline{font-size:.49rem!important;letter-spacing:.11em!important;margin-bottom:17px!important}
 #successOverlay .success-ring{width:96px!important;height:96px!important;margin:0 auto 16px!important}
 #successOverlay .success-icon-circle{inset:11px!important}
 #successOverlay .success-icon-circle svg{width:35px!important;height:35px!important}
 #successOverlay .success-title{font-size:clamp(1.8rem,8vw,2.25rem)!important}
 #successOverlay .success-details{gap:5px!important;margin:18px 0 14px!important;padding:7px!important}
 #successOverlay .success-detail{padding:8px 7px!important}
 #successOverlay .success-meta{gap:6px!important;margin-bottom:14px!important}
 #successOverlay .success-meta-item{padding:8px!important}
 #successOverlay .success-meta-item strong{font-size:.58rem!important}
 #successOverlay .scene-planet-cyan{left:-34px!important;top:12%!important;width:76px!important}
 #successOverlay .scene-planet-pink{right:-21px!important;bottom:9%!important;width:58px!important}
 #successOverlay .scene-moon{right:10%!important;bottom:28%!important}
 #successOverlay .scene-spacecraft{left:56%!important;top:8%!important;width:40px!important}
 #successOverlay .scene-orbit-one{width:320px!important;right:-195px!important}
 #successOverlay .scene-orbit-two{width:290px!important;left:-185px!important}
}
@media(prefers-reduced-motion:reduce){#successOverlay .receipt-space-scene *{animation:none!important}}

</style>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=DM+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style id="zentro-ultra-pay-v4">
@property --zxa{syntax:'<angle>';inherits:false;initial-value:0deg}
html body{background:#02030c!important;overflow-x:hidden}
.zx-sky{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden;background:radial-gradient(75vw 55vh at 50% -12%,rgba(88,76,255,.42),transparent 70%),radial-gradient(45vw 40vh at 0% 100%,rgba(255,91,214,.17),transparent 70%),radial-gradient(45vw 40vh at 100% 92%,rgba(110,231,255,.17),transparent 70%),#02030c}
.zx-st{position:absolute;inset:0;background-repeat:repeat}
.zx-st1{background-image:radial-gradient(1px 1px at 20px 30px,#fff,transparent),radial-gradient(1px 1px at 90px 120px,#bfe9ff,transparent),radial-gradient(1.5px 1.5px at 160px 60px,#fff,transparent),radial-gradient(1px 1px at 230px 170px,#e7d9ff,transparent);background-size:260px 210px;opacity:.7;animation:zxtw 5s ease-in-out infinite alternate}
.zx-st2{background-image:radial-gradient(1px 1px at 50px 90px,#fff,transparent),radial-gradient(2px 2px at 140px 20px,#8cecff,transparent),radial-gradient(1px 1px at 210px 140px,#ffc2ef,transparent);background-size:310px 250px;opacity:.55;animation:zxtw 7s 1.4s ease-in-out infinite alternate-reverse}
@keyframes zxtw{from{opacity:.25}to{opacity:.85}}
.zx-pl{position:absolute;border-radius:50%;will-change:transform;animation:zxfl 9s ease-in-out infinite alternate}
.zx-pl1{width:clamp(90px,13vw,170px);aspect-ratio:1;right:7%;top:11%;background:radial-gradient(circle at 30% 26%,#b8f6ff,#4a74e8 38%,#1b1560 72%,#06041a);box-shadow:0 0 70px rgba(110,231,255,.28),inset -14px -10px 30px rgba(0,0,0,.55)}
.zx-pl1:after{content:'';position:absolute;left:-36%;right:-36%;top:42%;height:16%;border-radius:50%;border:2px solid rgba(190,230,255,.55);transform:rotate(-16deg);box-shadow:0 0 18px rgba(110,231,255,.3)}
.zx-pl2{width:clamp(46px,6vw,78px);aspect-ratio:1;left:8%;bottom:13%;background:radial-gradient(circle at 32% 28%,#ffd0f2,#d24fb7 42%,#4a1456 78%,#13041a);box-shadow:0 0 50px rgba(255,91,214,.3),inset -8px -6px 18px rgba(0,0,0,.5);animation-duration:11s}
@keyframes zxfl{to{transform:translate3d(0,-16px,0)}}
.zx-sh{position:absolute;width:140px;height:1.5px;background:linear-gradient(90deg,transparent,#fff 60%,#6ee7ff);opacity:0;transform:rotate(-28deg);animation:zxsh 7s linear infinite}
.zx-sh1{left:62%;top:6%}.zx-sh2{left:26%;top:30%;animation-delay:3.6s}
@keyframes zxsh{0%{opacity:0;transform:translate3d(0,0,0) rotate(-28deg)}4%{opacity:1}14%{opacity:0;transform:translate3d(-300px,170px,0) rotate(-28deg)}100%{opacity:0}}
html body .orb{display:none!important}
html body{font-family:'Plus Jakarta Sans',system-ui,sans-serif}
@keyframes zxspin{to{--zxa:360deg}}
@keyframes zxrise{from{opacity:0;transform:translate3d(0,26px,0) scale(.97)}to{opacity:1;transform:none}}
html body .card{position:relative!important;z-index:2!important;width:min(432px,calc(100% - 22px))!important;max-width:432px!important;margin:18px auto!important;border:0!important;border-radius:30px!important;background:linear-gradient(160deg,rgba(14,22,58,.9),rgba(4,7,24,.96) 70%)!important;box-shadow:0 40px 120px rgba(0,0,0,.72),0 0 90px rgba(88,76,255,.24),inset 0 1px 0 rgba(255,255,255,.08)!important;-webkit-backdrop-filter:blur(18px)!important;backdrop-filter:blur(18px)!important;overflow:hidden!important;animation:zxrise .9s cubic-bezier(.2,.85,.25,1) both!important}
html body .card:before{content:''!important;position:absolute!important;inset:0!important;z-index:5!important;border-radius:inherit!important;padding:1.5px!important;pointer-events:none!important;background:conic-gradient(from var(--zxa),rgba(110,231,255,0) 0 55%,#6ee7ff 70%,#8b7cff 82%,#ff5bd6 92%,rgba(255,91,214,0))!important;-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0)!important;-webkit-mask-composite:xor!important;mask-composite:exclude!important;animation:zxspin 7s linear infinite!important;opacity:1!important;filter:none!important}
html body .card:after{content:''!important;position:absolute!important;inset:0!important;z-index:0!important;pointer-events:none!important;background:radial-gradient(120% 60% at 50% 0,rgba(110,231,255,.09),transparent 60%)!important;border:0!important;box-shadow:none!important}
html body .card>*{position:relative;z-index:2}
html body .card-top{padding:20px 22px 16px!important;border-bottom:1px solid rgba(160,200,255,.1)!important}
html body .brand-name{font:800 .86rem 'Sora','Plus Jakarta Sans',sans-serif!important;letter-spacing:.08em!important;color:#f1f7ff!important}
html body .brand-logo{border-radius:12px!important;box-shadow:0 0 0 1px rgba(110,231,255,.4),0 0 18px rgba(110,231,255,.25)!important}
html body .secure-badge{border:1px solid rgba(80,242,192,.4)!important;background:rgba(80,242,192,.09)!important;color:#7ff7cf!important;border-radius:999px!important;padding:6px 12px!important;font:700 .66rem 'DM Mono',monospace!important;letter-spacing:.1em!important}
html body .secure-dot{background:#50f2c0!important;box-shadow:0 0 0 3px rgba(80,242,192,.15),0 0 12px #50f2c0!important}
html body .amount-section{padding:26px 22px 12px!important;text-align:center!important}
html body .amount-label{font:600 .68rem 'DM Mono',monospace!important;letter-spacing:.2em!important;color:#8fa6c8!important;text-transform:uppercase!important}
html body .amount-value{display:inline-block!important;margin:8px 0 6px!important;font:800 clamp(3.2rem,15vw,4.1rem)/1 'Sora','Plus Jakarta Sans',sans-serif!important;letter-spacing:-.05em!important;background:linear-gradient(100deg,#fff 10%,#9defff 48%,#c9b8ff 74%,#ffb4ea)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important;filter:drop-shadow(0 0 22px rgba(110,231,255,.32))}
html body .amount-currency{font-size:.52em!important;vertical-align:.5em!important;margin-right:4px!important;opacity:.9}
html body .amount-inr{font:600 .66rem 'DM Mono',monospace!important;letter-spacing:.16em!important;color:#7f97ba!important}
html body .upi-apps{justify-content:center!important;gap:10px!important;padding:12px 22px 4px!important;border:0!important}
html body .upi-label{font:600 .64rem 'DM Mono',monospace!important;letter-spacing:.14em!important;color:#8fa6c8!important;text-transform:uppercase}
html body .upi-icon{width:36px!important;height:36px!important;border-radius:12px!important;border:1px solid rgba(160,200,255,.2)!important;background:rgba(255,255,255,.96)!important;box-shadow:0 6px 16px rgba(0,0,0,.35)!important}
html body .qr-section{--zqs:238px;position:relative!important;padding:40px 24px 26px!important;display:flex!important;flex-direction:column!important;align-items:center!important}
html body .qr-section:before,html body .qr-section:after{content:'';position:absolute;z-index:0;border-radius:50%;pointer-events:none;left:50%}
html body .qr-section:before{width:292px;height:292px;margin-left:-146px;top:calc(40px + var(--zqs)/2 - 146px);border:1px dashed rgba(110,231,255,.3);background:radial-gradient(circle at 50% 0,#6ee7ff 0 3.5px,transparent 4.5px);animation:zxrot 26s linear infinite}
html body .qr-section:after{width:326px;height:326px;margin-left:-163px;top:calc(40px + var(--zqs)/2 - 163px);border:1px solid rgba(255,91,214,.16);background:radial-gradient(circle at 50% 100%,#ff5bd6 0 3px,transparent 4px);animation:zxrot 38s linear infinite reverse}
@keyframes zxrot{to{transform:rotate(360deg)}}
html body .qr-frame{position:relative!important;z-index:2!important;padding:14px!important;border:0!important;border-radius:24px!important;background:#fff!important;box-shadow:0 0 0 1px rgba(255,255,255,.7),0 0 0 7px rgba(110,231,255,.08),0 0 56px rgba(88,76,255,.45),0 24px 50px rgba(0,0,0,.55)!important;animation:none!important}
html body .qr-frame img{width:210px!important;height:210px!important;border-radius:6px!important;display:block}
html body .qr-frame:after{content:'';position:absolute;left:12px;right:12px;top:14px;height:2px;border-radius:2px;background:linear-gradient(90deg,transparent,#22d3ee,#8b7cff,transparent);box-shadow:0 0 14px 3px rgba(34,211,238,.55);animation:zxscan 3s ease-in-out infinite;pointer-events:none}
@keyframes zxscan{0%,100%{transform:translateY(0);opacity:0}8%{opacity:1}50%{transform:translateY(208px);opacity:1}58%{opacity:0}}
html body .qr-corner{display:block!important;width:26px!important;height:26px!important;border-color:#6ee7ff!important;filter:drop-shadow(0 0 6px rgba(110,231,255,.8))}
html body .qr-corner.tl{top:-7px!important;left:-7px!important;border-width:3px 0 0 3px!important;border-radius:12px 0 0 0!important}
html body .qr-corner.tr{top:-7px!important;right:-7px!important;border-width:3px 3px 0 0!important;border-radius:0 12px 0 0!important;border-color:#a78bff!important}
html body .qr-corner.bl{bottom:-7px!important;left:-7px!important;border-width:0 0 3px 3px!important;border-radius:0 0 0 12px!important;border-color:#a78bff!important}
html body .qr-corner.br{bottom:-7px!important;right:-7px!important;border-width:0 3px 3px 0!important;border-radius:0 0 12px 0!important;border-color:#ff7ee0!important}
html body .scan-hint{position:relative;z-index:2;margin-top:24px!important;padding:8px 16px;border-radius:999px;background:rgba(110,231,255,.07);border:1px solid rgba(110,231,255,.2);font:600 .76rem 'Plus Jakarta Sans',sans-serif!important;color:#a9bfdc!important}
html body .scan-hint span{color:#7eeaff!important}
html body .meta-row{gap:10px!important;padding:0 22px 14px!important}
html body .order-id-box,html body .timer-box{border-radius:16px!important;border:1px solid rgba(160,200,255,.14)!important;background:linear-gradient(160deg,rgba(110,231,255,.07),rgba(139,124,255,.05))!important;padding:11px 14px!important}
html body .meta-label,html body .timer-label{font:600 .56rem 'DM Mono',monospace!important;letter-spacing:.16em!important;color:#7f97ba!important;text-transform:uppercase}
html body .order-id-val{font:600 .7rem 'DM Mono',monospace!important;color:#dbeaff!important}
html body .timer-val{font:700 1.2rem 'DM Mono',monospace!important;color:#7eeaff!important;text-shadow:0 0 16px rgba(110,231,255,.5)!important}
html body .status-bar{position:relative;overflow:hidden;margin:0 22px 16px!important;border-radius:16px!important;border:1px solid rgba(139,124,255,.3)!important;background:linear-gradient(100deg,rgba(110,231,255,.09),rgba(139,124,255,.12))!important}
html body .status-bar:after{content:'';position:absolute;top:0;bottom:0;left:0;width:45%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.1),transparent);transform:translateX(-120%);animation:zxsweep 2.6s ease-in-out infinite;pointer-events:none}
@keyframes zxsweep{to{transform:translateX(320%)}}
html body .status-text{font:600 .8rem 'Plus Jakarta Sans',sans-serif!important;color:#d3e6ff!important}
html body .spinner{border-color:rgba(255,255,255,.14)!important;border-top-color:#6ee7ff!important;border-right-color:#ff5bd6!important}
html body .card-footer{border-top:1px solid rgba(160,200,255,.1)!important;padding:13px 20px 17px!important}
html body .footer-text{font:600 .6rem 'DM Mono',monospace!important;letter-spacing:.08em!important;color:#6f87aa!important}
@media(max-width:520px){html body .qr-section{--zqs:226px;padding:36px 16px 22px!important}html body .qr-section:before{top:calc(36px + var(--zqs)/2 - 146px)}html body .qr-section:after{top:calc(36px + var(--zqs)/2 - 163px)}html body .qr-frame{padding:12px!important}html body .qr-frame img{width:min(202px,56vw)!important;height:min(202px,56vw)!important}@keyframes zxscan{0%,100%{transform:translateY(0);opacity:0}8%{opacity:1}50%{transform:translateY(198px);opacity:1}58%{opacity:0}}}
/* ===== payment received overlay ===== */
html body #successOverlay.success-overlay{background:radial-gradient(70vw 50vh at 50% 0,rgba(88,76,255,.4),transparent 70%),radial-gradient(40vw 40vh at 0% 100%,rgba(80,242,192,.14),transparent 70%),radial-gradient(40vw 40vh at 100% 90%,rgba(255,91,214,.16),transparent 70%),#02030c!important;-webkit-backdrop-filter:none!important;backdrop-filter:none!important}
html body #successOverlay .success-card{position:relative!important;width:min(440px,100%)!important;max-width:440px!important;padding:34px 24px 22px!important;border:0!important;border-radius:32px!important;background:linear-gradient(160deg,rgba(14,24,62,.92),rgba(4,8,26,.97) 72%)!important;box-shadow:0 40px 130px rgba(0,0,0,.78),0 0 100px rgba(80,242,192,.14),0 0 80px rgba(88,76,255,.22),inset 0 1px 0 rgba(255,255,255,.09)!important;overflow:hidden!important;text-align:center!important}
html body #successOverlay .success-card:before{content:''!important;position:absolute!important;inset:0!important;z-index:6!important;border-radius:inherit!important;padding:1.5px!important;pointer-events:none!important;background:conic-gradient(from var(--zxa),rgba(80,242,192,0) 0 50%,#50f2c0 66%,#6ee7ff 78%,#8b7cff 88%,#ff5bd6 95%,rgba(255,91,214,0))!important;-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0)!important;-webkit-mask-composite:xor!important;mask-composite:exclude!important;animation:zxspin 6s linear infinite!important}
html body #successOverlay .success-card:after{content:''!important;position:absolute!important;left:-30%;top:0;width:60%;height:100%;z-index:5;border:0!important;border-radius:0!important;background:linear-gradient(105deg,transparent,rgba(255,255,255,.12),transparent)!important;box-shadow:none!important;transform:translateX(-60%) skewX(-14deg);animation:zxholo 1.6s .5s ease-out 1 both;pointer-events:none}
@keyframes zxholo{to{transform:translateX(420%) skewX(-14deg)}}
html body #successOverlay .success-card>*{position:relative;z-index:2}
html body #successOverlay .success-topline{justify-content:center!important;margin:0 0 22px!important;font:700 .62rem 'DM Mono',monospace!important;letter-spacing:.24em!important;color:#8ff7d3!important}
html body #successOverlay .success-topline-line{display:none!important}
html body #successOverlay .success-live-dot{background:#50f2c0!important;box-shadow:0 0 0 4px rgba(80,242,192,.14),0 0 14px #50f2c0!important}
html body #successOverlay .success-ring{position:relative!important;width:116px!important;height:116px!important;margin:0 auto 22px!important;overflow:visible!important}
html body #successOverlay .success-ring:before,html body #successOverlay .success-ring:after{content:''!important;position:absolute!important;inset:0!important;border-radius:50%!important;border:2px solid rgba(80,242,192,.55)!important;background:none!important;opacity:0;transform:scale(.7);animation:zxripple 2.4s 0.7s ease-out infinite!important;box-shadow:none!important}
html body #successOverlay .success-ring:after{animation-delay:1.5s!important;border-color:rgba(110,231,255,.5)!important}
@keyframes zxripple{0%{opacity:.8;transform:scale(.8)}100%{opacity:0;transform:scale(1.85)}}
html body #successOverlay .success-ring-outer{inset:-7px!important;z-index:1;background:conic-gradient(from 0deg,#50f2c0,#6ee7ff,#8b7cff,#ff5bd6,#50f2c0)!important;opacity:.9!important;filter:none!important;box-shadow:0 0 34px rgba(80,242,192,.4)!important;animation:zxrot 6s linear infinite!important;-webkit-mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px))}
html body #successOverlay .success-ring-outer:after{display:none!important}
html body #successOverlay .success-icon-circle{inset:10px!important;z-index:2;border:1px solid rgba(255,255,255,.4)!important;background:radial-gradient(circle at 32% 24%,#b4ffe6,#1ccf95 46%,#06594f)!important;box-shadow:inset 0 2px 0 rgba(255,255,255,.5),0 0 0 8px rgba(80,242,192,.1),0 16px 40px rgba(20,200,150,.5)!important}
html body #successOverlay .success-icon-circle svg{width:48px!important;height:48px!important;stroke:#fff!important;stroke-width:3!important}
html body #successOverlay .success-icon-circle polyline{stroke-dasharray:24;stroke-dashoffset:24;animation:zxdraw .55s .55s cubic-bezier(.6,.1,.3,1) forwards}
@keyframes zxdraw{to{stroke-dashoffset:0}}
.zx-spark{position:absolute;left:50%;top:50%;width:6px;height:6px;margin:-3px;border-radius:50%;background:var(--c);box-shadow:0 0 10px var(--c);opacity:0;animation:zxspark 1.1s .6s ease-out forwards;pointer-events:none}
@keyframes zxspark{0%{opacity:1;transform:rotate(var(--a)) translateX(30px) scale(1)}100%{opacity:0;transform:rotate(var(--a)) translateX(var(--d)) scale(.2)}}
html body #successOverlay .success-badge{padding:7px 14px!important;margin:0 0 12px!important;border:1px solid rgba(80,242,192,.4)!important;background:rgba(80,242,192,.1)!important;color:#8ff7d3!important;font:700 .62rem 'DM Mono',monospace!important;letter-spacing:.18em!important;border-radius:999px!important}
html body #successOverlay .success-title{margin:0 0 8px!important;font:800 clamp(2.1rem,9vw,2.7rem)/1.05 'Sora','Plus Jakarta Sans',sans-serif!important;letter-spacing:-.05em!important;background:linear-gradient(100deg,#fff 12%,#a8f7de 48%,#9defff 72%,#ffb8ec)!important;-webkit-background-clip:text!important;background-clip:text!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important}
html body #successOverlay .success-sub{max-width:310px!important;margin:0 auto!important;font:500 .84rem/1.6 'Plus Jakarta Sans',sans-serif!important;color:#a9bddb!important}
html body #successOverlay .success-details{position:relative;margin:24px 0 0!important;padding:20px 16px 22px!important;border:1px solid rgba(80,242,192,.28)!important;border-radius:22px 22px 6px 6px!important;background:linear-gradient(160deg,rgba(80,242,192,.12),rgba(110,231,255,.05) 60%,rgba(139,124,255,.08))!important;box-shadow:inset 0 0 30px rgba(80,242,192,.05)!important}
html body #successOverlay .success-details .success-detail span{font:600 .58rem 'DM Mono',monospace!important;letter-spacing:.24em!important;color:#8fc9b8!important}
html body #successOverlay .success-details .success-detail:first-child strong{display:block;margin-top:8px!important;font:800 clamp(2.6rem,12vw,3.2rem)/1 'Sora','Plus Jakarta Sans',sans-serif!important;letter-spacing:-.05em!important;color:#eafff8!important;text-shadow:0 0 28px rgba(80,242,192,.5)!important;font-variant-numeric:tabular-nums}
html body #successOverlay .success-meta{position:relative;margin:0 0 14px!important;padding:16px 12px 12px!important;gap:8px!important;border:1px solid rgba(160,200,255,.14)!important;border-top:2px dashed rgba(160,200,255,.28)!important;border-radius:6px 6px 22px 22px!important;background:rgba(4,10,30,.6)!important}
html body #successOverlay .success-meta:before,html body #successOverlay .success-meta:after{content:'';position:absolute;top:-10px;width:18px;height:18px;border-radius:50%;background:#050a22;border:1px solid rgba(160,200,255,.14)}
html body #successOverlay .success-meta:before{left:-10px}html body #successOverlay .success-meta:after{right:-10px}
html body #successOverlay .success-meta-item{border:1px solid rgba(160,200,255,.12)!important;border-radius:14px!important;background:rgba(110,231,255,.04)!important;padding:10px 11px!important}
html body #successOverlay .success-meta-item span{font:600 .5rem 'DM Mono',monospace!important;letter-spacing:.16em!important;color:#7f97ba!important}
html body #successOverlay .success-meta-item strong{font:600 .66rem 'DM Mono',monospace!important;color:#e4efff!important}
html body #successOverlay .success-meta-item strong.success-confirmed{color:#7ff7cf!important}
html body #successOverlay .success-brand{border:1px solid rgba(160,200,255,.14)!important;border-radius:16px!important;background:rgba(4,10,30,.6)!important;padding:11px 13px!important;color:#cfe3ff!important;font:700 .72rem 'Plus Jakarta Sans',sans-serif!important}
html body #successOverlay .success-brand-logo{width:28px!important;height:28px!important;border-radius:9px!important}
html body #successOverlay .success-brand em{color:#7eeaff!important}
html body #successOverlay .success-brand small{color:#7f97ba!important}
#zxConf{position:fixed;inset:0;width:100%;height:100%;z-index:10001;pointer-events:none}
@media(max-width:520px){html body #successOverlay .success-card{padding:28px 16px 16px!important;border-radius:26px!important}}
@media(prefers-reduced-motion:reduce){.zx-st,.zx-pl,.zx-sh,html body .card,html body .card:before,html body .qr-section:before,html body .qr-section:after,html body .qr-frame:after,html body .status-bar:after,html body #successOverlay *,.zx-spark{animation:none!important}}

/* v4.1 fix: seam-free gradient borders (no mask technique) */
html body .card:before,html body #successOverlay .success-card:before{content:none!important;display:none!important}
html body .card{border:1.5px solid transparent!important;background:linear-gradient(160deg,#0d1640,#04071a 72%) padding-box,conic-gradient(from var(--zxa),rgba(110,231,255,.14) 0 52%,#6ee7ff 68%,#8b7cff 82%,#ff5bd6 93%,rgba(110,231,255,.14)) border-box!important;-webkit-backdrop-filter:none!important;backdrop-filter:none!important;animation:zxrise .9s cubic-bezier(.2,.85,.25,1) both,zxspin 7s linear infinite!important}
html body #successOverlay .success-card{border:1.5px solid transparent!important;background:linear-gradient(160deg,#0e1840,#050a1e 74%) padding-box,conic-gradient(from var(--zxa),rgba(80,242,192,.14) 0 52%,#50f2c0 68%,#8b7cff 82%,#ff5bd6 93%,rgba(80,242,192,.14)) border-box!important;animation:zxspin 6s linear infinite!important}

</style>
</head>
<body>
<div class="zx-sky" aria-hidden="true"><i class="zx-st zx-st1"></i><i class="zx-st zx-st2"></i><i class="zx-pl zx-pl1"></i><i class="zx-pl zx-pl2"></i><i class="zx-sh zx-sh1"></i><i class="zx-sh zx-sh2"></i></div>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="card">
    <!-- Top bar -->
    <div class="card-top">
        <div class="brand">
            <img class="brand-logo zentro-site-logo" src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY logo">
            <span class="brand-name">ZENTRO PAY GATEWAY</span>
        </div>
        <div class="secure-badge">
            <span class="secure-dot"></span>
            Secure
        </div>
    </div>

    <!-- Amount -->
    <div class="amount-section">
        <div class="amount-label">Order Total</div>
        <div class="amount-value">
            <span class="amount-currency">₹</span><?php echo htmlspecialchars(number_format((float)$display_amount, 2)); ?>
        </div>
        <div class="amount-inr">INR · UPI Payment</div>
    </div>

    <!-- UPI app icons -->
    <div class="upi-apps">
        <span class="upi-label">Pay via</span>
        <div class="upi-icon upi-gpay"><img src="/assets/googlepay.svg" alt="Google Pay"></div>
        <div class="upi-icon upi-phonepe"><img src="/assets/phonepe.svg" alt="PhonePe"></div>
        <div class="upi-icon upi-paytm"><img src="/assets/paytm.svg" alt="Paytm"></div>
        <div class="upi-icon upi-fampay"><img src="/assets/fampay.svg" alt="FamPay"></div>
    </div>

    <!-- QR Code -->
    <div class="qr-section">
        <div class="qr-frame" id="qrContainer">
            <span class="qr-corner tl"></span>
            <span class="qr-corner tr"></span>
            <span class="qr-corner bl"></span>
            <span class="qr-corner br"></span>
            <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="UPI QR Code" id="qrImg">
        </div>
        <div class="scan-hint">Scan with <span>any UPI app</span> to pay</div>
    </div>

    <!-- Order + Timer -->
    <div class="meta-row">
        <div class="order-id-box">
            <div class="meta-label">Order ID</div>
            <div class="order-id-val"><?php echo htmlspecialchars($order_id); ?></div>
        </div>
        <div class="timer-box">
            <div class="timer-label">Expires in</div>
            <div class="timer-val" id="countdown"><?php echo gmdate("i:s", max(0, $timeLeft)); ?></div>
        </div>
    </div>

    <!-- Status -->
    <div class="status-bar">
        <span class="spinner" id="spinnerEl"></span>
        <span class="status-text" id="statusText">Waiting for payment confirmation…</span>
    </div>

    <!-- Footer -->
    <div class="card-footer">
        <span class="footer-lock">🔒</span>
        <span class="footer-text">Powered by ZENTRO PAY GATEWAY · Secure Checkout</span>
    </div>
</div>

<script>
/* ZENTRO premium success celebration: count-up, sparks, confetti (auto-stops, respects reduced motion) */
window.zxCelebrate=function(ov){
 try{
  var RM=matchMedia('(prefers-reduced-motion:reduce)').matches;
  var ring=ov.querySelector('.success-ring');
  if(ring&&!RM){var cs=['#50f2c0','#6ee7ff','#8b7cff','#ff5bd6','#f5c04a'];for(var i=0;i<14;i++){var s=document.createElement('i');s.className='zx-spark';s.style.setProperty('--a',(i*360/14)+'deg');s.style.setProperty('--d',(70+Math.random()*34)+'px');s.style.setProperty('--c',cs[i%5]);ring.appendChild(s)}}
  var el=ov.querySelector('.success-detail:first-child strong');
  if(el&&!RM){var m=String(el.textContent).match(/[\d.,]+/);if(m){var to=parseFloat(m[0].replace(/,/g,''));if(!isNaN(to)){var t0=null,dur=1100;el.textContent='₹0.00';setTimeout(function(){requestAnimationFrame(function f(t){if(t0===null)t0=t;var p=Math.min((t-t0)/dur,1),e=1-Math.pow(1-p,3);el.textContent='₹'+(to*e).toFixed(2);if(p<1)requestAnimationFrame(f)})},600)}}}
  if(RM)return;
  var cv=document.createElement('canvas');cv.id='zxConf';document.body.appendChild(cv);
  var D=Math.min(devicePixelRatio||1,2),W=cv.width=innerWidth*D,H=cv.height=innerHeight*D,x=cv.getContext('2d');
  var col=['#50f2c0','#6ee7ff','#8b7cff','#ff5bd6','#f5c04a','#ffffff'],P=[],N=innerWidth<600?70:110;
  for(var j=0;j<N;j++){var a=(-Math.PI/2)+(Math.random()-.5)*1.5,v=(9+Math.random()*13)*D;P.push({x:W/2,y:H*.34,vx:Math.cos(a)*v*(.6+Math.random()),vy:Math.sin(a)*v,w:(5+Math.random()*6)*D,h:(3+Math.random()*4)*D,r:Math.random()*6.28,vr:(Math.random()-.5)*.4,c:col[j%6],l:1})}
  var st=null;(function loop(t){if(st===null)st=t;var k=t-st;x.clearRect(0,0,W,H);var alive=0;
   for(var q=0;q<P.length;q++){var p=P[q];p.vy+=.34*D;p.vx*=.992;p.x+=p.vx;p.y+=p.vy;p.r+=p.vr;if(k>1800)p.l-=.03;if(p.l>0&&p.y<H+40){alive++;x.globalAlpha=Math.max(p.l,0);x.save();x.translate(p.x,p.y);x.rotate(p.r);x.fillStyle=p.c;x.fillRect(-p.w/2,-p.h/2,p.w,p.h);x.restore()}}
   if(alive&&k<4200)requestAnimationFrame(loop);else cv.remove()})(performance.now());
 }catch(e){}
};
</script>
<script>
(() => {
    const successAudioUrl = <?php echo json_encode('/success.mp3'); ?>;
    let successAudio = null;
    let successAudioUnlocked = false;
    function unlockSuccessAudio(){ try { successAudio = successAudio || new Audio(successAudioUrl); successAudio.preload = 'auto'; successAudio.volume = 0.78; const Ctx = window.AudioContext || window.webkitAudioContext; if (Ctx) { window.zentroAudioContext = window.zentroAudioContext || new Ctx(); window.zentroAudioContext.resume(); } successAudioUnlocked = true; } catch(e) {} }
    function playPaymentSuccessCue(){ try { unlockSuccessAudio(); if (successAudio) { successAudio.currentTime = 0; const p = successAudio.play(); if (p && p.catch) p.catch(()=>{}); } if (window.zentroAudioContext) { const c=window.zentroAudioContext, now=c.currentTime; [523.25,659.25,783.99,1046.5].forEach((freq,i)=>{const o=c.createOscillator(),g=c.createGain(),t=now+i*.085;o.type='sine';o.frequency.setValueAtTime(freq,t);g.gain.setValueAtTime(.0001,t);g.gain.exponentialRampToValueAtTime(.065,t+.018);g.gain.exponentialRampToValueAtTime(.0001,t+.34);o.connect(g);g.connect(c.destination);o.start(t);o.stop(t+.36);});} } catch(e) {} }
    document.addEventListener('pointerdown', unlockSuccessAudio, {passive:true});
    document.addEventListener('keydown', unlockSuccessAudio, {passive:true});
    const orderId  = "<?php echo htmlspecialchars($order_id); ?>";
    const pageSlug = <?php echo json_encode($slug); ?>;
    const customRedirectUrl = <?php echo json_encode($redirect_url); ?>;
    let timeLeft   = <?php echo max(0, (int)$timeLeft); ?>;
    let isPaid     = false;
    let verifyInFlight = false;
    let verifyTimer = null;

    // Countdown timer
    const timerEl = document.getElementById('countdown');
    const timerInterval = setInterval(() => {
        if (isPaid) return;
        timeLeft--;
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            if (timerEl) {
                timerEl.textContent = "00:00";
                timerEl.style.color = "#f87171";
            }
            const statusTxt = document.getElementById('statusText');
            if (statusTxt) statusTxt.textContent = "Session expired — please refresh the page.";
            const spinner = document.getElementById('spinnerEl');
            if (spinner) spinner.style.display = 'none';
            return;
        }
        if (timerEl) {
            const m = Math.floor(timeLeft / 60).toString().padStart(2, '0');
            const s = (timeLeft % 60).toString().padStart(2, '0');
            timerEl.textContent = m + ':' + s;
        }
    }, 1000);

    function showSuccessUI(resData) {
        const paymentCard = document.querySelector('.card');
        if (paymentCard) paymentCard.style.display = 'none';
        
        const overlay = document.createElement('div');
        const successAmount = resData && resData.amount ? Number(resData.amount).toFixed(2) : '—';
        const successOrderId = resData && resData.order_id ? resData.order_id : orderId;
        const successUtr = resData && resData.utr ? resData.utr : 'Verified by gateway';
        const successTxn = resData && resData.transaction_id ? resData.transaction_id : 'UPI transaction';
        overlay.className = 'success-overlay';
        overlay.id = 'successOverlay';
        overlay.innerHTML = `
            <div class="receipt-space-scene" aria-hidden="true"><span class="scene-starfield"></span><span class="scene-planet scene-planet-cyan"><i class="scene-planet-ring"></i></span><span class="scene-planet scene-planet-pink"><i class="scene-planet-ring"></i></span><span class="scene-moon"></span><span class="scene-orbit scene-orbit-one"></span><span class="scene-orbit scene-orbit-two"></span><span class="scene-spacecraft"><svg viewBox="0 0 72 32" fill="none"><path d="M5 17c12-2 18-10 33-10 11 0 20 5 29 11-10 4-18 8-29 8-15 0-23-7-33-9Z" fill="#b5f6ff" stroke="#e9fdff" stroke-width="1.5"/><path d="M30 10 24 3h13l6 6M31 23l-6 7h14l5-6" fill="#8b7cff" stroke="#c9c1ff" stroke-width="1.2"/><circle cx="51" cy="17" r="3.3" fill="#ff91e2"/><path d="M4 17h-3M70 17h2" stroke="#ff91e2" stroke-width="2" stroke-linecap="round"/></svg></span></div>
            <div class="success-card">
                <div class="success-topline"><span class="success-live-dot"></span> PAYMENT CONFIRMED <span class="success-topline-line"></span></div>
                <div class="success-ring">
                    <div class="success-ring-outer"></div>
                    <div class="success-icon-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                </div>
                <div class="success-badge"><span>✓</span> SUCCESSFUL</div>
                <div class="success-title">Payment received</div>
                <div class="success-sub">${orderId.startsWith('PLAN') ? 'Your plan is active. Taking you back to the command center...' : 'Your payment has been verified and securely recorded.'}</div>
                <div class="success-details">
                    <div class="success-detail"><span>AMOUNT PAID</span><strong>₹${successAmount}</strong></div>
                    <div class="success-detail"><span>PAYMENT STATUS</span><strong class="success-confirmed">CONFIRMED</strong></div>
                </div>
                <div class="success-meta">
                    <div class="success-meta-item"><span>ORDER ID</span><strong>${successOrderId}</strong></div>
                    <div class="success-meta-item"><span>UPI REFERENCE</span><strong>${successUtr}</strong></div>
                    <div class="success-meta-item"><span>TRANSACTION</span><strong>${successTxn}</strong></div>
                    <div class="success-meta-item"><span>VERIFICATION</span><strong class="success-confirmed">SMS VERIFIED</strong></div>
                </div>
                <div class="success-brand"><img class="success-brand-logo" src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY logo"><span>Paid securely with <em>ZENTRO</em></span><small>UPI</small></div>
            </div>
        `;
        document.body.appendChild(overlay);
        if (window.zxCelebrate) window.zxCelebrate(overlay);
        setTimeout(() => overlay.classList.add('active'), 50);
        playPaymentSuccessCue();
        
        if (orderId.startsWith('PLAN')) {
            setTimeout(() => {
                window.location.href = '/dashboard.php';
            }, 3000);
        } else if (customRedirectUrl) {
            setTimeout(() => {
                try {
                    let u = new URL(customRedirectUrl);
                    if (resData) {
                        if (resData.order_id) u.searchParams.set('order_id', resData.order_id);
                        u.searchParams.set('status', 'success');
                        if (resData.amount) u.searchParams.set('amount', resData.amount);
                        if (resData.utr) u.searchParams.set('utr', resData.utr);
                        if (resData.transaction_id) u.searchParams.set('transaction_id', resData.transaction_id);
                    }
                    window.location.href = u.toString();
                } catch(e) {
                    window.location.href = customRedirectUrl;
                }
            }, 3000);
        }
    }

    // Anti-tampering: Capture original XHR to prevent network interception
    const _OriginalXHR = window.XMLHttpRequest;
    
    // Poll for payment
    function verifyPayment() {
        if (isPaid || timeLeft <= 0 || verifyInFlight) return;
        verifyInFlight = true;
        const url = pageSlug 
            ? ('/pay/' + pageSlug + '?action=verify&order_id=' + encodeURIComponent(orderId) + '&slug=' + encodeURIComponent(pageSlug) + '&_ts=' + Date.now())
            : ('/pay?action=verify&order_id=' + encodeURIComponent(orderId) + '&_ts=' + Date.now());
        
        try {
            const xhr = new _OriginalXHR();
            xhr.open('GET', url, true);
            xhr.setRequestHeader('Cache-Control', 'no-cache, no-store, must-revalidate');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    verifyInFlight = false;
                    if (xhr.status === 200) {
                        try {
                            const data = JSON.parse(xhr.responseText);
                            if (data && data.status === 'success') {
                                isPaid = true;
                                clearInterval(timerInterval);
                                if (verifyTimer) clearInterval(verifyTimer);
                                showSuccessUI(data.data);
                            }
                        } catch(e) {}
                    }
                }
            };
            xhr.send();
        } catch(e) {}
    }

    // UPI app se wapas aate hi turant check
    document.addEventListener('visibilitychange', () => { if (!document.hidden) verifyPayment(); });
    window.addEventListener('focus', verifyPayment);

    setTimeout(() => {
        verifyPayment();
        verifyTimer = setInterval(verifyPayment, 2000);
    }, 3000);
})();
</script>
</body>
</html>
