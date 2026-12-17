<?php
// ZENTRO time diagnostic — open once after deploying, confirm all rows match, then DELETE this file.
require_once __DIR__ . '/config.php';
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
$db = get_db();
$r = $db->query("SELECT NOW() AS mysql_now, UTC_TIMESTAMP() AS mysql_utc, @@session.time_zone AS session_tz, @@global.time_zone AS global_tz")->fetch();
$phpNow = date('Y-m-d H:i:s');
$sync = abs(strtotime($phpNow) - strtotime($r['mysql_now'])) <= 5;
$offsetOk = (int)round((strtotime($r['mysql_now']) - strtotime($r['mysql_utc'])) / 60) === 330;
?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>ZENTRO time check</title>
<style>body{font:16px system-ui;background:#090716;color:#fbfaff;padding:24px;max-width:560px;margin:auto}td{padding:8px 12px;border-bottom:1px solid #2a2150}.ok{color:#34d399}.bad{color:#f87171}code{color:#c4b5fd}</style>
<h2>ZENTRO · Time check</h2>
<table>
<tr><td>PHP timezone</td><td><code><?= htmlspecialchars(date_default_timezone_get()) ?></code></td></tr>
<tr><td>PHP time now</td><td><code><?= $phpNow ?></code></td></tr>
<tr><td>MySQL NOW()</td><td><code><?= htmlspecialchars($r['mysql_now']) ?></code></td></tr>
<tr><td>MySQL UTC</td><td><code><?= htmlspecialchars($r['mysql_utc']) ?></code></td></tr>
<tr><td>MySQL session tz</td><td><code><?= htmlspecialchars($r['session_tz']) ?></code></td></tr>
<tr><td>Your device (IST view)</td><td><code id="dev">…</code></td></tr>
<tr><td>PHP = MySQL?</td><td class="<?= $sync ? 'ok' : 'bad' ?>"><?= $sync ? '✔ same clock' : '✘ MISMATCH' ?></td></tr>
<tr><td>Offset is +05:30?</td><td class="<?= $offsetOk ? 'ok' : 'bad' ?>"><?= $offsetOk ? '✔ IST' : '✘ not IST' ?></td></tr>
</table>
<p>PHP time upar jo dikh raha hai wo mobile ki <b>IST</b> clock se match hona chahiye. Check ke baad <b>time-check.php delete kar do.</b></p>
<script>
const f=()=>document.getElementById('dev').textContent=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Kolkata',year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false}).format(new Date()).replace(/(\d+)\/(\d+)\/(\d+),?/,'$3-$2-$1');
f();setInterval(f,1000);
</script>
