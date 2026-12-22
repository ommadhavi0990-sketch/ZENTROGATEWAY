<?php
/**
 * ZENTRO PAY GATEWAY subscription email notifications.
 * Run from the hosting control panel via PHP CLI every five minutes.
 * Supports --dry-run to report due messages without sending them.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$timezoneName = trim((string)(getenv('ZENTRO_TIMEZONE') ?: 'Asia/Kolkata'));
try {
    $timezone = new DateTimeZone($timezoneName);
} catch (Exception $e) {
    $timezone = new DateTimeZone('Asia/Kolkata');
    $timezoneName = 'Asia/Kolkata';
}
date_default_timezone_set($timezoneName);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/subscription-email.php';

$dryRun = in_array('--dry-run', $argv, true);

function zentro_notification_html_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function zentro_notification_claim(PDO $db, array $notice) {
    $insert = $db->prepare("INSERT IGNORE INTO subscription_email_notifications
        (user_id, plan_id, period_started_at, event_key, status, attempts, created_at, updated_at)
        VALUES (?, ?, ?, ?, 'sending', 1, NOW(), NOW())");
    $insert->execute([$notice['user_id'], $notice['plan_id'], $notice['period_started_at'], $notice['event_key']]);
    if ($insert->rowCount() === 1) return true;

    // A failed delivery can retry after a cooling-off period. A stale 'sending'
    // row can be recovered if a PHP process died while talking to SMTP.
    $retry = $db->prepare("UPDATE subscription_email_notifications
        SET status='sending', attempts=attempts+1, updated_at=NOW(), last_error=NULL
        WHERE user_id=? AND plan_id=? AND period_started_at=? AND event_key=?
          AND ((status='failed' AND updated_at <= DATE_SUB(NOW(), INTERVAL 30 MINUTE))
            OR (status='sending' AND updated_at <= DATE_SUB(NOW(), INTERVAL 30 MINUTE)))");
    $retry->execute([$notice['user_id'], $notice['plan_id'], $notice['period_started_at'], $notice['event_key']]);
    return $retry->rowCount() === 1;
}

function zentro_notification_mark(PDO $db, array $notice, $status, $error = null) {
    $stmt = $db->prepare("UPDATE subscription_email_notifications
        SET status=?, sent_at=?, updated_at=NOW(), last_error=?
        WHERE user_id=? AND plan_id=? AND period_started_at=? AND event_key=?");
    $stmt->execute([
        $status,
        $status === 'sent' ? date('Y-m-d H:i:s') : null,
        $error !== null ? substr((string)$error, 0, 450) : null,
        $notice['user_id'], $notice['plan_id'], $notice['period_started_at'], $notice['event_key']
    ]);
}

function zentro_notification_copy(array $notice, $daysLeft, $appUrl, DateTimeZone $timezone) {
    $planName = trim((string)$notice['plan_name']) ?: 'Monthly plan';
    $used = (int)$notice['quota_used'];
    $total = (int)$notice['quota_total'];
    $remaining = (int)$notice['quota_remaining'];
    $expiry = new DateTimeImmutable($notice['expires_at'], $timezone);
    $expiryText = $expiry->format('j M Y, g:i A T');

    switch ($notice['event_key']) {
        case 'quota_80':
            $subjectLine = 'Your plan quota is almost used';
            $title = 'You are nearing your monthly quota';
            $intro = 'You have used at least 80% of this paid plan’s successful-transaction quota. Review your usage so you can plan ahead.';
            $button = 'Review my plan';
            break;
        case 'quota_100':
            $subjectLine = 'Your monthly transaction quota is used';
            $title = 'Your plan quota is fully used';
            $intro = 'The successful-transaction quota for this month has been used. New payment orders may pause until a paid renewal is activated.';
            $button = 'Renew my plan';
            break;
        case 'expiry_7':
        case 'expiry_3':
        case 'expiry_1':
            if ($daysLeft <= 0) {
                $window = 'today';
            } elseif ($daysLeft === 1) {
                $window = 'in about 1 day';
            } else {
                $window = 'in about ' . (int)$daysLeft . ' days';
            }
            $subjectLine = $planName . ' expires ' . $window;
            $title = 'Your subscription is ending soon';
            $intro = 'Your ' . $planName . ' plan is scheduled to expire ' . $window . '. Check your usage and choose a paid plan when you are ready. There is no automatic debit.';
            $button = $remaining > 0 ? 'Check my subscription' : 'Renew my plan';
            break;
        case 'expired':
            $subjectLine = 'Your subscription has expired';
            $title = 'Your plan period has ended';
            $intro = 'Your ' . $planName . ' plan expired on ' . $expiryText . '. New payment orders are paused until you choose and pay for a new plan.';
            $button = 'Renew my plan';
            break;
        default:
            throw new InvalidArgumentException('Unknown subscription notification event.');
    }

    $renewUrl = rtrim($appUrl, '/') . '/dashboard.php?tab=plans';
    $e = 'zentro_notification_html_escape';
    $safePlan = $e($planName);
    $safeTitle = $e($title);
    $safeIntro = $e($intro);
    $safeButton = $e($button);
    $safeExpiry = $e($expiryText);
    $safeUrl = $e($renewUrl);
    $safeUsed = number_format($used);
    $safeTotal = number_format($total);
    $safeRemaining = number_format($remaining);
    $progress = $total > 0 ? min(100, (int)round($used * 100 / $total)) : 0;
    $progress = max(0, $progress);

    $html = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $safeTitle . '</title></head>' .
        '<body style="margin:0;padding:24px 10px;background:#050816;color:#eef7ff;font-family:Arial,Helvetica,sans-serif">' .
        '<div style="display:none;max-height:0;overflow:hidden;opacity:0">ZENTRO PAY GATEWAY subscription update for ' . $safePlan . '.</div>' .
        '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;border:1px solid #23375b;border-radius:20px;overflow:hidden;background:#081329">' .
        '<tr><td style="padding:26px 30px;background:linear-gradient(110deg,#08142e,#15133b 62%,#24143c);border-bottom:1px solid #283d62">' .
        '<div style="font-size:12px;font-weight:800;letter-spacing:3px;color:#81eaff">ZENTRO <span style="color:#d4d9ff">PAY GATEWAY</span></div>' .
        '<div style="margin-top:8px;font-size:10px;letter-spacing:2px;color:#91a8ca">SUBSCRIPTION CONTROL CENTER</div></td></tr>' .
        '<tr><td style="padding:32px 30px 12px"><div style="display:inline-block;padding:7px 10px;border-radius:999px;background:#102748;border:1px solid #285270;color:#8deaff;font-size:10px;font-weight:700;letter-spacing:1.2px">ACCOUNT PLAN UPDATE</div>' .
        '<h1 style="margin:18px 0 12px;font-size:26px;line-height:1.25;color:#f4f8ff">' . $safeTitle . '</h1>' .
        '<p style="margin:0;color:#b2c4dc;font-size:15px;line-height:1.7">Hi ' . $e($notice['username']) . ', ' . $safeIntro . '</p></td></tr>' .
        '<tr><td style="padding:18px 30px 8px"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #26385b;border-radius:14px;background:#0b1933">' .
        '<tr><td style="padding:18px 18px 8px;color:#8ea8cb;font-size:11px;letter-spacing:1px">PLAN</td><td align="right" style="padding:18px 18px 8px;color:#f0f7ff;font-size:14px;font-weight:700">' . $safePlan . '</td></tr>' .
        '<tr><td style="padding:7px 18px;color:#8ea8cb;font-size:12px">Successful transactions used</td><td align="right" style="padding:7px 18px;color:#f0f7ff;font-size:13px;font-weight:700">' . $safeUsed . ' / ' . $safeTotal . '</td></tr>' .
        '<tr><td style="padding:7px 18px;color:#8ea8cb;font-size:12px">Quota remaining</td><td align="right" style="padding:7px 18px;color:#83e9ff;font-size:13px;font-weight:700">' . $safeRemaining . '</td></tr>' .
        '<tr><td style="padding:7px 18px 16px;color:#8ea8cb;font-size:12px">Plan expiry</td><td align="right" style="padding:7px 18px 16px;color:#d7d9ff;font-size:13px;font-weight:700">' . $safeExpiry . '</td></tr>' .
        '<tr><td colspan="2" style="padding:0 18px 18px"><div style="height:7px;border-radius:99px;background:#1a2a48;overflow:hidden"><div style="width:' . $progress . '%;height:7px;border-radius:99px;background:linear-gradient(90deg,#6ee7ff,#8b7cff,#ff5bd6)"></div></div><div style="margin-top:7px;color:#839bbd;font-size:10px">' . $progress . '% quota used</div></td></tr>' .
        '</table></td></tr>' .
        '<tr><td align="center" style="padding:24px 30px 12px"><a href="' . $safeUrl . '" style="display:inline-block;padding:14px 24px;border-radius:11px;background:linear-gradient(100deg,#6ee7ff,#8b7cff 58%,#ff5bd6);color:#071022;text-decoration:none;font-size:14px;font-weight:800">' . $safeButton . ' &nbsp; →</a>' .
        '<div style="padding-top:13px;color:#8196b4;font-size:11px">The button opens your ZENTRO dashboard’s Plans section.</div></td></tr>' .
        '<tr><td style="padding:22px 30px 28px"><div style="height:1px;background:#1d2b47"></div><p style="margin:17px 0 0;color:#93a8c5;font-size:11px;line-height:1.7">This is an account service email from <strong style="color:#cbdcff">ZENTRO PAY GATEWAY</strong>. Plans renew manually; no automatic payment will be taken. If you have already renewed, you can ignore this reminder.</p></td></tr>' .
        '</table><div style="max-width:620px;margin:14px auto 0;text-align:center;color:#607491;font-size:10px">Automated subscription notice · Please do not reply to this email.</div></body></html>';

    $text = "ZENTRO PAY GATEWAY — Subscription update\n\n" .
        'Hi ' . (string)$notice['username'] . ",\n\n" . $intro . "\n\n" .
        'Plan: ' . $planName . "\n" .
        'Successful transactions used: ' . $safeUsed . ' / ' . $safeTotal . "\n" .
        'Quota remaining: ' . $safeRemaining . "\n" .
        'Plan expiry: ' . $expiryText . "\n\n" .
        $button . ': ' . $renewUrl . "\n\n" .
        "Plans renew manually; no automatic payment will be taken.\nZENTRO PAY GATEWAY";

    return [
        'subject' => 'ZENTRO PAY GATEWAY | ' . $subjectLine,
        'html' => $html,
        'text' => $text,
    ];
}

function zentro_subscription_ensure_notification_tables(PDO $db) {
    $db->exec("CREATE TABLE IF NOT EXISTS subscription_email_notifications (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT NOT NULL,
        plan_id INT NOT NULL,
        period_started_at DATETIME NOT NULL,
        event_key VARCHAR(24) NOT NULL,
        status VARCHAR(16) NOT NULL DEFAULT 'sending',
        attempts INT NOT NULL DEFAULT 0,
        sent_at DATETIME NULL,
        last_error VARCHAR(450) NULL,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL,
        UNIQUE KEY uniq_subscription_email_event (user_id, plan_id, period_started_at, event_key),
        KEY idx_subscription_email_status (status, updated_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function zentro_subscription_due_events(array $subscription, DateTimeImmutable $now, DateTimeZone $timezone) {
    $events = [];
    $expiry = new DateTimeImmutable($subscription['quota_expires_at'], $timezone);
    $total = (int)$subscription['plan_quota'] + max(0, (int)$subscription['quota_bonus']);
    $used = max(0, (int)$subscription['quota_used']);
    $remaining = max(0, $total - $used);
    $active = $expiry > $now;

    if ($active && $total > 0) {
        if ($used >= $total) {
            $events[] = 'quota_100';
        } elseif ($used >= (int)ceil($total * 0.80)) {
            $events[] = 'quota_80';
        }
    }

    if ($active && $now->format('H:i') >= '09:00') {
        $today = $now->setTime(0, 0, 0);
        $expiryDay = $expiry->setTime(0, 0, 0);
        $daysLeft = (int)$today->diff($expiryDay)->format('%r%a');
        if ($daysLeft <= 7 && $daysLeft > 3) {
            $events[] = 'expiry_7';
        } elseif ($daysLeft <= 3 && $daysLeft > 1) {
            $events[] = 'expiry_3';
        } elseif ($daysLeft <= 1 && $daysLeft >= 0) {
            $events[] = 'expiry_1';
        }
    } elseif (!$active) {
        // On first install, do not send an expiry campaign to old lapsed accounts.
        // A three-day window still recovers from a short cron outage.
        $firstThreeDays = $now->modify('-3 days');
        if ($expiry <= $now && $expiry >= $firstThreeDays) {
            $events[] = 'expired';
        }
    }

    return array_values(array_unique($events));
}

function zentro_subscription_notice(array $subscription, $eventKey, $appUrl, DateTimeZone $timezone, $daysLeft = null) {
    $notice = $subscription;
    $notice['event_key'] = $eventKey;
    $notice['quota_total'] = (int)$subscription['plan_quota'] + max(0, (int)$subscription['quota_bonus']);
    $notice['quota_remaining'] = $eventKey === 'expired' ? 0 : max(0, $notice['quota_total'] - (int)$subscription['quota_used']);
    return zentro_notification_copy($notice, $daysLeft === null ? 0 : (int)$daysLeft, $appUrl, $timezone);
}

try {
    $db = get_db();
    zentro_subscription_ensure_notification_tables($db);
    $appUrl = rtrim(trim((string)(getenv('ZENTRO_APP_URL') ?: 'https://zentrogateway-xa17.onrender.com')), '/');
    $urlParts = parse_url($appUrl);
    if (!$urlParts || !isset($urlParts['scheme'], $urlParts['host']) || !in_array(strtolower($urlParts['scheme']), ['https', 'http'], true)) {
        throw new RuntimeException('ZENTRO_APP_URL must be an absolute http(s) website URL.');
    }

    $query = $db->query("SELECT u.id AS user_id, u.username, u.email, u.current_plan_id AS plan_id,
            u.quota_period_started_at, u.quota_expires_at, COALESCE(u.quota_bonus, 0) AS quota_bonus,
            p.name AS plan_name, p.quota AS plan_quota
        FROM users u
        JOIN plans p ON p.id = u.current_plan_id AND p.monthly_subscription = 1
        WHERE u.role <> 'admin' AND u.email IS NOT NULL AND u.email <> ''
          AND u.quota_period_started_at IS NOT NULL AND u.quota_expires_at IS NOT NULL");
    $subscriptions = $query->fetchAll(PDO::FETCH_ASSOC);
    $usageQuery = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'success' AND verification_at >= ?");
    $now = new DateTimeImmutable('now', $timezone);
    $dueCount = 0;
    $sentCount = 0;
    $failedCount = 0;

    foreach ($subscriptions as $subscription) {
        try {
            $periodStart = new DateTimeImmutable($subscription['quota_period_started_at'], $timezone);
            $expiry = new DateTimeImmutable($subscription['quota_expires_at'], $timezone);
            $subscription['period_started_at'] = $periodStart->format('Y-m-d H:i:s');
            $subscription['expires_at'] = $expiry->format('Y-m-d H:i:s');
            $usageQuery->execute([$subscription['user_id'], $subscription['period_started_at']]);
            $subscription['quota_used'] = (int)$usageQuery->fetchColumn();
            $events = zentro_subscription_due_events($subscription, $now, $timezone);

            $today = $now->setTime(0, 0, 0);
            $daysLeft = (int)$today->diff($expiry->setTime(0, 0, 0))->format('%r%a');
            foreach ($events as $eventKey) {
                $dueCount++;
                if ($dryRun) {
                    echo 'DRY RUN user_id=' . (int)$subscription['user_id'] . ' event=' . $eventKey . "\n";
                    continue;
                }

                $noticeKey = [
                    'user_id' => (int)$subscription['user_id'],
                    'plan_id' => (int)$subscription['plan_id'],
                    'period_started_at' => $subscription['period_started_at'],
                    'event_key' => $eventKey,
                ];
                if (!zentro_notification_claim($db, $noticeKey)) continue;

                try {
                    $mail = zentro_subscription_notice($subscription, $eventKey, $appUrl, $timezone, $daysLeft);
                    zentro_subscription_send_email($subscription['email'], $mail['subject'], $mail['html'], $mail['text']);
                    zentro_notification_mark($db, $noticeKey, 'sent');
                    $sentCount++;
                } catch (Throwable $mailError) {
                    zentro_notification_mark($db, $noticeKey, 'failed', $mailError->getMessage());
                    error_log('[ZENTRO subscription email] user_id=' . (int)$subscription['user_id'] . ' event=' . $eventKey . ' ' . $mailError->getMessage());
                    $failedCount++;
                }
            }
        } catch (Throwable $subscriptionError) {
            error_log('[ZENTRO subscription notifications] user_id=' . (int)$subscription['user_id'] . ' ' . $subscriptionError->getMessage());
            $failedCount++;
        }
    }

    echo ($dryRun ? 'Dry run' : 'Notification run') . ': due=' . $dueCount . ', sent=' . $sentCount . ', failed=' . $failedCount . ", checked=" . count($subscriptions) . "\n";
} catch (Throwable $error) {
    error_log('[ZENTRO subscription notifications] ' . $error->getMessage());
    fwrite(STDERR, 'Subscription notification job failed: ' . $error->getMessage() . "\n");
    exit(1);
}
