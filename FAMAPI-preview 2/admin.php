<?php
// ---------------------------------------------------------------------------
// ZENTRO ADMIN GATE
// The admin panel HTML is sent ONLY to a verified admin. Everyone else
// (logged-out visitors, normal users, banned users, forged localStorage)
// just sees a plain 404 page and never receives the panel code.
//   1) Plain visit to /admin  -> tiny loader page (no panel code inside).
//   2) Loader sends the saved login token to this same URL.
//   3) Server checks the token + role = admin in the database.
//        admin     -> real panel HTML is returned
//        otherwise -> 404, loader shows "Page not found"
// ---------------------------------------------------------------------------
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('Pragma: no-cache');
header('Vary: Authorization');

function zentro_admin_bearer_token() {
    $h = '';
    if (function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) {
            if (strcasecmp($k, 'Authorization') === 0) { $h = $v; }
        }
    }
    if ($h === '' && isset($_SERVER['HTTP_AUTHORIZATION'])) { $h = $_SERVER['HTTP_AUTHORIZATION']; }
    if ($h === '' && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) { $h = $_SERVER['REDIRECT_HTTP_AUTHORIZATION']; }
    return preg_match('/^Bearer\s+(\S+)/i', $h, $m) ? $m[1] : null;
}

$zentroIsPanelRequest = (($_SERVER['HTTP_X_ZENTRO_PANEL'] ?? '') === '1');

if (!$zentroIsPanelRequest) {
    // Step 1: loader only. Contains no admin code.
    header('Content-Type: text/html; charset=utf-8');
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow, noarchive">
<title>Aukat Check Failed 😂</title>
<style>
  html,body{height:100%;margin:0}
  body{background:#000;color:#fff;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;display:flex;align-items:center;justify-content:center;text-align:center;padding:20px;box-sizing:border-box;
    background-image:radial-gradient(circle at 20% 30%,rgba(239,68,68,.12),transparent 40%),radial-gradient(circle at 80% 70%,rgba(245,166,35,.12),transparent 40%)}
  #nf{display:none;max-width:560px}
  .big{font-size:84px;line-height:1;animation:wob 1.6s ease-in-out infinite;display:inline-block}
  .tag{display:inline-block;margin:14px 0 6px;padding:6px 14px;border:1px solid rgba(239,68,68,.6);color:#ef4444;border-radius:999px;font-weight:800;letter-spacing:2px;font-size:13px}
  h1{font-size:30px;line-height:1.25;margin:10px 0 10px;color:#f5a623;text-transform:uppercase;text-shadow:0 0 24px rgba(245,166,35,.45)}
  p{color:#b5b5b5;margin:6px 0;font-size:16px}
  .sub{margin-bottom:24px}
  a{display:inline-block;color:#000;background:#f5a623;text-decoration:none;font-weight:800;padding:12px 26px;border-radius:12px;box-shadow:0 0 24px rgba(245,166,35,.4)}
  a:active{transform:scale(.97)}
  @keyframes wob{0%,100%{transform:rotate(-8deg) scale(1)}50%{transform:rotate(8deg) scale(1.12)}}
  @media(max-width:480px){h1{font-size:24px}.big{font-size:68px}}
</style>
</head>
<body>
<div id="nf">
  <div class="big">🤡</div>
  <div class="tag">ACCESS DENIED · 404</div>
  <h1>Lund jaise shakal ka,<br>admin banne ki aukat bhi hai kya teri? 😂</h1>
  <p>Ye panel sirf <b>OWNER</b> ke liye hai.</p>
  <p class="sub">Admin banne ka sapna mat dekh, chal nikal yahan se 😎</p>
  <a href="/">Ghar wapas ja 🏠</a>
</div>
<script>
(function () {
  function notFound() {
    document.getElementById('nf').style.display = 'block';
  }
  var token = null;
  try { token = localStorage.getItem('fampay_token'); } catch (e) {}
  if (!token) { notFound(); return; }
  fetch('/admin', {
    headers: { 'Authorization': 'Bearer ' + token, 'X-Zentro-Panel': '1' },
    cache: 'no-store',
    credentials: 'same-origin'
  }).then(function (r) {
    if (!r.ok) { throw new Error('denied'); }
    return r.text();
  }).then(function (html) {
    document.open();
    document.write(html);
    document.close();
  }).catch(notFound);
})();
</script>
</body>
</html>
<?php
    exit;
}

// Step 3: panel request. Verify the token and the admin role on the server.
$zentroAdminOk = false;
$zentroToken = zentro_admin_bearer_token();
if ($zentroToken) {
    try {
        require_once __DIR__ . '/config.php';
        require_once __DIR__ . '/jwt.php';
        $zentroDecoded = decode_jwt($zentroToken);
        $zentroDb = get_db();
        $zentroStmt = $zentroDb->prepare('SELECT role FROM users WHERE id = ?');
        $zentroStmt->execute([(int)($zentroDecoded['user_id'] ?? 0)]);
        $zentroRow = $zentroStmt->fetch();
        $zentroAdminOk = ($zentroRow && ($zentroRow['role'] ?? '') === 'admin');
    } catch (Throwable $e) {
        $zentroAdminOk = false;
    }
}
if (!$zentroAdminOk) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Not Found';
    exit;
}
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Admin Panel — ZENTRO PAY GATEWAY</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --black: #000000;
            --dark:  #0a0a0a;
            --card:  #141414;
            --card-hover: #1a1a1a;
            --yellow: #f5a623;
            --yellow2: #facc15;
            --white: #ffffff;
            --muted: #9a9a9a;
            --border: rgba(255,255,255,0.1);
            --glow: 0 0 20px rgba(245,166,35,0.2);
            --glow-strong: 0 0 30px rgba(245,166,35,0.4);
            --red: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Outfit', sans-serif; }
        
        body { 
            background: var(--black); 
            color: var(--white); 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(239, 68, 68, 0.03), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(245, 166, 35, 0.04), transparent 25%);
        }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-5px); } 100% { transform: translateY(0px); } }

        /* Sidebar */
        .sidebar { 
            width: 280px; 
            background: rgba(10, 10, 10, 0.8); 
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--border);
            display: flex; 
            flex-direction: column; 
            height: 100vh; 
            flex-shrink: 0; 
            transition: 0.3s; 
            z-index: 100;
        }
        
        .sidebar-header { padding: 30px 24px; display: flex; align-items: center; gap: 14px; }
        .sidebar-logo { 
            width: 42px; height: 42px; 
            border-radius: 12px; 
            display: flex; align-items: center; justify-content: center; 
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.2);
            animation: float 4s ease-in-out infinite;
            overflow: hidden;
            background: #111;
            font-family: 'Space Mono', monospace;
            color: var(--red);
            font-weight: bold;
            font-size: 1.2rem;
        }
        .sidebar-title { font-weight: 800; font-size: 1.3rem; color: var(--white); line-height: 1.1; letter-spacing: -0.5px; }
        .sidebar-subtitle { font-size: 0.7rem; color: var(--red); text-transform: uppercase; letter-spacing: 2px; font-weight: 700; }

        .nav-section { margin-top: 15px; }
        .nav-section-title { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; padding: 0 24px; margin-bottom: 12px; color: #555; }
        
        .nav-link { 
            display: flex; align-items: center; gap: 14px; 
            padding: 12px 24px; 
            color: var(--muted); 
            text-decoration: none; 
            font-weight: 600; font-size: 0.95rem; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border-right: 3px solid transparent;
        }
        
        .nav-link::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 0%;
            background: linear-gradient(90deg, rgba(239,68,68,0.1), transparent);
            transition: width 0.3s; z-index: -1;
        }
        
        .nav-link:hover { color: var(--white); transform: translateX(5px); }
        .nav-link:hover::before { width: 100%; }
        
        .nav-link.active { 
            color: var(--red); 
            border-right-color: var(--red);
            background: linear-gradient(90deg, rgba(239,68,68,0.05), transparent);
        }
        .nav-link svg { width: 20px; height: 20px; transition: 0.3s; }
        .nav-link.active svg { filter: drop-shadow(0 0 5px rgba(239,68,68,0.5)); }

        .sidebar-footer { margin-top: auto; padding: 24px; border-top: 1px solid var(--border); background: rgba(0,0,0,0.2); }
        .user-profile { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
        .user-avatar { width: 44px; height: 44px; border-radius: 12px; background: var(--card); border: 1px solid var(--border); display:flex; align-items:center; justify-content:center; font-weight:bold; color:var(--red); }
        .user-name { font-weight: 700; font-size: 0.95rem; color: var(--white); }
        .user-email { font-size: 0.75rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; }
        
        .logout-btn { 
            display: flex; align-items: center; gap: 10px; 
            color: var(--muted); background: rgba(255, 255, 255, 0.05); 
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px 15px; border-radius: 8px;
            font-weight: 600; font-size: 0.9rem; 
            cursor: pointer; transition: 0.3s; 
            width: 100%; justify-content: center;
        }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.1); color:var(--red); border-color: rgba(239, 68, 68, 0.3); transform: translateY(-2px); }

        /* Main Content */
        .main-content { flex: 1; overflow-y: auto; padding: 40px 60px; scroll-behavior: smooth; }
        .main-content::-webkit-scrollbar { width: 8px; }
        .main-content::-webkit-scrollbar-track { background: var(--black); }
        .main-content::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        
        .page-header { margin-bottom: 40px; animation: fadeIn 0.5s ease; }
        .page-title { font-size: 2.2rem; font-weight: 800; color: var(--white); display: flex; align-items: center; gap: 12px; letter-spacing: -0.5px; }
        .page-subtitle { color: var(--muted); font-size: 1rem; margin-top: 8px; }

        /* Cards */
        .card { 
            background: rgba(20, 20, 20, 0.6); 
            backdrop-filter: blur(10px);
            border: 1px solid var(--border); 
            border-radius: 20px; 
            padding: 30px; 
            margin-bottom: 30px; 
            transition: 0.3s;
            animation: fadeIn 0.6s ease backwards;
        }
        .card:hover { border-color: rgba(255,255,255,0.2); transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 15px; }
        .card-title { font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; color: var(--white); }
        
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 30px; }
        .stat-card { 
            background: linear-gradient(145deg, var(--card), var(--dark)); 
            border: 1px solid var(--border); 
            border-radius: 20px; 
            padding: 24px; 
            display: flex; flex-direction: column; 
            transition: 0.3s;
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.5s ease backwards;
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--red), transparent);
            opacity: 0; transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.4); border-color: rgba(239,68,68,0.3); }
        .stat-card:hover::before { opacity: 1; }
        
        .stat-title { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--muted); letter-spacing: 1px; display: flex; justify-content: space-between; align-items: center; }
        .stat-val { font-size: 2.5rem; font-weight: 900; color: var(--white); margin-top: 15px; letter-spacing: -1px; }
        
        .stat-card.primary { background: linear-gradient(135deg, rgba(245, 166, 35, 0.15), rgba(245, 166, 35, 0.05)); border: 1px solid rgba(245, 166, 35, 0.3); }
        .stat-card.primary .stat-val { color: var(--yellow); }

        .btn { 
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; 
            padding: 12px 24px; border-radius: 12px; 
            font-weight: 700; font-size: 0.95rem; 
            cursor: pointer; border: none; 
            transition: all 0.3s; 
        }
        .btn-primary { background: var(--yellow); color: var(--black); box-shadow: 0 4px 15px rgba(245, 166, 35, 0.3); }
        .btn-primary:hover { background: var(--yellow2); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(245, 166, 35, 0.5); }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--white); }
        .btn-outline:hover { background: rgba(255,255,255,0.05); }
        
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; border-radius: 8px; }

        .input-group { display: flex; gap: 15px; align-items: center; }
        .input-field { 
            flex: 1; padding: 14px 20px; 
            border: 1px solid var(--border); border-radius: 12px; 
            font-size: 1rem; font-family: 'Outfit', sans-serif; 
            outline: none; transition: 0.3s; 
            background: rgba(0,0,0,0.5); color: var(--white); 
            margin-bottom: 15px;
            width: 100%;
        }
        .input-field:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(245, 166, 35, 0.15); }

        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 18px 15px; text-align: left; border-bottom: 1px solid var(--border); }
        th { font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 1rem; font-weight: 500; }
        tr { transition: 0.2s; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .badge-success { background: rgba(52, 211, 153, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); }
        .badge-warning { background: rgba(245, 166, 35, 0.15); color: var(--yellow); border: 1px solid rgba(245, 166, 35, 0.3); }
        .badge-danger { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

        /* Action Buttons in Table */
        .btn-action { background: rgba(255,255,255,0.1); color: var(--white); border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; margin-right: 5px; transition: 0.2s; }
        .btn-action:hover { background: rgba(255,255,255,0.2); }
        .btn-action.suspend { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .btn-action.add-time { background: rgba(245, 166, 35, 0.1); color: var(--yellow); border: 1px solid rgba(245, 166, 35, 0.3); }

        /* Tab Content */
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* Toast Notification */
        .toast {
            position: fixed; top: 20px; right: 20px; z-index: 1000;
            background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px);
            border-left: 4px solid var(--yellow); border-radius: 8px;
            padding: 16px 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: flex; align-items: center; gap: 12px;
            transform: translateX(120%); opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .toast.show { transform: translateX(0); opacity: 1; }
        .toast.error { border-left-color: #ef4444; }

        /* Mobile Adjustments */
        .mobile-header { display: none; padding: 15px 24px; background: rgba(10, 10, 10, 0.95); border-bottom: 1px solid var(--border); align-items: center; justify-content: space-between; position: fixed; top: 0; left: 0; right: 0; z-index: 99; }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { position: fixed; transform: translateX(-100%); bottom: 0; z-index: 1000; }
            .sidebar.show { transform: translateX(0); }
            .main-content { padding: 90px 20px 30px; }
            .mobile-header { display: flex; }
            .grid-3 { grid-template-columns: 1fr; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; backdrop-filter: blur(5px); }
        .sidebar-overlay.show { display: block; }
    /* Full-width admin layout: use the entire viewport beside the sidebar. */
    html,body{width:100%;min-width:100%;}
    .main-content{width:calc(100vw - 280px);min-width:0;max-width:none;padding-right:24px;}
    .main-content .card,.main-content .stat-card{max-width:none;}
    @media(max-width:768px){.main-content{width:100vw;max-width:100vw;padding-right:20px;}}
    /* Fit the workspace to the viewport; keep content scrollable instead of clipped. */
    html,body{width:100%;height:100%;min-height:100%;min-width:0;}
    body{height:100dvh;min-height:100dvh;overflow:hidden;}
    .sidebar{height:100dvh;}
    .main-content{flex:1 1 auto;width:auto;min-width:0;max-width:none;height:100dvh;min-height:0;overflow:auto;padding-left:clamp(20px,3vw,60px);padding-right:clamp(20px,3vw,60px);}
    .main-content .card{min-width:0;}
    @media(max-width:768px){body{height:100dvh;min-height:100dvh;overflow:hidden}.sidebar{height:100dvh}.main-content{width:100%;height:100dvh;max-width:none;padding:90px 16px 28px;}}
    .btn-action.ban-user{background:rgba(239,68,68,.13);color:#ff9a9a;border:1px solid rgba(239,68,68,.35)}
    .btn-action.unban-user{background:rgba(52,211,153,.12);color:#72f5c2;border:1px solid rgba(52,211,153,.32)}
    .btn-action.delete-user{background:rgba(255,255,255,.06);color:#ffb4b4;border:1px solid rgba(255,100,100,.28)}
    /* ZENTRO premium admin skin — visual styles only. */
    :root{--black:#090716;--dark:#120d2b;--card:#17102f;--yellow:#a855f7;--yellow2:#ff3cac;--white:#fbfaff;--muted:#aaa5c4;--border:rgba(255,255,255,.14)}
    body{background:radial-gradient(circle at 82% 12%,rgba(168,85,247,.2),transparent 28%),radial-gradient(circle at 12% 80%,rgba(0,217,255,.12),transparent 30%),var(--black)}.sidebar{background:rgba(12,8,28,.9);border-right-color:rgba(168,85,247,.22)}.main-content{background:linear-gradient(180deg,rgba(24,14,54,.18),transparent)}.card,.stat-card{background:linear-gradient(145deg,rgba(28,18,57,.88),rgba(14,10,31,.88));border-color:rgba(168,85,247,.18);box-shadow:0 16px 44px rgba(0,0,0,.2)}.card:hover,.stat-card:hover{border-color:rgba(0,217,255,.4)}.btn-primary{background:linear-gradient(135deg,#a855f7,#ff3cac);color:#fff;box-shadow:0 8px 24px rgba(168,85,247,.3)}.btn-primary:hover{background:linear-gradient(135deg,#c084fc,#ff6ac4)}.btn-outline:hover{color:#00d9ff;border-color:#00d9ff;background:rgba(0,217,255,.08)}.input-field{background:rgba(8,5,23,.66);border-color:rgba(168,85,247,.22)}.input-field:focus{border-color:#00d9ff;box-shadow:0 0 0 3px rgba(0,217,255,.13)}table tr:hover td{background:rgba(168,85,247,.08)}th{color:#9defff}.badge-warning{background:rgba(255,60,172,.14);color:#ff9dce;border-color:rgba(255,60,172,.35)}
        /* Balanced neon admin presentation — no action or data logic changes. */
        body{background:radial-gradient(circle at 12% 12%,rgba(168,85,247,.22),transparent 28%),radial-gradient(circle at 88% 22%,rgba(0,217,255,.15),transparent 25%),radial-gradient(circle at 72% 88%,rgba(255,60,172,.15),transparent 30%),#090716}.sidebar{background:linear-gradient(180deg,rgba(15,9,35,.96),rgba(8,7,21,.97));border-right-color:rgba(215,193,255,.18)}.sidebar a:hover{color:#9defff;background:rgba(0,217,255,.09)}.sidebar a.active{color:#fff;background:linear-gradient(90deg,rgba(168,85,247,.25),rgba(255,60,172,.08));border-right-color:#00d9ff}.main-content{background:linear-gradient(180deg,rgba(16,10,38,.2),transparent)}.card,.stat-card{background:linear-gradient(145deg,rgba(30,20,63,.9),rgba(12,9,29,.92));border-color:rgba(215,193,255,.17);box-shadow:0 20px 55px rgba(0,0,0,.25),inset 0 1px rgba(255,255,255,.035)}.card:hover,.stat-card:hover{border-color:rgba(0,217,255,.42);box-shadow:0 20px 55px rgba(0,217,255,.1)}.btn-primary{background:linear-gradient(105deg,#a855f7,#ff3cac 55%,#00d9ff);box-shadow:0 10px 28px rgba(168,85,247,.28)}.btn-primary:hover{box-shadow:0 14px 38px rgba(255,60,172,.38)}.btn-outline{border-color:rgba(215,193,255,.22)}.btn-outline:hover{color:#9defff;border-color:#00d9ff;background:rgba(0,217,255,.08)}.input-field{background:rgba(7,5,22,.7);border-color:rgba(215,193,255,.2)}.input-field:focus{border-color:#ff3cac;box-shadow:0 0 0 3px rgba(255,60,172,.12)}table tr:hover td{background:linear-gradient(90deg,rgba(168,85,247,.11),rgba(0,217,255,.05))}th{color:#9defff}.badge-warning{background:rgba(255,60,172,.14);color:#ff9dce;border-color:rgba(255,60,172,.35)}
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
.qr-center-logo::after{content:none!important}
.sound-enable-btn{margin-left:auto;border:1px solid rgba(0,217,255,.34);background:rgba(0,217,255,.08);color:#9defff;border-radius:999px;padding:6px 9px;font:600 .6rem 'DM Mono', monospace;cursor:pointer}
.sound-enable-btn:hover{background:rgba(255,60,172,.14);border-color:rgba(255,60,172,.45);color:#ffd0e8}
</style>


<style id="full-space-dashboard-theme">
body{background:radial-gradient(ellipse at 84% 8%,rgba(83,91,255,.28),transparent 30%),radial-gradient(ellipse at 12% 80%,rgba(110,231,255,.14),transparent 28%),#020511!important}.sidebar{background:linear-gradient(180deg,rgba(5,14,35,.98),rgba(2,6,20,.98))!important;border-right-color:rgba(110,231,255,.2)!important}.sidebar-logo{box-shadow:0 0 35px rgba(110,231,255,.22)!important}.sidebar-title{background:linear-gradient(100deg,#fff,#6ee7ff 46%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important}.nav-link{color:#9bb2ce!important}.nav-link:hover{color:#6ee7ff!important;background:linear-gradient(90deg,rgba(110,231,255,.1),transparent)!important}.nav-link.active{color:#fff!important;border-right-color:#6ee7ff!important;background:linear-gradient(90deg,rgba(83,91,255,.28),rgba(255,91,214,.08))!important}.main-content{background:radial-gradient(ellipse at 70% 0%,rgba(83,91,255,.14),transparent 33%),linear-gradient(180deg,rgba(4,10,27,.72),rgba(2,5,17,.95))!important;color:#eaf5ff!important}.main-content:before{background-image:radial-gradient(circle,rgba(255,255,255,.7) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.45) 0 1px,transparent 1.5px)!important;background-size:127px 151px,181px 211px!important;opacity:.22!important;filter:none!important}.main-content .page-title{color:#f2f8ff!important}.main-content .page-subtitle{color:#9db2ce!important}.main-content .card,.main-content .stat-card{background:linear-gradient(145deg,rgba(13,31,68,.9),rgba(4,10,28,.94))!important;border-color:rgba(168,213,255,.2)!important;box-shadow:0 20px 58px rgba(0,0,0,.28),inset 0 1px rgba(255,255,255,.04)!important;color:#eaf5ff!important}.main-content .card-title,.main-content .stat-val{color:#eff7ff!important}.main-content .stat-title,.main-content .muted,.main-content small{color:#91a9c6!important}.main-content .stat-card.primary{background:linear-gradient(145deg,rgba(30,55,104,.9),rgba(9,21,51,.96))!important;border-color:rgba(110,231,255,.38)!important}.main-content .stat-card.primary .stat-val{color:#6ee7ff!important}.main-content .btn{background:rgba(110,231,255,.06)!important;border-color:rgba(168,213,255,.23)!important;color:#cce8ff!important}.main-content .btn-primary{background:linear-gradient(100deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important;color:#020511!important}.main-content .input-field,.main-content input,.main-content select,.main-content textarea{background:rgba(3,10,28,.78)!important;border-color:rgba(168,213,255,.22)!important;color:#eaf5ff!important}.main-content table{color:#cce0f4!important}.main-content th{background:rgba(110,231,255,.06)!important;color:#6ee7ff!important;border-color:rgba(168,213,255,.18)!important}.main-content td{color:#cce0f4!important;border-color:rgba(168,213,255,.12)!important}.main-content tr:hover td{background:rgba(110,231,255,.06)!important}.main-content code,.main-content .code-block{background:rgba(3,10,28,.8)!important;color:#c9ddf6!important;border-color:rgba(110,231,255,.2)!important}.badge-success{background:rgba(59,214,157,.1)!important;color:#72f5c2!important;border-color:rgba(59,214,157,.3)!important}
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
<style id="admin-viewport-edge-fix">
/* Explicit viewport anchoring prevents flex sizing/zoom from leaving a right gutter. */
html,body{width:100%;height:100%;min-width:0;min-height:100%;}
body{display:block!important;width:100vw;height:100vh;height:100dvh;overflow:hidden;}
body > .sidebar{position:fixed;left:0;top:0;bottom:0;width:280px;height:100vh;height:100dvh;}
body > .main-content{position:fixed;left:280px;right:0;top:0;bottom:0;width:auto!important;height:auto;min-width:0;max-width:none;margin:0;overflow:auto;}
@media(max-width:768px){body > .main-content{left:0;right:0;top:0;bottom:0;width:auto!important;height:auto;padding:90px 16px 28px;}body > .sidebar{width:min(280px,85vw);}}
</style>
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261014">
</head>
<body><div class="space-decor" aria-hidden="true">
  <i class="starfield starfield-a"></i><i class="starfield starfield-b"></i><i class="starfield starfield-c"></i>
  <i class="shooting-star shooting-star-a"></i><i class="shooting-star shooting-star-b"></i>
  <div class="space-planet planet-a"><span class="planet-ring"></span><span class="planet-glow"></span></div>
  <div class="space-planet planet-b"><span class="planet-ring"></span></div>
  <div class="space-moon"><span class="crater crater-a"></span><span class="crater crater-b"></span><span class="crater crater-c"></span></div>
  <div class="space-orbit orbit-a"><span class="orbit-satellite">◆</span></div>
  <div class="space-orbit orbit-b"><span class="orbit-satellite satellite-b">●</span></div>
  <div class="space-constellation"><b></b><b></b><b></b><b></b><b></b></div>
  <div class="space-craft"><span class="craft-window"></span><span class="craft-wing wing-left"></span><span class="craft-wing wing-right"></span><span class="craft-trail"></span></div>
</div>

    <!-- Mobile Header -->
    <div class="mobile-header">
        <div style="font-family: 'Space Mono', monospace; font-weight: bold; font-size: 1.2rem; display:flex; align-items:center; gap:10px;">
            <div style="width: 32px; height: 32px; background: #111; color: var(--red); display:flex; align-items:center; justify-content:center; border-radius:8px;">A</div>
            Admin Panel
        </div>
        <button class="btn btn-outline" style="padding: 8px;" onclick="toggleSidebar()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
    </div>

    <!-- Sidebar Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><img class="zentro-site-logo" src="/zentro-logo-2026.png?v=20261014" alt="ZENTRO PAY GATEWAY logo"></div>
            <div>
                <div class="sidebar-title">Admin</div>
                <div class="sidebar-subtitle">Control Panel</div>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Overview</div>
            <a class="nav-link active" onclick="switchTab('dashboard')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Dashboard
            </a>
            <a class="nav-link" onclick="switchTab('users')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Manage Users
            </a>
            <a class="nav-link" onclick="switchTab('plans')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 10a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v8a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4v-8zm8 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm7-3a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path></svg>
                Subscription Plans
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Configuration</div>
            <a class="nav-link" onclick="switchTab('settings')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                System Settings
            </a>
            <a class="nav-link" onclick="switchTab('owner-receiver')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"></path><path d="M9 12l2 2 4-5"></path></svg>
                Owner SMS Receiver
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-avatar">A</div>
                <div style="flex:1;">
                    <div class="user-name">Administrator</div>
                    <div class="user-email" id="sidebar-email">admin@famapi.com</div>
                </div>
            </div>
            <button class="logout-btn" onclick="logout()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Sign Out
            </button>
        </div>
    </nav>

    <!-- Main Area -->
    <main class="main-content">
        
        <!-- DASHBOARD TAB -->
        <div id="tab-dashboard" class="tab-content active">
            <div class="page-header">
                <div class="page-title">Admin Dashboard</div>
                <div class="page-subtitle">Overview of the platform statistics and recent activities.</div>
            </div>

            <div class="grid-3">
                <div class="stat-card" style="animation-delay: 0.1s;">
                    <div class="stat-title">Total Users <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--white)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></div>
                    <div class="stat-val" id="dash-total-users">0</div>
                </div>
                <div class="stat-card" style="animation-delay: 0.2s;">
                    <div class="stat-title">Active APIs <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--white)" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div>
                    <div class="stat-val" id="dash-active-apis">0</div>
                </div>
                <div class="stat-card primary" style="animation-delay: 0.3s;" onclick="switchTab('plans')" style="cursor:pointer;">
                    <div class="stat-title">Total Revenue <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div>
                    <div class="stat-val" id="dash-total-revenue">₹0.00</div>
                </div>
            </div>

            <div class="card" style="padding:0; overflow:hidden;">
                <div class="card-header" style="padding:24px; margin-bottom:0;">
                    <div>
                        <div class="card-title">Recent Plan Purchases</div>
                    </div>
                </div>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>User</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="recent-purchases-tbody">
                            <tr><td colspan="5" style="text-align:center; color:var(--muted); padding:30px;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- USERS TAB -->
        <div id="tab-users" class="tab-content">
            <div class="page-header">
                <div class="page-title">Manage Users</div>
                <div class="page-subtitle">View and edit registered users, api keys, and quotas.</div>
            </div>

            <div class="card" style="margin-bottom:22px;">
                <div class="card-header" style="margin-bottom:10px;">
                    <div>
                        <div class="card-title">Grant a complimentary plan</div>
                        <div class="page-subtitle">Choose a username and monthly tier. Access starts immediately for one month; no payment is created.</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;align-items:end;">
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="free-plan-user">Username</label>
                        <select id="free-plan-user" class="input-field"><option value="">Loading users…</option></select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="free-plan-tier">Monthly tier</label>
                        <select id="free-plan-tier" class="input-field"><option value="">Loading plans…</option></select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="free-plan-reason">Reason (audit note)</label>
                        <input id="free-plan-reason" class="input-field" maxlength="255" value="Friend / complimentary access" placeholder="e.g. Friend trial">
                    </div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-top:16px;">
                    <span style="color:var(--muted);font-size:.85rem;">“Pro” is treated as the current highest tier, Business. You can choose any active monthly tier above.</span>
                    <button id="grant-free-plan-btn" class="btn btn-primary" onclick="grantFreePlan()">Grant free month</button>
                </div>
            </div>

            <div class="card" style="padding:0;overflow:hidden;margin-bottom:22px;">
                <div class="card-header" style="padding:20px 24px 8px;margin-bottom:0;"><div class="card-title">Recent complimentary grants</div></div>
                <div style="overflow-x:auto;">
                    <table id="subscription-grants-table">
                        <thead><tr><th>Granted</th><th>User</th><th>Tier</th><th>Quota</th><th>Reason</th><th>Expires</th><th>By admin</th></tr></thead>
                        <tbody><tr><td colspan="7" style="text-align:center;color:var(--muted);padding:22px;">Loading…</td></tr></tbody>
                    </table>
                </div>
            </div>

            <div class="card" style="padding:0; overflow:hidden;">
                <div style="overflow-x:auto;">
                    <table id="users-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User details</th>
                                <th>Role</th>
                                <th>Transactions Quota</th>
                                <th>API Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:30px;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PLANS TAB -->
        <div id="tab-plans" class="tab-content">
            <div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div class="page-title">Subscription Plans</div>
                    <div class="page-subtitle">Create and manage pricing plans for users.</div>
                </div>
                <button class="btn btn-primary" onclick="editPlan(0, '', 0, 0)">+ Add New Plan</button>
            </div>

            <div class="card" style="padding:0; overflow:hidden;">
                <div style="overflow-x:auto;">
                    <table id="plans-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Plan Name</th>
                                <th>Price (₹)</th>
                                <th>Successful TXN cap</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="5" style="text-align:center; color:var(--muted); padding:30px;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card" style="padding:0; overflow:hidden; margin-top:30px;">
                <div class="card-header" style="padding:22px 24px; margin:0; flex-wrap:wrap; gap:10px;"><div class="card-title">All Plan Purchases <span id="pending-count-badge" class="badge badge-warning" style="display:none; margin-left:8px;"></span></div><div style="display:flex; gap:10px; align-items:center;"><select id="purchase-filter" class="input-field" style="width:auto; padding:8px 12px;" onchange="fetchPlanPurchases()"><option value="all">All</option><option value="pending">Pending only</option><option value="success">Success</option><option value="failed">Failed</option></select><button class="btn btn-outline btn-sm" onclick="fetchPlanPurchases()">Refresh</button></div></div>
                <div style="overflow-x:auto;"><table id="plan-purchases-table"><thead><tr><th>User</th><th>Plan</th><th>Amount</th><th>Status</th><th>Order</th><th>Purchased</th><th>Period End</th><th>UTR</th><th>Action</th></tr></thead><tbody><tr><td colspan="9" style="text-align:center;color:var(--muted);padding:30px;">Loading...</td></tr></tbody></table></div>
            </div>
        </div>

        <!-- SETTINGS TAB -->
        <div id="tab-settings" class="tab-content">
            <div class="page-header">
                <div class="page-title">System Settings</div>
                <div class="page-subtitle">Configure Master API settings for receiving plan payments.</div>
            </div>

            <div class="card" style="max-width: 600px;">
                <div class="form-group">
                    <label class="form-label">Master API Key</label>
                    <input type="text" id="master_api_key" class="input-field" placeholder="Enter API Key">
                </div>
                <div class="form-group">
                    <label class="form-label">Master UPI ID</label>
                    <input type="text" id="master_upi_id" class="input-field" placeholder="Enter UPI ID (e.g. merchant@upi)">
                </div>
                <button class="btn btn-primary" onclick="saveSettings()" style="width:100%; margin-top:10px;">Save Settings</button>
            </div>
        </div>

        <!-- OWNER SUBSCRIPTION RECEIVER TAB -->
        <div id="tab-owner-receiver" class="tab-content">
            <div class="page-header">
                <div class="page-title">Owner Subscription Receiver</div>
                <div class="page-subtitle">Separate owner receiver for subscription payments. Customer merchant profiles are never used here.</div>
            </div>
            <div class="card" style="max-width:760px;">
                <div class="card-header"><div class="card-title">Owner Merchant Profile</div><span class="badge badge-warning">OWNER ONLY</span></div>
                <div class="form-group"><label class="form-label">Merchant Name</label><input type="text" id="owner_merchant_name" class="input-field" value="Owner Subscription Receiver"></div>
                <div class="form-group"><label class="form-label">Provider</label><select id="owner_provider" class="input-field"><option value="phonepe">PhonePe</option><option value="gpay">Google Pay</option><option value="paytm">Paytm</option><option value="bank">Bank SMS</option></select></div>
                <div class="form-group"><label class="form-label">Owner UPI ID (locked)</label><input type="text" id="owner_upi_id" class="input-field" readonly></div>
                <div class="form-group"><label class="form-label">Registered Mobile</label><input type="text" id="owner_registered_mobile" class="input-field" placeholder="10-digit mobile"></div>
                <div class="form-group"><label class="form-label">SMS Sender Filter</label><input type="text" id="owner_sender_filter" class="input-field" placeholder="*-INDUSB-S"></div>
                <button class="btn btn-primary" onclick="saveOwnerReceiver()" style="width:100%;">Save Owner Receiver</button>
                <div id="owner-receiver-status" class="page-subtitle" style="margin-top:18px;"></div>
                <div id="owner-device-box" style="display:none; margin-top:20px; padding:18px; border:1px solid rgba(245,166,35,.35); border-radius:12px;">
                    <strong>SMS Forwarder setup</strong><p class="page-subtitle">Private key sirf ek baar dikhegi. Isse Owner SMS Forwarder app mein paste karo.</p>
                    <button class="btn btn-outline" onclick="generateOwnerDeviceKey()" style="margin-top:12px;">Generate private key</button>
                    <pre id="owner-device-output" style="white-space:pre-wrap; margin-top:14px; color:var(--yellow);"></pre>
                </div>
            </div>
        </div>

    </main>

    <!-- TOAST -->
    <div id="toast" class="toast">
        <div class="toast-icon">✨</div>
        <div class="toast-msg" id="toast-msg">Success!</div>
    </div>

<script>
    // ---- ZENTRO SERVER CLOCK SYNC -------------------------------------------------
    // The server saves times as plain wall-clock text in ITS OWN timezone (could be UTC or IST).
    // Instead of guessing, we ask the server for its real clock once, work out its exact offset,
    // convert every saved time to the true moment, and show it in the VIEWER'S own timezone
    // (India -> IST, UK -> GMT/BST, US -> their zone ... all exact).
    let ZT_PHP_MIN = 330, ZT_SQL_MIN = 330; // fallback = India until the server answers
    const timeSync = (async () => {
        try {
            const r = await fetch('/api/server-time', { cache: 'no-store' });
            const d = await r.json();
            if (!d || !d.success) return;
            const off = (wall, epoch) => {
                const m = String(wall).match(/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})/);
                if (!m || !epoch) return null;
                const asUtc = Date.UTC(+m[1], +m[2] - 1, +m[3], +m[4], +m[5], +m[6]) / 1000;
                return Math.round((asUtc - Number(epoch)) / 60 / 15) * 15; // minutes ahead of UTC
            };
            const p = off(d.php_wall, d.epoch), q = off(d.mysql_wall, d.mysql_epoch);
            if (p !== null) ZT_PHP_MIN = p;
            if (q !== null) ZT_SQL_MIN = q;
        } catch (e) { /* keep fallback */ }
    })();
    const token = localStorage.getItem('fampay_token');
    const role = localStorage.getItem('fampay_role');
    
    if (!token || role !== 'admin') {
        window.location.href = 'auth.php';
    }

    const headers = {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    function logout() {
        localStorage.removeItem('fampay_token');
        localStorage.removeItem('fampay_role');
        window.location.href = 'auth.php';
    }

    function showToast(msg, type="success") {
        const toast = document.getElementById('toast');
        document.getElementById('toast-msg').innerText = msg;
        toast.className = 'toast show ' + type;
        if(type === "error") document.querySelector('.toast-icon').innerText = "⚠️";
        else document.querySelector('.toast-icon').innerText = "✨";
        setTimeout(() => toast.classList.remove('show'), 4000);
    }

    // ---- ZENTRO IST TIME HELPERS ------------------------------------------
    // (Offsets are detected live from the server clock, see ZENTRO SERVER CLOCK SYNC.) Server sends wall-clock strings with no zone ("2026-10-17 11:05:32" or
    // "17-10-2026 11:05:32"). They are ALWAYS Indian Standard Time (UTC+05:30).
    // Never feed them to new Date(str): the browser would assume the viewer's
    // own zone and show a different time. We parse them as IST explicitly and
    // always print in the viewer's own timezone, so every country sees its own exact local time.
    function parseServerTime(value) {
        if (value === null || value === undefined || value === '') return null;
        if (value instanceof Date) return isNaN(value) ? null : value;
        if (typeof value === 'number') return new Date(value < 1e12 ? value * 1000 : value);
        const s = String(value).trim();
        if (/\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2}(\.\d+)?)?\s*(Z|[+-]\d{2}:?\d{2})$/i.test(s)) {
            const d = new Date(s.replace(' ', 'T')); return isNaN(d) ? null : d;
        }
        let y, mo, d, h = 0, mi = 0, se = 0, m, isDMY = false;
        if ((m = s.match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2})(?::(\d{2}))?)?/))) {
            y = +m[1]; mo = +m[2]; d = +m[3]; h = +(m[4] || 0); mi = +(m[5] || 0); se = +(m[6] || 0);
        } else if ((m = s.match(/^(\d{2})-(\d{2})-(\d{4})(?:[T ](\d{2}):(\d{2})(?::(\d{2}))?)?/))) {
            isDMY = true; d = +m[1]; mo = +m[2]; y = +m[3]; h = +(m[4] || 0); mi = +(m[5] || 0); se = +(m[6] || 0);
        } else return null;
        const offMin = isDMY ? ZT_PHP_MIN : ZT_SQL_MIN; // dd-mm-yyyy is written by PHP, yyyy-mm-dd by MySQL
        return new Date(Date.UTC(y, mo - 1, d, h, mi, se) - offMin * 60000);
    }
    // Clear Indian-time display: "Sat, 17 Oct 2026 · 11:05 AM" (weekday, date, month, hour, minute; no seconds, no suffix).
    function istParts(d) {
        const f = o => new Intl.DateTimeFormat('en-IN', o).format(d);
        const time = f({ hour: 'numeric', minute: '2-digit', hour12: true }).replace(/\bam\b/i, 'AM').replace(/\bpm\b/i, 'PM');
        return { weekday: f({ weekday: 'long' }), weekdayShort: f({ weekday: 'short' }), day: f({ day: 'numeric' }), month: f({ month: 'short' }), year: f({ year: 'numeric' }), time };
    }
    function formatIST(value) {
        const d = parseServerTime(value);
        if (!d) return value ? String(value) : '—';
        const p = istParts(d);
        return `${p.weekdayShort}, ${p.day} ${p.month} ${p.year} · ${p.time}`;
    }
    function formatISTDate(value) {
        const d = parseServerTime(value);
        if (!d) return value ? String(value) : '—';
        return new Intl.DateTimeFormat('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }).format(d);
    }

    function escapeAdminHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
    }

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
        
        const targetTab = document.getElementById('tab-' + tabId);
        targetTab.classList.add('active');
        
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
        
        targetTab.style.animation = 'none';
        targetTab.offsetHeight; 
        targetTab.style.animation = 'fadeIn 0.5s ease backwards';

        document.querySelector(`.nav-link[onclick="switchTab('${tabId}')"]`).classList.add('active');
    }

    function animateValue(id, start, end, duration, isCurrency) {
        const obj = document.getElementById(id);
        if(!obj) return;
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const easeProgress = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(easeProgress * (end - start) + start);
            obj.innerHTML = isCurrency ? `₹${current.toLocaleString()}` : current.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                obj.innerHTML = isCurrency ? `₹${Number(end).toLocaleString()}` : Number(end).toLocaleString();
            }
        };
        window.requestAnimationFrame(step);
    }

    async function loadAdminDashboard() {
        await timeSync;
        try {
            const res = await fetch('/api/admin/stats', { headers });
            if (res.status === 401 || res.status === 403) return logout();
            const data = await res.json();
            
            if (data.success) {
                animateValue('dash-total-users', 0, data.stats.total_users, 1000, false);
                animateValue('dash-active-apis', 0, data.stats.active_users, 1000, false);
                animateValue('dash-total-revenue', 0, data.stats.total_revenue, 1500, true);

                const tbody = document.getElementById('recent-purchases-tbody');
                if (data.stats.recent_purchases.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:var(--muted); padding:30px;">No recent purchases.</td></tr>`;
                } else {
                    tbody.innerHTML = '';
                    data.stats.recent_purchases.forEach(p => {
                        const dt = formatIST(p.created_at);
                        tbody.innerHTML += `
                            <tr>
                                <td style="font-size:0.85rem; color:var(--muted);">${dt}</td>
                                <td>${p.username}<br><span style="font-size:0.8rem;color:var(--muted)">${p.email}</span></td>
                                <td>Plan #${p.plan_id}</td>
                                <td><strong style="color:var(--yellow)">₹${parseFloat(p.amount).toFixed(2)}</strong></td>
                                <td><span class="badge badge-success">Success</span></td>
                            </tr>
                        `;
                    });
                }
            }
        } catch(e) {}
    }

    async function fetchUsers() {
        try {
            const res = await fetch('/api/admin/users', { headers });
            const data = await res.json();
            
            const tbody = document.querySelector('#users-table tbody');
            if (data.success) {
                const grantUser = document.getElementById('free-plan-user');
                if (grantUser) {
                    const previous = grantUser.value;
                    const eligibleUsers = new Map();
                    data.users.forEach(u => { if (u.role !== 'admin') eligibleUsers.set(String(u.id), u); });
                    grantUser.replaceChildren(new Option('Select a username…', ''));
                    eligibleUsers.forEach((u, id) => grantUser.add(new Option(`${u.username} · ${u.email}`, id)));
                    if (eligibleUsers.has(previous)) grantUser.value = previous;
                }
                tbody.innerHTML = '';
                data.users.forEach(u => {
                    const roleBadge = u.role === 'admin' ? `<span class="badge badge-danger">ADMIN</span>` : `<span class="badge badge-success">USER</span>${Number(u.is_banned) ? ' <span class="badge badge-danger">BANNED</span>' : ''}`;
                    let statusText = '-';
                    let actions = '-';

                    const quota = parseInt(u.transactions_quota) || 0;
                    
                    if (u.api_key) {
                        statusText = u.status === 'active' ? `<span class="badge badge-success">Active</span>` : `<span class="badge badge-danger">Suspended</span>`;
                        
                        const susText = u.status === 'active' ? 'Suspend API' : 'Activate API';
                        const susStat = u.status === 'active' ? 'suspended' : 'active';
                        const susClass = u.status === 'active' ? 'btn-action suspend' : 'btn-action badge-success';
                        
                        actions = `
                            <button class="btn-action add-time" onclick="editQuota(${u.id})">Edit Quota</button>
                            <button class="btn-action add-time" onclick="updateUser(${u.id}, null, 30)">+30D Expiry</button>
                            <button class="${susClass}" onclick="updateUser(${u.id}, '${susStat}', 0)">${susText}</button>
                        `;
                    } else {
                        actions = `
                            <button class="btn-action add-time" onclick="editQuota(${u.id})">Edit Quota</button>
                        `;
                    }
                    
                    if (u.role !== 'admin') {
                        actions += Number(u.is_banned)
                            ? `<button class="btn-action unban-user" onclick="accountAction(${u.id}, 'unban')">Unban User</button>`
                            : `<button class="btn-action ban-user" onclick="accountAction(${u.id}, 'ban')">Ban User</button>`;
                        actions += `<button class="btn-action delete-user" onclick="accountAction(${u.id}, 'delete')">Delete User</button>`;
                    }
                    tbody.innerHTML += `
                        <tr>
                            <td style="color:var(--muted);">#${u.id}</td>
                            <td><strong>${u.username}</strong><br><span style="font-size:0.8rem;color:var(--muted)">${u.email}</span></td>
                            <td>${roleBadge}</td>
                            <td><strong style="color:${quota <= 5 ? '#f87171' : '#4ade80'}">${quota} TXNs</strong></td>
                            <td>${statusText}</td>
                            <td>${actions}</td>
                        </tr>
                    `;
                });
            }
        } catch (err) {}
    }

    async function updateUser(userId, status, addDays) {
        if(!confirm("Are you sure?")) return;
        try {
            const res = await fetch('/api/admin/user/update', {
                method: 'POST',
                headers,
                body: JSON.stringify({ user_id: userId, status, add_days: addDays })
            });
            const data = await res.json();
            if (data.success) {
                showToast("User API updated successfully");
                fetchUsers();
            } else showToast(data.message, "error");
        } catch (err) {}
    }

    async function accountAction(userId, action) {
        const promptText = action === 'delete'
            ? 'Permanently delete this user? This cannot be undone.'
            : (action === 'ban' ? 'Ban this user from logging in?' : 'Unban this user?');
        if (!confirm(promptText)) return;
        try {
            const res = await fetch('/api/admin/user/account-action', {
                method: 'POST', headers,
                body: JSON.stringify({ user_id: userId, action })
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message || 'User updated');
                fetchUsers();
            } else showToast(data.message || 'Could not update user', 'error');
        } catch (err) { showToast('Network error while updating user', 'error'); }
    }
    async function editQuota(userId) {
        const amtStr = prompt("Enter transaction quota to ADD (use negative to remove):", "100");
        if (!amtStr) return;
        const amt = parseInt(amtStr);
        if (isNaN(amt) || amt === 0) return alert("Invalid amount");

        try {
            const res = await fetch('/api/admin/user/quota', {
                method: 'POST',
                headers,
                body: JSON.stringify({ user_id: userId, add_quota: amt })
            });
            const data = await res.json();
            if (data.success) {
                showToast("Quota updated successfully!");
                fetchUsers();
            } else showToast(data.message, "error");
        } catch (err) {}
    }
    
    async function fetchPlans() {
        try {
            const res = await fetch('/api/admin/plans', { headers });
            const data = await res.json();
            if (data.success) {
                const planSelect = document.getElementById('free-plan-tier');
                if (planSelect) {
                    const previous = planSelect.value;
                    const monthlyPlans = data.plans.filter(p => Number(p.monthly_subscription) === 1 && Number(p.is_active) === 1 && Number(p.quota) >= 100);
                    planSelect.replaceChildren(new Option('Select a monthly tier…', ''));
                    monthlyPlans.forEach(p => {
                        const displayName = String(p.name).toLowerCase() === 'business' ? `${p.name} (Pro tier)` : p.name;
                        planSelect.add(new Option(`${displayName} — ${p.quota} successful TXNs/month`, String(p.id)));
                    });
                    if (monthlyPlans.some(p => String(p.id) === previous)) planSelect.value = previous;
                    else {
                        const proTier = monthlyPlans.find(p => String(p.plan_code || '').toLowerCase() === 'business_monthly' || String(p.name).toLowerCase() === 'business');
                        if (proTier) planSelect.value = String(proTier.id);
                    }
                }
                const tbody = document.querySelector('#plans-table tbody');
                tbody.innerHTML = '';
                if(data.plans.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:var(--muted); padding:30px;">No plans created yet.</td></tr>`;
                    return;
                }
                data.plans.forEach(p => {
                    tbody.innerHTML += `
                        <tr>
                            <td style="color:var(--muted);">#${p.id}</td>
                            <td><strong>${p.name}</strong></td>
                            <td><strong style="color:var(--yellow)">₹${p.price}</strong></td>
                            <td>${p.quota} TXNs · ${Number(p.monthly_subscription) ? 'monthly' : 'legacy'}</td>
                            <td>
                                <button class="btn-action" onclick="editPlan(${p.id}, '${p.name}', ${p.price}, ${p.quota}, ${Number(p.monthly_subscription) ? 1 : 0}, '${p.plan_code || ''}')">Edit</button>
                                <button class="btn-action suspend" onclick="deletePlan(${p.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });
            }
        } catch(e) {}
    }

    async function editPlan(id, oldName, oldPrice, oldQuota, oldMonthly, oldCode) {
        const name = prompt("Plan Name:", oldName || "Basic Plan");
        if (!name) return;
        const price = prompt("Plan Price (₹):", oldPrice || "50");
        if (!price) return;
        const monthly = id ? !!Number(oldMonthly) : confirm("Make this a monthly subscription plan? Click OK for monthly.");
        const quota = prompt(monthly ? "Monthly successful-transaction limit (minimum 100):" : "Transaction Quota:", oldQuota || "100");
        if (!quota) return;
        const generatedCode = name.toLowerCase().trim().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '') + '_monthly';
        const planCode = monthly ? (oldCode || prompt("Unique plan code:", generatedCode) || generatedCode) : '';

        try {
            const res = await fetch('/api/admin/plans', {
                method: 'POST',
                headers,
                body: JSON.stringify({ action: id ? 'update' : 'create', id, name, price: parseFloat(price), quota: parseInt(quota), monthly_subscription: monthly, plan_code: planCode })
            });
            const data = await res.json();
            if (data.success) {
                showToast(id ? "Plan updated!" : "Plan created!");
                fetchPlans();
            } else showToast(data.message, "error");
        } catch(e) {}
    }

    async function deletePlan(id) {
        if (!confirm("Delete this plan?")) return;
        try {
            const res = await fetch('/api/admin/plans', {
                method: 'POST',
                headers,
                body: JSON.stringify({ action: 'delete', id })
            });
            const data = await res.json();
            if (data.success) {
                showToast("Plan deleted!");
                fetchPlans();
            }
        } catch(e) {}
    }

    async function grantFreePlan() {
        const userSelect = document.getElementById('free-plan-user');
        const planSelect = document.getElementById('free-plan-tier');
        const button = document.getElementById('grant-free-plan-btn');
        const userId = Number(userSelect.value);
        const planId = Number(planSelect.value);
        const reason = document.getElementById('free-plan-reason').value.trim();
        if (!userId || !planId || !reason) return showToast('Choose a username, monthly tier, and reason.', 'error');
        const username = userSelect.selectedOptions[0]?.textContent || 'selected user';
        const tier = planSelect.selectedOptions[0]?.textContent || 'selected tier';
        if (!confirm(`Grant ${tier} to ${username} free for one month, starting now? No payment will be recorded. Existing active quota will not be overwritten.`)) return;

        button.disabled = true;
        const originalText = button.textContent;
        button.textContent = 'Granting…';
        try {
            const res = await fetch('/api/admin/user/grant-plan', {
                method: 'POST', headers,
                body: JSON.stringify({ user_id: userId, plan_id: planId, reason })
            });
            const data = await res.json();
            if (!data.success) return showToast(data.message || 'Could not grant the free plan.', 'error');
            showToast(`${data.grant.plan_name} granted to ${data.grant.username} for one month.`);
            fetchUsers();
            fetchRecentGrants();
            loadAdminDashboard();
        } catch (err) {
            showToast('Network error while granting the plan.', 'error');
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    }

    async function fetchRecentGrants() {
        const tbody = document.querySelector('#subscription-grants-table tbody');
        if (!tbody) return;
        try {
            const res = await fetch('/api/admin/subscription-grants', { headers });
            const data = await res.json();
            if (!data.success || !data.grants.length) {
                tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:var(--muted);padding:22px;">No complimentary grants yet.</td></tr>`;
                return;
            }
            tbody.innerHTML = data.grants.map(g => `<tr>
                <td>${escapeAdminHtml(g.created_at)}</td>
                <td>${escapeAdminHtml(g.target_username || `User #${g.user_id}`)}</td>
                <td>${escapeAdminHtml(g.plan_name)}</td>
                <td>${Number(g.quota).toLocaleString()} TXNs${Number(g.quota_bonus) ? ` + ${Number(g.quota_bonus).toLocaleString()} legacy` : ''}</td>
                <td>${escapeAdminHtml(g.reason)}</td>
                <td>${escapeAdminHtml(g.period_end)}</td>
                <td>${escapeAdminHtml(g.admin_username || `Admin #${g.admin_id}`)}</td>
            </tr>`).join('');
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:var(--muted);padding:22px;">Could not load grant history.</td></tr>`;
        }
    }

    async function fetchSettings() {
        try {
            const res = await fetch('/api/admin/settings', { headers });
            const data = await res.json();
            if (data.success && data.settings) {
                document.getElementById('master_api_key').value = data.settings.master_api_key || '';
                document.getElementById('master_upi_id').value = data.settings.master_upi_id || '';
            }
        } catch (err) {}
    }

    async function saveSettings() {
        const api = document.getElementById('master_api_key').value;
        const upi = document.getElementById('master_upi_id').value;
        try {
            const res = await fetch('/api/admin/settings', {
                method: 'POST',
                headers,
                body: JSON.stringify({ master_api_key: api, master_upi_id: upi })
            });
            const data = await res.json();
            if(data.success) showToast("System settings saved successfully!");
            else showToast("Error saving settings", "error");
        } catch(err) {
            showToast("Network error", "error");
        }
    }

    let ownerReceiverId = 0;
    async function fetchOwnerReceiver() {
        try {
            const res = await fetch('/api/admin/owner-receiver', { headers });
            const data = await res.json();
            document.getElementById('owner_upi_id').value = data.owner_upi || '';
            const r = data.receiver;
            if (r) {
                ownerReceiverId = Number(r.id);
                document.getElementById('owner_merchant_name').value = r.merchant_name || 'Owner Subscription Receiver';
                document.getElementById('owner_provider').value = r.provider || 'phonepe';
                document.getElementById('owner_registered_mobile').value = r.registered_mobile || '';
                document.getElementById('owner_sender_filter').value = r.sender_filter || '';
                const last = r.last_webhook_status ? `SMS status: ${r.last_webhook_status} · ${r.last_webhook_at || ''}` : 'SMS receiver saved; pair the Owner SMS Forwarder app.';
                document.getElementById('owner-receiver-status').textContent = last;
                document.getElementById('owner-device-box').style.display = 'block';
            } else {
                document.getElementById('owner-receiver-status').textContent = 'Not configured yet. Save the owner profile below.';
            }
        } catch (err) { document.getElementById('owner-receiver-status').textContent = 'Could not load owner receiver.'; }
    }
    async function saveOwnerReceiver() {
        try {
            const res = await fetch('/api/admin/owner-receiver', { method:'POST', headers, body: JSON.stringify({
                merchant_name: document.getElementById('owner_merchant_name').value,
                provider: document.getElementById('owner_provider').value,
                registered_mobile: document.getElementById('owner_registered_mobile').value,
                sender_filter: document.getElementById('owner_sender_filter').value
            })});
            const data = await res.json();
            if (!data.success) return showToast(data.message || 'Could not save owner receiver', 'error');
            ownerReceiverId = Number(data.connection_id); showToast('Owner receiver saved'); fetchOwnerReceiver();
        } catch (err) { showToast('Network error', 'error'); }
    }
    async function generateOwnerDeviceKey() {
        if (!ownerReceiverId) return showToast('Save the owner receiver first', 'error');
        try {
            const res = await fetch('/api/admin/owner-receiver/device', { method:'POST', headers, body: JSON.stringify({ connection_id: ownerReceiverId })});
            const data = await res.json();
            if (!data.success) return showToast(data.message || 'Could not generate key', 'error');
            document.getElementById('owner-device-output').textContent = `Webhook URL: ${data.webhook_url}\nPrivate key: ${data.device_token}\nSMS filter: ${data.sender_filter}`;
            showToast('Private key generated — copy it now');
        } catch (err) { showToast('Network error', 'error'); }
    }
    async function fetchPlanPurchases() {
        const tbody = document.querySelector('#plan-purchases-table tbody');
        const filter = document.getElementById('purchase-filter')?.value || 'all';
        try {
            const res = await fetch('/api/admin/plan-purchases', { headers });
            const data = await res.json();
            const all = data.purchases || [];
            const pendingCount = all.filter(p => p.status === 'pending').length;
            const badge = document.getElementById('pending-count-badge');
            if (badge) { badge.textContent = pendingCount + ' pending'; badge.style.display = pendingCount ? 'inline-block' : 'none'; }
            const purchases = filter === 'all' ? all : all.filter(p => p.status === filter);
            const actions = p => {
                if (p.status === 'pending') return `<div style="display:flex; gap:6px; flex-wrap:wrap;"><button class="btn btn-sm" style="background:rgba(0,214,143,.15); color:#00d68f; border:1px solid rgba(0,214,143,.4);" onclick="setPurchaseStatus(${Number(p.id)}, 'success')">✔ Success</button><button class="btn btn-sm" style="background:rgba(255,77,106,.15); color:#ff4d6a; border:1px solid rgba(255,77,106,.4);" onclick="setPurchaseStatus(${Number(p.id)}, 'failed')">✖ Failed</button></div>`;
                if (p.status === 'failed') return `<button class="btn btn-sm" style="background:rgba(0,214,143,.15); color:#00d68f; border:1px solid rgba(0,214,143,.4);" onclick="setPurchaseStatus(${Number(p.id)}, 'success')">✔ Mark Success</button>`;
                return '—';
            };
            tbody.innerHTML = purchases.length ? purchases.map(p => `<tr><td>${escapeAdminHtml(p.username)}<br><small style="color:var(--muted)">${escapeAdminHtml(p.email)}</small></td><td>${escapeAdminHtml(p.plan_name)}<br><small>${Number(p.quota).toLocaleString()} TXNs</small></td><td>₹${Number(p.amount).toFixed(2)}</td><td><span class="badge ${p.status === 'success' ? 'badge-success' : p.status === 'pending' ? 'badge-warning' : 'badge-danger'}">${escapeAdminHtml(p.status)}</span></td><td>${escapeAdminHtml(p.order_id)}</td><td>${escapeAdminHtml(p.created_at)}</td><td>${escapeAdminHtml(p.period_end || '—')}</td><td>${escapeAdminHtml(p.utr || '—')}</td><td>${actions(p)}</td></tr>`).join('') : '<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:30px;">No plan purchases found.</td></tr>';
        } catch (err) { tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;color:var(--muted);padding:30px;">Could not load purchase history.</td></tr>'; }
    }
    async function setPurchaseStatus(purchaseId, status) {
        const msg = status === 'success'
            ? 'Mark this payment as SUCCESS? The plan will be activated for the user right now.'
            : 'Mark this payment as FAILED? The user will have to pay again.';
        if (!confirm(msg)) return;
        try {
            const res = await fetch('/api/admin/plan-purchases/update', { method: 'POST', headers, body: JSON.stringify({ purchase_id: purchaseId, status }) });
            const data = await res.json();
            if (!data.success) return showToast(data.message || 'Could not update the payment.', 'error');
            showToast(data.message);
            fetchPlanPurchases();
            loadAdminDashboard();
            fetchUsers();
        } catch (err) { showToast('Network error', 'error'); }
    }

    // Init
    loadAdminDashboard();
    fetchUsers();
    fetchPlans();
    fetchRecentGrants();
    fetchSettings();
    fetchOwnerReceiver();
    fetchPlanPurchases();
</script>
</body>
</html>
